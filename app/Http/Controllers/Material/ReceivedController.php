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
                
                // Mapping series ke kode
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
            'MEI-PO' => '📦',
            'MEI-NON' => '📄',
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
            $dateFrom = $dateFromInput ?: date('Y-m-01');
            $dateTo = $dateToInput ?: date('Y-m-d');
            $periodeParam = 0;
        } else {
            $year = (int) substr($periode, 0, 4);
            $month = (int) substr($periode, 4, 2);
            $dateFrom = sprintf('%04d-%02d-01', $year, $month);
            $dateTo = date('Y-m-t', strtotime($dateFrom));
            $periodeParam = $periode;
        }
        
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            DB::statement('SET LOCK_TIMEOUT 60000');
            
            $receivedItems = collect(DB::select(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [1, 83, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
            ));
            
            // SP_Gridutama_RMIN menampilkan 2 jenis data:
            // 1. Data dari INV_MR_RECEIVE (ModuleId=83) - document yang dibuat langsung di Material Receive
            // 2. Data dari INV_MR_ISSUED (ModuleId=84) - inter-warehouse yang menunggu approval
            //
            // Filter rule:
            // - Jika ModuleId = 83 (dari INV_MR_RECEIVE): tampilkan SEMUA status (termasuk OPEN)
            // - Jika ModuleId = 84 (dari INV_MR_ISSUED): hanya tampilkan yang sudah PRINTED (status >= 2)
            //
            // Ini memastikan:
            // ✓ Document yang dibuat di Material Receive tetap tampil (status OPEN OK)
            // ✓ Document dari Material Issued hanya tampil setelah di-print
            $receivedItems = $receivedItems->filter(function($item) {
                $moduleId = (int)($item->ModuleId ?? 0);
                $lastDocStatus = (int)($item->LastDocStatus ?? 0);
                
                // Jika dari INV_MR_RECEIVE (ModuleId=83), tampilkan semua
                if ($moduleId === 83) {
                    return true;
                }
                
                // Jika dari INV_MR_ISSUED (ModuleId=84), hanya tampilkan yang sudah printed
                if ($moduleId === 84) {
                    return $lastDocStatus >= 2;
                }
                
                // Default: tampilkan (untuk data tanpa ModuleId)
                return true;
            });
            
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

        return view('material.received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search', 'periode', 'periodeName'));
    }

    /** Ambil detail dokumen untuk form Add/Edit */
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
            
            // Cari header dari INV_MR_Receive
            $header = DB::selectOne(
                "SELECT TRX_UID, TRX_Date, RefNumber as RefNo, DocNo, 'INV_MR_Receive' as SourceTable 
                 FROM INV_MR_Receive WHERE TRX_UID = ?", 
                [$trxUid]
            );
            
            // Jika tidak ada, cek di INV_MR_Issued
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
                    

                }
            }
            
            if (!$header) {
return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }
            
            // Panggil SP untuk load detail items
            try {
                $details = DB::select("EXEC $spName ?", [$trxUid]);
            } catch (\Exception $spError) {
                Log::warning("SP $spName gagal, fallback ke direct query", [
                    'error' => $spError->getMessage()
                ]);
                
                // Fallback: query langsung ke detail table
                if ($sourceTable === 'INV_MR_Issued') {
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
            
            // Tambahkan info header ke setiap detail
            foreach ($details as $detail) {
                $detail->TRX_Date = $header->TRX_Date ?? null;
                $detail->RefNo = $header->RefNo ?? '';
                $detail->SourceTable = $sourceTable;
            }
            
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

    /** Export data ke Excel */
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
        
        $periode = Session::get('selected_period');
        if (!$periode) {
            $periode = (int) date('Ym');
        }
        $periode = (int) $periode;
        
        $dateFromInput = $request->input('date_from');
        $dateToInput = $request->input('date_to');
        
        // Generate date range dari periode untuk perbandingan
        $year = (int) substr($periode, 0, 4);
        $month = (int) substr($periode, 4, 2);
        $periodeStartDate = sprintf('%04d-%02d-01', $year, $month);
        $periodeEndDate = date('Y-m-t', strtotime($periodeStartDate));
        
        // Cek apakah user menggunakan date filter manual atau periode
        // Jika date input sama persis dengan date dari periode, berarti pakai periode
        $isUsingPeriode = ($dateFromInput === $periodeStartDate && $dateToInput === $periodeEndDate);
        
        if (!$isUsingPeriode && (!empty($dateFromInput) || !empty($dateToInput))) {
            // User pakai date filter manual
            $dateFrom = $dateFromInput ?: date('Y-m-01');
            $dateTo = $dateToInput ?: date('Y-m-d');
            $periodeParam = 0;
        } else {
            // User pakai periode
            $dateFrom = $periodeStartDate;
            $dateTo = $periodeEndDate;
            $periodeParam = $periode;
        }
        
        $search = $request->input('search', '');
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
        ));

        // Filter rule sama seperti di index():
        // - Jika ModuleId = 83 (dari INV_MR_RECEIVE): tampilkan SEMUA status (termasuk OPEN)
        // - Jika ModuleId = 84 (dari INV_MR_ISSUED): hanya tampilkan yang sudah PRINTED (status >= 2)
        $receivedItems = $receivedItems->filter(function($item) {
            $moduleId = (int)($item->ModuleId ?? 0);
            $lastDocStatus = (int)($item->LastDocStatus ?? 0);
            
            // Jika dari INV_MR_RECEIVE (ModuleId=83), tampilkan semua
            if ($moduleId === 83) {
                return true;
            }
            
            // Jika dari INV_MR_ISSUED (ModuleId=84), hanya tampilkan yang sudah printed/approved
            if ($moduleId === 84) {
                return $lastDocStatus >= 2;
            }
            
            // Default: tampilkan (untuk data tanpa ModuleId)
            return true;
        });

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $spreadsheet->getProperties()
            ->setCreator("IMWA Inventory")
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
            
            // Map status berdasarkan LastDocStatus (sama seperti di view)
            $lastDocStatus = (int)($item->LastDocStatus ?? 0);
            if ($lastDocStatus == 1) {
                $status = 'Open Data';
            } elseif ($lastDocStatus == 3) {
                $status = 'Dept Verified';
            } else {
                // Fallback ke DataStatus dari database
                $status = $item->DataStatus ?? 'Unknown';
            }
            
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

    /** Export detail dokumen tertentu ke Excel */
    public function exportDetail($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'EXPORT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export document details'
            ], 403);
        }
        
        Log::info('Export detail called for DocNo: ' . $docNo);
        
        try {
            $sourceTable = 'INV_MR_Receive';
            $spName = 'SP_AddEdit_INV_RMIN';
            
            // Cari dokumen dari INV_MR_Receive
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE DocNo = ?",
                [$docNo]
            );
            
            // Jika tidak ada, cek di INV_MR_Issued
            if (!$document) {
                $document = DB::selectOne(
                    "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if ($document) {
                    $sourceTable = 'INV_MR_Issued';
                    $spName = 'SP_AddEdit_INV_RMOUT';
                }
            }
            
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }
            
            Log::info('Document found for export', ['docNo' => $docNo, 'trx_uid' => $document->TRX_UID, 'source' => $sourceTable]);
            
            // Ambil detail items
            try {
                $items = DB::select("EXEC $spName ?", [$document->TRX_UID]);
                Log::info('Items from SP:', ['count' => count($items), 'sp' => $spName]);
            } catch (\Exception $spError) {
                Log::warning('SP failed, using fallback query', ['error' => $spError->getMessage()]);
                // Fallback: query langsung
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

            // Get department names
            $deptFrom = 'N/A';
            $deptTo = 'OFFICE';
            
            if ($document->DeptIdFrom ?? null) {
                $dept = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$document->DeptIdFrom]);
                $deptFrom = $dept->Department ?? 'N/A';
            }
            
            if ($document->DeptIdTo ?? null) {
                $dept = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$document->DeptIdTo]);
                $deptTo = $dept->Department ?? 'OFFICE';
            }

            // Map status
            $lastDocStatus = (int)($document->LastDocStatus ?? 0);
            if ($lastDocStatus == 1) {
                $status = 'Open Data';
            } elseif ($lastDocStatus == 3) {
                $status = 'Dept Verified';
            } else {
                $status = $document->DataStatus ?? 'Unknown';
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("IMWA Inventory")
                ->setTitle("Material Received Detail - " . $docNo);

            // Header title
            $sheet->mergeCells('A1:H1');
            $sheet->setCellValue('A1', 'MATERIAL RECEIVED DETAIL');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);

            // Document information
            $row = 3;
            $sheet->setCellValue('A' . $row, 'Doc No:');
            $sheet->setCellValue('B' . $row, $document->DocNo);
            $sheet->setCellValue('D' . $row, 'Date:');
            $sheet->setCellValue('E' . $row, date('d/m/Y', strtotime($document->TRX_Date ?? now())));
            $row++;
            
            $sheet->setCellValue('A' . $row, 'From Dept:');
            $sheet->setCellValue('B' . $row, $deptFrom);
            $sheet->setCellValue('D' . $row, 'To Dept:');
            $sheet->setCellValue('E' . $row, $deptTo);
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Ship To:');
            $sheet->setCellValue('B' . $row, '');
            $sheet->setCellValue('D' . $row, 'Vehicle:');
            $sheet->setCellValue('E' . $row, '');
            $row++;
            
            $sheet->setCellValue('A' . $row, 'Driver:');
            $sheet->setCellValue('B' . $row, '');
            $sheet->setCellValue('D' . $row, 'Status:');
            $sheet->setCellValue('E' . $row, $status);
            $row += 2;

            // Table headers
            $headers = ['PO No', 'Item Code', 'Item Name', 'Brand', 'Received Qty', 'Receive Remain', 'Unit Received', 'Item Remark'];
            $col = 0;
            foreach ($headers as $header) {
                $sheet->setCellValue(chr(65 + $col) . $row, $header);
                $col++;
            }

            $sheet->getStyle('A' . $row . ':H' . $row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            // Detail items
            $row++;
            foreach ($items as $item) {
                $sheet->setCellValue('A' . $row, $item->DocPurchase ?? '');
                $sheet->setCellValue('B' . $row, $item->ItemCode ?? '');
                $sheet->setCellValue('C' . $row, $item->ItemName ?? '');
                $sheet->setCellValue('D' . $row, $item->Brand ?? '--');
                $sheet->setCellValue('E' . $row, $item->QtyTotal ?? 0);
                $sheet->setCellValue('F' . $row, $item->ReceiveRemain ?? 0);
                $sheet->setCellValue('G' . $row, $item->UnitContent ?? 'Pcs');
                $sheet->setCellValue('H' . $row, $item->LineRemark ?? '');
                $row++;
            }

            foreach (range('A', 'H') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Received_Detail_' . $docNo . '_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            Log::error('Error exporting received detail', [
                'docNo' => $docNo,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /** Tampilkan detail dokumen */
    public function show($docNo)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this document'
            ], 403);
        }
        
        try {
            $sourceTable = 'INV_MR_Receive';
            $spName = 'SP_AddEdit_INV_RMIN';
            
            // Cari dokumen dari INV_MR_Receive
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE DocNo = ?",
                [$docNo]
            );
            
            // Jika tidak ada, cek di INV_MR_Issued
            if (!$document) {
                $document = DB::selectOne(
                    "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE DocNo = ?",
                    [$docNo]
                );
                
                if ($document) {
                    $sourceTable = 'INV_MR_Issued';
                    $spName = 'SP_AddEdit_INV_RMOUT';
                }
            }
            
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found in both INV_MR_Receive and INV_MR_Issued tables'
                ], 404);
            }
            
            // Ambil detail items
            try {
                $items = DB::select("EXEC $spName ?", [$document->TRX_UID]);
            } catch (\Exception $spError) {
                // Fallback: query langsung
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
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $items,
                'sourceTable' => $sourceTable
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

    /** Ambil daftar departemen */
    public function getDepartments()
    {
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



    /** Cari item */
    public function searchItems(Request $request)
    {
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
            
            $items = DB::select('EXEC SP_Cari_ItemPOPR ?', [$deptId]);
            
            if (!empty($keyword)) {
                $items = array_filter($items, function($item) use ($keyword) {
                    return stripos($item->ItemName ?? '', $keyword) !== false ||
                           stripos($item->ItemCode ?? '', $keyword) !== false ||
                           stripos($item->DocPurchase ?? '', $keyword) !== false ||
                           stripos($item->Brand ?? '', $keyword) !== false;
                });
                
                $items = array_values($items);
            }
            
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

    /** Generate nomor dokumen baru */
    public function generateDocNo(Request $request)
    {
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
            
            // Ambil series dari SP_ZOpenDocSeries
            $allDocTypes = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
                $userId,
                self::MODULE_ID
            ]);
            
            $series = null;
            $docTypeInfo = null;
            
            // Cari berdasarkan kode
            foreach ($allDocTypes as $dt) {
                $generatedCode = $this->generateCodeFromDesc($dt->DocDesc);
                
                // Cocokkan berdasarkan kode atau series number
                if ($generatedCode === $docType || $dt->DocSeries == $docType) {
                    $series = $dt->DocSeries;
                    $docTypeInfo = $dt;
                    break;
                }
            }
            
            // Jika tidak ditemukan, gunakan fallback mapping
            if (!$series) {
                $fallbackSeriesMap = [
                    'MEI-PO' => 234,
                    'MEI-NON' => 240,
                    'MEI-GDG' => 229,
                    'SKC-PLANT' => 226,
                ];
                
                if (isset($fallbackSeriesMap[$docType])) {
                    $series = $fallbackSeriesMap[$docType];
                    
                    foreach ($allDocTypes as $dt) {
                        if ($dt->DocSeries == $series) {
                            $docTypeInfo = $dt;
                            break;
                        }
                    }
                }
            }
            
            if (!$series) {
                return response()->json([
                    'success' => true,
                    'manualInput' => true,
                    'docNo' => '',
                    'message' => 'Document type not configured. Please enter DocNo manually.',
                    'type' => $docType,
                    'date' => $date
                ]);
            }
            
            // Validasi akses series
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
                    SELECT TOP 1 DocNum 
                    FROM ZDOC_RegisterNumber WITH (UPDLOCK, HOLDLOCK)
                    WHERE DocYear = ? AND DocSeries = ?
                    ORDER BY DocNum DESC
                ", [$year, $series]);
                
                // Generate DocNo
                $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [
                    $date,
                    $series
                ]);
                
                if (!$docInfo || !isset($docInfo->DocNo)) {
                    DB::rollBack();
                    Log::error('SP_ZDocNumbering failed - No DocNo returned', [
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
                
                // Validasi format DocNo
                if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                    DB::rollBack();
                    Log::error('Invalid DocNo format returned from SP', [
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
                
                // Reserve DocNum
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
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
            return response()->json([
                'success' => true,
                'manualInput' => false,
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'uniqueId' => $docInfo->NoUnik ?? null,
                'type' => $docType,
                'series' => $series,
                'date' => $date,
                'reserved' => true,
                'warning' => 'Nomor dokumen telah direservasi. Harap simpan dokumen.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in generateDocNo', [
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

    /** Ambil daftar supplier */
    public function getSuppliers(Request $request)
    {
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

    /** Ambil data Item POPR untuk modal Add Items */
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
            
            // Ambil dept info dari user
            $employeeInfo = DB::table('ZOPR')
                ->leftJoin('HR_Employee', 'ZOPR.LinkToEmployee', '=', 'HR_Employee.EmployeeNo')
                ->where('ZOPR.UserId', $userId)
                ->select('HR_Employee.DeptId')
                ->first();
            
            // Gunakan dept 14 untuk tampilkan semua item
            $userDeptId = 14;
            
            $items = DB::select('EXEC dbo.SP_Cari_ItemPOPR ?', [$userDeptId]);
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
                    Log::error('Error updating detail', [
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
            Log::error('Error in updateDetails', ['error' => $e->getMessage()]);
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
            
            return response()->json([
                'success' => true,
                'message' => 'Period saved successfully',
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error saving period', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * CREATE - Simpan dokumen Material Received baru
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

            // Simpan detail items
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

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

            DB::commit();
            
            // Tulis log ke ZLOG_Tran
            try {
                DB::insert(
                    "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                    [$trxUid, 1, $userId, null]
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
     * UPDATE - Update dokumen Material Received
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

            // Update detail items
            foreach ($request->input('items') as $index => $item) {
                try {
                    $lineUid = DB::selectOne("SELECT NEWID() as uid")->uid;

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
            
            // Log aktivitas update ke ZLOG_Tran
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
     * Ambil log transaksi untuk dokumen Material Received
     */
    public function getTransactionLog($trxUid)
    {
        try {
            $logs = DB::select('EXEC SP_ZTRX_LogStatus ?, ?', [$trxUid, 0]);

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

            // Cek apakah dokumen sudah pernah di-print (LastDocStatus >= 2)
            $alreadyPrinted = ($document->LastDocStatus >= 2);
            
            // Hanya update status jika belum pernah di-print
            if (!$alreadyPrinted) {
                // Update LastDocStatus to 2 (Printed) and Editable to 0
                DB::update(
                    "UPDATE dbo.$sourceTable SET LastDocStatus = 2, Editable = 0 WHERE TRX_UID = ?",
                    [$trxUid]
                );

                // Log aktivitas print ke ZLOG_Tran
                try {
                    DB::insert(
                        "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                        [$trxUid, 2, $userId, null]  // IdAction 2 = Printed
                    );
                } catch (\Exception $logError) {
                    Log::warning('Gagal log aktivitas print', [
                        'error' => $logError->getMessage(),
                        'trx_uid' => $trxUid
                    ]);
                }
            }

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
                "SELECT TRX_UID, DocNo, LastDocStatus, Editable, DeptIdFrom, DeptIdTo FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
                [$trxUid]
            );

            // If not found, check in INV_MR_Issued (inter-warehouse transfer)
            if (!$document) {
                $document = DB::selectOne(
                    "SELECT TRX_UID, DocNo, LastDocStatus, Editable, DeptIdFrom, DeptIdTo, SeriesNum FROM dbo.INV_MR_Issued WHERE TRX_UID = ?",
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

            // Check if this is inter-warehouse transfer
            $isInterWarehouse = ($sourceTable === 'INV_MR_Issued' && 
                                 isset($document->DeptIdFrom) && 
                                 $document->DeptIdFrom != 0 && 
                                 $document->DeptIdFrom !== null);

            // Pre-check: Prevent double submit for inter-warehouse transfers
            if ($isInterWarehouse) {
                $existingReceive = DB::selectOne(
                    "SELECT DocNo FROM INV_MR_Receive WITH (NOLOCK) WHERE RefNumber = ?",
                    [$document->DocNo]
                );
                
                if ($existingReceive) {
                    Log::info('[AppDept] Document already approved', [
                        'path' => 'INTER_WAREHOUSE_DOUBLE_SUBMIT_PREVENTED',
                        'issued_doc' => $document->DocNo,
                        'receive_doc' => $existingReceive->DocNo
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Document already approved.',
                        'data' => [
                            'trx_uid' => $trxUid,
                            'doc_no' => $document->DocNo,
                            'receive_doc' => $existingReceive->DocNo,
                            'last_doc_status' => 3,
                            'editable' => 0,
                            'note' => 'Idempotent operation - document was already approved'
                        ]
                    ]);
                }
                
                // Check if already approved
                if ($document->LastDocStatus >= 3) {
                    Log::info('[AppDept] Document already approved', [
                        'path' => 'INTER_WAREHOUSE_STATUS_ALREADY_APPROVED',
                        'issued_doc' => $document->DocNo
                    ]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Document has already been approved.',
                        'data' => [
                            'trx_uid' => $trxUid,
                            'doc_no' => $document->DocNo,
                            'last_doc_status' => $document->LastDocStatus
                        ]
                    ], 400);
                }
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

            if ($isInterWarehouse) {
                // Inter-warehouse transfer: approve Issued document and create Receive document
                $seriesNumTerima = 238; // Series untuk Material Received
                $currentDate = date('Y-m-d');
                
                try {
                    // Generate document number for new Receive document
                    $docNumberResult = DB::select("EXEC SP_ZDocNumbering ?, ?", [
                        $currentDate,
                        $seriesNumTerima
                    ]);
                    
                    if (empty($docNumberResult)) {
                        throw new \Exception('SP_ZDocNumbering returned empty result');
                    }
                    
                    $docData = $docNumberResult[0];
                    $newTrxUid = $docData->NoUnik ?? null;
                    $docNoTerima = $docData->DocNo ?? null;
                    $docNumTerima = $docData->DocNum ?? null;
                    
                    if (!$newTrxUid || !$docNoTerima || !$docNumTerima) {
                        throw new \Exception('SP_ZDocNumbering did not return required values');
                    }
                    
                } catch (\Exception $docNumError) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to generate document number: ' . $docNumError->getMessage()
                    ], 500);
                }

                // Execute SP to approve and create Receive document
                try {
                    $pdo = DB::connection()->getPdo();
                    $stmt = $pdo->prepare("EXEC SP_Save_ApproveRMIN ?, ?, ?, ?, ?, ?, ?, ?");
                    
                    $params = [
                        $userId,
                        $seriesNumTerima,
                        $trxUid,
                        $document->DocNo,
                        $newTrxUid,
                        $docNoTerima,
                        $docNumTerima,
                        $document->DeptIdTo
                    ];
                    
                    $stmt->execute($params);
                    
                    // Skip row count result sets, get final SELECT result
                    $finalResult = null;
                    do {
                        $columnCount = $stmt->columnCount();
                        
                        if ($columnCount > 0) {
                            $rows = $stmt->fetchAll(\PDO::FETCH_OBJ);
                            
                            if (!empty($rows) && isset($rows[0]->RecStat)) {
                                $finalResult = $rows[0];
                                break;
                            }
                        }
                    } while ($stmt->nextRowset());
                    
                    // Validate SP result
                    if (!$finalResult || !isset($finalResult->RecStat)) {
                        throw new \Exception("SP did not return expected result set with RecStat");
                    }
                    
                    $recStat = $finalResult->RecStat;
                    $infoMsg = $finalResult->Info ?? 'No message returned';

                    // Check if document already approved
                    $alreadyApproved = (
                        $recStat !== 'YES' && 
                        (stripos($infoMsg, 'approved') !== false || stripos($infoMsg, 'has approved') !== false)
                    );
                    
                    if ($alreadyApproved) {
                        Log::info('[AppDept] Document already approved', [
                            'path' => 'INTER_WAREHOUSE_IDEMPOTENT',
                            'issued_doc' => $document->DocNo,
                            'receive_doc' => $docNoTerima
                        ]);
                    } elseif ($recStat !== 'YES') {
                        throw new \Exception("SP returned failure: $infoMsg");
                    } else {
                        Log::info('[AppDept] Approval successful', [
                            'path' => 'INTER_WAREHOUSE_SP_SUCCESS',
                            'issued_doc' => $document->DocNo,
                            'receive_doc' => $docNoTerima
                        ]);
                    }
                    
                } catch (\Exception $spError) {
                    // Verify database state to detect successful transaction despite error
                    $verifyIssued = DB::selectOne(
                        "SELECT LastDocStatus, Editable FROM dbo.INV_MR_Issued WHERE TRX_UID = ?",
                        [$trxUid]
                    );
                    
                    $verifyReceive = DB::selectOne(
                        "SELECT TRX_UID, LastDocStatus FROM dbo.INV_MR_Receive WHERE TRX_UID = ?",
                        [$newTrxUid]
                    );
                    
                    $actuallySucceeded = (
                        $verifyIssued && 
                        $verifyIssued->LastDocStatus == 3 && 
                        $verifyIssued->Editable == 0 &&
                        $verifyReceive &&
                        $verifyReceive->LastDocStatus == 3
                    );
                    
                    if (!$actuallySucceeded) {
                        Log::error('[AppDept] Approval failed', [
                            'path' => 'INTER_WAREHOUSE_FAILED',
                            'issued_doc' => $document->DocNo
                        ]);
                        return response()->json([
                            'success' => false,
                            'message' => 'Failed to approve via SP: ' . $spError->getMessage()
                        ], 500);
                    }
                    
                    Log::warning('[AppDept] Error recovery successful', [
                        'path' => 'INTER_WAREHOUSE_ERROR_RECOVERY',
                        'issued_doc' => $document->DocNo,
                        'receive_doc' => $docNoTerima
                    ]);
                }
                
                // Register document number for audit trail
                try {
                    DB::statement("EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?", [
                        date('Y'),
                        $seriesNumTerima,
                        $docNumTerima,
                        $userId
                    ]);
                } catch (\Exception $registerError) {
                    // Continue even if registration fails
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Inter-warehouse transfer approved successfully. Receive document created.',
                    'data' => [
                        'trx_uid' => $trxUid,
                        'doc_no' => $document->DocNo,
                        'receive_trx_uid' => $newTrxUid,
                        'receive_doc_no' => $docNoTerima,
                        'last_doc_status' => 3,
                        'editable' => 0,
                        'source_table' => $sourceTable,
                        'approved_by' => $user['UserName'] ?? 'Unknown'
                    ]
                ]);

            } else {
                // Non-inter-warehouse: manual status update (SP not used for this flow)
                // We must manually UPDATE status and INSERT activity log
                Log::info('[AppDept] Processing via manual UPDATE (non-inter-warehouse)', [
                    'path' => 'NON_INTER_WAREHOUSE_MANUAL',
                    'doc_no' => $document->DocNo,
                    'source_table' => $sourceTable
                ]);

                DB::update(
                    "UPDATE dbo.$sourceTable SET LastDocStatus = 3, Editable = 0 WHERE TRX_UID = ?",
                    [$trxUid]
                );

                // Log approval activity
                try {
                    DB::insert(
                        "INSERT INTO dbo.ZLOG_Tran (TRX_UID, IdAction, UserId, DateTimeAction, MAC) VALUES (?, ?, ?, GETDATE(), ?)",
                        [$trxUid, 3, $userId, null]
                    );
                } catch (\Exception $logError) {
                    // Continue even if activity logging fails
                }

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
            }

        } catch (\Exception $e) {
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
}
