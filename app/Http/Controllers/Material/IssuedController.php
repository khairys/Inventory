<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use App\Helpers\DocumentNumberHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

/** Controller untuk Material Issued */
class IssuedController extends Controller
{
    const MODULE_ID = 84;
    const MODULE_ID_FOR_SERIES = 84;
    
    /** Tampilkan halaman utama Material Issued */
    public function index(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Issued module');
        }
        
        $user = Session::get('user');
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)", [
                1, 0, 'SKI', $dateFrom, $dateTo, 0, $deptId
            ]));

            if (!empty($search)) {
                $documents = $documents->filter(fn($item) => 
                    stripos($item->DocNo ?? '', $search) !== false || 
                    stripos($item->ReffNo ?? '', $search) !== false
                );
            }
            
            return view('material.issued', compact('user', 'documents', 'dateFrom', 'dateTo', 'search'));
        } catch (\Exception $e) {
            return view('material.issued', [
                'user' => $user,
                'documents' => [],
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'search' => $search,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function getDocumentSeries(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $series = DB::select('CALL SP_ZOpenDocSeries(?, ?)', [
                $userId,
                self::MODULE_ID_FOR_SERIES
            ]);
            
            $formattedSeries = array_map(function($item) {
                $code = $this->generateCodeFromDesc($item->DocDesc ?? '');
                
                return [
                    'id' => $code,
                    'name' => $item->DocDesc ?? '',
                    'code' => $code,
                    'series' => $item->DocSeries ?? 0,
                    'icon' => $this->getIconForSeries($code)
                ];
            }, $series);
            
            return response()->json([
                'success' => true,
                'series' => $formattedSeries
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting document series', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading document series: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function generateCodeFromDesc($desc)
    {
        $descToCode = [
            'Penyerahan Barang Ke Gudang Lain (MEI)' => 'MEI-GDG',
            'Adjustment RM Stock OUT (MEI)' => 'MEI-ADJ',
            'Pengeluaran Barang Non Pembelian' => 'NON-PO',
            'Pengeluaran Barang (Retur/Dll)' => 'RETUR',
            'Bon Keluar Pemakaian Barang (SKI)' => 'SKI-BON',
            'Pemakaian Antar Gudang (SKI)' => 'SKI-GDG',
            'Pemakaian Antar Plant (Dari SKI)' => 'SKI-PLANT',
            'Konfirmasi Pengeluaran Non Barang / Jasa (SKI)' => 'SKI-NON',
            'Adjustment Stock OUT (SKI)' => 'SKI-ADJ',
            'Bon Keluar Pemakaian Barang (MEI)' => 'MEI-BON',
            'Pemakaian Antar Plant (Dari MEI)' => 'MEI-PLANT',
            'Konfirmasi Pengeluaran Non Barang / Jasa (MEI)' => 'MEI-NON'
        ];
        
        return $descToCode[$desc] ?? strtoupper(str_replace(' ', '-', substr($desc, 0, 10)));
    }
    
    private function getIconForSeries($code)
    {
        return '';
    }

    public function show($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                $document = DB::selectOne(
                    "SELECT * FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if (!$document) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Dokumen tidak ditemukan'
                    ], 404);
                }
            }
            
            $detailItems = DB::select("
                SELECT 
                    a.TRX_UID,
                    a.ItemCode,
                    c.ItemName,
                    d.SpecDescription as Brand,
                    a.QtyOut,
                    a.UomOut,
                    f.Uom as UnitContent,
                    a.LineRemark
                FROM INV_MR_IssuedDetail as a
                LEFT JOIN FA_ItemMasterData AS c ON a.ItemCode=c.ItemCode
                LEFT JOIN FA_mSpec07 AS d ON c.Spec07=d.Id
                LEFT JOIN INV_mUOM AS f ON a.UomOut=f.Id
                WHERE a.TRX_UID = ?
            ", [$document->TRX_UID]);
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal memuat dokumen', [
                'docNo' => $docNo,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Error loading document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDepartments()
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $departments = DB::select(
                "SELECT Id, Department, Initial FROM V_HR_mOrganization 
                 WHERE Department IS NOT NULL ORDER BY Department"
            );
            
            return response()->json(['success' => true, 'departments' => $departments]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getShipTo(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $businessPartners = collect(DB::select("CALL SP_Gridutama_BP(?, ?, ?)", [1, self::MODULE_ID, $search]))
                ->filter(fn($bp) => $bp->Active == 1 && (
                    empty($search) || 
                    stripos($bp->Name, $search) !== false || 
                    stripos($bp->BP_Code, $search) !== false
                ))->values();
            
            return response()->json(['success' => true, 'data' => $businessPartners]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getVehicles(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $query = "SELECT DISTINCT VehicleNo FROM INV_sDET_ScanHistory 
                      WHERE VehicleNo IS NOT NULL AND VehicleNo <> ''";
            
            $vehicles = empty($search) 
                ? DB::select($query . " ORDER BY VehicleNo")
                : DB::select($query . " AND VehicleNo LIKE ?", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $vehicles]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getDrivers(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $query = "SELECT Id as EmployeeNo, DriverName as FullName FROM V_HR_Driver";
            
            $drivers = empty($search)
                ? DB::select($query . " ORDER BY DriverName")
                : DB::select($query . " WHERE DriverName LIKE ? ORDER BY DriverName", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $drivers]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function getStockRM(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $user = Session::get('user');
            $search = $request->input('search', '');
            $location = $request->input('location', 'SKI');
            
            $deptId = 14;
            $series = 275;
            
            $stockItems = DB::select("CALL SP_Cari_StockRM(?, ?, ?, ?)", [
                '',
                $deptId,
                $location,
                $series
            ]);
            
            // Extract item codes to calculate actual stock pack and content
            $itemCodes = collect($stockItems)->pluck('ItemCode')->filter()->unique()->toArray();
            
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                
                // Calculate Total Received and Total Issued per ItemCode for Content and Pack
                $actualStocks = DB::select("
                    SELECT 
                        m.ItemCode,
                        (COALESCE(recv.TotalReceived, 0) - COALESCE(iss.TotalIssued, 0)) as StockContent,
                        (COALESCE(recv.TotalReceivedPack, 0) - COALESCE(iss.TotalIssuedPack, 0)) as StockPack
                    FROM FA_ItemMasterData m
                    LEFT JOIN (
                        SELECT rd.ItemCode, 
                               SUM(rd.QtyTotal) as TotalReceived,
                               SUM(COALESCE(rd.QtyPack, 0)) as TotalReceivedPack
                        FROM INV_MR_ReceiveDetail rd
                        INNER JOIN INV_MR_Receive r ON rd.TRX_UID = r.TRX_UID
                        WHERE r.LastDocStatus >= 2
                        GROUP BY rd.ItemCode
                    ) recv ON m.ItemCode = recv.ItemCode
                    LEFT JOIN (
                        SELECT id.ItemCode, 
                               SUM(id.QtyOut) as TotalIssued,
                               SUM(COALESCE(id.QtyPack, 0)) as TotalIssuedPack
                        FROM INV_MR_IssuedDetail id
                        INNER JOIN INV_MR_Issued i ON id.TRX_UID = i.TRX_UID
                        WHERE i.LastDocStatus >= 2
                        GROUP BY id.ItemCode
                    ) iss ON m.ItemCode = iss.ItemCode
                    WHERE m.ItemCode IN ($placeholders)
                ", $itemCodes);

                $stockMap = [];
                foreach ($actualStocks as $st) {
                    $stockMap[$st->ItemCode] = [
                        'StockContent' => $st->StockContent,
                        'StockPack' => $st->StockPack,
                    ];
                }

                // Inject actual calculated stock into stockItems
                foreach ($stockItems as &$item) {
                    if (isset($stockMap[$item->ItemCode])) {
                        $item->StockContent = $stockMap[$item->ItemCode]['StockContent'];
                        $item->StockPack = $stockMap[$item->ItemCode]['StockPack'];
                        $item->OnhandStock = $stockMap[$item->ItemCode]['StockContent'];
                    }
                }
            }

            if (!empty($search)) {
                $searchLower = strtolower($search);
                $stockItems = array_filter($stockItems, function($item) use ($searchLower) {
                    return stripos($item->ItemCode, $searchLower) !== false ||
                           stripos($item->ItemName, $searchLower) !== false ||
                           stripos($item->Brand ?? '', $searchLower) !== false ||
                           stripos($item->ItemGroup ?? '', $searchLower) !== false ||
                           stripos($item->ItemType ?? '', $searchLower) !== false;
                });
                $stockItems = array_values($stockItems);
            }
            
            // Add unique LineUID to each item for JavaScript selection tracking
            $stockItems = array_map(function($item, $index) {
                $item->LineUID = bin2hex(random_bytes(8)) . '-' . ($index + 1);
                $item->LINE_UID = $item->LineUID;
                return $item;
            }, $stockItems, array_keys($stockItems));
            
            return response()->json([
                'success' => true, 
                'data' => $stockItems,
                'count' => count($stockItems)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error loading stock data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function searchStock(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search stock items'
            ], 403);
        }
        
        try {
            $items = DB::select("CALL SP_Cari_StockRM(?, ?, ?, ?)", [
                $request->input('search', ''),
                $request->input('dept_id', 0),
                $request->input('location', 'SKI'),
                $request->input('series', 273)
            ]);
            
            return response()->json(['success' => true, 'items' => $items]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function generateDocNo(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents'
            ], 403);
        }
        
        try {
            $docType = $request->input('type', 'MEI');
            $date = $request->input('date', date('Y-m-d'));
            
            $seriesMap = [
                'MEI' => 235,
                'SKI-SKC' => 242,
                'MEI-PROSES' => 243,
                'MEI-ADJ' => 244,
                'NON-PO' => 247,
                'WIP-FG' => 273,
                'RTR' => 275
            ];
            
            $series = $seriesMap[$docType] ?? 235;
            $userId = session('user')['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User session not found. Please login again.'
                ], 401);
            }
            
            if (!can_use_document_series(self::MODULE_ID, $series)) {
                
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$series} ({$docType}). Please contact administrator to grant access.",
                    'code' => 'DOC_SERIES_ACCESS_DENIED',
                    'series' => $series,
                    'docType' => $docType
                ], 403);
            }
            
            // Transaction dengan lock untuk prevent race condition
            DB::beginTransaction();
            
            try {
                // Lock ZDOC_RegisterNumber
                $year = date('Y', strtotime($date));
                $lockResult = DB::select("
                    SELECT DocNum 
                    FROM ZDOC_RegisterNumber
                    WHERE DocYear = ? AND DocSeries = ?
                    ORDER BY DocNum DESC
                    LIMIT 1
                ", [$year, $series]);
                
                // Generate DocNo
                $docInfo = DB::selectOne("CALL SP_ZDocNumbering(?, ?)", [
                    $date,
                    $series
                ]);
                
                if (!$docInfo || !isset($docInfo->DocNo)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false, 
                        'message' => 'Failed to generate document number from database'
                    ], 500);
                }
                
                $docNo = trim($docInfo->DocNo);
                $docNum = $docInfo->DocNum;
                
                // Validasi format DocNo
                if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs to be configured in database.\n\nPossible causes:\n• Series {$series} not configured in SP_ZDocNumbering\n• Database connection issue\n• Invalid stored procedure parameters\n\nDocument Type: {$docType}\nSeries: {$series}\nCode: {$docType}"
                    ], 500);
                }
                
                // Reserve DocNum
                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->prepare("CALL SP_ZDOC_SaveRegisterNumber(?, ?, ?, ?)");
                $stmt->execute([
                    $year,
                    $series,
                    $docNum,
                    $userId
                ]);
                $stmt->closeCursor();
                
                DB::commit();
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
            return response()->json([
                'success' => true,
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'uniqueId' => $docInfo->NoUnik ?? null,
                'type' => $docType,
                'series' => $series,
                'date' => $date,
                'reserved' => true,
                'warning' => 'Document number is reserved. Please save the document or the number will be skipped.'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error generating document number: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDetailItems($trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view detail items'
            ], 403);
        }
        
        $user = Session::get('user');
        $location = $user['Location'] ?? 'SKI';
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $items = DB::select('CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)', [
                0,
                0,
                $location,
                date('Y-01-01'),
                date('Y-12-31'),
                0,
                $deptId
            ]);
            
            $filteredItems = array_filter($items, function($item) use ($trxUid) {
                return $item->TRX_UID === $trxUid;
            });
            
            return response()->json([
                'success' => true, 
                'items' => array_values($filteredItems)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to load detail items: ' . $e->getMessage()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Print')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export data',
                'action' => 'Print'
            ], 403);
        }
        
        $user = Session::get('user');
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)", [
                1, 0, 'SKI', $dateFrom, $dateTo, 0, $deptId
            ]));

            if (!empty($search)) {
                $documents = $documents->filter(fn($item) => 
                    stripos($item->DocNo ?? '', $search) !== false || 
                    stripos($item->ReffNo ?? '', $search) !== false
                );
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMAP Inventory")
                ->setTitle("Material Issued Report");

            $headers = ['Date', 'Doc Series', 'Doc No', 'Reff No', 'Dept From', 'Dept To', 'Vehicle', 'Driver', 'Ship To', 'Location', 'Remark', 'Status'];
            foreach ($headers as $col => $header) {
                $sheet->setCellValue(chr(65 + $col) . '1', $header);
            }

            $sheet->getStyle('A1:L1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            $row = 2;
            foreach ($documents as $item) {
                $sheet->setCellValue('A' . $row, date('d/m/Y', strtotime($item->TRX_Date)));
                $sheet->setCellValue('B' . $row, $item->DocSeriesName ?? 'N/A');
                $sheet->setCellValue('C' . $row, $item->DocNo);
                $sheet->setCellValue('D' . $row, $item->ReffNo ?? '');
                $sheet->setCellValue('E' . $row, $item->DeptFrom ?? '');
                $sheet->setCellValue('F' . $row, $item->DeptTo ?? '');
                $sheet->setCellValue('G' . $row, $item->VehicleNo ?? '');
                $sheet->setCellValue('H' . $row, $item->DriverName ?? '');
                $sheet->setCellValue('I' . $row, $item->ShipTo ?? '');
                $sheet->setCellValue('J' . $row, $item->Location ?? '');
                $sheet->setCellValue('K' . $row, $item->Remarks ?? '');
                $sheet->setCellValue('L' . $row, $item->DataStatus ?? '');
                $row++;
            }

            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Issued_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function exportDetail($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'Print')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export document details'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }
            
            $items = collect(DB::select("CALL SP_Gridutama_RMOUT(?, ?, ?, ?, ?, ?, ?)", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMAP Inventory")
                ->setTitle("Material Issued Detail - " . $docNo);

            $sheet->mergeCells('A1:J1');
            $sheet->setCellValue('A1', 'MATERIAL ISSUED DETAIL');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);

            $row = 3;
            $sheet->setCellValue('A' . $row, 'Doc No:');
            $sheet->setCellValue('B' . $row, $document->DocNo);
            $sheet->setCellValue('D' . $row, 'Date:');
            $sheet->setCellValue('E' . $row, date('d/m/Y', strtotime($document->TRX_Date)));
            $row++;
            
            $sheet->setCellValue('A' . $row, 'From Dept:');
            $sheet->setCellValue('B' . $row, $document->DeptFrom ?? '');
            $sheet->setCellValue('D' . $row, 'To Dept:');
            $sheet->setCellValue('E' . $row, $document->DeptTo ?? '');
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Ship To:');
            $sheet->setCellValue('B' . $row, $document->ShipTo ?? '');
            $sheet->setCellValue('D' . $row, 'Vehicle:');
            $sheet->setCellValue('E' . $row, $document->VehicleNo ?? '');
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Driver:');
            $sheet->setCellValue('B' . $row, $document->DriverName ?? '');
            $sheet->setCellValue('D' . $row, 'Status:');
            $sheet->setCellValue('E' . $row, $document->DataStatus ?? '');
            $row += 2;

            $headers = ['Job Order', 'Item Code', 'Item Name', 'Brand', 'Qty Out', 'Unit', 'Line Remark'];
            $col = 0;
            foreach ($headers as $header) {
                $sheet->setCellValue(chr(65 + $col) . $row, $header);
                $col++;
            }

            $sheet->getStyle('A' . $row . ':G' . $row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            $row++;
            foreach ($detailItems as $item) {
                $sheet->setCellValue('A' . $row, $item->JobOrder ?? '');
                $sheet->setCellValue('B' . $row, $item->ItemCode ?? '');
                $sheet->setCellValue('C' . $row, $item->ItemName ?? '');
                $sheet->setCellValue('D' . $row, $item->Brand ?? '');
                $sheet->setCellValue('E' . $row, $item->QtyOut ?? 0);
                $sheet->setCellValue('F' . $row, $item->UnitContent ?? '');
                $sheet->setCellValue('G' . $row, $item->LineRemark ?? '');
                $row++;
            }

            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Issued_Detail_' . $docNo . '_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            $location = $user['Location'] ?? 'SKI';

            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1',
                'items.*.item_code' => 'required|string',
                'items.*.qty_total' => 'required|numeric|min:0'
            ]);

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');

            // Validate user access to document series
            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            $trxUid = DB::selectOne("SELECT UUID() as uid")->uid;
            
            $docInfo = DB::selectOne("CALL SP_ZDocNumbering(?, ?)", [
                $request->input('trx_date'),
                $seriesNum
            ]);
            
            $docNum = $docInfo->DocNum ?? 1;

            $pdo = DB::connection()->getPdo();
            
            try {
                $stmt = $pdo->prepare("CALL SP_Save_INV_RMOUT(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $trxUid,                                  // @cTRX_UID
                    $request->input('trx_date'),              // @dTRX_Date
                    self::MODULE_ID,                          // @nModuleId (84)
                    $seriesNum,                               // @nSeriesNum
                    $docNum,                                  // @nDocNum
                    $docNo,                                   // @cDocNo
                    $request->input('bp_code', null),         // @cBP_Code (Business Partner - optional)
                    $request->input('reff_no', null),         // @cReffNo
                    $request->input('vehicle_no', null),      // @cVehicleNo
                    $request->input('driver_name', null),     // @cDriverName
                    $location,                                // @cLocation
                    $request->input('dept_from'),             // @nDeptIdFrom
                    $request->input('dept_to'),               // @nDeptIdTo
                    $request->input('remarks', null),         // @cRemarks
                    $userId,                                  // @nCreatedBy
                    now(),                                    // @dCreatedDate
                    1,                                        // @bEditable (1 = yes)
                    1                                         // @nLastDocStatus (1 = Draft)
                ]);
                $stmt->closeCursor();
            } catch (\Exception $e) {
                throw new \Exception("SP_Save_INV_RMOUT failed: " . $e->getMessage());
            }

            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT UUID() as uid")->uid;

                    $stmt = $pdo->prepare("CALL SP_Save_INV_RMOUT_Detail(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $trxUid,                              // @TRX_UID
                        $lineUid,                             // @LineUID
                        $item['line_uid_po'] ?? '',           // @LineUIDJO (from Job Order/PO)
                        $item['item_code'],                   // @ItemCode
                        $item['qty_pack'] ?? 0,               // @QtyPack
                        $item['uom_pack'] ?? '',              // @UnitPack
                        $item['qty_per_pack'] ?? 1,           // @QtyPerPack
                        $item['qty_total'],                   // @QtyOut
                        $item['uom_out_id'] ?? 1,             // @UomOut (SMALLINT ID, default 1 = PCS)
                        $item['currency_id'] ?? 1,            // @Cur (SMALLINT ID, default 1 = IDR)
                        $item['price'] ?? 0,                  // @Price
                        $item['line_remark'] ?? ''            // @LineRemark
                    ]);
                    $stmt->closeCursor();
                } catch (\Exception $e) {
                    throw new \Exception("SP_Save_INV_RMOUT_Detail failed for item #{$index} ({$item['item_code']}): " . $e->getMessage());
                }
            }

            DB::commit();

            // Log aktivitas create ke ZLOG_Tran
            try {
                DB::insert(
                    "INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, NOW(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data/Create
                );
            } catch (\Exception $logError) {
                Log::warning('Gagal log aktivitas create', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document created successfully',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $docNo,
                    'items_count' => count($request->input('items'))
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating Material Issued document', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error creating document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'EDIT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            $location = $user['Location'] ?? 'SKI';

            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1'
            ]);

            $existing = DB::selectOne(
                "SELECT DocNo, SeriesNum, DocNum, LastDocStatus, Editable FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$existing) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            if ((int)($existing->LastDocStatus ?? 0) >= 2 || (int)($existing->Editable ?? 1) === 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Dokumen yang sudah di-print tidak dapat diedit.',
                    'code' => 'DOCUMENT_LOCKED'
                ], 422);
            }

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');
            $docNum = $existing->DocNum;

            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            DB::delete("DELETE FROM INV_MR_IssuedDetail WHERE TRX_UID = ?", [$trxUid]);

            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare("CALL SP_Save_INV_RMOUT(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $trxUid,                                  // @cTRX_UID (existing)
                $request->input('trx_date'),              // @dTRX_Date
                self::MODULE_ID,                          // @nModuleId
                $seriesNum,                               // @nSeriesNum
                $docNum,                                  // @nDocNum (keep original)
                $docNo,                                   // @cDocNo
                $request->input('bp_code', null),         // @cBP_Code
                $request->input('reff_no', null),         // @cReffNo
                $request->input('vehicle_no', null),      // @cVehicleNo
                $request->input('driver_name', null),     // @cDriverName
                $location,                                // @cLocation
                $request->input('dept_from'),             // @nDeptIdFrom
                $request->input('dept_to'),               // @nDeptIdTo
                $request->input('remarks', null),         // @cRemarks
                $userId,                                  // @nCreatedBy (will update ModifiedBy in SP)
                now(),                                    // @dCreatedDate
                1,                                        // @bEditable
                $request->input('doc_status', 1)          // @nLastDocStatus
            ]);
            $stmt->closeCursor();

            foreach ($request->input('items') as $item) {
                $lineUid = DB::selectOne("SELECT UUID() as uid")->uid;

                $stmt = $pdo->prepare("CALL SP_Save_INV_RMOUT_Detail(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $trxUid,                              // @TRX_UID
                    $lineUid,                             // @LineUID (new)
                    $item['line_uid_po'] ?? '',           // @LineUIDJO
                    $item['item_code'],                   // @ItemCode
                    $item['qty_pack'] ?? 0,               // @QtyPack
                    $item['uom_pack'] ?? '',              // @UnitPack
                    $item['qty_per_pack'] ?? 1,           // @QtyPerPack
                    $item['qty_total'],                   // @QtyOut
                    $item['uom_out_id'] ?? 1,             // @UomOut (SMALLINT ID, default 1 = PCS)
                    $item['currency_id'] ?? 1,            // @Cur (SMALLINT ID, default 1 = IDR)
                    $item['price'] ?? 0,                  // @Price
                    $item['line_remark'] ?? ''            // @LineRemark
                ]);
                $stmt->closeCursor();
            }

            DB::commit();

            // Log aktivitas update ke ZLOG_Tran
            try {
                DB::insert(
                    "INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, NOW(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data/Update
                );
            } catch (\Exception $logError) {
                Log::warning('Gagal log aktivitas update', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document updated successfully',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $docNo,
                    'items_count' => count($request->input('items'))
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update Material Issued document', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage(),
                'userId' => $user['UserId'] ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'DELETE')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            DB::beginTransaction();

            $document = DB::selectOne(
                "SELECT DocNo FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$document) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            DB::delete("DELETE FROM INV_MR_IssuedDetail WHERE TRX_UID = ?", [$trxUid]);

            DB::delete("DELETE FROM INV_MR_Issued WHERE TRX_UID = ?", [$trxUid]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting Material Issued document', [
                'error' => $e->getMessage(),
                'trxUid' => $trxUid
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error deleting document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function print($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'PRINT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to print documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            $document = DB::selectOne(
                "SELECT * FROM INV_MR_Issued WHERE DocNo = ?",
                [$docNo]
            );

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            if ((int)($document->LastDocStatus ?? 0) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document must be printed before department approval is allowed.',
                    'code' => 'APPROVAL_REQUIRES_PRINT'
                ], 422);
            }

            $items = DB::select(
                "SELECT * FROM INV_MR_IssuedDetail WHERE TRX_UID = ? ORDER BY LineNo",
                [$document->TRX_UID]
            );

            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal mencetak dokumen', [
                'error' => $e->getMessage(),
                'docNo' => $docNo
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error printing document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function printDocument($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $alreadyPrinted = ((int)($document->LastDocStatus ?? 0) >= 2);

            if (!$alreadyPrinted) {
                DB::update("
                    UPDATE INV_MR_Issued 
                    SET LastDocStatus = 2, 
                        Editable = 0
                    WHERE TRX_UID = ?
                ", [$trxUid]);

                // Log aktivitas print ke ZLOG_Tran
                try {
                    DB::insert(
                        "INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, NOW(), ?)",
                        [$trxUid, 2, $userId, null]  // IdAction 2 = Print
                    );
                } catch (\Exception $logError) {
                    Log::warning('Gagal log aktivitas print', [
                        'error' => $logError->getMessage(),
                        'trx_uid' => $trxUid
                    ]);
                }
            }

            // Auto-create Material Received from printed Material Issued
            $receivedTrxUid = null;
            $receivedDocNo = null;
            try {
                $issuedDoc = DB::selectOne("
                    SELECT * FROM INV_MR_Issued WHERE TRX_UID = ?
                ", [$trxUid]);

                if ($issuedDoc) {
                    $issueSeries = (int)($issuedDoc->SeriesNum ?? 0);
                    $receiveSeriesMap = [
                        235 => 229,
                        242 => 226,
                    ];
                    $receiveSeries = $receiveSeriesMap[$issueSeries] ?? null;
                    $shouldAutoCreate = $receiveSeries !== null;

                    if ($shouldAutoCreate) {
                        $existingReceive = DB::selectOne(
                            "SELECT TRX_UID, DocNo FROM INV_MR_Receive WHERE RefNumber = ? LIMIT 1",
                            [$issuedDoc->DocNo]
                        );

                        if ($existingReceive) {
                            $receivedTrxUid = $existingReceive->TRX_UID;
                            $receivedDocNo = $existingReceive->DocNo;
                        } else {
                        $receivedTrxUid = DB::selectOne("SELECT UUID() as uid")->uid;
                        
                        $seriesNum = $receiveSeries;

                    $docNoData = DocumentNumberHelper::generateDocumentNumber($seriesNum, $issuedDoc->TRX_Date);
                    if (!$docNoData) {
                        throw new \Exception('Failed to generate document number for Material Received');
                    }
                    $receivedDocNo = $docNoData['DocNo'];
                    $docNum = $docNoData['DocNum'] ?? 1;
                    
                    $pdo = DB::connection()->getPdo();
                    $stmt = $pdo->prepare("CALL SP_Save_INV_RMIN(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $receivedTrxUid,                    // @cTRX_UID
                        $issuedDoc->TRX_Date,               // @dTRX_Date
                        83,                                 // @nModuleId (Module 83 = Material Received)
                        $seriesNum,                         // @nSeriesNum (NEW for received)
                        $docNum,                            // @nDocNum (NEW for received)
                        $receivedDocNo,                     // @cDocNo (NEW DocNo for received)
                        $issuedDoc->DocNo,                  // @cRefNumber (reference to issued DocNo)
                        $issuedDoc->Location,               // @cLocation
                        $issuedDoc->DeptIdTo,               // @nDeptIdFrom (swap: issued TO becomes received FROM)
                        $issuedDoc->DeptIdFrom,             // @nDeptIdTo (swap: issued FROM becomes received TO)
                        '',                                 // @cRemarks
                        $userId,                            // @nCreatedBy
                        now(),                              // @dCreatedDate
                        0,                                  // @bEditable (0 = no, auto-generated)
                        2                                   // @nLastDocStatus (2 = Printed/Received)
                    ]);
                    $stmt->closeCursor();

                    $stmt = $pdo->prepare("CALL SP_ZDOC_SaveRegisterNumber(?, ?, ?, ?)");
                    $stmt->execute([
                        date('Y', strtotime($issuedDoc->TRX_Date)),
                        $seriesNum,
                        $docNum,
                        $userId
                    ]);
                    $stmt->closeCursor();

                    $issuedDetails = DB::select("
                        SELECT * FROM INV_MR_IssuedDetail WHERE TRX_UID = ?
                    ", [$trxUid]);

                    foreach ($issuedDetails as $detail) {
                        $lineUid = DB::selectOne("SELECT UUID() as uid")->uid;
                        $stmt = $pdo->prepare("CALL SP_Save_INV_RMIN_Detail(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute([
                            $receivedTrxUid,                // @TRX_UID
                            $lineUid,                       // @LineUID
                            $detail->LineUID ?? '',         // @LineUIDJO
                            $detail->ItemCode,              // @ItemCode
                            $detail->ItemName ?? '',        // @ItemName
                            $detail->QtyPack ?? 0,          // @QtyPack
                            $detail->UnitPack ?? '',        // @UnitPack
                            $detail->QtyPerPack ?? 1,       // @QtyPerPack
                            $detail->QtyOut ?? 0,           // @QtyIn (received qty = issued qty)
                            $detail->UomOut ?? 1,           // @UomIn
                            $detail->Cur ?? 1,              // @Cur
                            $detail->Price ?? 0,            // @Price
                            0,                              // @QtyReject
                            1,                              // @UomReject
                            $detail->LineRemark ?? '',      // @LineRemark
                            ''                              // @Batch
                        ]);
                        $stmt->closeCursor();
                    }

                    // Log aktivitas auto-create ke ZLOG_Tran
                    try {
                        DB::insert(
                            "INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, NOW(), ?)",
                            [$receivedTrxUid, 1, $userId, null]  // IdAction 1 = Open Data
                        );
                    } catch (\Exception $logError) {
                        Log::warning('Gagal log auto-create Material Received', [
                            'error' => $logError->getMessage(),
                            'trx_uid' => $receivedTrxUid
                        ]);
                    }
                    }
                    }
                }
            } catch (\Exception $autoCreateError) {
                Log::warning('Gagal auto-create Material Received', [
                    'error' => $autoCreateError->getMessage(),
                    'trx_uid' => $trxUid,
                    'trace' => $autoCreateError->getTraceAsString()
                ]);
            }

            try {
                DB::insert("
                    INSERT INTO INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, NOW(), ?, ?)
                ", [$trxUid, 'Print Document', $userId, self::MODULE_ID]);
            } catch (\Exception $logError) {
                Log::warning('Failed to log action', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => $receivedDocNo 
                    ? "Document printed successfully. Material Received ($receivedDocNo) is ready." 
                    : 'Document printed successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 2,
                    'editable' => 0,
                    'received_trx_uid' => $receivedTrxUid,
                    'received_doc_no' => $receivedDocNo
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error printing document', [
                'error' => $e->getMessage(),
                'trx_uid' => $trxUid,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error printing document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approveDept($trxUid)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            DB::update("
                UPDATE INV_MR_Issued 
                SET LastDocStatus = 3, 
                    Editable = 0
                WHERE TRX_UID = ?
            ", [$trxUid]);

            // Log aktivitas approval ke ZLOG_Tran
            try {
                DB::insert(
                    "INSERT INTO ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, NOW(), ?)",
                    [$trxUid, 3, $userId, null]  // IdAction 3 = Dept Verified
                );
            } catch (\Exception $logError) {
                Log::warning('Gagal log aktivitas approval', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            // Log the action (try-catch untuk handle jika tabel tidak ada)
            try {
                DB::insert("
                    INSERT INTO INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, NOW(), ?, ?)
                ", [$trxUid, 'Department Approval', $userId, self::MODULE_ID]);
            } catch (\Exception $logError) {
                Log::warning('Failed to log action', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document approved by department successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 3,
                    'editable' => 0
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving document', [
                'error' => $e->getMessage(),
                'trx_uid' => $trxUid,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error approving document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ambil log transaksi untuk dokumen Material Issued
     */
    public function getTransactionLog($trxUid)
    {
        try {
            $raw = DB::select('CALL SP_ZTRX_LogStatus(?, ?)', [$trxUid, 0]);

            // Normalize keys for frontend compatibility
            $logs = array_map(function ($row) {
                return [
                    'id' => $row->id ?? null,
                    'TRX_UID' => $row->TRX_UID ?? null,
                    'IdAction' => $row->IdAction ?? null,
                    'ActionWhat' => $row->ActionName ?? ($row->ActionWhat ?? null),
                    'ActionDate' => isset($row->DateTimeAction) ? (string)$row->DateTimeAction : ($row->ActionDate ?? null),
                    'ActionBy' => $row->UserName ?? ($row->ActionBy ?? null),
                    'UserId' => $row->UserId ?? null,
                ];
            }, $raw);

            return response()->json([
                'success' => true,
                'data' => $logs,
                'trxUid' => $trxUid
            ]);

        } catch (\Exception $e) {
            Log::error('Gagal mengambil log transaksi', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil log transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}