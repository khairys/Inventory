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

// Material Issued Management
class IssuedController extends Controller
{
    const MODULE_ID = 84;
    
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
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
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
            
            $series = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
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
            \Log::error('Error getting document series', [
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
        $iconMap = [
            'MEI-GDG' => '🏭',
            'MEI-ADJ' => '⚙️',
            'NON-PO' => '📤',
            'RETUR' => '↪️',
            'SKI-BON' => '📋',
            'SKI-GDG' => '🏬',
            'SKI-PLANT' => '🚚',
            'SKI-NON' => '📄',
            'SKI-ADJ' => '🔧',
            'MEI-BON' => '📦',
            'MEI-PLANT' => '🚛',
            'MEI-NON' => '📃'
        ];
        
        return $iconMap[$code] ?? '📄';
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
            Log::info('🔍 Material Issued - Loading document', [
                'docNo' => $docNo,
                'deptId' => $deptId
            ]);
            
            // ✅ FIX: Query all documents dengan range luas untuk mendapatkan dokumen SEMUA status
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            Log::info('📊 Total documents from SP:', ['count' => $documents->count()]);
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                // Try fallback: query directly from table
                Log::warning('⚠️ Document not found in SP result, trying direct query');
                $document = DB::selectOne(
                    "SELECT * FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if (!$document) {
                    Log::error('❌ Document not found in both SP and table', [
                        'docNo' => $docNo,
                        'availableDocNos' => $documents->pluck('DocNo')->take(10)->toArray()
                    ]);
                    
                    return response()->json([
                        'success' => false, 
                        'message' => 'Document not found. Please check the document number or contact administrator.',
                        'debug' => [
                            'searchedDocNo' => $docNo,
                            'totalDocuments' => $documents->count()
                        ]
                    ], 404);
                }
            }
            
            // Get detailed items data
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
            
            Log::info('✅ Material Issued - Document loaded successfully', [
                'docNo' => $docNo,
                'trxUid' => $document->TRX_UID,
                'status' => $document->DataStatus ?? $document->LastDocStatus ?? 'Unknown',
                'itemCount' => count($detailItems)
            ]);
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Error loading document', [
                'docNo' => $docNo,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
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
            $businessPartners = collect(DB::select("EXEC SP_Gridutama_BP ?", [1]))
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

    // Get available drivers
    public function getDrivers(Request $request)
    {
        // Check VIEW permission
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

    // Get stock RM data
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
            
            $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                '',
                $deptId,
                $location,
                $series
            ]);
            
            // Apply search filter if provided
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

