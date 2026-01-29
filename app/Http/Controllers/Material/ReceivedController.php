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

class ReceivedController extends Controller
{
    const MODULE_ID = 83;
    const MODULE_ID_FOR_SERIES = 83;
    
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
                $docSeries = $item->DocSeries ?? 0;
                
                // Map document series to codes
                $codeFromSeries = [
                    234 => 'MEI-PO',
                    240 => 'MEI-NON',
                    229 => 'MEI-GDG',
                    226 => 'SKC-PLANT'
                ];
                
                $code = $codeFromSeries[$docSeries] ?? $this->generateCodeFromDesc($item->DocDesc ?? '');
                
                return [
                    'id' => $code,
                    'name' => $item->DocDesc ?? '',
                    'code' => $code,
                    'series' => $docSeries,
                    'icon' => $this->getIconForSeries($code)
                ];
            }, $series);
            
            return response()->json([
                'success' => true,
                'series' => $formattedSeries
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading document series: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function generateCodeFromDesc($desc)
    {
        $descToCode = [
            'Bukti Penerimaan Barang Pembelian (MEI)' => 'MEI-PO',
            'Konfirmasi Penerimaan Non Barang / Jasa (MEI)' => 'MEI-NON',
            
            // Series lainnya (belum tersedia - manual input)
            'Penerimaan Barang Antar Gudang (MEI)' => 'MEI-GDG',
            'Penerimaan Antar Plant (Dari SKC)' => 'SKC-PLANT',
            'Adjustment RM Stock IN (MEI)' => 'MEI-ADJ',
            'Bukti Penerimaan Barang Retur' => 'RETUR',
            'Penerimaan Barang Antar Gudang (SKC)' => 'SKC-GDG',
            'Penerimaan Antar Plant (Dari SKI)' => 'SKI-PLANT',
            'Konfirmasi Penerimaan Non Barang / Jasa (SKC)' => 'SKC-NON',
            'Penerimaan Barang Non Pembelian' => 'NON-PO'
        ];
        
        return $descToCode[$desc] ?? strtoupper(str_replace(' ', '-', substr($desc, 0, 10)));
    }
    
    private function getIconForSeries($code)
    {
        $iconMap = [
            // Main available series
            'MEI-PO' => '📦',
            'MEI-NON' => '📄',
            
            // Series lainnya
            'MEI-GDG' => '🏭',
            'SKC-PLANT' => '🌐',
            'MEI-ADJ' => '⚙️',
            'RETUR' => '↩️',
            'SKC-GDG' => '🏪',
            'SKI-PLANT' => '🗺️',
            'SKC-NON' => '📋',
            'NON-PO' => '📥'
        ];
        
        return $iconMap[$code] ?? '📄';
    }
    
    public function index(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Received module');
        }
        
        $user = Session::get('user');
        
        $periode = Session::get('selected_period');
        if (!$periode) {
            $periode = (int) date('Ym');
            Session::put('selected_period', $periode);
        }
        $periode = (int) $periode;
        $periodeName = Session::get('selected_period_name', date('M Y'));
        
        $dateFromInput = $request->input('date_from');
        $dateToInput = $request->input('date_to');
        $usingDateFilter = (!empty($dateFromInput) || !empty($dateToInput));
        
        if ($usingDateFilter) {
            // Gunakan nilai dari request untuk filter
            $dateFrom = $dateFromInput ?: date('Y-m-01');
            $dateTo = $dateToInput ?: date('Y-m-d');
            $periodeParam = 0; // Nonaktifkan periode, gunakan date range
        } else {
            // Calculate date_from and date_to based on period
            // Format periode: YYYYMM (contoh: 202511 = November 2025)
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            
            // Date From = awal bulan
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            
            $dateTo = date('Y-m-t', strtotime($dateFrom));
            
            $periodeParam = $periode; // Gunakan periode
        }
        
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        // Set timeout for slow stored procedure (60 seconds)
        try {
            DB::statement('SET LOCK_TIMEOUT 60000');
            
            $receivedItems = collect(DB::select(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [1, 83, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
            ));
        } catch (\Exception $e) {
            Log::error('SP_Gridutama_RMIN Error/Timeout', [
                'error' => $e->getMessage(),
                'params' => ['periode' => $periodeParam, 'deptId' => $deptId, 'dateFrom' => $dateFrom, 'dateTo' => $dateTo]
            ]);
            // Return empty collection jika error/timeout
            $receivedItems = collect([]);
        }
        
        // Debug columns returned by SP_Gridutama_RMIN
        if ($receivedItems->isNotEmpty()) {
            Log::info('🔍 Material Received - SP_Gridutama_RMIN columns', [
                'columns' => array_keys(get_object_vars($receivedItems->first())),
                'firstRow' => $receivedItems->first()
            ]);
        }

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        return view('material.received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search', 'periode', 'periodeName'));
    }

    /**
     * Get detail items for Add/Edit form using SP_AddEdit_INV_RMIN or SP_AddEdit_INV_RMOUT
     * SP ini mengembalikan data lengkap termasuk OutReceive (outstanding qty from PO)
     * 
     * NOTE: SP_Gridutama_RMIN returns UNION of INV_MR_Receive and INV_MR_Issued,
     * so we need to check both tables to find the document.
     */
    public function getDetails($trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view details'
            ], 403);
        }
        
        try {
            $sourceTable = 'INV_MR_Receive';
            $spName = 'SP_AddEdit_INV_RMIN';
            $detailTable = 'INV_MR_ReceiveDetail';
            
            // First, try to get header from INV_MR_Receive
            $header = DB::selectOne(
                "SELECT TRX_UID, TRX_Date, RefNumber as RefNo, DocNo, 'INV_MR_Receive' as SourceTable 
                 FROM INV_MR_Receive WHERE TRX_UID = ?", 
                [$trxUid]
            );
            
            // If not found, check in INV_MR_Issued (inter-warehouse transfer)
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
                    
                    Log::info('📄 getDetails - Document found in INV_MR_Issued (inter-warehouse)', [
                        'trxUid' => $trxUid,
                        'docNo' => $header->DocNo
                    ]);
                }
            }
            
            if (!$header) {
                Log::warning('📄 getDetails - Document not found in both tables', [
                    'trxUid' => $trxUid
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }
            
            // Call appropriate SP to load detail items
            try {
                $details = DB::select("EXEC $spName ?", [$trxUid]);
            } catch (\Exception $spError) {
                Log::warning("SP $spName failed, falling back to direct query with JOIN", [
                    'error' => $spError->getMessage()
                ]);
                
                // Fallback: query detail table directly with JOIN to FA_ItemMasterData
                if ($sourceTable === 'INV_MR_Issued') {
                    // For Issued documents
                    $details = DB::select("
                        SELECT 
                            d.TRX_UID,
                            d.LineUID as LINE_UID,
                            d.ItemCode,
                            ISNULL(i.ItemName, 'Unknown Item') as ItemName,
                            ISNULL(CAST(i.Spec07 as VARCHAR), '') as Brand,
                            d.QtyOut as QtyTotal,
                            d.QtyPack,
                            d.QtyPerPack,
                            CASE 
                                WHEN d.UomOut = 11 THEN 'PCS'
                                WHEN d.UomOut = 12 THEN 'LOT'
                                WHEN d.UomOut = 1 THEN 'KG'
                                WHEN d.UomOut = 2 THEN 'M'
                                WHEN d.UomOut = 13 THEN 'SET'
                                ELSE 'UNIT'
                            END as UnitContent,
                            ISNULL(d.Price, 0) as Price,
                            ISNULL(d.Cur, 0) as Cur,
                            ISNULL(d.LineRemark, '') as LineRemark
                        FROM INV_MR_IssuedDetail d
                        LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                        WHERE d.TRX_UID = ?
                    ", [$trxUid]);
                } else {
                    // For Receive documents
                    $details = DB::select("
                        SELECT 
                            d.TRX_UID,
                            d.LineUID as LINE_UID,
                            d.ItemCode,
                            ISNULL(i.ItemName, 'Unknown Item') as ItemName,
                            ISNULL(CAST(i.Spec07 as VARCHAR), '') as Brand,
                            d.QtyTotal,
                            d.QtyPack,
                            d.QtyPerPack,
                            CASE 
                                WHEN d.UomContent = 11 THEN 'PCS'
                                WHEN d.UomContent = 12 THEN 'LOT'
                                WHEN d.UomContent = 1 THEN 'KG'
                                WHEN d.UomContent = 2 THEN 'M'
                                WHEN d.UomContent = 13 THEN 'SET'
                                ELSE 'UNIT'
                            END as UnitContent,
                            ISNULL(d.Price, 0) as Price,
                            ISNULL(d.Cur, 0) as Cur,
                            ISNULL(d.DocNoApp, '') as DocNoApp,
                            ISNULL(d.LineRemark, '') as LineRemark
                        FROM INV_MR_ReceiveDetail d
                        LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                        WHERE d.TRX_UID = ?
                    ", [$trxUid]);
                }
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

            return response()->json([
                'success' => true, 
                'details' => $details,
                'sourceTable' => $sourceTable
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getDetails', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Failed to load details: ' . $e->getMessage()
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
            // Calculate date_from and date_to based on period
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            
            // Date From = awal bulan
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            
            // Date To = akhir bulan
            $dateTo = date('Y-m-t', strtotime($dateFrom));
            
            $periodeParam = $periode;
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

        $headers = ['Date', 'Doc Series', 'Doc No', 'Ref Number', 'Dept From', 'Dept To', 'Remark', 'Created By', 'Created Date', 'Payment Due', 'Vendor', 'Status'];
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
            $sheet->setCellValue('G' . $row, $item->Remarks ?? '');
            $sheet->setCellValue('H' . $row, $item->Operator ?? 'N/A');
            $sheet->setCellValue('I' . $row, $item->CreatedDate ? date('d/m/Y H:i:s', strtotime($item->CreatedDate)) : '-');
            $sheet->setCellValue('J' . $row, $item->PaymentDue ? date('d/m/Y', strtotime($item->PaymentDue)) : '-');
            $sheet->setCellValue('K' . $row, $item->BPName ?? '-');
            $sheet->setCellValue('L' . $row, $status);
            $row++;
        }

        foreach (range('A', 'L') as $col) {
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
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }
        
        try {
            $sourceTable = 'INV_MR_Receive';
            $spName = 'SP_AddEdit_INV_RMIN';
            
            // First, try to get document from INV_MR_Receive (normal receiving)
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE DocNo = ?",
                [$docNo]
            );
            
            // If not found, check in INV_MR_Issued (inter-warehouse transfer)
            // SP_Gridutama_RMIN returns UNION of both tables, so we need to check both
            if (!$document) {
                $document = DB::selectOne(
                    "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if ($document) {
                    $sourceTable = 'INV_MR_Issued';
                    $spName = 'SP_AddEdit_INV_RMOUT'; // Different SP for Issued table
                    
                    Log::info('📄 Material Received - Document found in INV_MR_Issued (inter-warehouse)', [
                        'docNo' => $docNo,
                        'trxUid' => $document->TRX_UID,
                        'deptFrom' => $document->DeptIdFrom ?? 'N/A',
                        'deptTo' => $document->DeptIdTo ?? 'N/A'
                    ]);
                }
            }
            
            if (!$document) {
                Log::warning('📄 Material Received - Document not found in both tables', [
                    'docNo' => $docNo
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found in both INV_MR_Receive and INV_MR_Issued tables'
                ], 404);
            }
            
            // Get detail items using appropriate SP
            try {
                $items = DB::select("EXEC $spName ?", [$document->TRX_UID]);
            } catch (\Exception $spError) {
                Log::warning("SP $spName failed, trying alternative", [
                    'error' => $spError->getMessage()
                ]);
                
                // Fallback: query detail table directly with proper JOINs
                if ($sourceTable === 'INV_MR_Issued') {
                    $items = DB::select("
                        SELECT 
                            d.*,
                            i.ItemName,
                            ISNULL(s.SpecDescription, '') as Brand,
                            u.Uom as UnitContent,
                            d.QtyOut as QtyTotal,
                            d.UomOut as UomContent
                        FROM INV_MR_IssuedDetail d
                        LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                        LEFT JOIN FA_mSpec07 s ON i.Spec07 = s.Id
                        LEFT JOIN INV_mUOM u ON d.UomOut = u.Id
                        WHERE d.TRX_UID = ?
                    ", [$document->TRX_UID]);
                } else {
                    $items = DB::select("
                        SELECT 
                            d.*,
                            i.ItemName,
                            ISNULL(s.SpecDescription, '') as Brand,
                            u.Uom as UnitContent,
                            d.QtyTotal,
                            d.UomContent
                        FROM INV_MR_ReceiveDetail d
                        LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                        LEFT JOIN FA_mSpec07 s ON i.Spec07 = s.Id
                        LEFT JOIN INV_mUOM u ON d.UomContent = u.Id
                        WHERE d.TRX_UID = ?
                    ", [$document->TRX_UID]);
                }
            }
            
            Log::info('📄 Material Received - Document loaded', [
                'docNo' => $docNo,
                'trxUid' => $document->TRX_UID,
                'sourceTable' => $sourceTable,
                'itemCount' => count($items)
            ]);
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items,
                'sourceTable' => $sourceTable // Include source info for frontend
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading document', [
                'docNo' => $docNo,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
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
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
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
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search items'
            ], 403);
        }
        
        try {
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            $keyword = $request->input('search', '');
            
            // Fix: SP asli hanya punya 1 parameter @nDept (bukan @cKeyword dan @nTypeOrder)
            $items = DB::select('EXEC SP_Cari_ItemPOPR ?', [$deptId]);
            
            // Filter di PHP jika ada keyword search
            if (!empty($keyword)) {
                $items = array_filter($items, function($item) use ($keyword) {
                    return stripos($item->ItemName ?? '', $keyword) !== false ||
                           stripos($item->ItemCode ?? '', $keyword) !== false ||
                           stripos($item->DocPurchase ?? '', $keyword) !== false ||
                           stripos($item->Brand ?? '', $keyword) !== false;
                });
                
                // Re-index array after filter
                $items = array_values($items);
            }
            
            Log::info('Search items result', [
                'deptId' => $deptId,
                'keyword' => $keyword,
                'count' => count($items)
            ]);
            
            return response()->json([
                'success' => true,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching items', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Generate nomor dokumen baru menggunakan SP_ZDocNumbering
     * 
     * 🔒 RACE CONDITION FIX:
     * - Wrap dalam DB transaction dengan table lock (WITH UPDLOCK)
     * - Reserve DocNum di ZDOC_RegisterNumber sebelum return ke user
     * - Jika save dokumen gagal, user harus rollback manual
     * 
     * Hanya 2 series yang tersedia saat ini:
     * - MEI-PO (234): Bukti Penerimaan Barang Pembelian (MEI)
     * - MEI-NON (240): Konfirmasi Penerimaan Non Barang / Jasa (MEI)
     * 
     * Series lainnya: DocNo dapat diinput manual (belum ada konfigurasi series)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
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
            $docType = $request->input('type', 'MEI-PO');
            $date = $request->input('date', date('Y-m-d'));
            
            $userId = session('user')['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User session not found. Please login again.'
                ], 401);
            }
            
            // ✅ DYNAMIC: Get series from SP_ZOpenDocSeries (no ZDOC_DocumentType table exists)
            // SP returns all document types available for this user and module
            $allDocTypes = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
                $userId,
                self::MODULE_ID
            ]);
            
            $series = null;
            $docTypeInfo = null;
            
            // Try to find by exact code match or generated code match
            foreach ($allDocTypes as $dt) {
                $generatedCode = $this->generateCodeFromDesc($dt->DocDesc);
                
                // Match by code or by series number directly
                if ($generatedCode === $docType || $dt->DocSeries == $docType) {
                    $series = $dt->DocSeries;
                    $docTypeInfo = $dt;
                    break;
                }
            }
            
            // If still not found, try hardcoded mapping for backward compatibility
            if (!$series) {
                $fallbackSeriesMap = [
                    'MEI-PO' => 234,
                    'MEI-NON' => 240,
                    'MEI-GDG' => 229,
                    'SKC-PLANT' => 226,
                ];
                
                if (isset($fallbackSeriesMap[$docType])) {
                    $series = $fallbackSeriesMap[$docType];
                    
                    // Find the doc type info for this series
                    foreach ($allDocTypes as $dt) {
                        if ($dt->DocSeries == $series) {
                            $docTypeInfo = $dt;
                            break;
                        }
                    }
                }
            }
            
            // If still not found, allow manual input
            if (!$series) {
                \Log::warning('⚠️ Material Received - Document type not found', [
                    'docType' => $docType,
                    'date' => $date,
                    'userId' => $userId,
                    'availableTypes' => array_map(function($dt) {
                        return [
                            'series' => $dt->DocSeries,
                            'desc' => $dt->DocDesc,
                            'code' => $this->generateCodeFromDesc($dt->DocDesc)
                        ];
                    }, $allDocTypes)
                ]);
                
                return response()->json([
                    'success' => true,
                    'manualInput' => true,
                    'docNo' => '',
                    'message' => 'Document type not configured. Please enter DocNo manually.',
                    'type' => $docType,
                    'date' => $date
                ]);
            }
            
            \Log::info('✅ Material Received - Generating DocNo', [
                'docType' => $docType,
                'series' => $series,
                'date' => $date,
                'userId' => $userId
            ]);
            
            // Validate user access to document series
            if (!can_use_document_series(self::MODULE_ID, $series)) {
                \Log::warning('User does not have access to document series', [
                    'userId' => $userId,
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
            
            // 🔒 CRITICAL FIX: Wrap in transaction with row lock to prevent race condition
            DB::beginTransaction();
            
            try {
                // Step 1: Lock ZDOC_RegisterNumber untuk series ini (prevent concurrent access)
                // Using WITH (UPDLOCK, HOLDLOCK) to hold exclusive lock until commit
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
                    \Log::error('SP_ZDocNumbering failed - No DocNo returned', [
                        'series' => $series,
                        'docType' => $docType,
                        'date' => $date
                    ]);
                    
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
                    \Log::error('Invalid DocNo format returned from SP', [
                        'docNo' => $docNo,
                        'series' => $series,
                        'docType' => $docType,
                        'date' => $date
                    ]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs to be configured in database."
                    ], 500);
                }
                
                // Step 3: Immediately reserve this DocNum (CRITICAL untuk prevent duplicate)
                $pdo = DB::connection()->getPdo();
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?");
                $stmt->execute([
                    $year,
                    $series,
                    $docNum,
                    $userId
                ]);
                $stmt->closeCursor();
                
                // Commit transaction - DocNum is now reserved for this user
                DB::commit();
                
                \Log::info('✅ DocNo generated and reserved successfully', [
                    'docNo' => $docNo,
                    'docNum' => $docNum,
                    'series' => $series,
                    'docType' => $docType,
                    'date' => $date,
                    'userId' => $userId,
                    'reserved' => true
                ]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
            // Return formatted document number
            return response()->json([
                'success' => true,
                'manualInput' => false,
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'uniqueId' => $docInfo->NoUnik ?? null,
                'type' => $docType,
                'series' => $series,
                'date' => $date,
                'reserved' => true,  // ⚠️ DocNum sudah di-reserve! Jika user cancel save, nomor ini akan skip
                'warning' => 'Document number is reserved. Please save the document or the number will be skipped.'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in generateDocNo', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'docType' => $request->input('type'),
                'date' => $request->input('date')
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error generating document number: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get suppliers list
    public function getSuppliers(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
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

    // Get Item POPR Data for Add Items modal
    public function getItemPOPR(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $deptId = $request->input('dept_id', '');
            $docSeries = $request->input('doc_series', '');
            
            // Get user session
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Get employee department from user
            $employeeInfo = DB::table('ZOPR')
                ->leftJoin('HR_Employee', 'ZOPR.LinkToEmployee', '=', 'HR_Employee.EmployeeNo')
                ->where('ZOPR.UserId', $userId)
                ->select('HR_Employee.DeptId')
                ->first();
            
            // Use dept 14 to show all items (same logic as Material Issued)
            // Dept 14 triggers SP to return items from all departments (0-999)
            // This ensures we get all 2426 rows like Brillyan Hidayat
            $userDeptId = 14;
            
            // Call SP_Cari_ItemPOPR
            $items = DB::select('EXEC dbo.SP_Cari_ItemPOPR ?', [$userDeptId]);
            
            // NOTE: SP_Cari_ItemPOPR returns UNION of:
            // 1. PO items (from MRP_PurchaseOrder) - has LineUIDPO, may have Vendor
            // 2. PR items (from MRP_MRPR) - LineUIDPO is empty string, no Vendor
            // Both types should be shown regardless of doc_series selected
            // Filter by doc_series removed to show all items (2426 rows expected)
            
            // Filter by search if provided
            if (!empty($search)) {
                $items = array_filter($items, function($item) use ($search) {
                    $searchLower = strtolower($search);
                    return stripos($item->ItemCode ?? '', $search) !== false ||
                           stripos($item->ItemName ?? '', $search) !== false ||
                           stripos($item->Brand ?? '', $search) !== false ||
                           stripos($item->DocPurchase ?? '', $search) !== false ||
                           stripos($item->Vendor ?? '', $search) !== false;
                });
                $items = array_values($items);
            }
            
            return response()->json([
                'success' => true,
                'items' => $items,
                'count' => count($items),
                'doc_series' => $docSeries
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getItemPOPR:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load item data: ' . $e->getMessage()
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
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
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

    /**
     * ✅ CREATE - Store new Material Received document
     * Uses SP_Save_INV_RMIN and SP_Save_INV_RMIN_Detail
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
            $location = $user['Location'] ?? 'SKI';

            // Validate required fields
            $request->validate([
                'series_num' => 'required|integer',
                'doc_no' => 'required|string',
                'trx_date' => 'required|date',
                'dept_id' => 'required|integer',
                'items' => 'required|array|min:1',
                'items.*.item_code' => 'required|string',
                'items.*.qty_total' => 'required|numeric|min:0'
            ]);

            // Debug: Log received data to verify items
            Log::info('Material Received - Store Request Data', [
                'series_num' => $request->input('series_num'),
                'doc_no' => $request->input('doc_no'),
                'dept_id' => $request->input('dept_id'),
                'dept_from' => $request->input('dept_from'),
                'items_count' => count($request->input('items', [])),
                'items_sample' => array_slice($request->input('items', []), 0, 2), // First 2 items
            ]);

            $seriesNum = $request->input('series_num');
            $docNo = $request->input('doc_no');

            // Validate user punya akses ke document series
            if (!can_use_document_series(self::MODULE_ID, $seriesNum)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$seriesNum}",
                    'code' => 'DOC_SERIES_ACCESS_DENIED'
                ], 403);
            }

            // Generate TRX_UID
            $trxUid = DB::selectOne("SELECT NEWID() as uid")->uid;
            
            // Get next DocNum
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                $request->input('trx_date'),
                $seriesNum
            ]);
            
            $docNum = $docInfo->DocNum ?? 1;

            // Call SP_Save_INV_RMIN to save header (15 parameters)
            // Parameters: @TRX_UID, @TRX_Date, @ModuleId, @SeriesNum, @DocNum, @DocNo, @RefNumber, 
            //             @Location, @DeptIdFrom, @DeptIdTo, @Remarks, @CreatedBy, @CreatedDate, @Editable, @LastDocStatus
            // Note: SP does not return result set, use PDO native with closeCursor()
            $pdo = DB::connection()->getPdo();
            
            try {
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                $stmt->execute([
                    $trxUid,                                  // @TRX_UID
                    $request->input('trx_date'),              // @TRX_Date
                    self::MODULE_ID,                          // @ModuleId (83)
                    $seriesNum,                               // @SeriesNum
                    $docNum,                                  // @DocNum
                    $docNo,                                   // @DocNo
                    $request->input('reff_no', null),         // @RefNumber
                    $location,                                // @Location
                    $request->input('dept_from', null),       // @DeptIdFrom
                    $request->input('dept_id'),               // @DeptIdTo
                    $request->input('remarks', null),         // @Remarks
                    $userId,                                  // @CreatedBy
                    now(),                                    // @CreatedDate
                    1,                                        // @Editable (1 = yes)
                    1                                         // @LastDocStatus (1 = Draft)
                ]);
                $stmt->closeCursor();
            } catch (\Exception $e) {
                throw new \Exception("SP_Save_INV_RMIN failed: " . $e->getMessage());
            }

            // ✅ CALL SP_Save_INV_RMIN_Detail untuk setiap item
            // Parameters: @TRX_UID, @LineUID, @LineUIDPO, @ItemCode, @QtyPack, @UomPack, @QtyPerPack, 
            //             @QtyTotal, @UomContent (SMALLINT!), @Cur (SMALLINT!), @Price, @DocNoApp, @ItemReceive, @UseStart, 
            //             @ItemLastDocStatus, @LineRemark
            Log::info('💾 Saving detail items', ['count' => count($request->input('items'))]);
            
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                    Log::info("  📝 Item #{$index}: {$item['item_code']}", [
                        'qty_total' => $item['qty_total'],
                        'uom_content_id' => $item['uom_content_id'] ?? 1,
                        'currency_id' => $item['currency_id'] ?? 1,
                        'price' => $item['price'] ?? 0
                    ]);

                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                    $stmt->execute([
                        $trxUid,                              // @TRX_UID
                        $lineUid,                             // @LineUID
                        $item['line_uid_po'] ?? '',           // @LineUIDPO (from PO)
                        $item['item_code'],                   // @ItemCode
                        $item['qty_pack'] ?? 0,               // @QtyPack
                        $item['uom_pack'] ?? '',              // @UomPack
                        $item['qty_per_pack'] ?? 1,           // @QtyPerPack
                        $item['qty_total'],                   // @QtyTotal
                        $item['uom_content_id'] ?? 1,         // @UomContent (SMALLINT ID, default 1 = PCS)
                        $item['currency_id'] ?? 1,            // @Cur (SMALLINT ID, default 1 = IDR)
                        $item['price'] ?? 0,                  // @Price
                        $item['doc_no_app'] ?? '',            // @DocNoApp
                        $item['item_receive'] ?? 0,           // @ItemReceive (bit)
                        $item['use_start'] ?? 0,              // @UseStart (bit)
                        1,                                    // @ItemLastDocStatus
                        $item['line_remark'] ?? ''            // @LineRemark
                    ]);
                    $stmt->closeCursor();
                } catch (\Exception $e) {
                    throw new \Exception("SP_Save_INV_RMIN_Detail failed for item #{$index} ({$item['item_code']}): " . $e->getMessage());
                }
            }

            // ✅ DocNum SUDAH di-reserve saat generateDocNo()
            // TIDAK perlu call SP_ZDOC_SaveRegisterNumber lagi
            // (DocNum sudah tersimpan di ZDOC_RegisterNumber oleh generateDocNo)
            
            \Log::info('✅ DocNum already reserved during generateDocNo()', [
                'docNo' => $docNo,
                'docNum' => $docNum,
                'series' => $seriesNum
            ]);

            DB::commit();

            Log::info('Material Received document created via SP', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);
            
            // ✅ AUTO LOG: Write log to ZLOG_Tran for new Material Received
            // Correct columns: TRX_UID, IdAction, UserId, DateTimeAction, MAC
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data
                );
            } catch (\Exception $logError) {
                Log::warning('Failed to write create log', [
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
            Log::error('Failed to create Material Received document', [
                'error' => $e->getMessage(),
                'userId' => $user['UserId'] ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ UPDATE - Update existing Material Received document
     * Uses SP_Save_INV_RMIN and SP_Save_INV_RMIN_Detail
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
                'dept_id' => 'required|integer',
                'items' => 'required|array|min:1'
            ]);

            // Debug: Log received data to verify items
            Log::info('Material Received - Update Request Data', [
                'trx_uid' => $trxUid,
                'series_num' => $request->input('series_num'),
                'doc_no' => $request->input('doc_no'),
                'dept_id' => $request->input('dept_id'),
                'dept_from' => $request->input('dept_from'),
                'items_count' => count($request->input('items', [])),
                'items_sample' => array_slice($request->input('items', []), 0, 2), // First 2 items
            ]);

            // Get existing document info
            $existing = DB::selectOne(
                "SELECT DocNo, SeriesNum, DocNum FROM INV_MR_Receive WHERE TRX_UID = ?",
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
            DB::delete("DELETE FROM INV_MR_ReceiveDetail WHERE TRX_UID = ?", [$trxUid]);

            // Call SP_Save_INV_RMIN to update header (15 parameters)
            $pdo = DB::connection()->getPdo();
            
            try {
                $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                $stmt->execute([
                    $trxUid,                                  // @TRX_UID (existing)
                    $request->input('trx_date'),              // @TRX_Date
                    self::MODULE_ID,                          // @ModuleId
                    $seriesNum,                               // @SeriesNum
                    $docNum,                                  // @DocNum (keep original)
                    $docNo,                                   // @DocNo
                    $request->input('reff_no', null),         // @RefNumber
                    $location,                                // @Location
                    $request->input('dept_from', null),       // @DeptIdFrom
                    $request->input('dept_id'),               // @DeptIdTo
                    $request->input('remarks', null),         // @Remarks
                    $userId,                                  // @CreatedBy
                    now(),                                    // @CreatedDate
                    1,                                        // @Editable
                    $request->input('doc_status', 1)          // @LastDocStatus
                ]);
                $stmt->closeCursor();
            } catch (\Exception $e) {
                throw new \Exception("SP_Save_INV_RMIN failed: " . $e->getMessage());
            }

            // Call SP_Save_INV_RMIN_Detail for each item (insert fresh)
            Log::info('💾 Updating detail items', ['count' => count($request->input('items'))]);
            
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

                    Log::info("  📝 Item #{$index}: {$item['item_code']}", [
                        'qty_total' => $item['qty_total'],
                        'uom_content_id' => $item['uom_content_id'] ?? 1,
                        'currency_id' => $item['currency_id'] ?? 1,
                        'price' => $item['price'] ?? 0
                    ]);

                    $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_INV_RMIN_Detail ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?");
                    $stmt->execute([
                        $trxUid,                              // @TRX_UID
                        $lineUid,                             // @LineUID (new)
                        $item['line_uid_po'] ?? '',           // @LineUIDPO
                        $item['item_code'],                   // @ItemCode
                        $item['qty_pack'] ?? 0,               // @QtyPack
                        $item['uom_pack'] ?? '',              // @UomPack
                        $item['qty_per_pack'] ?? 1,           // @QtyPerPack
                        $item['qty_total'],                   // @QtyTotal
                        $item['uom_content_id'] ?? 1,         // @UomContent (SMALLINT ID)
                        $item['currency_id'] ?? 1,            // @Cur (SMALLINT ID)
                        $item['price'] ?? 0,                  // @Price
                        $item['doc_no_app'] ?? '',            // @DocNoApp
                        $item['item_receive'] ?? 0,           // @ItemReceive (bit)
                        $item['use_start'] ?? 0,              // @UseStart (bit)
                        1,                                    // @ItemLastDocStatus
                        $item['line_remark'] ?? ''            // @LineRemark
                    ]);
                    $stmt->closeCursor();
                } catch (\Exception $e) {
                    throw new \Exception("SP_Save_INV_RMIN_Detail failed for item #{$index} ({$item['item_code']}): " . $e->getMessage());
                }
            }

            DB::commit();

            Log::info('Material Received document updated via SP', [
                'trxUid' => $trxUid,
                'docNo' => $docNo,
                'userId' => $userId,
                'itemCount' => count($request->input('items'))
            ]);
            
            // ✅ AUTO LOG: Write log to ZLOG_Tran for update Material Received
            // Correct columns: TRX_UID, IdAction, UserId, DateTimeAction, MAC
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 1, $userId, null]  // IdAction 1 = Open Data (Update)
                );
            } catch (\Exception $logError) {
                Log::warning('Failed to write update log', [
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
            Log::error('Failed to update Material Received document', [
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
     * ✅ DELETE - Delete Material Received document
     */
    /**
     * Get transaction log/history status for Material Received document
     * Menampilkan log perubahan status dokumen (Open Data, Dept Verified, Printed, dll)
     */
    public function getTransactionLog($trxUid)
    {
        try {
            \Log::info('📊 Fetching transaction log', ['trxUid' => $trxUid]);

            // Call stored procedure SP_ZTRX_LogStatus
            // Parameters: @cTRX_UID, @nAction (0 = semua action)
            $logs = DB::select('EXEC SP_ZTRX_LogStatus ?, ?', [$trxUid, 0]);

            \Log::info('✅ Transaction log retrieved', [
                'trxUid' => $trxUid,
                'count' => count($logs)
            ]);

            return response()->json([
                'success' => true,
                'data' => $logs,
                'trxUid' => $trxUid
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to fetch transaction log', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch transaction log: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print Document - Update LastDocStatus to 2 (Printed) and Editable to 0
     * 
     * IMPORTANT: SP_Gridutama_RMIN returns data from BOTH INV_MR_Receive and INV_MR_Issued,
     * so we need to check both tables when updating document status.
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

            // Check permission
            if (!can_perform_action(self::MODULE_ID, 'Print')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to print documents'
                ], 403);
            }

            $sourceTable = 'INV_MR_Receive';
            
            // First, try to find document in INV_MR_Receive
            $document = DB::selectOne(
                "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
                [$trxUid]
            );

            // If not found, check in INV_MR_Issued (inter-warehouse transfer)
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
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // ✅ ALLOW RE-PRINTING: Tidak ada validasi status
            // Document dapat di-print berulang kali tanpa mengubah status jika sudah printed
            
            // Cek apakah dokumen sudah pernah di-print (LastDocStatus >= 2)
            $alreadyPrinted = ($document->LastDocStatus >= 2);
            
            // Hanya update status jika belum pernah di-print
            if (!$alreadyPrinted) {
                // Update LastDocStatus to 2 (Printed) and Editable to 0 - HANYA untuk pertama kali
                DB::update(
                    "UPDATE dbo.$sourceTable SET LastDocStatus = 2, Editable = 0 WHERE TRX_UID = ?",
                    [$trxUid]
                );

                // Log the action - hanya untuk print pertama kali
                try {
                    DB::insert(
                        "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                        [$trxUid, 2, $userId, null]  // IdAction 2 = Printed
                    );
                } catch (\Exception $logError) {
                    Log::warning('Failed to log print action', [
                        'error' => $logError->getMessage(),
                        'trx_uid' => $trxUid
                    ]);
                }
            }

            Log::info('📄 Document printed', [
                'trxUid' => $trxUid,
                'docNo' => $document->DocNo,
                'sourceTable' => $sourceTable,
                'userId' => $userId,
                'alreadyPrinted' => $alreadyPrinted,
                'statusUpdated' => !$alreadyPrinted
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document printed successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 2,
                    'editable' => 0,
                    'source_table' => $sourceTable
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
     * Approve Document by Department - Update LastDocStatus to 3 and Editable to 0
     * 
     * IMPORTANT: SP_Gridutama_RMIN returns data from BOTH INV_MR_Receive and INV_MR_Issued,
     * so we need to check both tables when updating document status.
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

            // Check permission
            if (!can_perform_action(self::MODULE_ID, 'AppDept')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to approve documents'
                ], 403);
            }

            $sourceTable = 'INV_MR_Receive';
            
            // First, try to find document in INV_MR_Receive
            $document = DB::selectOne(
                "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
                [$trxUid]
            );

            // If not found, check in INV_MR_Issued (inter-warehouse transfer)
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
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Validate document can be approved (must be Printed status = 2)
            if ($document->LastDocStatus < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document must be printed before approval. Current status: ' . $document->LastDocStatus
                ], 400);
            }

            if ($document->LastDocStatus >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document has already been approved.'
                ], 400);
            }

            // Update LastDocStatus to 3 (Approved) and Editable to 0
            DB::update(
                "UPDATE dbo.$sourceTable SET LastDocStatus = 3, Editable = 0 WHERE TRX_UID = ?",
                [$trxUid]
            );

            // Log the action
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 3, $userId, null]  // IdAction 3 = Dept Verified
                );
            } catch (\Exception $logError) {
                Log::warning('Failed to log approval action', [
                    'error' => $logError->getMessage(),
                    'trx_uid' => $trxUid
                ]);
            }

            Log::info('📄 Document approved by department', [
                'trxUid' => $trxUid,
                'docNo' => $document->DocNo,
                'sourceTable' => $sourceTable,
                'userId' => $userId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document approved successfully.',
                'data' => [
                    'trx_uid' => $trxUid,
                    'doc_no' => $document->DocNo,
                    'last_doc_status' => 3,
                    'editable' => 0,
                    'source_table' => $sourceTable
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
     * Get available actions for document based on SP_ZMODULE_ListActionGET
     */
    public function getAvailableActions(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? 0;
            $docStatus = $request->input('doc_status', 1);
            
            // Try to call SP for dynamic actions
            // SP signature: SP_ZMODULE_ListActionGET @nModuleId, @nUserId
            try {
                $actions = DB::select('EXEC SP_ZMODULE_ListActionGET ?, ?', [
                    self::MODULE_ID,
                    $userId
                ]);
                
                // ✅ OVERRIDE Print action - always enabled untuk allow re-print
                if (is_array($actions) || is_object($actions)) {
                    foreach ($actions as $action) {
                        // Check if action has 'name' property or other property names
                        $actionName = $action->name ?? $action->Name ?? $action->ActionName ?? null;
                        
                        if ($actionName && strtolower($actionName) === 'print') {
                            // Set both possible property names
                            if (property_exists($action, 'enabled')) {
                                $action->enabled = true;
                            }
                            if (property_exists($action, 'Enabled')) {
                                $action->Enabled = true;
                            }
                        }
                    }
                }
                
                return response()->json([
                    'success' => true,
                    'actions' => $actions
                ]);
            } catch (\Exception $spError) {
                // Fallback to default actions if SP not available
                Log::warning('SP_ZMODULE_ListActionGET not available, using defaults', [
                    'error' => $spError->getMessage()
                ]);
                
                return response()->json([
                    'success' => true,
                    'actions' => $this->getDefaultActions($userId, $docStatus)
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get default actions when SP is not available
     */
    private function getDefaultActions($userId, $docStatus)
    {
        return [
            ['name' => 'Open', 'enabled' => true, 'visible' => true],
            ['name' => 'Print', 'enabled' => true, 'visible' => true], // ✅ ALWAYS ENABLED - dapat print berulang kali
            ['name' => 'AppDept', 'enabled' => $docStatus == 2, 'visible' => true],
            ['name' => 'Cancel', 'enabled' => $docStatus == 1, 'visible' => true],
        ];
    }
    
    /**
     * Get approval history for document
     */
    public function getApprovalHistory($trxUid)
    {
        try {
            $logs = DB::select(
                "SELECT * FROM ZLOG_Tran WHERE TRX_UID = ? ORDER BY LogDate DESC",
                [$trxUid]
            );
            
            return response()->json([
                'success' => true,
                'history' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Approve inter-warehouse transfer using SP_Save_ApproveRMIN
     */
    public function approve(Request $request, $trxUid)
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
            
            // Check if document is inter-warehouse transfer (from INV_MR_Issued)
            $document = DB::selectOne(
                "SELECT TRX_UID, DocNo, DeptIdFrom, DeptIdTo, LastDocStatus, SeriesNum 
                 FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );
            
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found or not an inter-warehouse transfer'
                ], 404);
            }
            
            if ($document->DeptIdFrom == 0 || $document->DeptIdFrom === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'This document is not an inter-warehouse transfer'
                ], 400);
            }
            
            if ($document->LastDocStatus >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document has already been approved'
                ], 400);
            }
            
            // Generate new TRX_UID and DocNo for receiving document
            $newTrxUid = strtoupper(\Illuminate\Support\Str::uuid()->toString());
            
            // Get next DocNum for receiving series
            $seriesNumTerima = 238; // Default receiving series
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
                    $trxUid,  // TRX_UID Serah (Issued)
                    $document->DocNo,  // DocSerah
                    $newTrxUid,  // TRX_UID Terima (new)
                    $docNoTerima,  // DocTerima (new)
                    $docNumTerima,
                    $document->DeptIdTo  // DeptId penerima
                ]);
                
                Log::info('📄 Inter-warehouse transfer approved', [
                    'issuedTrxUid' => $trxUid,
                    'receiveTrxUid' => $newTrxUid,
                    'issuedDocNo' => $document->DocNo,
                    'receiveDocNo' => $docNoTerima,
                    'userId' => $userId
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Inter-warehouse transfer approved successfully',
                    'data' => [
                        'issued_trx_uid' => $trxUid,
                        'issued_doc_no' => $document->DocNo,
                        'receive_trx_uid' => $newTrxUid,
                        'receive_doc_no' => $docNoTerima,
                        'approved_by' => $user['UserName'] ?? 'Unknown'
                    ]
                ]);
                
            } catch (\Exception $spError) {
                Log::error('SP_Save_ApproveRMIN failed', [
                    'error' => $spError->getMessage(),
                    'trxUid' => $trxUid
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to approve: ' . $spError->getMessage()
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Error in approve', [
                'error' => $e->getMessage(),
                'trxUid' => $trxUid
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
