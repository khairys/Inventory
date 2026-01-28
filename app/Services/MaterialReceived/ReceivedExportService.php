<?php

namespace App\Services\MaterialReceived;

use App\Services\MaterialReceived\Contracts\ReceivedExportServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment};

/**
 * Received Export Service
 * Handles Excel export functionality for Material Received
 */
class ReceivedExportService implements ReceivedExportServiceInterface
{
    const MODULE_ID = 83;

    /**
     * Export received items to Excel
     *
     * @param array $filters
     * @return void
     */
    public function exportToExcel(array $filters): void
    {
        $user = Session::get('user');
        
        $periode = Session::get('selected_period');
        if (!$periode) {
            $periode = (int) date('Ym');
        }
        $periode = (int) $periode;
        
        $dateFromInput = $filters['date_from'] ?? null;
        $dateToInput = $filters['date_to'] ?? null;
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
        
        $search = $filters['search'] ?? '';
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, self::MODULE_ID, 'SKI', $periodeParam, $deptId, $dateFrom, $dateTo]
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
            $deptFrom = $this->getDepartmentName($item->DeptIdFrom);
            $deptTo = $this->getDepartmentName($item->DeptIdTo);
            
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

    /**
     * Get department name by ID
     *
     * @param int|null $deptId
     * @return string
     */
    protected function getDepartmentName(?int $deptId): string
    {
        if (!$deptId) {
            return 'N/A';
        }
        
        $dept = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$deptId]);
        return $dept->Department ?? 'N/A';
    }
}
