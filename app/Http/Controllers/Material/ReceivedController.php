<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

/**
 * Material Received Controller
 * Halaman transaksi masuk barang (RMIN)
 */
class ReceivedController extends Controller
{
    public function index(Request $request)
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
            $receivedItems = $receivedItems->filter(fn($item) => 
                stripos($item->DocNo ?? '', $search) !== false || 
                stripos($item->RefNumber ?? '', $search) !== false
            );
        }

        return view('material.received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search'));
    }

    public function getDetails($trxUid)
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;
        
        $allDetails = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
        ));

        $details = $allDetails->filter(fn($item) => $item->TRX_UID === $trxUid)->values();

        return response()->json(['success' => true, 'details' => $details]);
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
}