    // Search stock items
    public function searchStock(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search stock items'
            ], 403);
        }
        
        try {
            $items = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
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

    // Generate document number
    public function generateDocNo(Request $request)
    {
        // Check ADD permission (for creating new document)
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents'
            ], 403);
        }
        
        try {
            // Map document type code to series number
            // Code ini dikirim dari JavaScript (documentTypes array)
            $docType = $request->input('type', 'MEI');
            $date = $request->input('date', date('Y-m-d'));
            
            // Correct mapping based on SP_ZDocNumbering configuration
            $seriesMap = [
                'MEI' => 235,           // Penyerahan Barang Ke Gudang Lain (MEI)
                'SKI-SKC' => 242,       // Pengiriman Antar Plant (SKI-SKC)
                'MEI-PROSES' => 243,    // Material Issue for Process (MEI)
                'MEI-ADJ' => 244,       // Adjustment RM Stock OUT (MEI)
                'NON-PO' => 247,        // Pengeluaran Barang Non Pembelian
                'WIP-FG' => 273,        // Penyerahan Hasil Produksi (WIP/FG)
                'RTR' => 275            // Pengeluaran Barang (Retur/Dll)
            ];
            
            $series = $seriesMap[$docType] ?? 235; // Default to MEI (235)
            $userId = session('user')['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User session not found. Please login again.'
                ], 401);
            }
            
            \Log::info('✅ Material Issued - Generating DocNo', [
                'docType' => $docType,
                'series' => $series,
                'date' => $date,
                'userId' => $userId
            ]);
            
            // Validate user access to document series
            if (!can_use_document_series(self::MODULE_ID, $series)) {
                
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$series} ({$docType}). Please contact administrator to grant access.",
                    'code' => 'DOC_SERIES_ACCESS_DENIED',
                    'series' => $series,
                    'docType' => $docType
                ], 403);
            }
            
            // 🔒 CRITICAL FIX: Wrap in transaction with row lock to prevent race condition
            DB::beginTransaction();
            
            try {
                // Step 1: Lock ZDOC_RegisterNumber untuk series ini
                $year = date('Y', strtotime($date));
                $lockResult = DB::select("
                    SELECT TOP 1 DocNum 
                    FROM ZDOC_RegisterNumber WITH (UPDLOCK, HOLDLOCK)
                    WHERE DocYear = ? AND DocSeries = ?
                    ORDER BY DocNum DESC
                ", [$year, $series]);
                
                // Step 2: Generate DocNo
                $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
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
                
                // Validate DocNo format
                if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs to be configured in database.\n\nPossible causes:\n• Series {$series} not configured in SP_ZDocNumbering\n• Database connection issue\n• Invalid stored procedure parameters\n\nDocument Type: {$docType}\nSeries: {$series}\nCode: {$docType}"
                    ], 500);
                }
                
                // Step 3: Reserve DocNum immediately
                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
                $stmt->execute([
                    $year,
                    $series,
                    $docNum,
                    $userId
                ]);
                $stmt->closeCursor();
                
                DB::commit();
                
                \Log::info('✅ DocNo generated and reserved successfully', [
                    'docNo' => $docNo,
                    'docNum' => $docNum,
                    'series' => $series,
                    'userId' => $userId
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
            // Return formatted document number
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

    // Get detailed items for document editing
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
            // Get detail items using stored procedure
            $items = DB::select('EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?', [
                0,
                0,
                $location,
                date('Y-01-01'),
                date('Y-12-31'),
                0,
                $deptId
            ]);
            
            // Filter items by TRX_UID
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

    // Export to Excel
    public function export(Request $request)
    {
        // Check permission PRINT (Print = Export in desktop app)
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
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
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

    /**
     * Export detail items dari dokumen tertentu ke Excel
     * Specifically for export from detail view page
     */
    /**
     * Export detail items dari dokumen tertentu ke Excel
     * 
     * @param string $docNo
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportDetail($docNo)
    {
        // Check PRINT permission (Print = Export in desktop app)
        if (!can_perform_action(self::MODULE_ID, 'Print')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export document details'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            // Get document header
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }
            
            // Get detail items
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();

            // Create spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMAP Inventory")
                ->setTitle("Material Issued Detail - " . $docNo);

            // Header dokumen
            $sheet->mergeCells('A1:J1');
            $sheet->setCellValue('A1', 'MATERIAL ISSUED DETAIL');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);

            // Info dokumen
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

            // Header tabel detail items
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

            // Data items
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

            // Auto-size columns
            foreach (range('A', 'G') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Output file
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

    // Store new Material Issued document
    public function store(Request $request)
    {
        // Check ADD permission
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

            // Validate required fields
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

            // Generate TRX_UID (akan digunakan oleh SP sebagai identifier)
            $trxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
            
            // Get next DocNum
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                $request->input('trx_date'),
                $seriesNum
            ]);
            
            $docNum = $docInfo->DocNum ?? 1;

            // Save document header using stored procedure
            $pdo = DB::connection()->getPdo();
            
            try {
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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

            // Save document items
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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

            // ✅ DocNum SUDAH di-reserve saat generateDocNo()
            // TIDAK perlu call SP_ZDOC_SaveRegisterNumber lagi
            \Log::info('✅ DocNum already reserved during generateDocNo()', [
                'docNo' => $docNo,
                'docNum' => $docNum,
                'series' => $seriesNum
            ]);

            DB::commit();

            // ✅ LOG: Write log to ZLOG_Tran for Create action
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data/Create
                );
                \Log::info('✅ Create action logged to ZLOG_Tran (Material Issued)', [
                    'trxUid' => $trxUid,
                    'userId' => $userId,
                    'docNo' => $docNo
                ]);
            } catch (\Exception $logError) {
                \Log::warning('Failed to log create action (Material Issued)', [
                    'error' => $logError->getMessage(),
                    'trxUid' => $trxUid
                ]);
            }

            Log::info('Material Issued document created via SP', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);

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

    /**
     * Update existing Material Issued document
     * 
     * @param Request $request
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Update dokumen Material Issued yang sudah ada
     * 
     * @param Request $request
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $trxUid)
    {
        // Check EDIT permission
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

            // Validate required fields
            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1'
            ]);

            // Get existing document info
            $existing = DB::selectOne(
                "SELECT DocNo, SeriesNum, DocNum FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$existing) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');
            $docNum = $existing->DocNum;  // Keep original DocNum

            // Validate doc series access
            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            // Delete existing detail items first
            DB::delete("DELETE FROM INV_MR_IssuedDetail WHERE TRX_UID = ?", [$trxUid]);

            // Call SP_Save_INV_RMOUT to update header
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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

            // Call SP_Save_INV_RMOUT_Detail for each item (insert fresh)
            foreach ($request->input('items') as $item) {
                $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMOUT_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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

            // ✅ LOG: Write log to ZLOG_Tran for Update action  
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data/Update (same as create, represents document edit)
                );
                \Log::info('✅ Update action logged to ZLOG_Tran (Material Issued)', [
                    'trxUid' => $trxUid,
                    'userId' => $userId,
                    'docNo' => $docNo
                ]);
            } catch (\Exception $logError) {
                \Log::warning('Failed to log update action (Material Issued)', [
                    'error' => $logError->getMessage(),
                    'trxUid' => $trxUid
                ]);
            }

            Log::info('Material Issued document updated via SP', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);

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

    /**
     * Delete Material Issued document
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Hapus dokumen Material Issued
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($trxUid)
    {
        // Check DELETE permission
        if (!can_perform_action(self::MODULE_ID, 'DELETE')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            DB::beginTransaction();

            // Check if document exists
            $document = DB::selectOne(
                "SELECT DocNo FROM IM_RMOUT_Header WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$document) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Delete detail items first (foreign key constraint)
            DB::delete("DELETE FROM IM_RMOUT_Detail WHERE TRX_UID = ?", [$trxUid]);

            // Delete header
            DB::delete("DELETE FROM IM_RMOUT_Header WHERE TRX_UID = ?", [$trxUid]);

            DB::commit();

            Log::info('Material Issued document deleted', [
                'trxUid' => $trxUid,
                'docNo' => $document->DocNo,
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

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

    /**
     * Print Material Issued document
     * 
     * @param string $docNo
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Print dokumen Material Issued
     * 
     * @param string $docNo
     * @return \Illuminate\View\View
     */
    public function print($docNo)
    {
        // Check PRINT permission
        if (!can_perform_action(self::MODULE_ID, 'PRINT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to print documents',
                'code' => 'PERMISSION_DENIED'
            ], 403);
        }

        try {
            // Get document data
            $document = DB::selectOne(
                "SELECT * FROM IM_RMOUT_Header WHERE DocNo = ?",
                [$docNo]
            );

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Get detail items
            $items = DB::select(
                "SELECT * FROM IM_RMOUT_Detail WHERE TRX_UID = ? ORDER BY LineNo",
                [$document->TRX_UID]
            );

            Log::info('Material Issued document printed', [
                'docNo' => $docNo,
                'userId' => Session::get('user')['UserId'] ?? null
            ]);

            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items
            ]);

        } catch (\Exception $e) {
            Log::error('Error printing Material Issued document', [
                'error' => $e->getMessage(),
                'docNo' => $docNo
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error printing document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print Document - Update LastDocStatus to 2 and Editable to 0
     */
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

            // Get document details first
            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM dbo.INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Update LastDocStatus to 2 (Printed) and Editable to 0
            DB::update("
                UPDATE dbo.INV_MR_Issued 
                SET LastDocStatus = 2, 
                    Editable = 0
                WHERE TRX_UID = ?
            ", [$trxUid]);

            // ✅ LOG: Write log to ZLOG_Tran for Print action
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 2, $userId, null]  // IdAction 2 = Print
                );
                \Log::info('✅ Print action logged to ZLOG_Tran (Material Issued)', [
                    'trxUid' => $trxUid,
                    'userId' => $userId,
                    'docNo' => $document->DocNo
                ]);
            } catch (\Exception $logError) {
                \Log::warning('Failed to log print action (Material Issued)', [
                    'error' => $logError->getMessage(),
                    'trxUid' => $trxUid
                ]);
            }

            // Auto-create Material Received from printed Material Issued
            $receivedTrxUid = null;
            $receivedDocNo = null;
            try {
                // Get full document details for Material Received
                $issuedDoc = DB::selectOne("
                    SELECT * FROM dbo.INV_MR_Issued WHERE TRX_UID = ?
                ", [$trxUid]);

                if ($issuedDoc) {
                    // Generate new TRX_UID for Material Received
                    $receivedTrxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
                    
                    // Generate new DocNo for Material Received (Module 83)
                    $location = $issuedDoc->Location ?? 'SKI';
                    $docNoData = DocumentNumberHelper::generateDocumentNumber(83, $location);
                    $receivedDocNo = $docNoData['docNo'];
                    $seriesNum = $docNoData['seriesNum'];
                    $docNum = $docNoData['docNum'];
                    
                    // Use stored procedure to create Material Received
                    $pdo = DB::connection()->getPdo();
                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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
                        'Auto-generated from Material Issued: ' . $issuedDoc->DocNo, // @cRemarks
                        $userId,                            // @nCreatedBy
                        now(),                              // @dCreatedDate
                        0,                                  // @bEditable (0 = no, auto-generated)
                        2                                   // @nLastDocStatus (2 = Printed/Received)
                    ]);
                    $stmt->closeCursor();

                    // Register the new document number
                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
                    $stmt->execute([
                        date('Y', strtotime($issuedDoc->TRX_Date)),
                        $seriesNum,
                        $docNum,
                        $receivedDocNo
                    ]);
                    $stmt->closeCursor();

                    // Copy detail items
                    $issuedDetails = DB::select("
                        SELECT * FROM INV_MR_IssuedDetail WHERE TRX_UID = ?
                    ", [$trxUid]);

                    foreach ($issuedDetails as $detail) {
                        $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;
                        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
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

                    Log::info('Auto-created Material Received from Material Issued', [
                        'issued_trx_uid' => $trxUid,
                        'issued_doc_no' => $document->DocNo,
                        'received_trx_uid' => $receivedTrxUid,
                        'received_doc_no' => $receivedDocNo
                    ]);
                    
                    // ✅ AUTO LOG: Write log to ZLOG_Tran for auto-generated Material Received
                    // Correct columns: TRX_UID, IdAction, UserId, DateTimeAction, MAC
                    try {
                        DB::insert(
                            "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                            [$receivedTrxUid, 1, $userId, null]  // IdAction 1 = Open Data
                        );
                        Log::info('✅ Auto log written to ZLOG_Tran for Material Received', [
                            'received_trx_uid' => $receivedTrxUid,
                            'received_doc_no' => $receivedDocNo,
                            'id_action' => 1
                        ]);
                    } catch (\Exception $logError) {
                        Log::warning('Failed to write auto log for Material Received', [
                            'error' => $logError->getMessage(),
                            'received_trx_uid' => $receivedTrxUid
                        ]);
                    }
                }
            } catch (\Exception $autoCreateError) {
                Log::warning('Failed to auto-create Material Received', [
                    'error' => $autoCreateError->getMessage(),
                    'trx_uid' => $trxUid,
                    'trace' => $autoCreateError->getTraceAsString()
                ]);
            }

            // Log the action
            try {
                DB::insert("
                    INSERT INTO dbo.INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, GETDATE(), ?, ?)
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
                    ? "Document printed successfully. Material Received ($receivedDocNo) auto-created." 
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

    /**
     * Approve Department - Update LastDocStatus to 3 and Editable to 0
     */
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

            // Get document details first
            $document = DB::selectOne("
                SELECT TRX_UID, DocNo, LastDocStatus, Editable 
                FROM dbo.INV_MR_Issued 
                WHERE TRX_UID = ?
            ", [$trxUid]);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Update LastDocStatus to 3 (Dept Verified) and Editable to 0
            DB::update("
                UPDATE dbo.INV_MR_Issued 
                SET LastDocStatus = 3, 
                    Editable = 0
                WHERE TRX_UID = ?
            ", [$trxUid]);

            // ✅ LOG: Write log to ZLOG_Tran for Dept Approval action
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 3, $userId, null]  // IdAction 3 = Dept Verified
                );
                \Log::info('✅ Dept Approval logged to ZLOG_Tran (Material Issued)', [
                    'trxUid' => $trxUid,
                    'userId' => $userId,
                    'docNo' => $document->DocNo
                ]);
            } catch (\Exception $logError) {
                \Log::warning('Failed to log dept approval (Material Issued)', [
                    'error' => $logError->getMessage(),
                    'trxUid' => $trxUid
                ]);
            }

            // Log the action (try-catch untuk handle jika tabel tidak ada)
            try {
                DB::insert("
                    INSERT INTO dbo.INV_TRX_LOG (TRX_UID, ActionWhat, ActionDate, ActionBy, ModuleId)
                    VALUES (?, ?, GETDATE(), ?, ?)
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
     * Get transaction log/history status for Material Issued document
     * Menampilkan log perubahan status dokumen (Open Data, Dept Verified, Printed, dll)
     */
    public function getTransactionLog($trxUid)
    {
        try {
            \Log::info('📊 Fetching transaction log (Material Issued)', ['trxUid' => $trxUid]);

            // Call stored procedure SP_ZTRX_LogStatus
            // Parameters: @cTRX_UID, @nAction (0 = semua action)
            $logs = DB::select('EXEC SP_ZTRX_LogStatus ?, ?', [$trxUid, 0]);

            \Log::info('✅ Transaction log retrieved (Material Issued)', [
                'trxUid' => $trxUid,
                'count' => count($logs)
            ]);

            return response()->json([
                'success' => true,
                'data' => $logs,
                'trxUid' => $trxUid
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to fetch transaction log (Material Issued)', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch transaction log: ' . $e->getMessage()
            ], 500);
        }
    }
}

