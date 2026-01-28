<?php

namespace App\Services\MaterialReceived;

use App\Services\MaterialReceived\Contracts\ReceivedDocumentServiceInterface;
use App\Repositories\MaterialReceived\ReceivedRepository;
use App\Repositories\MaterialReceived\ReceivedDetailRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * Received Document Service
 * Handles CRUD operations for Material Received documents
 */
class ReceivedDocumentService implements ReceivedDocumentServiceInterface
{
    const MODULE_ID = 83;

    protected ReceivedRepository $repository;
    protected ReceivedDetailRepository $detailRepository;
    protected DocumentSeriesService $seriesService;

    public function __construct(
        ReceivedRepository $repository,
        ReceivedDetailRepository $detailRepository,
        DocumentSeriesService $seriesService
    ) {
        $this->repository = $repository;
        $this->detailRepository = $detailRepository;
        $this->seriesService = $seriesService;
    }

    /**
     * Get paginated list of received documents
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function getList(array $filters): \Illuminate\Support\Collection
    {
        $periode = $filters['periode'] ?? (int) date('Ym');
        $deptId = $filters['dept_id'] ?? 0;
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;
        $search = $filters['search'] ?? '';
        $usingDateFilter = !empty($dateFrom) || !empty($dateTo);

        if ($usingDateFilter) {
            $dateFrom = $dateFrom ?: date('Y-m-01');
            $dateTo = $dateTo ?: date('Y-m-d');
            $periodeParam = 0;
        } else {
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            $dateTo = date('Y-m-t', strtotime($dateFrom));
            $periodeParam = $periode;
        }

        try {
            DB::statement('SET LOCK_TIMEOUT 60000');
            
            $receivedItems = collect(DB::select(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [1, self::MODULE_ID, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
            ));
        } catch (\Exception $e) {
            Log::error('SP_Gridutama_RMIN Error/Timeout', [
                'error' => $e->getMessage(),
                'params' => ['periode' => $periodeParam, 'deptId' => $deptId, 'dateFrom' => $dateFrom, 'dateTo' => $dateTo]
            ]);
            $receivedItems = collect([]);
        }

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        return $receivedItems;
    }

    /**
     * Get single document by DocNo
     *
     * @param string $docNo
     * @return array
     */
    public function getByDocNo(string $docNo): array
    {
        $sourceTable = 'INV_MR_Receive';
        $spName = 'SP_AddEdit_INV_RMIN';
        
        // Try INV_MR_Receive first
        $document = DB::selectOne(
            "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE DocNo = ?",
            [$docNo]
        );
        
        // If not found, check INV_MR_Issued
        if (!$document) {
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE DocNo = ?",
                [$docNo]
            );
            
            if ($document) {
                $sourceTable = 'INV_MR_Issued';
                $spName = 'SP_AddEdit_INV_RMOUT';
                
                Log::info('📄 Document found in INV_MR_Issued', [
                    'docNo' => $docNo,
                    'trxUid' => $document->TRX_UID
                ]);
            }
        }

        if (!$document) {
            throw new \Exception('Document not found');
        }

        // Get detail items
        try {
            $items = DB::select("EXEC $spName ?", [$document->TRX_UID]);
        } catch (\Exception $spError) {
            Log::warning("SP $spName failed, trying alternative", [
                'error' => $spError->getMessage()
            ]);
            
            $items = $this->detailRepository->getByTrxUid($document->TRX_UID, $sourceTable);
        }

        Log::info('📄 Document loaded', [
            'docNo' => $docNo,
            'trxUid' => $document->TRX_UID,
            'sourceTable' => $sourceTable,
            'itemCount' => count($items)
        ]);

