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

/** Controller untuk Material Stock */
class StockController extends Controller
{
    const MODULE_ID = 85;
    
    /** Tampilkan halaman utama */
    public function index(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            abort(403, 'You do not have permission to access Material Stock module');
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

    /** Ambil data stok */
    public function getData(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $nDeptId = ($department === 'ALL') ? 0 : intval($department);

            $stocks = [];
            
            // Try SP first
            try {
                $stocks = DB::select("CALL SP_Gridutama_INV_MR_sSUMxx(?, ?, ?, ?, ?, ?, ?)", [
                    1,
                    'SKI',
                    $dateFrom,
                    $dateTo,
                    $nDeptId,
                    0,
                    1
                ]);
            } catch (\Exception $spError) {
                Log::warning('SP_Gridutama_INV_MR_sSUMxx failed, using fallback query: ' . $spError->getMessage());
                $stocks = [];
            }
            
            // Fallback: direct query if SP returns empty or fails
            if (empty($stocks)) {
                $stocks = DB::select("
                    SELECT
                        m.ItemCode,
                        COALESCE(m.ItemName, m.ItemCode) as ItemName,
                        COALESCE(s.SpecDescription, 'GENERAL') as Brand,
                        COALESCE(u.Uom, 'PCS') as UnitContent,
                        COALESCE(recv.TotalReceived, 0) as ReceivedContent,
                        COALESCE(iss.TotalIssued, 0) as IssuedContent,
                        (COALESCE(recv.TotalReceived, 0) - COALESCE(iss.TotalIssued, 0)) as EndStockContent,
                        (COALESCE(recv.TotalReceived, 0) - COALESCE(iss.TotalIssued, 0)) as OnhandStock,
                        0 as BeginContent,
                        COALESCE(recvP.TotalReceivedPack, 0) as ReceivedPack,
                        COALESCE(issP.TotalIssuedPack, 0) as IssuedPack,
                        (COALESCE(recvP.TotalReceivedPack, 0) - COALESCE(issP.TotalIssuedPack, 0)) as EndStockPack,
                        0 as BeginPack,
                        COALESCE(m.InvMinStock, 0) as MinStock,
                        COALESCE(m.InvMaxStock, 0) as MaxStock,
                        m.ItemGroup as ItemGroup,
                        'General' as SubCategory
                    FROM FA_ItemMasterData m
                    LEFT JOIN FA_mSpec07 s ON m.Spec07 = s.Id
                    LEFT JOIN INV_mUOM u ON m.BaseUom = u.Id
                    LEFT JOIN (
                        SELECT rd.ItemCode,
                            SUM(rd.QtyTotal) as TotalReceived
                        FROM INV_MR_ReceiveDetail rd
                        INNER JOIN INV_MR_Receive r ON rd.TRX_UID = r.TRX_UID
                        WHERE r.LastDocStatus >= 2
                        AND r.TRX_Date BETWEEN ? AND ?
                        GROUP BY rd.ItemCode
                    ) recv ON m.ItemCode = recv.ItemCode
                    LEFT JOIN (
                        SELECT id.ItemCode,
                            SUM(id.QtyOut) as TotalIssued
                        FROM INV_MR_IssuedDetail id
                        INNER JOIN INV_MR_Issued i ON id.TRX_UID = i.TRX_UID
                        WHERE i.LastDocStatus >= 2
                        AND i.TRX_Date BETWEEN ? AND ?
                        GROUP BY id.ItemCode
                    ) iss ON m.ItemCode = iss.ItemCode
                    LEFT JOIN (
                        SELECT rd.ItemCode, SUM(COALESCE(rd.QtyPack, 0)) as TotalReceivedPack
                        FROM INV_MR_ReceiveDetail rd
                        INNER JOIN INV_MR_Receive r ON rd.TRX_UID = r.TRX_UID
                        WHERE r.LastDocStatus >= 2
                        AND r.TRX_Date BETWEEN ? AND ?
                        GROUP BY rd.ItemCode
                    ) recvP ON m.ItemCode = recvP.ItemCode
                    LEFT JOIN (
                        SELECT id.ItemCode, SUM(COALESCE(id.QtyPack, 0)) as TotalIssuedPack
                        FROM INV_MR_IssuedDetail id
                        INNER JOIN INV_MR_Issued i ON id.TRX_UID = i.TRX_UID
                        WHERE i.LastDocStatus >= 2
                        AND i.TRX_Date BETWEEN ? AND ?
                        GROUP BY id.ItemCode
                    ) issP ON m.ItemCode = issP.ItemCode
                    WHERE m.InventoryItem = 1
                    AND m.Active = 1
                    ORDER BY m.ItemCode
                ", [$dateFrom, $dateTo, $dateFrom, $dateTo, $dateFrom, $dateTo, $dateFrom, $dateTo]);
            }

            $itemCodes = collect($stocks)->pluck('ItemCode')->filter()->unique()->toArray();

            $itemPrices = [];
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                $prices = DB::select("
                    SELECT ItemCode, IFNULL(BasePrice, 0) as BasePrice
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
                    'ItemCode'     => $itemCode,
                    'ItemName'     => $stock->ItemName ?? '',
                    'Category'     => $category,
                    'SubCategory'  => '',
                    'Brand'        => $stock->Brand ?? '',
                    'Unit'         => $stock->UnitContent ?? 'PCS',
                    'BeginStock'   => $stock->BeginContent ?? 0,
                    'Received'     => $stock->ReceivedContent ?? 0,
                    'Issued'       => $stock->IssuedContent ?? 0,
                    'EndStock'     => $stock->EndStockContent ?? 0,
                    'BasePrice'    => $basePrice,
                    'LastPO'       => '',
                    'Subtotal'     => ($stock->EndStockContent ?? 0) * $basePrice,
                    'PPN'          => (($stock->EndStockContent ?? 0) * $basePrice) * 0.11,
                    'Total'        => (($stock->EndStockContent ?? 0) * $basePrice) * 1.11,
                    'BeginStockPack' => $stock->BeginPack ?? 0,
                    'ReceivedPack'   => $stock->ReceivedPack ?? 0,
                    'IssuedPack'     => $stock->IssuedPack ?? 0,
                    'EndStockPack'   => $stock->EndStockPack ?? 0,
                ];
            });

            $totals = [
                'count'          => $formattedStocks->count(),
                'totalBeginStock'=> $formattedStocks->sum('BeginStock'),
                'totalReceived'  => $formattedStocks->sum('Received'),
                'totalIssued'    => $formattedStocks->sum('Issued'),
                'totalEndStock'  => $formattedStocks->sum('EndStock'),
                'subtotal'       => $formattedStocks->sum('Subtotal'),
                'ppn'            => $formattedStocks->sum('PPN'),
                'total'          => $formattedStocks->sum('Total'),
            ];

            return response()->json([
                'success' => true,
                'data'    => $formattedStocks,
                'totals'  => $totals,
                'dateFrom'=> $dateFrom,
                'dateTo'  => $dateTo
            ]);
        } catch (\Exception $e) {
            Log::error('Stock data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function export(Request $request)
    {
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
            
            $rawStocks = DB::select("CALL SP_Gridutama_INV_MR_sSUMxx(?, ?, ?, ?, ?, ?, ?)", [
                1, 'SKI', $dateFrom, $dateTo, $nDeptId, 0, 1
            ]);
            
            $itemCodes = collect($rawStocks)->pluck('ItemCode')->filter()->unique()->toArray();
            $itemPrices = [];
            
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                $prices = DB::select("
                    SELECT ItemCode, IFNULL(BasePrice, 0) as BasePrice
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
                $sheet->setCellValue('D' . $row, '');
                $sheet->setCellValue('E' . $row, $stock->Brand ?? '');
                $sheet->setCellValue('F' . $row, $stock->UnitContent ?? 'PCS');
                $sheet->setCellValue('G' . $row, $stock->BeginContent ?? 0);
                $sheet->setCellValue('H' . $row, $stock->ReceivedContent ?? 0);
                $sheet->setCellValue('I' . $row, $stock->IssuedContent ?? 0);
                $sheet->setCellValue('J' . $row, $endStock);
                $sheet->setCellValue('K' . $row, $basePrice);
                $sheet->setCellValue('L' . $row, '');
                $sheet->setCellValue('M' . $row, $endStock * $basePrice);
                $sheet->setCellValue('N' . $row, $endStock * $basePrice * 1.11);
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

    /** Ambil data kartu stok */
    public function getStockCard(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view stock card data'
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
            
            $transactions = DB::select(
                "CALL SP_Gridutama_INV_MR_KARTUSTOCK(?, ?, ?, ?)",
                [$itemCode, $dateFrom, $dateTo, $deptId]
            );

            // Hitung running balance
            $balance = 0;
            $totalQtyIn = 0;
            $totalQtyOut = 0;

            $formattedData = collect($transactions)->map(function($item, $index) use (&$balance, &$totalQtyIn, &$totalQtyOut) {
                $qtyIn = floatval($item->QtyIN ?? 0);
                $qtyOut = floatval($item->QtyOUT ?? 0);

                $balance = $balance + $qtyIn - $qtyOut;
                $totalQtyIn += $qtyIn;
                $totalQtyOut += $qtyOut;

                return (object) [
                    'List' => $index + 1,
                    'DocNo' => $item->DocNo ?? '',
                    'DocDate' => $item->DocDate ?? '',
                    'TglEntry' => $item->TglEntry ?? '',
                    'QtyIN' => $qtyIn,
                    'QtyOUT' => $qtyOut,
                    'Balance' => $balance,
                    'CutOffIn' => $item->CutOffIn ?? '',
                    'CutOffOut' => $item->CutOffOut ?? ''
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'itemCode' => $itemCode,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'totals' => [
                    'qtyIn' => $totalQtyIn,
                    'qtyOut' => $totalQtyOut
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load stock card: ' . $e->getMessage()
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
            
            // Using stored procedure for price history
            $priceHistory = DB::select(
                "CALL SP_Gridutama_INV_MR_PRICE(?, ?, ?, ?)",
                [$itemCode, $dateFrom, $dateTo, $deptId]
            );
            
            $totalPrice = 0;
            $totalSubTotal = 0;
            
            $formattedData = collect($priceHistory)->map(function($item) use (&$totalPrice, &$totalSubTotal) {
                $price = $item->ItemPrice ?? 0;
                $subTotal = $item->SubTotalFinal ?? 0;
                $totalPrice += $price;
                $totalSubTotal += $subTotal;
                
                return (object) [
                    'DocNo' => $item->DocNo ?? '',
                    'TRX_Date' => $item->TRX_Date ?? '',
                    'ItemCode' => $item->ItemCode ?? '',
                    'ItemName' => $item->ItemName ?? '',
                    'ItemPrice' => $price,
                    'QtyPO' => $item->QtyPO ?? 0,
                    'Uom' => $item->Uom ?? 'PCS',
                    'SubTotalFinal' => $subTotal,
                    'Vendor' => $item->Vendor ?? '-'
                ];
            });
            
            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'itemCode' => $itemCode,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'totals' => [
                    'totalPrice' => $totalPrice,
                    'totalSubTotal' => $totalSubTotal
                ]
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
