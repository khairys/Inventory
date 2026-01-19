<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\{Border, Fill, Alignment, NumberFormat};

// Material Stock Controller
class StockController extends Controller
{
    // Module ID untuk Material Stock (sesuaikan dengan database Anda)
    const MODULE_ID = 85; // Material Monitoring Stock
    
    // Index page
    public function index(Request $request)
    {
        // Check OPEN permission (VIEW action doesn't exist, use Open instead)
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access Material Stock module');
        }
        
        $user = Session::get('user');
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

    // Get stock data via AJAX
    public function getData(Request $request)
    {
        // Check OPEN permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view stock data'
            ], 403);
        }
        
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $stocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1,
                'SKI',
                $dateFrom,
                $dateTo,
                $nDeptId,
                0,
                1
            ]);
            
            $itemCodes = collect($stocks)->pluck('ItemCode')->filter()->unique()->toArray();
            
            $itemPrices = [];
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                $prices = DB::select("
                    SELECT ItemCode, ISNULL(BasePrice, 0) as BasePrice
                    FROM FA_ItemMasterData
                    WHERE ItemCode IN ($placeholders)
                ", $itemCodes);
                
                foreach ($prices as $price) {
                    $itemPrices[$price->ItemCode] = $price->BasePrice;
                }
            }
            
            $formattedStocks = collect($stocks)->map(function($stock) use ($itemPrices) {
                $itemCode = $stock->ItemCode ?? '';
                $basePrice = $itemPrices[$itemCode] ?? 0;
                $category = $stock->SubCategory ?? 'NoSpec';
                
                return (object) [
                    'ItemCode' => $itemCode,
                    'ItemName' => $stock->ItemName ?? '',
                    'Category' => $category,
                    'SubCategory' => '',
                    'Brand' => $stock->Brand ?? '',
                    'Unit' => $stock->UnitContent ?? 'PCS',
                    'BeginStock' => $stock->BeginContent ?? 0,
                    'Received' => $stock->ReceivedContent ?? 0,
                    'Issued' => $stock->IssuedContent ?? 0,
                    'EndStock' => $stock->EndStockContent ?? 0,
                    'BasePrice' => $basePrice,
                    'LastPO' => '',
                    'Subtotal' => ($stock->EndStockContent ?? 0) * $basePrice,
                    'PPN' => (($stock->EndStockContent ?? 0) * $basePrice) * 0.11,
                    'Total' => (($stock->EndStockContent ?? 0) * $basePrice) * 1.11,
                    'BeginStockPack' => $stock->BeginPack ?? 0,
                    'ReceivedPack' => $stock->ReceivedPack ?? 0,
                    'IssuedPack' => $stock->IssuedPack ?? 0,
                    'EndStockPack' => $stock->EndStockPack ?? 0,
                ];
            });
            
            $totals = [
                'count' => $formattedStocks->count(),
                'totalBeginStock' => $formattedStocks->sum('BeginStock'),
                'totalReceived' => $formattedStocks->sum('Received'),
                'totalIssued' => $formattedStocks->sum('Issued'),
                'totalEndStock' => $formattedStocks->sum('EndStock'),
                'subtotal' => $formattedStocks->sum('Subtotal'),
                'ppn' => $formattedStocks->sum('PPN'),
                'total' => $formattedStocks->sum('Total'),
            ];
            
            return response()->json([
                'success' => true,
                'data' => $formattedStocks,
                'totals' => $totals,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
        } catch (\Exception $e) {
            Log::error('Stock data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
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
        
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);
            
            $rawStocks = DB::select("EXEC SP_Gridutama_INV_MR_sSUMxx ?, ?, ?, ?, ?, ?, ?", [
                1, 'SKI', $dateFrom, $dateTo, $nDeptId, 0, 1
            ]);
            
            $itemCodes = collect($rawStocks)->pluck('ItemCode')->filter()->unique()->toArray();
            $itemPrices = [];
            
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                $prices = DB::select("
                    SELECT ItemCode, ISNULL(BasePrice, 0) as BasePrice
                    FROM FA_ItemMasterData
                    WHERE ItemCode IN ($placeholders)
                ", $itemCodes);
                
                foreach ($prices as $price) {
                    $itemPrices[$price->ItemCode] = $price->BasePrice;
                }
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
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
                $itemCode = $stock->ItemCode ?? '';
                $basePrice = $itemPrices[$itemCode] ?? 0;
                $category = $stock->SubCategory ?? 'NoSpec';
                $endStock = $stock->EndStockContent ?? 0;
                
                $sheet->setCellValue('A' . $row, $itemCode);
                $sheet->setCellValue('B' . $row, $stock->ItemName ?? '');
                $sheet->setCellValue('C' . $row, $category);
                $sheet->setCellValue('D' . $row, ''); // SubCategory kosong
                $sheet->setCellValue('E' . $row, $stock->Brand ?? '');
                $sheet->setCellValue('F' . $row, $stock->UnitContent ?? 'PCS');
                $sheet->setCellValue('G' . $row, $stock->BeginContent ?? 0);
                $sheet->setCellValue('H' . $row, $stock->ReceivedContent ?? 0);
                $sheet->setCellValue('I' . $row, $stock->IssuedContent ?? 0);
                $sheet->setCellValue('J' . $row, $endStock);
                $sheet->setCellValue('K' . $row, $basePrice);
                $sheet->setCellValue('L' . $row, ''); // LastPO kosong
                $sheet->setCellValue('M' . $row, $endStock * $basePrice); // Subtotal
                $sheet->setCellValue('N' . $row, $endStock * $basePrice * 1.11); // Total + PPN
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

    public function getStockCard(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view stock card data'
            ], 403);
        }
        
        try {
            $itemCode = $request->get('item_code');
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            
            if (empty($itemCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item code is required'
                ], 400);
            }
            
            // Stored procedure menerima parameter: ItemCode, dateFrom, dateUntil, nDeptId
            $stockCard = DB::select(
                "EXEC SP_Gridutama_INV_MR_KARTUSTOCK ?, ?, ?, ?", 
                [$itemCode, $dateFrom, $dateTo, $deptId]
            );
            
            $formattedData = collect($stockCard)->map(fn($item) => (object) [
                'DocNo' => $item->DocNo ?? '',
                'DocDate' => $item->DocDate ?? '',
                'QtyIn' => $item->QtyIn ?? 0,
                'QtyOut' => $item->QtyOut ?? 0,
                'Balance' => $item->Balance ?? 0,
                'CutOffIn' => $item->CutOffIn ?? '',
                'CutOffOut' => $item->CutOffOut ?? '',
                'TRX_UID' => $item->TRX_UID ?? '',
                'Remarks' => $item->Remarks ?? '',
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'itemCode' => $itemCode,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
        } catch (\Exception $e) {
            Log::error('Stock card error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getPriceHistory(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view price history'
            ], 403);
        }
        
        try {
            $itemCode = $request->get('item_code');
            $dateFrom = $request->get('date_from', date('Y-01-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            
            if (empty($itemCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item code is required'
                ], 400);
            }
            
            // Menggunakan stored procedure untuk price history
            $priceHistory = DB::select(
                "EXEC SP_Gridutama_INV_MR_PRICE ?, ?, ?, ?",
                [$itemCode, $dateFrom, $dateTo, $deptId]
            );
            
            $formattedData = collect($priceHistory)->map(fn($item) => (object) [
                'DocNo' => $item->DocNo ?? '',
                'TRX_Date' => $item->TRX_Date ?? '',
                'ItemCode' => $item->ItemCode ?? '',
                'ItemName' => $item->ItemName ?? '',
                'ItemPrice' => $item->ItemPrice ?? 0,
                'QtyPO' => $item->QtyPO ?? 0,
                'Uom' => $item->Uom ?? 'PCS',
                'SubTotalFinal' => $item->SubTotalFinal ?? 0,
                'Vendor' => $item->Vendor ?? '-'
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'itemCode' => $itemCode,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
        } catch (\Exception $e) {
            Log::error('Price history error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
