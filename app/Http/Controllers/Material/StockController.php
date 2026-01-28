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

class StockController extends Controller
{
    const MODULE_ID = 85;
    
    // Display stock overview page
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

    // Get stock data for display
    public function getData(Request $request)
    {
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
            
            // Use SP_Gridutama_INV_MR_KARTUSTOCK as requested
            $transactions = DB::select(
                "EXEC SP_Gridutama_INV_MR_KARTUSTOCK ?, ?, ?, ?",
                [$itemCode, $dateFrom, $dateTo, $deptId]
            );

            // Calculate running balance from SP output to match desktop behavior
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
                "EXEC SP_Gridutama_INV_MR_PRICE ?, ?, ?, ?",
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

    /**
     * Get available actions for Material Stock based on user privileges
     * Calls SP_ZMODULE_ListActionGET to retrieve allowed actions
     */
    public function getAvailableActions(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? 0;
            $itemCode = $request->get('item_code');
            
            // Call SP to get actions based on user privileges
            $actions = DB::select("EXEC SP_ZMODULE_ListActionGET ?, ?", [
                self::MODULE_ID,  // ModuleId 85 for Material Stock
                $userId
            ]);
            
            // Get item stock info if itemCode provided
            $stockInfo = null;
            if ($itemCode) {
                $stockData = DB::selectOne("
                    SELECT ItemCode, OnhandStock, Ordered, OnPacking, Delivered
                    FROM INV_sSUM
                    WHERE ItemCode = ?
                ", [$itemCode]);
                $stockInfo = $stockData;
            }
            
            // Filter actions based on context (stock availability, etc.)
            $filteredActions = collect($actions)->map(function($action) use ($stockInfo, $userId) {
                $actionId = $action->IdAction ?? 0;
                $actionName = $this->getActionName($actionId);
                $enabled = true;
                $reason = '';
                
                // Apply business rules based on stock context
                switch ($actionId) {
                    case 1: // Open (View Detail) - Always enabled
                        break;
                    case 2: // Print (Export) - Check privilege
                        $enabled = can_perform_action(self::MODULE_ID, 'Print');
                        $reason = $enabled ? '' : 'No export permission';
                        break;
                    case 11: // Open Doc (View History) - Always enabled if can view
                        $enabled = can_perform_action(self::MODULE_ID, 'Open');
                        break;
                    case 7: // AppCEO - Not applicable for stock
                        $enabled = false;
                        $reason = 'Not applicable for inventory';
                        break;
                }
                
                // Check stock availability for transaction actions
                if ($stockInfo && in_array($actionId, [1, 2, 11])) {
                    $onhandStock = $stockInfo->OnhandStock ?? 0;
                    if ($onhandStock <= 0 && $actionId == 1) {
                        $reason = 'No stock available';
                    }
                }
                
                return [
                    'IdAction' => $actionId,
                    'ActionName' => $actionName,
                    'ActionIndex' => $action->ActionIndex ?? 0,
                    'Enabled' => $enabled,
                    'Reason' => $reason,
                    'Icon' => $this->getActionIcon($actionId),
                    'Class' => $this->getActionClass($actionId)
                ];
            })->filter(function($action) {
                // Only return relevant actions for stock module
                return in_array($action['IdAction'], [1, 2, 11]);
            })->values();
            
            return response()->json([
                'success' => true,
                'actions' => $filteredActions,
                'stockInfo' => $stockInfo
            ]);
            
        } catch (\Exception $e) {
            Log::error('Get available actions error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve available actions: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user has specific action privilege
     * Reusable helper function for privilege validation
     */
    private function checkActionPrivilege($actionName)
    {
        return can_perform_action(self::MODULE_ID, $actionName);
    }

    /**
     * View detailed stock information for specific item
     * Requires: Open action privilege
     */
    public function viewDetail(Request $request)
    {
        // Check privilege
        if (!$this->checkActionPrivilege('Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view stock details'
            ], 403);
        }
        
        try {
            $itemCode = $request->get('item_code');
            
            if (empty($itemCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item code is required'
                ], 400);
            }
            
            // Get item master data
            $itemData = DB::selectOne("
                SELECT 
                    ItemCode,
                    ItemName,
                    CAST(Spec07 as VARCHAR) as Brand,
                    ISNULL(BasePrice, 0) as BasePrice,
                    ItemGroup,
                    ItemType,
                    Description
                FROM FA_ItemMasterData
                WHERE ItemCode = ?
            ", [$itemCode]);
            
            // Get stock summary data
            $stockSummary = DB::selectOne("
                SELECT 
                    ItemCode,
                    Location,
                    OnhandStock,
                    Ordered,
                    OnPacking,
                    Delivered,
                    AvailableStock,
                    ReservedStock
                FROM INV_sSUM
                WHERE ItemCode = ?
            ", [$itemCode]);
            
            // Get lot details
            $lotDetails = DB::select("
                SELECT 
                    LineUID,
                    DocNo,
                    ItemCode,
                    LotNumberComplete,
                    QtyOnHand,
                    Location,
                    LineRemark,
                    ExpiredDate
                FROM INV_sDET
                WHERE ItemCode = ? AND QtyOnHand > 0
                ORDER BY ExpiredDate, LotNumberComplete
            ", [$itemCode]);
            
            return response()->json([
                'success' => true,
                'itemData' => $itemData,
                'stockSummary' => $stockSummary,
                'lotDetails' => $lotDetails
            ]);
            
        } catch (\Exception $e) {
            Log::error('View stock detail error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve stock details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View stock transaction history for specific item
     * Requires: Open action privilege
     */
    public function viewHistory(Request $request)
    {
        // Check privilege
        if (!$this->checkActionPrivilege('Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view stock history'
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
            
            // Get transaction history from INV_sDET
            $history = DB::select("
                SELECT 
                    d.LineUID,
                    d.DocNo,
                    d.ItemCode,
                    i.ItemName,
                    d.LotNumberComplete,
                    d.QtyOnHand,
                    d.Location,
                    d.LineRemark,
                    d.CreatedDate,
                    d.CreatedBy,
                    u.NamaUser as CreatedByName
                FROM INV_sDET d
                LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                LEFT JOIN V_HR_mUser u ON d.CreatedBy = u.UserId
                WHERE d.ItemCode = ?
                AND d.CreatedDate BETWEEN ? AND ?
                ORDER BY d.CreatedDate DESC
            ", [$itemCode, $dateFrom, $dateTo]);
            
            return response()->json([
                'success' => true,
                'data' => $history,
                'itemCode' => $itemCode,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ]);
            
        } catch (\Exception $e) {
            Log::error('View history error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve transaction history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export stock data with advanced filtering
     * Requires: Print action privilege
     */
    public function exportStockAdvanced(Request $request)
    {
        // Check privilege
        if (!$this->checkActionPrivilege('Print')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to export stock data'
            ], 403);
        }
        
        try {
            $itemCode = $request->get('item_code');
            $category = $request->get('category', 'ALL');
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $includeZeroStock = $request->get('include_zero_stock', false);
            
            // Build query based on filters
            $query = "
                SELECT 
                    s.ItemCode,
                    i.ItemName,
                    CAST(i.Spec07 as VARCHAR) as Brand,
                    s.Location,
                    s.OnhandStock,
                    s.Ordered,
                    s.OnPacking,
                    s.Delivered,
                    s.AvailableStock,
                    i.BasePrice,
                    (s.OnhandStock * i.BasePrice) as TotalValue
                FROM INV_sSUM s
                LEFT JOIN FA_ItemMasterData i ON s.ItemCode = i.ItemCode
                WHERE 1=1
            ";
            
            $params = [];
            
            if ($itemCode) {
                $query .= " AND s.ItemCode = ?";
                $params[] = $itemCode;
            }
            
            if (!$includeZeroStock) {
                $query .= " AND s.OnhandStock > 0";
            }
            
            $query .= " ORDER BY s.ItemCode";
            
            $stockData = DB::select($query, $params);
            
            // Create Excel file
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            
            // Headers
            $sheet->setCellValue('A1', 'Material Stock Export');
            $sheet->mergeCells('A1:K1');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'size' => 16],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]);
            
            $sheet->setCellValue('A2', "Export Date: " . date('Y-m-d H:i:s'));
            $sheet->mergeCells('A2:K2');
            
            $headers = ['Item Code', 'Item Name', 'Brand', 'Location', 'On Hand', 
                       'Ordered', 'On Packing', 'Delivered', 'Available', 'Price', 'Total Value'];
            foreach ($headers as $col => $header) {
                $sheet->setCellValue(chr(65 + $col) . '4', $header);
            }
            
            $sheet->getStyle('A4:K4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
            ]);
            
            $row = 5;
            foreach ($stockData as $stock) {
                $sheet->setCellValue('A' . $row, $stock->ItemCode ?? '');
                $sheet->setCellValue('B' . $row, $stock->ItemName ?? '');
                $sheet->setCellValue('C' . $row, $stock->Brand ?? '');
                $sheet->setCellValue('D' . $row, $stock->Location ?? '');
                $sheet->setCellValue('E' . $row, $stock->OnhandStock ?? 0);
                $sheet->setCellValue('F' . $row, $stock->Ordered ?? 0);
                $sheet->setCellValue('G' . $row, $stock->OnPacking ?? 0);
                $sheet->setCellValue('H' . $row, $stock->Delivered ?? 0);
                $sheet->setCellValue('I' . $row, $stock->AvailableStock ?? 0);
                $sheet->setCellValue('J' . $row, $stock->BasePrice ?? 0);
                $sheet->setCellValue('K' . $row, $stock->TotalValue ?? 0);
                $row++;
            }
            
            // Auto-size columns
            foreach (range('A', 'K') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
            
            // Log export action
            Log::info('Stock data exported', [
                'user_id' => Session::get('user')['UserId'] ?? 0,
                'module_id' => self::MODULE_ID,
                'action' => 'Export',
                'filters' => $request->all()
            ]);
            
            $writer = new Xlsx($spreadsheet);
            $filename = 'Stock_Export_' . date('Ymd_His') . '.xlsx';
            
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment;filename=\"$filename\"");
            header('Cache-Control: max-age=0');
            
            $writer->save('php://output');
            exit;
            
        } catch (\Exception $e) {
            Log::error('Export stock error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to export stock data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get action name based on IdAction
     */
    private function getActionName($idAction)
    {
        $actionNames = [
            0 => 'No Action',
            1 => 'Open',
            2 => 'Print',
            3 => 'AppDept',
            4 => 'AppGM',
            5 => 'AppFin',
            6 => 'Posting',
            7 => 'AppCEO',
            8 => 'Activation',
            9 => 'Revision',
            10 => 'Cancel',
            11 => 'Open Doc',
            12 => 'Re-Print',
            13 => 'Re-Process',
            14 => 'App/Sign',
            15 => 'UnApprove',
            16 => 'Invoiced'
        ];
        
        return $actionNames[$idAction] ?? 'Unknown';
    }

    /**
     * Get icon class for action
     */
    private function getActionIcon($idAction)
    {
        $icons = [
            1 => 'eye',           // Open/View
            2 => 'download',      // Print/Export
            11 => 'clock',        // History
            7 => 'check-circle'   // Approve
        ];
        
        return $icons[$idAction] ?? 'circle';
    }

    /**
     * Get CSS class for action button
     */
    private function getActionClass($idAction)
    {
        $classes = [
            1 => 'btn-primary',    // Open - Blue
            2 => 'btn-success',    // Export - Green
            11 => 'btn-info',      // History - Cyan
            7 => 'btn-warning'     // Approve - Yellow
        ];
        
        return $classes[$idAction] ?? 'btn-secondary';
    }
}
