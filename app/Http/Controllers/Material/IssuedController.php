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

/**
 * Material Issued Controller
 * Mengelola operasi CRUD untuk modul Material Issued (Pengeluaran Material)
 * 
 * @package App\Http\Controllers\Material
 * @author  Inventory Management System
 */
class IssuedController extends Controller
{
    // ID Modul untuk Material Issued
    const MODULE_ID = 84;
    
    /**
     * Menampilkan halaman utama Material Issued
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Cek permission OPEN untuk modul Material Issued
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access Material Issued module');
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

    /**
     * Mengambil daftar document series untuk dropdown
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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
            
            // Panggil SP_ZOpenDocSeries dengan parameter UserId dan ModulId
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
    
    /**
     * Generate kode dari description untuk Issued
     */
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
    
    /**
     * Fungsi helper untuk assign icon berdasarkan series code
     */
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

    /**
     * Tampilkan detail dokumen tunggal
     * 
     * @param string $docNo
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($docNo)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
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

    /**
     * Mengambil daftar departemen
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDepartments()
    {
        // Check VIEW permission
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

    /**
     * Mengambil daftar ship to / business partner
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getShipTo(Request $request)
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

    /**
     * Mengambil daftar kendaraan
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getVehicles(Request $request)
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

    /**
     * Mengambil daftar driver
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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

    /**
     * Mengambil daftar Stock RM menggunakan SP_Cari_StockRM
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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
            $location = $request->input('location', 'SKI');
            
            // Menggunakan SP_Cari_StockRM dengan Series 275 untuk mendapatkan stock RM
            // DeptId 14 (fixed) untuk menampilkan semua stock yang tersedia
            $deptId = 14;
            $series = 275;
            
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

    /**
     * Pencarian item stock
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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

    /**
     * Generate nomor dokumen baru
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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
            
            // ⚠️ CRITICAL: Validate user punya akses ke document series ini
            // Triple validation: Recorded=1, Active=1, ValidUntil >= TODAY
            if (!can_use_document_series(self::MODULE_ID, $series)) {
                \Log::warning('User tidak punya akses ke doc series', [
                    'userId' => session('user')['UserId'] ?? null,
                    'moduleId' => self::MODULE_ID,
                    'series' => $series,
                    'docType' => $docType
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$series} ({$docType}). Please contact administrator to grant access.",
                    'code' => 'DOC_SERIES_ACCESS_DENIED',
                    'series' => $series,
                    'docType' => $docType
                ], 403);
            }
            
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

    /**
     * Mengambil detail items dari dokumen
     * 
     * @param string $trxUid
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDetailItems($trxUid)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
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

    /**
     * Export data Material Issued ke Excel
     * 
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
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
     * Khusus untuk export dari halaman detail view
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

    /**
     * Store new Material Issued document
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Simpan dokumen Material Issued baru
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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

            // Validate required fields
            $request->validate([
                'doc_series' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_from' => 'required|integer',
                'dept_to' => 'required|integer',
                'items' => 'required|array|min:1',
                'items.*.item_code' => 'required|string',
                'items.*.qty_out' => 'required|numeric|min:0'
            ]);

            $docSeries = $request->input('doc_series');
            $docNo = $request->input('doc_no');
            $trxDate = $request->input('trx_date');

            // ⚠️ CRITICAL: Validate user punya akses ke document series
            if (!can_use_document_series(self::MODULE_ID, $docSeries)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$docSeries}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            // Check if DocNo already exists
            $exists = DB::selectOne(
                "SELECT COUNT(*) as count FROM IM_RMOUT_Header WHERE DocNo = ?",
                [$docNo]
            );

            if ($exists && $exists->count > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => "Document number {$docNo} already exists",
                    'code' => 'DUPLICATE_DOCNO'
                ], 422);
            }

            // Generate TRX_UID
            $trxUid = DB::selectOne("SELECT NEWID() as uid")->uid;

            // Insert header
            $headerData = [
                'TRX_UID' => $trxUid,
                'DocSeries' => $docSeries,
                'DocNo' => $docNo,
                'TRX_Date' => $trxDate,
                'DeptIdFrom' => $request->input('dept_from'),
                'DeptIdTo' => $request->input('dept_to'),
                'VehicleNo' => $request->input('vehicle_no'),
                'DriverName' => $request->input('driver_name'),
                'ShipTo' => $request->input('ship_to'),
                'Location' => $user['Location'] ?? 'SKI',
                'Remarks' => $request->input('remarks'),
                'LastDocStatus' => 1, // Draft
                'CreatedBy' => $userId,
                'CreatedDate' => now(),
                'ModifiedBy' => $userId,
                'ModifiedDate' => now()
            ];

            // Build INSERT query
            $fields = array_keys($headerData);
            $placeholders = array_fill(0, count($fields), '?');

            DB::insert(
                "INSERT INTO IM_RMOUT_Header (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")",
                array_values($headerData)
            );

            // Insert detail items
            $lineNo = 1;
            foreach ($request->input('items') as $item) {
                $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                $detailData = [
                    'LINE_UID' => $lineUid,
                    'TRX_UID' => $trxUid,
                    'LineNo' => $lineNo++,
                    'ItemCode' => $item['item_code'],
                    'ItemName' => $item['item_name'] ?? null,
                    'Brand' => $item['brand'] ?? null,
                    'QtyOut' => $item['qty_out'],
                    'UnitContent' => $item['unit'] ?? 'PCS',
                    'LineRemark' => $item['line_remark'] ?? null,
                    'JobOrder' => $item['job_order'] ?? null
                ];

                $detailFields = array_keys($detailData);
                $detailPlaceholders = array_fill(0, count($detailFields), '?');

                DB::insert(
                    "INSERT INTO IM_RMOUT_Detail (" . implode(', ', $detailFields) . ") VALUES (" . implode(', ', $detailPlaceholders) . ")",
                    array_values($detailData)
                );
            }

            // ✅ CRITICAL: Register document number
            $registered = DocumentNumberHelper::registerDocumentNumber(
                self::MODULE_ID,
                $docSeries,
                $docNo,
                $userId,
                $trxDate,
                $user['Location'] ?? 'SKI'
            );

            if (!$registered) {
                Log::warning('Document saved but number registration failed', [
                    'docNo' => $docNo,
                    'series' => $docSeries
                ]);
            }

            DB::commit();

            Log::info('Material Issued document created', [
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

            // Get existing document
            $existing = DB::selectOne(
                "SELECT DocNo, DocSeries FROM IM_RMOUT_Header WHERE TRX_UID = ?",
                [$trxUid]
            );

            if (!$existing) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            $oldDocNo = $existing->DocNo;
            $newDocNo = $request->input('doc_no', $oldDocNo);
            $docSeries = $request->input('doc_series', $existing->DocSeries);

            // If DocNo changed, validate new number
            if ($newDocNo !== $oldDocNo) {
                // Validate doc series access
                if (!can_use_document_series(self::MODULE_ID, $docSeries)) {
                    return response()->json([
                        'success' => false,
                        'message' => "You do not have permission to use document series {$docSeries}",
                        'code' => 'DOC_SERIES_ACCESS_DENIED'
                    ], 403);
                }

                // Check if new DocNo already exists
                $exists = DB::selectOne(
                    "SELECT COUNT(*) as count FROM IM_RMOUT_Header WHERE DocNo = ? AND TRX_UID != ?",
                    [$newDocNo, $trxUid]
                );

                if ($exists && $exists->count > 0) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Document number {$newDocNo} already exists",
                        'code' => 'DUPLICATE_DOCNO'
                    ], 422);
                }
            }

            // Update header
            $updateFields = [];
            $updateValues = [];

            if ($request->has('trx_date')) {
                $updateFields[] = 'TRX_Date = ?';
                $updateValues[] = $request->input('trx_date');
            }
            if ($request->has('dept_from')) {
                $updateFields[] = 'DeptIdFrom = ?';
                $updateValues[] = $request->input('dept_from');
            }
            if ($request->has('dept_to')) {
                $updateFields[] = 'DeptIdTo = ?';
                $updateValues[] = $request->input('dept_to');
            }
            if ($request->has('vehicle_no')) {
                $updateFields[] = 'VehicleNo = ?';
                $updateValues[] = $request->input('vehicle_no');
            }
            if ($request->has('driver_name')) {
                $updateFields[] = 'DriverName = ?';
                $updateValues[] = $request->input('driver_name');
            }
            if ($request->has('ship_to')) {
                $updateFields[] = 'ShipTo = ?';
                $updateValues[] = $request->input('ship_to');
            }
            if ($request->has('remarks')) {
                $updateFields[] = 'Remarks = ?';
                $updateValues[] = $request->input('remarks');
            }
            if ($newDocNo !== $oldDocNo) {
                $updateFields[] = 'DocNo = ?';
                $updateValues[] = $newDocNo;
                $updateFields[] = 'DocSeries = ?';
                $updateValues[] = $docSeries;
            }

            $updateFields[] = 'ModifiedBy = ?';
            $updateValues[] = $userId;
            $updateFields[] = 'ModifiedDate = ?';
            $updateValues[] = now();

            $updateValues[] = $trxUid;

            if (!empty($updateFields)) {
                DB::update(
                    "UPDATE IM_RMOUT_Header SET " . implode(', ', $updateFields) . " WHERE TRX_UID = ?",
                    $updateValues
                );
            }

            // If DocNo changed, register new number
            if ($newDocNo !== $oldDocNo) {
                $registered = DocumentNumberHelper::registerDocumentNumber(
                    self::MODULE_ID,
                    $docSeries,
                    $newDocNo,
                    $userId,
                    $request->input('trx_date', date('Y-m-d')),
                    $user['Location'] ?? 'SKI'
                );

                if (!$registered) {
                    Log::warning('Document updated but new number registration failed', [
                        'oldDocNo' => $oldDocNo,
                        'newDocNo' => $newDocNo
                    ]);
                }
            }

            DB::commit();

            Log::info('Material Issued document updated', [
                'trxUid' => $trxUid,
                'docNo' => $newDocNo,
                'userId' => $userId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document updated successfully',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $newDocNo
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating Material Issued document', [
                'error' => $e->getMessage(),
                'trxUid' => $trxUid
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating document: ' . $e->getMessage()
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
}
