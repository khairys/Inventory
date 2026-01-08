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

class MaterialIssuedController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('user');
        
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');

        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                $dateFrom,
                $dateTo,
                0,
                $deptId
            ]));

            // Jika ada pencarian, filter hasil
            if (!empty($search)) {
                $documents = $documents->filter(function($item) use ($search) {
                    return stripos($item->DocNo ?? '', $search) !== false || 
                           stripos($item->ReffNo ?? '', $search) !== false;
                });
            }
            
            return view('pages.material-issued', compact('user', 'documents', 'dateFrom', 'dateTo', 'search'));
        } catch (\Exception $e) {
            return view('pages.material-issued', [
                'user' => $user,
                'documents' => [],
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'search' => $search,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show($docNo)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            // Get all documents
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                date('Y-01-01'),
                date('Y-12-31'),
                0,
                $deptId
            ]));
            
            // Filter by DocNo
            $document = $documents->firstWhere('DocNo', $docNo);
            
            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }
            
            // Get detail items - using grid 0 for detail
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0,
                0,
                'SKI',
                date('Y-01-01'),
                date('Y-12-31'),
                0,
                $deptId
            ]));
            
            // Filter items by TRX_UID
            $detailItems = $items->where('TRX_UID', $document->TRX_UID)->values();
            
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

    public function getShipTo(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            // Get business partners using stored procedure
            $businessPartners = collect(DB::select("EXEC SP_Gridutama_BP ?", [1]));
            
            // Filter only active and apply search if provided
            if (!empty($search)) {
                $businessPartners = $businessPartners->filter(function($bp) use ($search) {
                    return $bp->Active == 1 && (
                        stripos($bp->Name, $search) !== false || 
                        stripos($bp->BP_Code, $search) !== false
                    );
                });
            } else {
                $businessPartners = $businessPartners->filter(function($bp) {
                    return $bp->Active == 1;
                });
            }
            
            // Get all results without limit
            $businessPartners = $businessPartners->values();
            
            return response()->json([
                'success' => true,
                'data' => $businessPartners
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getVehicles(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            // Get distinct vehicles from scan history
            $query = "SELECT DISTINCT VehicleNo 
                      FROM INV_sDET_ScanHistory 
                      WHERE VehicleNo IS NOT NULL AND VehicleNo <> ''";
            
            if (!empty($search)) {
                $query .= " AND VehicleNo LIKE ?";
                $vehicles = DB::select($query, ['%' . $search . '%']);
            } else {
                $vehicles = DB::select($query . " ORDER BY VehicleNo");
            }
            
            return response()->json([
                'success' => true,
                'data' => $vehicles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getDrivers(Request $request)
    {
        try {
            $search = $request->input('search', '');
            
            // Get drivers from V_HR_Driver view (filtered by DeptId = 2 and Active = 1)
            $query = "SELECT Id as EmployeeNo, DriverName as FullName FROM V_HR_Driver";
            
            if (!empty($search)) {
                $query .= " WHERE DriverName LIKE ?";
                $drivers = DB::select($query . " ORDER BY DriverName", ['%' . $search . '%']);
            } else {
                $drivers = DB::select($query . " ORDER BY DriverName");
            }
            
            return response()->json([
                'success' => true,
                'data' => $drivers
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
     * Includes both HR_mOrganization departments + FA_mPOGroup projects
     */
    public function getDepartments()
    {
        try {
            // Use V_HR_mOrganization VIEW (combines HR_mOrganization + FA_mPOGroup)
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
     * Search available stock for Material Issued using SP_Cari_StockRM
     * This will be used in Add/Edit form for item selection
     */
    public function searchStock(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $deptId = $request->input('dept_id', 0);
            $location = $request->input('location', 'SKI');
            $seriesNum = $request->input('series', 273); // 273 for Material Issued
            
            // Use SP_Cari_StockRM to search available stock
            $items = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                $search,
                $deptId,
                $location,
                $seriesNum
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
     * Will be used in Add/Edit form to auto-generate DocNo
     */
    public function generateDocNo(Request $request)
    {
        try {
            $transactionDate = $request->input('date', date('Y-m-d'));
            $seriesNum = $request->input('series', 273); // 273 for Material Issued
            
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

    public function export(Request $request)
    {
        $user = Session::get('user');
        
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');

        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $documents = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                $dateFrom,
                $dateTo,
                0,
                $deptId
            ]));

            if (!empty($search)) {
                $documents = $documents->filter(function($item) use ($search) {
                    return stripos($item->DocNo ?? '', $search) !== false || 
                           stripos($item->ReffNo ?? '', $search) !== false;
                });
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $spreadsheet->getProperties()
                ->setCreator("Inventory System")
                ->setTitle("Material Issued Report")
                ->setSubject("Material Issued")
                ->setDescription("Material Issued Report");

            $headers = ['Date', 'Document Series', 'Doc No', 'Reff No', 'Dept From', 'Dept To', 'Vehicle No', 'Driver', 'Ship To', 'Location', 'Remark', 'Status'];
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
            $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);
            $sheet->getRowDimension(1)->setRowHeight(25);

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
                $sheet->getStyle('A2:L' . $lastRow)->applyFromArray($dataStyle);
                
                for ($i = 2; $i <= $lastRow; $i++) {
                    if ($i % 2 == 0) {
                        $sheet->getStyle('A' . $i . ':L' . $i)->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F2F2F2');
                    }
                }
            }

            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $sheet->getColumnDimension('A')->setWidth(12);
            $sheet->getColumnDimension('B')->setWidth(35);
            $sheet->getColumnDimension('C')->setWidth(18);
            $sheet->getColumnDimension('D')->setWidth(18);
            $sheet->getColumnDimension('E')->setWidth(15);
            $sheet->getColumnDimension('F')->setWidth(15);
            $sheet->getColumnDimension('G')->setWidth(12);
            $sheet->getColumnDimension('H')->setWidth(15);
            $sheet->getColumnDimension('I')->setWidth(30);
            $sheet->getColumnDimension('J')->setWidth(12);
            $sheet->getColumnDimension('K')->setWidth(30);
            $sheet->getColumnDimension('L')->setWidth(15);

            // Generate filename
            $filename = 'Material_Issued_' . date('Y-m-d_His') . '.xlsx';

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
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDetailItems($trxUid)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            // Get detail items using grid 0 for detail
            $items = collect(DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                0, // grid 0 for detail items
                0,
                'SKI',
                date('Y-01-01'),
                date('Y-12-31'),
                0,
                $deptId
            ]));
            
            // Filter items by TRX_UID
            $detailItems = $items->where('TRX_UID', $trxUid)->values();
            
            return response()->json([
                'success' => true,
                'items' => $detailItems
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
