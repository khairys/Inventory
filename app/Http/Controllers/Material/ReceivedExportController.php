<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

/**
 * ReceivedExportController
 * 
 * Handle export operations untuk Material Received module
 * Dipisahkan dari ReceivedController untuk mengurangi kompleksitas
 */
class ReceivedExportController extends Controller
{
    const MODULE_ID = 83;
    
    /**
     * Export Material Received data to Excel
     * 
     * @param Request $request
     * @return void (outputs Excel file)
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
}
