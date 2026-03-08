<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/** Controller untuk Dashboard */
class DashboardController extends Controller
{
    /** Tampilkan halaman dashboard */
    public function index()
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;
        $currentPeriod = (int)date('Ym'); // e.g., 202601

        // FIXED: Menggunakan SP_Gridutama_RMIN (Module 83) yang benar
        // Module 68 (SP_Gridutama_FGIN) adalah legacy dan tidak konsisten dengan sistem
        $allDocuments = collect(DB::select(
            'CALL SP_Gridutama_RMIN(?, ?, ?, ?, ?, ?, ?)',
            [1, 83, 'SKI', $currentPeriod, $deptId, date('Y-m-01'), date('Y-m-d')]
        ));
        
        $pendingDocs = $allDocuments->filter(function($item) {
            return $item->LastDocStatus < 3;
        })->take(10);
        
        $deptIds = $pendingDocs->pluck('DeptIdFrom')
            ->merge($pendingDocs->pluck('DeptIdTo'))
            ->unique()
            ->filter()
            ->values()
            ->toArray();
        
        $departments = [];
        if (!empty($deptIds)) {
            $placeholders = implode(',', array_fill(0, count($deptIds), '?'));
            $deptData = DB::select(
                "SELECT Id, Department FROM HR_mOrganization WHERE Id IN ($placeholders)",
                $deptIds
            );
            
            foreach ($deptData as $dept) {
                $departments[$dept->Id] = $dept->Department;
            }
        }
        
        $pendingApprovals = $pendingDocs->map(function($item) use ($departments) {
            $item->DeptFrom = $departments[$item->DeptIdFrom] ?? 'No Dept';
            $item->DeptTo = $departments[$item->DeptIdTo] ?? 'OFFICE';
            return $item;
        });

        try {
            $currentPeriod = (int)date('Ym');
            
            $allStocks = DB::select("CALL SP_Gridutama_INV_sSUM(?, ?, ?)", [1, $currentPeriod, 0]);
            
            $itemMasterData = DB::select("
                SELECT 
                    m.ItemCode,
                    m.ItemName,
                    COALESCE(m.InvMinStock, 0) as MinStock,
                    COALESCE(m.InvMaxStock, 0) as MaxStock
                FROM FA_ItemMasterData m
                WHERE m.InventoryItem = 1 
                AND m.Active = 1
                AND m.ItemCode IN (
                    SELECT ItemCode FROM FA_ItemMasterData 
                    WHERE InventoryItem=1 AND ItemGroup IN (3,4,5,6,8)
                )
            ");
            
            $stockMap = [];
            foreach ($allStocks as $stock) {
                $stockMap[$stock->ItemCode] = $stock->OnhandStock ?? 0;
            }
            
            $lowStockItems = collect($itemMasterData)
                ->map(function($item) use ($stockMap) {
                    $item->EndingStock = $stockMap[$item->ItemCode] ?? 0;
                    
                    if ($item->MinStock > 0) {
                        $item->StockPercentage = round(($item->EndingStock / $item->MinStock) * 100, 1);
                        $item->IsLowStock = $item->EndingStock < $item->MinStock;
                    } else {
                        $threshold = 100;
                        $item->MinStock = $threshold;
                        $item->StockPercentage = round(($item->EndingStock / $threshold) * 100, 1);
                        $item->IsLowStock = $item->EndingStock < $threshold;
                    }
                    
                    return $item;
                })
                ->filter(function($item) {
                    return $item->IsLowStock && $item->EndingStock > 0;
                })
                ->sortBy('StockPercentage')
                ->take(10);
                
        } catch (\Exception $e) {
            Log::error('Error getting low stock items: ' . $e->getMessage());
            $lowStockItems = collect([]);
        }

        try {
            $currentMonth = date('Y-m');
            
            $mostIssuedItems = collect(DB::select("
                SELECT
                    d.ItemCode,
                    COALESCE(m.ItemName, d.ItemCode) as ItemName,
                    SUM(d.QtyOut) as TotalQty,
                    COUNT(DISTINCT h.TRX_UID) as TransactionCount
                FROM INV_MR_IssuedDetail d
                INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                LEFT JOIN FA_ItemMasterData m ON d.ItemCode = m.ItemCode
                WHERE DATE_FORMAT(h.TRX_Date, '%Y-%m') = ?
                AND d.QtyOut > 0
                GROUP BY d.ItemCode, m.ItemName
                ORDER BY SUM(d.QtyOut) DESC
                LIMIT 10
            ", [$currentMonth]));
            
            if ($mostIssuedItems->isEmpty()) {
                $mostIssuedItems = collect(DB::select("
                    SELECT
                        d.ItemCode,
                        COALESCE(m.ItemName, d.ItemCode) as ItemName,
                        SUM(d.QtyOut) as TotalQty,
                        COUNT(DISTINCT h.TRX_UID) as TransactionCount
                    FROM INV_MR_IssuedDetail d
                    INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                    LEFT JOIN FA_ItemMasterData m ON d.ItemCode = m.ItemCode
                    WHERE h.TRX_Date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    AND d.QtyOut > 0
                    GROUP BY d.ItemCode, m.ItemName
                    ORDER BY SUM(d.QtyOut) DESC
                    LIMIT 10
                "));
            }
            
            // Hitung persentase berdasarkan total quantity
            $totalQty = $mostIssuedItems->sum('TotalQty');
            
            if ($totalQty > 0) {
                $mostIssuedItems = $mostIssuedItems->map(function($item) use ($totalQty) {
                    $item->Percentage = round(($item->TotalQty / $totalQty) * 100, 1);
                    return $item;
                });
            } else {
                $mostIssuedItems = $mostIssuedItems->map(function($item) {
                    $item->Percentage = 0;
                    return $item;
                });
            }
            
        } catch (\Exception $e) {
            Log::error('Error getting most issued items: ' . $e->getMessage());
            $mostIssuedItems = collect([]);
        }

        return view('pages.dashboard', compact('user', 'pendingApprovals', 'lowStockItems', 'mostIssuedItems'));
    }
}
