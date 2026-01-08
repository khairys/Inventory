<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RawMaterialController extends Controller
{
    public function receive()
    {
        $user = session('user');
        
        try {
            $documents = DB::select("EXEC SP_Gridutama_RMIN ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                0,
                $user->DeptId ?? 1,
                date('Y-m-01'),
                date('Y-m-d')
            ]);
            
            return view('pages.raw-material-receive', compact('user', 'documents'));
        } catch (\Exception $e) {
            return view('pages.raw-material-receive', [
                'user' => $user,
                'documents' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    public function stock(Request $request)
    {
        $user = session('user');
        $dateFrom = $request->get('date_from', date('Y-m-01'));
        $dateTo = $request->get('date_to', date('Y-m-d'));
        $department = $request->get('department', 'ALL');
        
        // Use V_HR_mOrganization VIEW (includes HR_mOrganization + POGroup from FA_mPOGroup)
        $departments = DB::select(
            "SELECT Id, Department, Initial FROM V_HR_mOrganization WHERE Department IS NOT NULL ORDER BY Department"
        );
        
        return view('pages.material-stock', [
            'user' => $user,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'department' => $department,
            'departments' => $departments
        ]);
    }

    public function stockData(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            
            Log::info('Stock data request', [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'department' => $department
            ]);
            
            // ═══════════════════════════════════════════════════════════════════
            // MIGRASI KE SP_Gridutama_INV_MR_sSUMxx
            // Keuntungan:
            // - Eliminasi 300+ lines custom code
            // - Built-in department filter (@nDeptId)
            // - Built-in date range (@dateFrom, @dateUntil)
            // - Built-in price + VAT calculation
            // - Built-in Subtotal, PPN, Total
            // - Stock movement: Begin, Received, Issued, End
            // - Performance: 1 SP call vs 3 queries
            // ═══════════════════════════════════════════════════════════════════
            
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $stocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1,              // @nGrid = 1 (Stock per department)
                'SKI',          // @cLocation
                $dateFrom,      // @dateFrom
                $dateTo,        // @dateUntil
                $nDeptId,       // @nDeptId (0 = ALL departments)
                0,              // @DeptIdUser (0 = all users)
                1               // @Cek = 1 (enable price calculation)
            ]);
            
            Log::info('SP_Gridutama_INV_MR_sSUMxx returned: ' . count($stocks) . ' items');
            
            // Transform SP result to frontend format
            $stocks = collect($stocks)->map(function($stock) {
                return (object) [
                    'ItemCode' => $stock->ItemCode ?? '',
                    'ItemName' => $stock->ItemName ?? '',
                    'Category' => $stock->Category ?? '',
                    'SubCategory' => $stock->SubCategory ?? '',
                    'Brand' => $stock->Brand ?? '',
                    'Unit' => $stock->UnitContent ?? 'PCS',
                    
                    // Stock movement (NEW: from SP_Gridutama_INV_MR_sSUMxx)
                    'BeginStock' => $stock->BeginContent ?? 0,
                    'Received' => $stock->ReceivedContent ?? 0,
                    'Issued' => $stock->IssuedContent ?? 0,
                    'EndStock' => $stock->EndStockContent ?? 0,
                    
                    // Financial data (Built-in from SP)
                    'BasePrice' => $stock->ItemPrice ?? 0,
                    'LastPO' => $stock->LastPO ?? '',
                    'Subtotal' => $stock->SubtotalPrice ?? 0,
                    'PPN' => $stock->PPN ?? 0,
                    'Total' => $stock->TotalPrice ?? 0,
                    
                    // Legacy compatibility
                    'EndUntil' => $stock->EndStockContent ?? 0,
                    'EndFor' => $stock->EndStockPack ?? 0,
                ];
            });
            
            // Calculate totals
            $totals = [
                'subtotal' => $stocks->sum('Subtotal'),
                'ppn' => $stocks->sum('PPN'),
                'total' => $stocks->sum('Total'),
                'count' => $stocks->count()
            ];
            
            return response()->json([
                'success' => true,
                'data' => $stocks->values()->all(),
                'totals' => $totals,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
            
        } catch (\Exception $e) {
            Log::error('Stock data error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get document detail
     */
    public function show($docNo)
    {
        try {
            // You can add specific SP for detail if exists
            $detail = DB::select("SELECT * FROM INV_MR_Received WHERE DocNo = ?", [$docNo]);
            
            return response()->json([
                'success' => true,
                'data' => $detail[0] ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export Material Stock to Excel
     */
    public function exportStock(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $search = $request->get('search', '');
            
            // Use SP_Gridutama_INV_MR_sSUMxx (same as stockData)
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $rawStocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1,              // @nGrid = 1
                'SKI',          // @cLocation
                $dateFrom,      // @dateFrom
                $dateTo,        // @dateUntil
                $nDeptId,       // @nDeptId
                0,              // @DeptIdUser
                1               // @Cek = 1 (enable price)
            ]);
            
            // Transform to export format
            $stocks = collect($rawStocks)->map(function($stock) {
                return (object) [
                    'ItemCode' => $stock->ItemCode ?? '',
                    'ItemName' => $stock->ItemName ?? '',
                    'Category' => $stock->Category ?? '',
                    'UnitStock' => $stock->UnitContent ?? 'PCS',
                    'ItemPrice' => $stock->ItemPrice ?? 0,
                    'LastPO' => $stock->LastPO ?? '',
                    'BeginStock' => $stock->BeginContent ?? 0,
                    'Received' => $stock->ReceivedContent ?? 0,
                    'Issued' => $stock->IssuedContent ?? 0,
                    'EndingStock' => $stock->EndStockContent ?? 0,
                    'Subtotal' => $stock->SubtotalPrice ?? 0,
                    'PPN' => $stock->PPN ?? 0,
                    'Total' => $stock->TotalPrice ?? 0
                ];
            });
            
            // Apply search filter if provided
            if (!empty($search)) {
                $stocks = $stocks->filter(function($item) use ($search) {
                    return stripos($item->ItemCode ?? '', $search) !== false || 
                           stripos($item->ItemName ?? '', $search) !== false;
                });
            }
            
            // Get department name
            $departmentName = 'ALL DEPARTMENTS';
            if ($department !== 'ALL') {
                $deptInfo = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$department]);
                $departmentName = $deptInfo->Department ?? "Department #$department";
            }
            
            // Create Excel
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("WMS Pro - Inventory System")
                ->setTitle("Material Stock Report")
                ->setSubject("Material Stock")
                ->setDescription("Material Stock Report from $dateFrom to $dateTo");
            
            // ═══════════════════════════════════════════════════════════════════
            // REPORT TITLE & INFO (Rows 1-4)
            // ═══════════════════════════════════════════════════════════════════
            
            // Title Row 1: Report Title
            $sheet->setCellValue('A1', 'MATERIAL STOCK REPORT');
            $sheet->mergeCells('A1:N1');
            $titleStyle = [
                'font' => [
                    'bold' => true,
                    'size' => 16,
                    'color' => ['rgb' => '1F2937']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E5E7EB']
                ]
            ];
            $sheet->getStyle('A1:N1')->applyFromArray($titleStyle);
            $sheet->getRowDimension(1)->setRowHeight(30);
            
            // Info Row 2: Date Range
            $sheet->setCellValue('A2', "Period: $dateFrom to $dateTo");
            $sheet->mergeCells('A2:N2');
            
            // Info Row 3: Department
            $sheet->setCellValue('A3', "Department: $departmentName");
            $sheet->mergeCells('A3:N3');
            
            // Info Row 4: Generated Date
            $sheet->setCellValue('A4', 'Generated: ' . date('d/m/Y H:i:s'));
            $sheet->mergeCells('A4:N4');
            
            // Style for info rows
            $infoStyle = [
                'font' => [
                    'bold' => false,
                    'size' => 10,
                    'color' => ['rgb' => '4B5563']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ];
            $sheet->getStyle('A2:N4')->applyFromArray($infoStyle);
            $sheet->getRowDimension(2)->setRowHeight(18);
            $sheet->getRowDimension(3)->setRowHeight(18);
            $sheet->getRowDimension(4)->setRowHeight(18);
            
            // Empty Row 5 for spacing
            $sheet->getRowDimension(5)->setRowHeight(5);
            
            // Headers Row 6
            $headers = ['No', 'Item Code', 'Item Name', 'Category', 'Unit', 'Item Price', 'Last PO', 'Begin Stock', 'Received', 'Issued', 'Ending Stock', 'Subtotal', 'PPN (11%)', 'Total'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '6', $header);
                $column++;
            }
            
            // Header styling
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ];
            $sheet->getStyle('A6:N6')->applyFromArray($headerStyle);
            $sheet->getRowDimension(6)->setRowHeight(25);
            
            // Data rows (start from row 7 after header)
            $row = 7;
            $no = 1;
            $totalSubtotal = 0;
            $totalPPN = 0;
            $grandTotal = 0;
            
            foreach ($stocks as $stock) {
                $sheet->setCellValue('A' . $row, $no);
                $sheet->setCellValue('B' . $row, $stock->ItemCode);
                $sheet->setCellValue('C' . $row, $stock->ItemName);
                $sheet->setCellValue('D' . $row, $stock->Category);
                $sheet->setCellValue('E' . $row, $stock->UnitStock);
                $sheet->setCellValue('F' . $row, $stock->ItemPrice);
                $sheet->setCellValue('G' . $row, $stock->LastPO);
                $sheet->setCellValue('H' . $row, $stock->BeginStock);        // NEW
                $sheet->setCellValue('I' . $row, $stock->Received);          // NEW
                $sheet->setCellValue('J' . $row, $stock->Issued);            // NEW
                $sheet->setCellValue('K' . $row, $stock->EndingStock);
                $sheet->setCellValue('L' . $row, $stock->Subtotal);
                $sheet->setCellValue('M' . $row, $stock->PPN);
                $sheet->setCellValue('N' . $row, $stock->Total);
                
                $totalSubtotal += $stock->Subtotal;
                $totalPPN += $stock->PPN;
                $grandTotal += $stock->Total;
                
                $row++;
                $no++;
            }
            
            // Apply data styling
            $lastRow = $row - 1;
            if ($lastRow >= 7) {
                $dataStyle = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000']
                        ]
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_TOP
                    ]
                ];
                $sheet->getStyle('A7:N' . $lastRow)->applyFromArray($dataStyle);
                
                // Number format for currency columns
                $sheet->getStyle('F7:F' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle('H7:K' . $lastRow)->getNumberFormat()->setFormatCode('#,##0');  // Stock movement
                $sheet->getStyle('L7:N' . $lastRow)->getNumberFormat()->setFormatCode('#,##0.00'); // Financial
            }
            
            // Add totals row
            $totalRow = $row;
            $sheet->setCellValue('A' . $totalRow, '');
            $sheet->setCellValue('B' . $totalRow, '');
            $sheet->setCellValue('C' . $totalRow, '');
            $sheet->setCellValue('D' . $totalRow, '');
            $sheet->setCellValue('E' . $totalRow, '');
            $sheet->setCellValue('F' . $totalRow, '');
            $sheet->setCellValue('G' . $totalRow, '');
            $sheet->setCellValue('H' . $totalRow, '');
            $sheet->setCellValue('I' . $totalRow, '');
            $sheet->setCellValue('J' . $totalRow, '');
            $sheet->setCellValue('K' . $totalRow, 'TOTAL:');
            $sheet->setCellValue('L' . $totalRow, $totalSubtotal);
            $sheet->setCellValue('M' . $totalRow, $totalPPN);
            $sheet->setCellValue('N' . $totalRow, $grandTotal);
            
            // Total row styling
            $totalStyle = [
                'font' => ['bold' => true, 'size' => 11],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E7E6E6']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ];
            $sheet->getStyle('A' . $totalRow . ':N' . $totalRow)->applyFromArray($totalStyle);
            $sheet->getStyle('L' . $totalRow . ':N' . $totalRow)->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle('K' . $totalRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            
            // Auto-size columns
            foreach (range('A', 'N') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            // Generate filename
            $filename = 'Material_Stock_' . date('Ymd_His') . '.xlsx';
            
            // Write to file
            $writer = new Xlsx($spreadsheet);
            
            // Set headers for download
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
            
        } catch (\Exception $e) {
            Log::error('Stock export error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
}
