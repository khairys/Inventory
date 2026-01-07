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

        // Menghitung periode dalam format YYYYMM
        $periode = (int) date('Ym', strtotime($dateFrom));
        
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

        return view('pages.item-received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search'));
    }

    public function getDetails($trxUid)
    {
        $user = Session::get('user');
        
        // Menggunakan SP_Gridutama_RMIN dengan @nGrid=0 untuk mendapatkan detail items
        // Menggunakan parameter yang lebih luas untuk memastikan data ditemukan
        
        $deptId = $user['DeptId'] ?? 14; // Default ke 14 jika tidak ada
        
        // Gunakan range tahun yang lebar untuk memastikan data ditemukan
        $allDetails = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
        ));

        // Filter berdasarkan TRX_UID yang spesifik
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

        // Create new Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set document properties
        $spreadsheet->getProperties()
            ->setCreator("Inventory System")
            ->setTitle("Material Received Report")
            ->setSubject("Material Received")
            ->setDescription("Material Received Report");

        // Set header row
        $headers = ['Date', 'Doc Series', 'Doc No', 'Doc References', 'Dept From', 'Dept To', 'Operator', 'Status', 'Remarks'];
        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $column++;
        }

        // Style header row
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
        
        // Set header row height
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Fill data rows
        $row = 2;
        foreach ($receivedItems as $item) {
            // Get department names
            $deptFrom = 'N/A';
            $deptTo = 'OFFICE';
            
            if ($item->DeptIdFrom) {
                $dept = DB::selectOne("SELECT Department FROM HR_mOrganization WHERE Id = ?", [$item->DeptIdFrom]);
                $deptFrom = $dept->Department ?? 'N/A';
            }
            
            if ($item->DeptIdTo) {
                $dept = DB::selectOne("SELECT Department FROM HR_mOrganization WHERE Id = ?", [$item->DeptIdTo]);
                $deptTo = $dept->Department ?? 'OFFICE';
            }
            
            // Status text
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

        // Apply borders to all data cells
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
            
            // Apply zebra stripes for better readability
            for ($i = 2; $i <= $lastRow; $i++) {
                if ($i % 2 == 0) {
                    $sheet->getStyle('A' . $i . ':I' . $i)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F2F2F2');
                }
            }
        }

        // Auto-size columns
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Set minimum column widths
        $sheet->getColumnDimension('A')->setWidth(12); // Date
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

        // Create writer and output file
        $writer = new Xlsx($spreadsheet);
        
        // Set headers for download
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
}
