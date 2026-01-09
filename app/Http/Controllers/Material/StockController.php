<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment, NumberFormat};

/**
 * Material Stock Controller
 * Halaman monitoring dan laporan stok barang
 * 
 * Stored Procedures:
 * - List/Summary: SP_Gridutama_INV_MR_sSUMxx
 * - Dept List: V_HR_mOrganization
 * - Stock Card: SP_Gridutama_INV_MR_KARTUSTOCK (TODO)
 */
class StockController extends Controller
{
    /**
     * Menampilkan halaman utama Monitoring Stock
     * Load daftar departemen dari V_HR_mOrganization
     */
    public function index(Request $request)
    {
        $user = session('user');
        $dateFrom = $request->get('date_from', date('Y-m-01'));
        $dateTo = $request->get('date_to', date('Y-m-d'));
        $department = $request->get('department', 'ALL');
        
        $departments = DB::select(
            "SELECT Id, Department, Initial FROM V_HR_mOrganization 
             WHERE Department IS NOT NULL ORDER BY Department"
        );
        
        return view('material.stock', [
            'user' => $user,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'department' => $department,
            'departments' => $departments
        ]);
    }

    /**
     * Mengambil data stock summary via AJAX
     * Menggunakan SP: SP_Gridutama_INV_MR_sSUMxx
     * Parameters: @nGrid=1, @cLocation, @dateFrom, @dateUntil, @nDeptId, @DeptIdUser, @Cek=1
     */
    public function getData(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $stocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1,          // @nGrid: 1=stock per dept
                'SKI',      // @cLocation
                $dateFrom,  // @dateFrom
                $dateTo,    // @dateUntil
                $nDeptId,   // @nDeptId: 0=ALL
                0,          // @DeptIdUser
                1           // @Cek: 1=with price calc
            ]);
            
            $stocks = collect($stocks)->map(fn($stock) => (object) [
                'ItemCode' => $stock->ItemCode ?? '',
                'ItemName' => $stock->ItemName ?? '',
                'Category' => $stock->Category ?? '',
                'SubCategory' => $stock->SubCategory ?? '',
                'Brand' => $stock->Brand ?? '',
                'Unit' => $stock->UnitContent ?? 'PCS',
                'BeginStock' => $stock->BeginContent ?? 0,
                'Received' => $stock->ReceivedContent ?? 0,
                'Issued' => $stock->IssuedContent ?? 0,
                'EndStock' => $stock->EndStockContent ?? 0,
                'BasePrice' => $stock->ItemPrice ?? 0,
                'LastPO' => $stock->LastPO ?? '',
                'Subtotal' => $stock->SubtotalPrice ?? 0,
                'PPN' => $stock->PPN ?? 0,
                'Total' => $stock->TotalPrice ?? 0,
                'BeginStockPack' => $stock->BeginPack ?? 0,
                'ReceivedPack' => $stock->ReceivedPack ?? 0,
                'IssuedPack' => $stock->IssuedPack ?? 0,
                'EndStockPack' => $stock->EndStockPack ?? 0,
            ]);
            
            return response()->json(['success' => true, 'data' => $stocks]);
        } catch (\Exception $e) {
            Log::error('Stock data error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Export data stock ke Excel
     * Menggunakan SP: SP_Gridutama_INV_MR_sSUMxx dengan parameter yang sama
     */
    public function export(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $rawStocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1, 'SKI', $dateFrom, $dateTo, $nDeptId, 0, 1
            ]);

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Title section
            $sheet->mergeCells('A1:N1');
            $sheet->setCellValue('A1', 'Material Stock Report');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 16],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);

            $sheet->mergeCells('A2:N2');
            $departmentName = 'All Departments';
            if ($department !== 'ALL') {
                $deptInfo = DB::selectOne("SELECT Department FROM V_HR_mOrganization WHERE Id = ?", [$department]);
                $departmentName = $deptInfo->Department ?? "Department $department";
            }
            $sheet->setCellValue('A2', "Department: $departmentName | Period: $dateFrom to $dateTo");

            $sheet->mergeCells('A3:N3');
            
            // Headers
            $headers = ['Item Code', 'Item Name', 'Category', 'Sub Category', 'Brand', 'Unit', 
                       'Begin Stock', 'Received', 'Issued', 'End Stock', 
                       'Base Price', 'Last PO', 'Subtotal', 'Total'];
            foreach ($headers as $col => $header) {
                $sheet->setCellValue(chr(65 + $col) . '4', $header);
            }

            $sheet->getStyle('A4:N4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);

            $row = 5;
            foreach ($rawStocks as $stock) {
                $sheet->setCellValue('A' . $row, $stock->ItemCode ?? '');
                $sheet->setCellValue('B' . $row, $stock->ItemName ?? '');
                $sheet->setCellValue('C' . $row, $stock->Category ?? '');
                $sheet->setCellValue('D' . $row, $stock->SubCategory ?? '');
                $sheet->setCellValue('E' . $row, $stock->Brand ?? '');
                $sheet->setCellValue('F' . $row, $stock->UnitContent ?? 'PCS');
                $sheet->setCellValue('G' . $row, $stock->BeginContent ?? 0);
                $sheet->setCellValue('H' . $row, $stock->ReceivedContent ?? 0);
                $sheet->setCellValue('I' . $row, $stock->IssuedContent ?? 0);
                $sheet->setCellValue('J' . $row, $stock->EndStockContent ?? 0);
                $sheet->setCellValue('K' . $row, $stock->ItemPrice ?? 0);
                $sheet->setCellValue('L' . $row, $stock->LastPO ?? '');
                $sheet->setCellValue('M' . $row, $stock->SubtotalPrice ?? 0);
                $sheet->setCellValue('N' . $row, $stock->TotalPrice ?? 0);
                $row++;
            }

            $sheet->getStyle('K5:K' . ($row - 1))->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
            $sheet->getStyle('M5:N' . ($row - 1))->getNumberFormat()
                ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

            foreach (range('A', 'N') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Material_Stock_' . date('Ymd_His') . '.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
