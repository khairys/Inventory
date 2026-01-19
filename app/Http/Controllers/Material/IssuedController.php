<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

// Material Issued Controller
class IssuedController extends Controller
{
    // Module ID untuk Material Issued (sesuaikan dengan database Anda)
    const MODULE_ID = 8;
    const MODULE_ID_FOR_SERIES = 84; // Module ID untuk Material Issued di SP_ZOpenDocSeries
    
    // Index page
    public function index(Request $request)
    {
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

    // Get document series untuk dropdown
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
            
            // Call SP_ZOpenDocSeries dengan parameter UserId dan ModulId
            $series = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
                $userId,
                self::MODULE_ID_FOR_SERIES
            ]);
            
            // Format response untuk frontend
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
    
    // Generate code dari description untuk Issued
    private function generateCodeFromDesc($desc)
    {
        $descToCode = [
            'Penyerahan Barang Ke Gudang Lain (MEI)' => 'MEI-GDG',
            'Adjustment RM Stock OUT (MEI)' => 'MEI-ADJ',
            'Pengeluaran Barang Non Pembelian' => 'NON-PO',
            'Pengeluaran Barang (Retur/Dll)' => 'RETUR',
            // Fallback untuk series lain yang mungkin ada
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
    
    // Helper function untuk assign icon berdasarkan series code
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

    // Show single document
    public function show($docNo)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }
            
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Get departments list
    public function getDepartments()
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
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

    // Get ship to / business partner list
    public function getShipTo(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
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

    // Get vehicles list
    public function getVehicles(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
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

    // Get drivers list
    public function getDrivers(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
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

    // Get Stock RM list using SP_Cari_StockRM
    public function getStockRM(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $user = Session::get('user');
            $search = $request->input('search', '');
            $deptId = $request->input('dept_id', $user['DeptId'] ?? 0);
            $location = $request->input('location', 'SKI');
            $series = $request->input('series', 235); // Default MEI series
            
            // Call SP_Cari_StockRM with parameters
            // Parameters: @Cari (search term), @Dept (dept ID), @Lokasi (location), @DocSeries (series number)
            $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                $search,
                $deptId,
                $location,
                $series
            ]);
            
            return response()->json([
                'success' => true, 
                'data' => $stockItems,
                'count' => count($stockItems)
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting Stock RM', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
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
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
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
        // Check ADD permission (untuk create new document)
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents'
            ], 403);
        }
        
        try {
            // Map document type to series number (correct series configuration)
            // Series sudah dikonfigurasi di database dengan DocGroup dan Reg1-4
            $docType = $request->input('type', 'MEI');
            $seriesMap = [
                'MEI' => 235,           // Penyerahan Barang Ke Gudang Lain → MI.I.26-0001
                'SKI-SKC' => 242,       // Pengiriman Antar Plant → IAGK.I.26-0001
                'MEI-PROSES' => 243,    // Pengeluaran Barang Untuk Proses → IAPK.I.26-0001
                'MEI-ADJ' => 244,       // Adjustment RM Stock OUT → IADJ.I.26-0001
                'NON-PO' => 247,        // Pengeluaran Barang Non Pembelian → ONP.I.26-0001
                'WIP-FG' => 273,        // Penyerahan Hasil Produksi → HPROD.I.26-0001
                'RTR' => 275            // Pengeluaran Barang (Retur) → SJ.I.26-0002
            ];
            
            $series = $seriesMap[$docType] ?? 235; // Default to MEI series
            $date = $request->input('date', date('Y-m-d'));
            
            \Log::info('Generating DocNo', [
                'type' => $docType,
                'series' => $series,
                'date' => $date
            ]);
            
            // Call stored procedure SP_ZDocNumbering
            // Format: EXEC "dbo"."SP_ZDocNumbering" 'YYYY-MM-DD','SeriesNum'
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                $date,
                $series
            ]);
            
            \Log::info('SP_ZDocNumbering result', ['docInfo' => $docInfo]);
            
            if (!$docInfo || !isset($docInfo->DocNo)) {
                \Log::error('SP_ZDocNumbering failed', ['series' => $series]);
                return response()->json([
                    'success' => false, 
                    'message' => 'Failed to generate document number from database'
                ], 500);
            }
            
            $docNo = trim($docInfo->DocNo);
            
            // Validate DocNo format
            if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                \Log::error('Invalid DocNo format', [
                    'docNo' => $docNo,
                    'series' => $series,
                    'type' => $docType
                ]);
                return response()->json([
                    'success' => false,
                    'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs to be configured in database.\n\nPossible causes:\n• Series {$series} not configured in SP_ZDocNumbering\n• Database connection issue\n• Invalid stored procedure parameters\n\nDocument Type: {$docType}\nSeries: {$series}\nCode: {$docType}"
                ], 500);
            }
            
            \Log::info('DocNo generated successfully', [
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'series' => $series,
                'type' => $docType
            ]);
            
            // Return DocNo dari SP_ZDocNumbering (sudah diformat oleh FDocString di database)
            return response()->json([
                'success' => true,
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'uniqueId' => $docInfo->NoUnik ?? null,
                'type' => $docType,
                'series' => $series,
                'date' => $date
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in generateDocNo', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Error generating document number: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get detail items
    public function getDetailItems($trxUid)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view detail items'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, 0, 'SKI', date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]));
            
            $detailItems = $items->where('TRX_UID', $trxUid)->values();
            
            return response()->json(['success' => true, 'items' => $detailItems]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
        // Check permission EXPORT
        if (!can_perform_action(self::MODULE_ID, 'EXPORT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export data',
                'action' => 'EXPORT'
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
     * Khusus untuk export dari halaman detail view
     */
    public function exportDetail($docNo)
    {
        // Check EXPORT permission
        if (!can_perform_action(self::MODULE_ID, 'EXPORT')) {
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
}
