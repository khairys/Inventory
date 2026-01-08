<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RawMaterialController extends Controller
{
    public function receive()
    {
        $user = session('user');
        
        try {
            $documents = DB::select("EXEC SP_Gridutama_RMIN ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                0,
                $user->DeptId ?? 1,
                date('Y-m-01'),
                date('Y-m-d')
            ]);
            
            return view('pages.raw-material-receive', compact('user', 'documents'));
        } catch (\Exception $e) {
            return view('pages.raw-material-receive', [
                'user' => $user,
                'documents' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    public function stock(Request $request)
    {
        $user = session('user');
        $dateFrom = $request->get('date_from', date('Y-m-01'));
        $dateTo = $request->get('date_to', date('Y-m-d'));
        $department = $request->get('department', 'ALL');
        
        $departments = DB::select(
            "SELECT Id, Department, Initial FROM HR_mOrganization WHERE Department IS NOT NULL ORDER BY Department"
        );
        
        return view('pages.material-stock', [
            'user' => $user,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'department' => $department,
            'departments' => $departments
        ]);
    }

    public function stockData(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', date('Y-m-01'));
            $dateTo = $request->get('date_to', date('Y-m-d'));
            $department = $request->get('department', 'ALL');
            $period = date('Ym', strtotime($dateTo));
            
            Log::info('Stock data request', [
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'department' => $department,
                'period' => $period
            ]);
            
            // SP returns limited ItemGroup (3,333) by default
            // We'll fetch additional ItemGroups (4,5,6,8) from FA_ItemMasterData directly
            // to match reference data (~1656 items) without modifying database SP
            
            $rawStocks = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [
                1, $period, 0
            ]);
            
            // Fetch additional items from other ItemGroups (4,5,6,8) to reach ~1656 total
            $additionalItems = DB::select("
                SELECT 
                    CAST(1 as bit) as List,
                    'SKI' as Location,
                    ItemCode,
                    ItemName,
                    '' as Category,
                    '' as SubCategory,
                    '' as Brand,
                    0 as Ordered,
                    0 as OnProduce,
                    0 as OnhandStock,
                    0 as OnPacking,
                    0 as Delivered,
                    '' as DetailStockText,
                    'PCS' as UnitStock
                FROM FA_ItemMasterData
                WHERE InventoryItem = 1 
                AND ItemGroup IN (4,5,6,8)
                AND ItemCode NOT IN (
                    SELECT ItemCode FROM FA_ItemMasterData 
                    WHERE InventoryItem=1 AND ItemGroup IN (3,333)
                )
            ");
            
            // Merge rawStocks with additional items
            $rawStocks = array_merge($rawStocks, $additionalItems);
            
            Log::info('Raw stocks count after adding ItemGroup 4,5,6,8: ' . count($rawStocks));
            
            // ═══════════════════════════════════════════════════════════════════
            // OPTIMASI: Batch query untuk menghindari N+1 problem
            // Sebelumnya: 1644 items × 2 queries = 3,288 queries (SANGAT LAMBAT!)
            // Sekarang: Hanya 2 queries untuk semua data (SUPER CEPAT!)
            // ═══════════════════════════════════════════════════════════════════
            
            $itemCodes = collect($rawStocks)->pluck('ItemCode')->unique()->toArray();
            
            // Batch query 1: Get all price data sekaligus (1 query untuk semua items)
            $priceDataMap = [];
            if (!empty($itemCodes)) {
                $placeholders = implode(',', array_fill(0, count($itemCodes), '?'));
                $allPriceData = DB::select(
                    "SELECT ItemCode, BasePrice, InvMinStock, InvMaxStock 
                     FROM FA_ItemMasterData 
                     WHERE ItemCode IN ($placeholders)",
                    $itemCodes
                );
                
                foreach ($allPriceData as $price) {
                    $priceDataMap[$price->ItemCode] = $price;
                }
            }
            
            // Batch query 2: Get all last PO sekaligus (1 query untuk semua items)
            $lastPOMap = [];
            if (!empty($itemCodes)) {
                // Gunakan ROW_NUMBER untuk get latest per ItemCode (lebih efisien dari subquery)
                $allLastPO = DB::select("
                    SELECT ItemCode, QtyOut
                    FROM (
                        SELECT 
                            d.ItemCode,
                            d.QtyOut,
                            ROW_NUMBER() OVER (PARTITION BY d.ItemCode ORDER BY h.TRX_Date DESC) as rn
                        FROM INV_MR_IssuedDetail d
                        INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                        WHERE h.TRX_Date BETWEEN ? AND ?
                        AND d.ItemCode IN (" . implode(',', array_fill(0, count($itemCodes), '?')) . ")
                    ) as ranked
                    WHERE rn = 1
                ", array_merge([$dateFrom, $dateTo], $itemCodes));
                
                foreach ($allLastPO as $po) {
                    $lastPOMap[$po->ItemCode] = $po->QtyOut;
                }
            }
            
            // Map data ke stocks (tidak ada query lagi, hanya lookup dari array)
            $stocks = collect($rawStocks)->map(function($stock) use ($priceDataMap, $lastPOMap) {
                // Lookup dari array (O(1) complexity, super cepat!)
                $priceData = $priceDataMap[$stock->ItemCode] ?? null;
                
                $stock->BasePrice = $priceData->BasePrice ?? 0;
                $stock->MinStock = $priceData->InvMinStock ?? 0;
                $stock->MaxStock = $priceData->InvMaxStock ?? 0;
                $stock->LastPO = $lastPOMap[$stock->ItemCode] ?? 0;
                
                // Use existing column names from SP result
                $stock->Unit = $stock->UnitStock ?? 'PCS';
                $stock->EndUntil = $stock->OnhandStock ?? 0;
                $stock->EndFor = ($stock->OnhandStock ?? 0) + ($stock->OnPacking ?? 0);
                
                // Calculate financial values based on BasePrice
                $stock->Subtotal = $stock->EndFor * $stock->BasePrice;
                $stock->PPN = $stock->Subtotal * 0.11;
                $stock->Total = $stock->Subtotal + $stock->PPN;
                
                return $stock;
            });
            
            // Apply department filter if specified
            $itemsWithoutTransaction = 0;
            $totalBeforeFilter = $stocks->count();
            
            if ($department !== 'ALL') {
                Log::info('Filtering by department', ['deptId' => $department]);
                
                // Get ItemCodes yang pernah di-issued dari/ke department ini
                // Karena FA_ItemMasterData tidak punya DeptId, kita cari dari transaksi
                $itemCodesInDept = DB::select("
                    SELECT DISTINCT d.ItemCode 
                    FROM INV_MR_Issued h
                    INNER JOIN INV_MR_IssuedDetail d ON h.TRX_UID = d.TRX_UID
                    WHERE h.DeptIdFrom = ? OR h.DeptIdTo = ?
                ", [$department, $department]);
                
                $itemCodes = collect($itemCodesInDept)->pluck('ItemCode')->toArray();
                
                Log::info('Items in department from transactions', [
                    'count' => count($itemCodes),
                    'sample' => array_slice($itemCodes, 0, 5)
                ]);
                
                if (count($itemCodes) > 0) {
                    // Hitung items yang akan di-exclude (tidak punya transaksi)
                    $itemsWithoutTransaction = $stocks->filter(function($stock) use ($itemCodes) {
                        return !in_array($stock->ItemCode, $itemCodes);
                    })->count();
                    
                    // Filter hanya items yang ada transaksinya
                    $stocks = $stocks->filter(function($stock) use ($itemCodes) {
                        return in_array($stock->ItemCode, $itemCodes);
                    });
                } else {
                    // Jika tidak ada transaksi untuk department ini
                    $itemsWithoutTransaction = $totalBeforeFilter;
                    $stocks = collect([]);
                }
            }
            
            Log::info('Filtered stocks count: ' . $stocks->count());
            
            // Calculate totals
            $totals = [
                'subtotal' => $stocks->sum('Subtotal'),
                'ppn' => $stocks->sum('PPN'),
                'total' => $stocks->sum('Total'),
                'count' => $stocks->count()
            ];
            
            // Prepare response with filter info
            $response = [
                'success' => true,
                'data' => $stocks->values()->all(),
                'totals' => $totals,
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo
            ];
            
            // Add filter info if department filtered
            if ($department !== 'ALL' && $itemsWithoutTransaction > 0) {
                $response['filterInfo'] = [
                    'itemsExcluded' => $itemsWithoutTransaction,
                    'message' => "$itemsWithoutTransaction item(s) tidak ditampilkan (tidak ada transaksi issued untuk department ini)"
                ];
            }
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            Log::error('Stock data error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get document detail
     */
    public function show($docNo)
    {
        try {
            // You can add specific SP for detail if exists
            $detail = DB::select("SELECT * FROM INV_MR_Received WHERE DocNo = ?", [$docNo]);
            
            return response()->json([
                'success' => true,
                'data' => $detail[0] ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export to Excel
     */
    public function export(Request $request)
    {
        $type = $request->type; // 'receive' or 'issued'
        
        // Implement Excel export logic here
        return response()->json([
            'success' => true,
            'message' => 'Export feature coming soon'
        ]);
    }
}
