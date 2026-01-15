<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

// Material Received Controller
class ReceivedController extends Controller
{
    // Module ID untuk Material Received (sesuaikan dengan database Anda)
    const MODULE_ID = 7;
    const MODULE_ID_FOR_SERIES = 83; // Module ID untuk Material Received di SP_ZOpenDocSeries
    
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
            // Berdasarkan hasil test: columns = Active, ModuleId, ProcessModule, DocSeries, DocDesc, dll
            $formattedSeries = array_map(function($item) {
                // Generate code dari DocDesc (ambil kata pertama atau abbreviation)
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
    
    // Generate code dari description
    private function generateCodeFromDesc($desc)
    {
        // Map descriptions to codes
        $descToCode = [
            'Bukti Penerimaan Barang Pembelian (MEI)' => 'MEI-PO',
            'Penerimaan Antar Gudang (MEI)' => 'MEI-GDG',
            'Penerimaan Antar Plant (Dari SKC)' => 'SKC-PLANT',
            'Konfirmasi Penerimaan Non Barang / Jasa (MEI)' => 'MEI-NON',
            'Adjustment RM Stock IN (MEI)' => 'MEI-ADJ',
            'Bukti Penerimaan Barang Retur' => 'RETUR',
            'Penerimaan Antar Gudang (SKC)' => 'SKC-GDG',
            'Penerimaan Antar Plant (Dari SKI)' => 'SKI-PLANT',
            'Konfirmasi Penerimaan Non Barang / Jasa (SKC)' => 'SKC-NON',
            'Penerimaan Barang Non Pembelian' => 'NON-PO'
        ];
        
        return $descToCode[$desc] ?? strtoupper(str_replace(' ', '-', substr($desc, 0, 10)));
    }
    
    // Helper function untuk assign icon berdasarkan series code
    private function getIconForSeries($code)
    {
        $iconMap = [
            'MEI-PO' => '📦',
            'MEI-GDG' => '🏭',
            'SKC-PLANT' => '🚚',
            'MEI-NON' => '📋',
            'MEI-ADJ' => '⚙️',
            'RETUR' => '↩️',
            'SKC-GDG' => '🏬',
            'SKI-PLANT' => '🚛',
            'SKC-NON' => '📄',
            'NON-PO' => '📥'
        ];
        
        return $iconMap[$code] ?? '📄';
    }
    
    // Index page
    public function index(Request $request)
    {
        $user = Session::get('user');
        
        $periode = Session::get('selected_period');
        if (!$periode) {
            $periode = (int) date('Ym');
            Session::put('selected_period', $periode);
        }
        $periode = (int) $periode;
        $periodeName = Session::get('selected_period_name', date('M Y'));
        
        // Cek apakah user menggunakan filter date (harus ada nilai, bukan string kosong)
        $dateFromInput = $request->input('date_from');
        $dateToInput = $request->input('date_to');
        $usingDateFilter = (!empty($dateFromInput) || !empty($dateToInput));
        
        if ($usingDateFilter) {
            // Gunakan nilai dari request untuk filter
            $dateFrom = $dateFromInput ?: date('Y-m-01');
            $dateTo = $dateToInput ?: date('Y-m-d');
            $periodeParam = 0; // Nonaktifkan periode, gunakan date range
        } else {
            // Hitung date_from dan date_to berdasarkan periode
            // Format periode: YYYYMM (contoh: 202511 = November 2025)
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            
            // Date From = awal bulan
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            
            // Date To = akhir bulan
            $dateTo = date('Y-m-t', strtotime($dateFrom)); // 't' = jumlah hari dalam bulan
            
            $periodeParam = $periode; // Gunakan periode
        }
        
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
        ));

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        return view('material.received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search', 'periode', 'periodeName'));
    }

    // Get detail items
    public function getDetails($trxUid)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view details'
            ], 403);
        }
        
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;
        
        $allDetails = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
        ));

        $details = $allDetails->filter(fn($item) => $item->TRX_UID === $trxUid)->values();

        return response()->json(['success' => true, 'details' => $details]);
    }

    // Export to Excel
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
        
        $periode = Session::get('selected_period');
        if (!$periode) {
            $periode = (int) date('Ym');
        }
        $periode = (int) $periode;
        
        // Cek apakah user menggunakan filter date (harus ada nilai, bukan string kosong)
        $dateFromInput = $request->input('date_from');
        $dateToInput = $request->input('date_to');
        $usingDateFilter = (!empty($dateFromInput) || !empty($dateToInput));
        
        if ($usingDateFilter) {
            // Gunakan nilai dari request untuk filter
            $dateFrom = $dateFromInput ?: date('Y-m-01');
            $dateTo = $dateToInput ?: date('Y-m-d');
            $periodeParam = 0; // Nonaktifkan periode, gunakan date range
        } else {
            // Hitung date_from dan date_to berdasarkan periode
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            
            // Date From = awal bulan
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            
            // Date To = akhir bulan
            $dateTo = date('Y-m-t', strtotime($dateFrom));
            
            $periodeParam = $periode; // Gunakan periode
        }
        
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
        ));

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $spreadsheet->getProperties()
            ->setCreator("IMAP Inventory")
            ->setTitle("Material Received Report");

        $headers = ['Date', 'Doc Series', 'Doc No', 'Ref Number', 'Dept From', 'Dept To', 'Operator', 'Status', 'Remarks'];
        foreach ($headers as $col => $header) {
            $sheet->setCellValue(chr(65 + $col) . '1', $header);
        }

        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);

        $row = 2;
        foreach ($receivedItems as $item) {
            $deptFrom = 'N/A';
            $deptTo = 'OFFICE';
            
            if ($item->DeptIdFrom) {
                $dept = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$item->DeptIdFrom]);
                $deptFrom = $dept->Department ?? 'N/A';
            }
            
            if ($item->DeptIdTo) {
                $dept = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$item->DeptIdTo]);
                $deptTo = $dept->Department ?? 'OFFICE';
            }
            
            $status = match($item->LastDocStatus) {
                1 => 'Draft',
                2 => $item->DataStatus ?? 'Dept Verified',
                3 => $item->DataStatus ?? 'Verified',
                default => 'Unknown'
            };
            
            $sheet->setCellValue('A' . $row, date('d/m/Y', strtotime($item->TRX_Date)));
            $sheet->setCellValue('B' . $row, $item->DocSeriesName ?? 'N/A');
            $sheet->setCellValue('C' . $row, $item->DocNo);
            $sheet->setCellValue('D' . $row, $item->RefNumber);
            $sheet->setCellValue('E' . $row, $deptFrom);
            $sheet->setCellValue('F' . $row, $deptTo);
            $sheet->setCellValue('G' . $row, $item->Operator ?? 'N/A');
            $sheet->setCellValue('H' . $row, $status);
            $sheet->setCellValue('I' . $row, $item->Remarks ?? '');
            $row++;
        }

        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Material_Received_' . date('Ymd_His') . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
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
        
        try {
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            
            $document = DB::selectOne(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [1, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
            );
            
            return response()->json([
                'success' => true,
                'document' => $document
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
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
            $departments = DB::select("SELECT Id, Department FROM V_HR_mOrganization ORDER BY Department");
            
            return response()->json([
                'success' => true,
                'departments' => $departments
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Search items
    public function searchItems(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search items'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            
            $items = DB::select(
                'EXEC SP_Cari_ItemPOPR @cKeyword=?, @nTypeOrder=?',
                [$search, 1]
            );
            
            return response()->json([
                'success' => true,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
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
            // Map document type to series number
            $docType = $request->input('type', 'MEI-PO');
            $date = $request->input('date', date('Y-m-d'));
            
            $seriesMap = [
                'MEI-PO' => 234,      // Bukti Penerimaan Barang Pembelian (MEI)
                'MEI-GDG' => 229,     // Penerimaan Antar Gudang (MEI)
                'SKC-PLANT' => 230,   // Penerimaan Antar Plant (Dari SKC)
                'MEI-NON' => 240,     // Konfirmasi Penerimaan Non Barang / Jasa (MEI)
                'MEI-ADJ' => 232,     // Adjustment RM Stock IN (MEI)
                'RETUR' => 233,       // Bukti Penerimaan Barang Retur
                'SKC-GDG' => 245,     // Penerimaan Antar Gudang (SKC)
                'SKI-PLANT' => 246,   // Penerimaan Antar Plant (Dari SKI)
                'SKC-NON' => 248,     // Konfirmasi Penerimaan Non Barang / Jasa (SKC)
                'NON-PO' => 249       // Penerimaan Barang Non Pembelian
            ];
            
            $series = $seriesMap[$docType] ?? 234; // Default to MEI-PO
            
            \Log::info('Generating DocNo for Received', [
                'type' => $docType,
                'series' => $series,
                'date' => $date
            ]);
            
            // Call stored procedure SP_ZDocNumbering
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
                    'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs to be configured in database."
                ], 500);
            }
            
            \Log::info('DocNo generated successfully', [
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'series' => $series,
                'type' => $docType
            ]);
            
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
            \Log::error('Error generating DocNo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get suppliers list
    public function getSuppliers(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access supplier list'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            
            $suppliers = DB::select(
                'EXEC SP_Gridutama_BP @nGrid=?, @nModuleId=?, @cKeyword=?',
                [1, 83, $search]
            );
            
            return response()->json([
                'success' => true,
                'suppliers' => $suppliers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Update detail items
    public function updateDetails(Request $request)
    {
        // Check permission EDIT
        if (!can_perform_action(self::MODULE_ID, 'EDIT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit data',
                'action' => 'EDIT'
            ], 403);
        }
        
        try {
            $trxUid = $request->input('trx_uid');
            $changes = $request->input('changes', []);
            
            if (empty($changes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No changes provided'
                ], 400);
            }
            
            \Log::info('Updating Material Received Details', [
                'trx_uid' => $trxUid,
                'changes_count' => count($changes),
                'changes' => $changes
            ]);
            
            $updatedCount = 0;
            $errors = [];
            
            foreach ($changes as $change) {
                try {
                    $lineUid = $change['LINE_UID'] ?? null;
                    
                    if (!$lineUid) {
                        $errors[] = 'Missing LINE_UID';
                        continue;
                    }
                    
                    $updateFields = [];
                    $updateValues = [];
                    
                    if (isset($change['TRX_Date'])) {
                        $updateFields[] = 'TRX_Date = ?';
                        $updateValues[] = $change['TRX_Date'];
                    }
                    if (isset($change['Brand'])) {
                        $updateFields[] = 'Brand = ?';
                        $updateValues[] = $change['Brand'];
                    }
                    if (isset($change['QtyTotal'])) {
                        $updateFields[] = 'QtyTotal = ?';
                        $updateValues[] = $change['QtyTotal'];
                    }
                    if (isset($change['Unit'])) {
                        $updateFields[] = 'Unit = ?';
                        $updateValues[] = $change['Unit'];
                    }
                    if (isset($change['LineRemarks'])) {
                        $updateFields[] = 'LineRemarks = ?';
                        $updateValues[] = $change['LineRemarks'];
                    }
                    if (isset($change['RefNumber'])) {
                        $updateFields[] = 'RefNumber = ?';
                        $updateValues[] = $change['RefNumber'];
                    }
                    
                    if (empty($updateFields)) {
                        continue;
                    }
                    
                    $updateValues[] = $lineUid;
                    
                    $sql = "UPDATE IM_RMIN_Detail SET " . implode(', ', $updateFields) . " WHERE LINE_UID = ?";
                    
                    DB::update($sql, $updateValues);
                    $updatedCount++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Error updating LINE_UID {$lineUid}: " . $e->getMessage();
                    \Log::error('Error updating detail', [
                        'line_uid' => $lineUid,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Details updated successfully',
                'updated_count' => $updatedCount,
                'errors' => $errors
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in updateDetails', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get periods list
    public function getPeriods(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access periods'
            ], 403);
        }
        
        try {
            $sortBy = $request->input('sort_by', 'PeriodCode');
            $sortOrder = $request->input('sort_order', 'DESC');
            
            $allowedColumns = ['JournalPeriod', 'PeriodCode', 'Posted'];
            if (!in_array($sortBy, $allowedColumns)) {
                $sortBy = 'PeriodCode';
            }
            
            $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';
            
            $periods = DB::select("
                SELECT 
                    JournalPeriod,
                    PeriodCode,
                    Posted
                FROM V_FA_mPeriod 
                WHERE PeriodCode >= 202101
                ORDER BY {$sortBy} {$sortOrder}
            ");
            
            return response()->json([
                'success' => true,
                'periods' => $periods
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Save selected period to session
    public function savePeriod(Request $request)
    {
        // Check EDIT permission (changing period affects data access)
        if (!can_perform_action(self::MODULE_ID, 'EDIT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to change period settings'
            ], 403);
        }
        
        try {
            $periodCode = $request->input('period_code');
            $journalPeriod = $request->input('journal_period');
            
            if (empty($periodCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Period code is required'
                ], 400);
            }
            
            $periodCode = (int) $periodCode;
            
            Session::put('selected_period', $periodCode);
            Session::put('selected_period_name', $journalPeriod);
            
            Session::save();
            
            \Log::info('Period saved to session', [
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod,
                'session_check' => Session::get('selected_period')
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Period saved successfully',
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error saving period', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
