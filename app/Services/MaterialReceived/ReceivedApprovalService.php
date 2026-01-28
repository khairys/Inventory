<?php

namespace App\Services\MaterialReceived;

use App\Services\MaterialReceived\Contracts\ReceivedApprovalServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Received Approval Service
 * Handles approval workflow for Material Received documents
 */
class ReceivedApprovalService implements ReceivedApprovalServiceInterface
{
    const MODULE_ID = 83;

    /**
     * Print document (status 1 -> 2)
     *
     * @param string $trxUid
     * @param int $userId
     * @return array
     */
    public function printDocument(string $trxUid, int $userId): array
    {
        $sourceTable = 'INV_MR_Receive';
        
        // Try to find document in INV_MR_Receive first
        $document = DB::selectOne(
            "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
            [$trxUid]
        );

        // If not found, check INV_MR_Issued
        if (!$document) {
            $document = DB::selectOne(
                "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );
            
            if ($document) {
                $sourceTable = 'INV_MR_Issued';
            }
        }

        if (!$document) {
            throw new \Exception('Document not found');
        }

        // Update status to 2 (Printed) and Editable to 0
        DB::update(
            "UPDATE dbo.$sourceTable SET LastDocStatus = 2, Editable = 0 WHERE TRX_UID = ?",
            [$trxUid]
        );

        // Log the action
        $this->logAction($trxUid, 2, $userId, 'Print Document');

        Log::info('📄 Document printed', [
            'trxUid' => $trxUid,
            'docNo' => $document->DocNo,
            'sourceTable' => $sourceTable,
            'userId' => $userId
        ]);

        return [
            'trx_uid' => $trxUid,
            'doc_no' => $document->DocNo,
            'last_doc_status' => 2,
            'editable' => 0,
            'source_table' => $sourceTable
        ];
    }

    /**
     * Approve document by department (status 2 -> 3)
     *
     * @param string $trxUid
     * @param int $userId
     * @return array
     */
    public function approveDept(string $trxUid, int $userId): array
    {
        $sourceTable = 'INV_MR_Receive';
        
        // Try INV_MR_Receive first
        $document = DB::selectOne(
            "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
            [$trxUid]
        );

        // If not found, check INV_MR_Issued
        if (!$document) {
            $document = DB::selectOne(
                "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );
            
            if ($document) {
                $sourceTable = 'INV_MR_Issued';
            }
        }

        if (!$document) {
            throw new \Exception('Document not found');
        }

        // Validate document status
        if ($document->LastDocStatus < 2) {
            throw new \Exception('Document must be printed before approval. Current status: ' . $document->LastDocStatus);
        }

        if ($document->LastDocStatus >= 3) {
            throw new \Exception('Document has already been approved.');
        }

        // Update status to 3 (Approved)
        DB::update(
            "UPDATE dbo.$sourceTable SET LastDocStatus = 3, Editable = 0 WHERE TRX_UID = ?",
            [$trxUid]
        );

        // Log the action
        $this->logAction($trxUid, 3, $userId, 'Dept Approval');

        Log::info('📄 Document approved by department', [
            'trxUid' => $trxUid,
            'docNo' => $document->DocNo,
            'sourceTable' => $sourceTable,
            'userId' => $userId
        ]);

        return [
            'trx_uid' => $trxUid,
            'doc_no' => $document->DocNo,
            'last_doc_status' => 3,
            'editable' => 0,
            'source_table' => $sourceTable
        ];
    }

    /**
     * Approve inter-warehouse transfer
     *
     * @param string $trxUid
     * @param int $userId
     * @param int $deptIdTo
     * @return array
     */
    public function approveInterWarehouse(string $trxUid, int $userId, int $deptIdTo): array
    {
        // Check if document is inter-warehouse transfer
        $document = DB::selectOne(
            "SELECT TRX_UID, DocNo, DeptIdFrom, DeptIdTo, LastDocStatus, SeriesNum 
             FROM INV_MR_Issued WHERE TRX_UID = ?",
            [$trxUid]
        );
        
        if (!$document) {
            throw new \Exception('Document not found or not an inter-warehouse transfer');
        }
        
        if ($document->DeptIdFrom == 0 || $document->DeptIdFrom === null) {
            throw new \Exception('This document is not an inter-warehouse transfer');
        }
        
        if ($document->LastDocStatus >= 3) {
            throw new \Exception('Document has already been approved');
        }
        
        // Generate new TRX_UID and DocNo for receiving document
        $newTrxUid = strtoupper(Str::uuid()->toString());
        
        // Get next DocNum for receiving series
        $seriesNumTerima = 238;
        $nextDocNum = DB::selectOne(
            "SELECT ISNULL(MAX(DocNum), 0) + 1 as NextNum FROM INV_MR_Receive WHERE SeriesNum = ?",
            [$seriesNumTerima]
        );
        $docNumTerima = $nextDocNum->NextNum ?? 1;
        
        // Generate DocNo for receiving
        $year = date('y');
        $docNoTerima = sprintf("RMIN.%s-%04d", $year, $docNumTerima);
        
        // Call SP_Save_ApproveRMIN
        try {
            $result = DB::select("EXEC SP_Save_ApproveRMIN ?, ?, ?, ?, ?, ?, ?, ?", [
                $userId,
                $seriesNumTerima,
                $trxUid,
                $document->DocNo,
                $newTrxUid,
                $docNoTerima,
                $docNumTerima,
                $deptIdTo
            ]);
            
            Log::info('📄 Inter-warehouse transfer approved', [
                'issuedTrxUid' => $trxUid,
                'receiveTrxUid' => $newTrxUid,
                'issuedDocNo' => $document->DocNo,
                'receiveDocNo' => $docNoTerima,
                'userId' => $userId
            ]);
            
            return [
                'issued_trx_uid' => $trxUid,
                'issued_doc_no' => $document->DocNo,
                'receive_trx_uid' => $newTrxUid,
                'receive_doc_no' => $docNoTerima,
                'approved_by' => $userId
            ];
            
        } catch (\Exception $spError) {
            Log::error('SP_Save_ApproveRMIN failed', [
                'error' => $spError->getMessage(),
                'trxUid' => $trxUid
            ]);
            throw $spError;
        }
    }

    /**
     * Get transaction log/history
     *
     * @param string $trxUid
     * @return array
     */
    public function getTransactionLog(string $trxUid): array
    {
        Log::info('📊 Fetching transaction log', ['trxUid' => $trxUid]);

        $logs = DB::select('EXEC SP_ZTRX_LogStatus ?, ?', [$trxUid, 0]);

        Log::info('✅ Transaction log retrieved', [
            'trxUid' => $trxUid,
            'count' => count($logs)
        ]);

        return $logs;
    }

    /**
     * Get approval history
     *
     * @param string $trxUid
     * @return array
     */
    public function getApprovalHistory(string $trxUid): array
    {
        $logs = DB::select(
            "SELECT * FROM ZLOG_Tran WHERE TRX_UID = ? ORDER BY LogDate DESC",
            [$trxUid]
        );
        
        return $logs;
    }

    /**
     * Get available actions based on document status
     *
     * @param int $userId
     * @param int $docStatus
     * @return array
     */
    public function getAvailableActions(int $userId, int $docStatus): array
    {
        try {
            $actions = DB::select('EXEC SP_ZMODULE_ListActionGET ?, ?, ?', [
                self::MODULE_ID,
                $userId,
                $docStatus
            ]);
            
            return $actions;
        } catch (\Exception $spError) {
            Log::warning('SP_ZMODULE_ListActionGET not available, using defaults', [
                'error' => $spError->getMessage()
            ]);
            
            return $this->getDefaultActions($docStatus);
        }
    }

    /**
     * Get default actions when SP is not available
     *
     * @param int $docStatus
     * @return array
     */
    protected function getDefaultActions(int $docStatus): array
    {
        return [
            ['name' => 'Open', 'enabled' => true, 'visible' => true],
            ['name' => 'Print', 'enabled' => $docStatus == 1, 'visible' => true],
            ['name' => 'AppDept', 'enabled' => $docStatus == 2, 'visible' => true],
            ['name' => 'Cancel', 'enabled' => $docStatus == 1, 'visible' => true],
        ];
    }

    /**
     * Log approval action
     *
     * @param string $trxUid
     * @param int $logStatus
     * @param int $userId
     * @param string $remarks
     * @return void
     */
    protected function logAction(string $trxUid, int $logStatus, int $userId, string $remarks): void
    {
        try {
            DB::insert(
                "INSERT INTO dbo.ZLOG_Tran (TRX_UID, LogStatus, UserId, LogDate, Remarks) VALUES (?, ?, ?, GETDATE(), ?)",
                [$trxUid, $logStatus, $userId, $remarks]
            );
        } catch (\Exception $logError) {
            Log::warning('Failed to log action', [
                'error' => $logError->getMessage(),
                'trx_uid' => $trxUid
            ]);
        }
    }
}