        return [
            'document' => $document,
            'items' => $items,
            'sourceTable' => $sourceTable
        ];
    }

    /**
     * Get document details by TRX_UID
     *
     * @param string $trxUid
     * @return array
     */
    public function getDetails(string $trxUid): array
    {
        $sourceTable = 'INV_MR_Receive';
        $spName = 'SP_AddEdit_INV_RMIN';
        $detailTable = 'INV_MR_ReceiveDetail';
        
        // First, try to get header from INV_MR_Receive
        $header = DB::selectOne(
            "SELECT TRX_UID, TRX_Date, RefNumber as RefNo, DocNo, 'INV_MR_Receive' as SourceTable 
             FROM INV_MR_Receive WHERE TRX_UID = ?", 
            [$trxUid]
        );
        
        // If not found, check INV_MR_Issued
        if (!$header) {
            $header = DB::selectOne(
                "SELECT TRX_UID, TRX_Date, ReffNo as RefNo, DocNo, 'INV_MR_Issued' as SourceTable 
                 FROM INV_MR_Issued WHERE TRX_UID = ?", 
                [$trxUid]
            );
            
            if ($header) {
                $sourceTable = 'INV_MR_Issued';
                $spName = 'SP_AddEdit_INV_RMOUT';
                $detailTable = 'INV_MR_IssuedDetail';
                
                Log::info('📄 Document found in INV_MR_Issued', [
                    'trxUid' => $trxUid,
                    'docNo' => $header->DocNo
                ]);
            }
        }
        
        if (!$header) {
            throw new \Exception('Document not found');
        }
        
        // Call appropriate SP to load detail items
        try {
            $details = DB::select("EXEC $spName ?", [$trxUid]);
        } catch (\Exception $spError) {
            Log::warning("SP $spName failed, falling back to direct query", [
                'error' => $spError->getMessage()
            ]);
            
            $details = $this->detailRepository->getDetailsByTrxUid($trxUid, $sourceTable);
        }
        
        // Add TRX_Date, RefNo, and SourceTable to each detail item
        foreach ($details as $detail) {
            $detail->TRX_Date = $header->TRX_Date ?? null;
            $detail->RefNo = $header->RefNo ?? '';
            $detail->SourceTable = $sourceTable;
        }
        
        Log::info('getDetails completed', [
            'trxUid' => $trxUid,
            'sourceTable' => $sourceTable,
            'itemCount' => count($details)
        ]);

        return [
            'details' => $details,
            'sourceTable' => $sourceTable
        ];
    }

    /**
     * Get document header by TRX_UID
     *
     * @param string $trxUid
     * @return object|null
     */
    public function getHeaderByTrxUid(string $trxUid): ?object
    {
        // Try INV_MR_Receive first - use SELECT * to get all available columns
        $header = DB::selectOne(
            "SELECT *, 'INV_MR_Receive' as SourceTable 
             FROM INV_MR_Receive WHERE TRX_UID = ?", 
            [$trxUid]
        );
        
        if (!$header) {
            // Try INV_MR_Issued
            $header = DB::selectOne(
                "SELECT *, 'INV_MR_Issued' as SourceTable 
                 FROM INV_MR_Issued WHERE TRX_UID = ?", 
                [$trxUid]
            );
        }
        
        return $header;
    }

    /**
     * Create new document
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;
        $location = $user['Location'] ?? 'SKI';

        DB::beginTransaction();

        try {
            $seriesNum = $data['series_num'];
            $docNo = $data['doc_no'];

            // Generate TRX_UID
            $trxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
            
            // Get next DocNum
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                $data['trx_date'],
                $seriesNum
            ]);
            
            $docNum = $docInfo->DocNum ?? 1;

            // Save header using SP
            $this->saveHeader($trxUid, $data, $docNum, $userId, $location);

            // Save detail items
            Log::info('💾 Saving detail items', ['count' => count($data['items'])]);
            
            foreach ($data['items'] as $index => $item) {
                $this->saveDetailItem($trxUid, $item, $index);
            }

            // Register document number
            $this->registerDocumentNumber($data['trx_date'], $seriesNum, $docNum, $userId);

            DB::commit();

            Log::info('Material Received document created', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($data['items'])
            ]);

            return [
                'trx_uid' => $trxUid,
                'doc_no' => $docNo,
                'items_count' => count($data['items'])
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create document', [
                'error' => $e->getMessage(),
                'userId' => $userId
            ]);
            throw $e;
        }
    }

    /**
     * Update existing document
     *
     * @param string $trxUid
     * @param array $data
     * @return array
     */
    public function update(string $trxUid, array $data): array
    {
        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;
        $location = $user['Location'] ?? 'SKI';

        DB::beginTransaction();

        try {
            // Get existing document info
            $existing = DB::selectOne(
                "SELECT DocNo, SeriesNum, DocNum FROM INV_MR_Receive WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$existing) {
                throw new \Exception('Document not found');
            }

            $docNum = $existing->DocNum;

            // Delete existing details
            DB::delete("DELETE FROM INV_MR_ReceiveDetail WHERE TRX_UID = ?", [$trxUid]);

            // Update header
            $data['doc_status'] = $data['doc_status'] ?? 1;
            $this->saveHeader($trxUid, $data, $docNum, $userId, $location);

            // Save new detail items
            Log::info('💾 Updating detail items', ['count' => count($data['items'])]);
            
            foreach ($data['items'] as $index => $item) {
                $this->saveDetailItem($trxUid, $item, $index);
            }

            DB::commit();

            Log::info('Material Received document updated', [
                'trxUid' => $trxUid,
                'docNo' => $data['doc_no'],
                'userId' => $userId,
                'itemCount' => count($data['items'])
            ]);

            return [
                'trx_uid' => $trxUid,
                'doc_no' => $data['doc_no'],
                'items_count' => count($data['items'])
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update document', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage(),
                'userId' => $userId
            ]);
            throw $e;
        }
    }

    /**
     * Delete document
     *
     * @param string $trxUid
     * @return bool
     */
    public function delete(string $trxUid): bool
    {
        DB::beginTransaction();

        try {
            $document = DB::selectOne(
                "SELECT DocNo FROM INV_MR_Receive WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$document) {
                throw new \Exception('Document not found');
            }

            // Delete detail items first
            DB::delete("DELETE FROM INV_MR_ReceiveDetail WHERE TRX_UID = ?", [$trxUid]);

            // Delete header
            DB::delete("DELETE FROM INV_MR_Receive WHERE TRX_UID = ?", [$trxUid]);

            DB::commit();

            Log::info('Material Received document deleted', [
                'trxUid' => $trxUid,
                'docNo' => $document->DocNo,
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete document', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Generate new document number
     *
     * @param string $docType
     * @param string $date
     * @return array
     */
    public function generateDocNo(string $docType, string $date): array
    {
        $series = $this->seriesService->getSeriesNumberByCode($docType);
        
        if (!$series) {
            Log::info('⚠️ Series not configured, use manual input', [
                'docType' => $docType,
                'date' => $date
            ]);
            
            return [
                'manualInput' => true,
                'docNo' => '',
                'message' => 'Series not configured yet. Please enter DocNo manually.',
                'type' => $docType,
                'date' => $date
            ];
        }

        Log::info('✅ Generating DocNo', [
            'docType' => $docType,
            'series' => $series,
            'date' => $date
        ]);

        $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
            $date,
            $series
        ]);

        if (!$docInfo || !isset($docInfo->DocNo)) {
            throw new \Exception('Failed to generate document number from database');
        }

        $docNo = trim($docInfo->DocNo);

        if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
            throw new \Exception("Invalid DocNo format: {$docNo}");
        }

        Log::info('✅ DocNo generated successfully', [
            'docNo' => $docNo,
            'series' => $series,
            'docType' => $docType
        ]);

        return [
            'manualInput' => false,
            'docNo' => $docNo,
            'docNum' => $docInfo->DocNum ?? null,
            'uniqueId' => $docInfo->NoUnik ?? null,
            'type' => $docType,
            'series' => $series,
            'date' => $date
        ];
    }

    /**
     * Generate next reference number
     *
     * @param int $deptId
     * @param string $trxDate
     * @return array
     */
    public function generateRefNumber(int $deptId, string $trxDate): array
    {
        // Get department code
        $dept = DB::selectOne(
            "SELECT Department FROM V_HR_mOrganization WHERE Id = ?",
            [$deptId]
        );
        
        if (!$dept) {
            throw new \Exception('Department not found');
        }
        
        $deptCode = strtoupper(substr($dept->Department, 0, 3));
        
        // Parse date
        $date = new \DateTime($trxDate);
        $year = $date->format('Y');
        $monthNum = (int)$date->format('n');
        
        // Convert month to Roman
        $romanMonths = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $monthRoman = $romanMonths[$monthNum - 1];
        
        // Get last RefNumber
        $pattern = "%/{$deptCode}/{$monthRoman}/{$year}";
        $lastRef = DB::selectOne("
            SELECT TOP 1 RefNumber 
            FROM INV_MR_Receive 
            WHERE RefNumber LIKE ? 
            ORDER BY RefNumber DESC
        ", [$pattern]);
        
        $nextNum = 1;
        if ($lastRef && $lastRef->RefNumber) {
            if (preg_match('/^(\d+)\//', $lastRef->RefNumber, $matches)) {
                $nextNum = (int)$matches[1] + 1;
            }
        }
        
        $refNumber = sprintf('%04d/%s/%s/%s', $nextNum, $deptCode, $monthRoman, $year);
        
        return [
            'refNumber' => $refNumber,
            'components' => [
                'number' => $nextNum,
                'deptCode' => $deptCode,
                'month' => $monthRoman,
                'year' => $year
            ]
        ];
    }

    /**
     * Save document header using stored procedure
     *
     * @param string $trxUid
     * @param array $data
     * @param int $docNum
     * @param int|null $userId
     * @param string $location
     * @return void
     */
    protected function saveHeader(string $trxUid, array $data, int $docNum, ?int $userId, string $location): void
    {
        $pdo = DB::connection()->getPdo();
        
        try {
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
            $stmt->execute([
                $trxUid,
                $data['trx_date'],
                self::MODULE_ID,
                $data['series_num'],
                $docNum,
                $data['doc_no'],
                $data['reff_no'] ?? null,
                $location,
                $data['dept_from'] ?? null,
                $data['dept_id'],
                $data['remarks'] ?? null,
                $userId,
                now(),
                1,
                $data['doc_status'] ?? 1
            ]);
            $stmt->closeCursor();
        } catch (\Exception $e) {
            throw new \Exception("SP_Save_INV_RMIN failed: " . $e->getMessage());
        }
    }

    /**
     * Save detail item using stored procedure
     *
     * @param string $trxUid
     * @param array $item
     * @param int $index
     * @return void
     */
    protected function saveDetailItem(string $trxUid, array $item, int $index): void
    {
        $pdo = DB::connection()->getPdo();
        $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

        Log::info("  📝 Item #{$index}: {$item['item_code']}", [
            'qty_total' => $item['qty_total'],
            'uom_content_id' => $item['uom_content_id'] ?? 1,
            'currency_id' => $item['currency_id'] ?? 1,
            'price' => $item['price'] ?? 0
        ]);

        try {
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
            $stmt->execute([
                $trxUid,
                $lineUid,
                $item['line_uid_po'] ?? '',
                $item['item_code'],
                $item['qty_pack'] ?? 0,
                $item['uom_pack'] ?? '',
                $item['qty_per_pack'] ?? 1,
                $item['qty_total'],
                $item['uom_content_id'] ?? 1,
                $item['currency_id'] ?? 1,
                $item['price'] ?? 0,
                $item['doc_no_app'] ?? '',
                $item['item_receive'] ?? 0,
                $item['use_start'] ?? 0,
                1,
                $item['line_remark'] ?? ''
            ]);
            $stmt->closeCursor();
        } catch (\Exception $e) {
            throw new \Exception("SP_Save_INV_RMIN_Detail failed for item #{$index} ({$item['item_code']}): " . $e->getMessage());
        }
    }

    /**
     * Register document number
     *
     * @param string $trxDate
     * @param int $seriesNum
     * @param int $docNum
     * @param int|null $userId
     * @return void
     */
    protected function registerDocumentNumber(string $trxDate, int $seriesNum, int $docNum, ?int $userId): void
    {
        $pdo = DB::connection()->getPdo();
        
        try {
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
            $stmt->execute([
                date('Y', strtotime($trxDate)),
                $seriesNum,
                $docNum,
                $userId
            ]);
            $stmt->closeCursor();
        } catch (\Exception $e) {
            throw new \Exception("SP_ZDOC_SaveRegisterNumber failed: " . $e->getMessage());
        }
    }
}
