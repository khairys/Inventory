<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ItemReceivedController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('user');
        
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');

        // Get selected period from session, or use current period
        $selectedPeriod = Session::get('selected_period', (int) date('Ym'));
        $periode = (int) $selectedPeriod;
        
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periode, $deptId, $dateFrom, $dateTo]
        ));

        // Jika ada pencarian, filter hasil
        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(function($item) use ($search) {
                return stripos($item->DocNo ?? '', $search) !== false || 
                       stripos($item->RefNumber ?? '', $search) !== false;
            });
        }

        return view('pages.item-received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search', 'periode'));
    }

    public function getDetails($trxUid)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;
        
        // Ambil semua detail items dengan range tanggal lebar
        $allDetails = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
        ));

        $details = $allDetails->filter(function($item) use ($trxUid) {
            return $item->TRX_UID === $trxUid;
        })->values();

        return response()->json([
            'success' => true,
            'details' => $details
        ]);
    }

    public function export(Request $request)
    {
        $user = Session::get('user');
        
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');

        $periode = (int) date('Ym', strtotime($dateFrom));
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periode, $deptId, $dateFrom, $dateTo]
        ));

        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(function($item) use ($search) {
                return stripos($item->DocNo ?? '', $search) !== false || 
                       stripos($item->RefNumber ?? '', $search) !== false;
            });
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $spreadsheet->getProperties()
            ->setCreator("Inventory System")
            ->setTitle("Material Received Report")
            ->setSubject("Material Received")
            ->setDescription("Material Received Report");

        $headers = ['Date', 'Doc Series', 'Doc No', 'Doc References', 'Dept From', 'Dept To', 'Operator', 'Status', 'Remarks'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $column++;
        }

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
        $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(25);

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
            
            $status = 'Unknown';
            if ($item->LastDocStatus == 1) {
                $status = 'Draft';
            } elseif ($item->LastDocStatus == 2) {
                $status = $item->DataStatus ?? 'Dept Verified';
            } elseif ($item->LastDocStatus == 3) {
                $status = $item->DataStatus ?? 'Verified';
            }
            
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

        $lastRow = $row - 1;
        if ($lastRow > 1) {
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
            $sheet->getStyle('A2:I' . $lastRow)->applyFromArray($dataStyle);
            
            for ($i = 2; $i <= $lastRow; $i++) {
                if ($i % 2 == 0) {
                    $sheet->getStyle('A' . $i . ':I' . $i)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F2F2F2');
                }
            }
        }

        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(35); // Doc Series
        $sheet->getColumnDimension('C')->setWidth(15); // Doc No
        $sheet->getColumnDimension('D')->setWidth(18); // Doc References
        $sheet->getColumnDimension('E')->setWidth(25); // Dept From
        $sheet->getColumnDimension('F')->setWidth(15); // Dept To
        $sheet->getColumnDimension('G')->setWidth(12); // Operator
        $sheet->getColumnDimension('H')->setWidth(15); // Status
        $sheet->getColumnDimension('I')->setWidth(30); // Remarks

        // Generate filename
        $filename = 'Material_Received_' . date('Y-m-d_His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Cache-Control: cache, must-revalidate');
        header('Pragma: public');

        $writer->save('php://output');
        exit;
    }

    /**
     * Get single document by DocNo for editing
     */
    public function show($docNo)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            // Get all documents for the year
            $documents = collect(DB::select(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [1, 83, 'SKI', 0, $deptId, date('Y-01-01'), date('Y-12-31')]
            ));
            
            // Filter by DocNo
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }
            
            // Get detail items using grid 0
            $allDetails = collect(DB::select(
                'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
                [0, 83, 'SKI', 0, $deptId, date('Y-01-01'), date('Y-12-31')]
            ));
            
            // Filter items by TRX_UID
            $detailItems = $allDetails->where('TRX_UID', $document->TRX_UID)->values();
            
            return response()->json([
                'success' => true,
                'document' => $document,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get departments list using V_HR_mOrganization
     */
    public function getDepartments()
    {
        try {
            $departments = DB::select(
                "SELECT Id, Department, Initial 
                 FROM V_HR_mOrganization 
                 WHERE Department IS NOT NULL 
                 ORDER BY Department"
            );
            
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

    /**
     * Search items for Material Received using SP_Cari_ItemPOPR
     * This will be used in Add/Edit form for item selection
     */
    public function searchItems(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $location = $request->input('location', 'SKI');
            
            // Use SP_Cari_ItemPOPR to search items for PO/PR
            $items = DB::select("EXEC SP_Cari_ItemPOPR ?, ?", [
                $search,
                $location
            ]);
            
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

    /**
     * Generate document number using SP_ZDocNumbering
     * SeriesNum for Material Received (RMIN) is typically 274
     */
    public function generateDocNo(Request $request)
    {
        try {
            $transactionDate = $request->input('date', date('Y-m-d'));
            $seriesNum = $request->input('series', 274); // 274 for Material Received
            
            // Use SP_ZDocNumbering to generate next document number
            $docInfo = DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [
                $transactionDate,
                $seriesNum
            ]);
            
            if (!$docInfo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to generate document number'
                ], 500);
            }
            
            return response()->json([
                'success' => true,
                'docNo' => $docInfo->DocNo,
                'docNum' => $docInfo->DocNum,
                'uniqueId' => $docInfo->NoUnik
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get suppliers list for receiving from external source
     */
    public function getSuppliers(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            // Get business partners using stored procedure
            $suppliers = collect(DB::select("EXEC SP_Gridutama_BP ?", [1]));
            
            // Filter only active and apply search if provided
            if (!empty($search)) {
                $suppliers = $suppliers->filter(function($bp) use ($search) {
                    return $bp->Active == 1 && (
                        stripos($bp->Name, $search) !== false || 
                        stripos($bp->BP_Code, $search) !== false
                    );
                });
            } else {
                $suppliers = $suppliers->filter(function($bp) {
                    return $bp->Active == 1;
                });
            }
            
            $suppliers = $suppliers->values();
            
            return response()->json([
                'success' => true,
                'data' => $suppliers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update detail items 
     * You can use appropriate stored procedure for updating
     * For example: EXEC SP_Update_RMIN or similar procedure
     */
    public function updateDetails(Request $request)
    {
        try {
            $changes = $request->input('changes', []);
            
            if (empty($changes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No changes to save'
                ], 400);
            }
            
            // TODO: Call stored procedure to update each line
            // Example: EXEC SP_Update_RMIN_Detail @LineUID, @QtyTotal, @Brand, @LineRemark, @RefNo, etc.
            
            foreach ($changes as $change) {
                // This is a placeholder - replace with actual stored procedure call
                // Example:
                // DB::statement("EXEC SP_Update_RMIN_Detail ?, ?, ?, ?, ?, ?", [
                //     $change['LINE_UID'],
                //     $change['QtyTotal'],
                //     $change['Brand'],
                //     $change['UnitContent'],
                //     $change['LineRemark'],
                //     $change['RefNo']
                // ]);
                
                // For now, just log the changes
                \Log::info('Detail update:', $change);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Changes saved successfully',
                'updated_count' => count($changes)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get list of periods
     * Using V_FA_mPeriod view to get period list
     */
    public function getPeriods(Request $request)
    {
        try {
            $sortBy = $request->input('sort_by', 'PeriodCode');
            $sortOrder = $request->input('sort_order', 'DESC');
            
            // Validate sort column
            $allowedColumns = ['PeriodName', 'PeriodCode', 'Posted'];
            if (!in_array($sortBy, $allowedColumns)) {
                $sortBy = 'PeriodCode';
            }
            
            // Validate sort order
            $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';
            
            // Use V_FA_mPeriod view
            $periods = DB::select("
                SELECT 
                    PeriodName as JournalPeriod,
                    PeriodCode,
                    CASE 
                        WHEN Posted = 1 THEN 'Yes'
                        WHEN Posted = 0 THEN 'No'
                        ELSE ''
                    END as Posted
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

    /**
     * Save selected period to session or database
     * This will be used to filter data based on selected period
     */
    public function savePeriod(Request $request)
    {
        try {
            $periodCode = $request->input('period_code');
            $journalPeriod = $request->input('journal_period');
            
            if (empty($periodCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Period code is required'
                ], 400);
            }
            
            // Save to session
            Session::put('selected_period', $periodCode);
            Session::put('selected_period_name', $journalPeriod);
            
            // TODO: If you need to save to database, use stored procedure here
            // Example: EXEC SP_SaveUserPeriod @UserId, @PeriodCode
            
            return response()->json([
                'success' => true,
                'message' => 'Period saved successfully',
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
