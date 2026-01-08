<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;

        // ═══════════════════════════════════════════════════════════════════
        // 1. APPROVAL LIST DOKUMEN (Optimized with batch query)
        // ═══════════════════════════════════════════════════════════════════
        $allDocuments = collect(DB::select(
            'EXEC SP_Gridutama_FGIN @nGrid=?, @nModuleId=?, @cLocation=?, @nDept=?, @nPeriode=?, @nDateFrom=?, @nDateTo=?',
            [1, 68, 'SKI', $deptId, 0, '2020-01-01', '2030-12-31']
        ));
        
        // Filter pending documents first
        $pendingDocs = $allDocuments->filter(function($item) {
            return $item->LastDocStatus < 3; // Draft=1, Verified=2
        })->take(10);
        
        // Batch query untuk department names (avoid N+1 problem)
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
        
        // Map department names
        $pendingApprovals = $pendingDocs->map(function($item) use ($departments) {
            $item->DeptFrom = $departments[$item->DeptIdFrom] ?? 'No Dept';
            $item->DeptTo = $departments[$item->DeptIdTo] ?? 'OFFICE';
            return $item;
        });

        // ═══════════════════════════════════════════════════════════════════
        // 2. LOW STOCK ITEM LIST (Items below minimum stock level)
        // ═══════════════════════════════════════════════════════════════════
        try {
            $currentPeriod = (int)date('Ym'); // e.g., 202601
            
            // Get current stock from SP
            $allStocks = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [1, $currentPeriod, 0]);
            
            // Get items with min stock defined and current stock below minimum
            $stockWithMinMax = DB::select("
                SELECT 
                    m.ItemCode,
                    m.ItemName,
                    m.InvMinStock as MinStock,
                    m.InvMaxStock as MaxStock
                FROM FA_ItemMasterData m
                WHERE m.InventoryItem = 1 
                AND m.Active = 1
                AND m.InvMinStock > 0
                AND m.ItemCode IN (
                    SELECT ItemCode FROM FA_ItemMasterData 
                    WHERE InventoryItem=1 AND ItemGroup IN (3,4,5,6,8)
                )
            ");
            
            // Map current stock
            $stockMap = [];
            foreach ($allStocks as $stock) {
                $stockMap[$stock->ItemCode] = $stock->OnhandStock ?? 0;
            }
            
            // Find low stock items
            $lowStockItems = collect($stockWithMinMax)
                ->map(function($item) use ($stockMap) {
                    $item->EndingStock = $stockMap[$item->ItemCode] ?? 0;
                    $item->StockPercentage = $item->MinStock > 0 
                        ? round(($item->EndingStock / $item->MinStock) * 100, 1)
                        : 100;
                    return $item;
                })
                ->filter(function($item) {
                    return $item->EndingStock < $item->MinStock; // Below minimum
                })
                ->sortBy('StockPercentage') // Most critical first
                ->take(10);
                
        } catch (\Exception $e) {
            Log::error('Error getting low stock items: ' . $e->getMessage());
            $lowStockItems = collect([]);
        }

        // ═══════════════════════════════════════════════════════════════════
        // 3. MOST OUTGOING ITEM THIS MONTH (From INV_MR_Issued)
        // ═══════════════════════════════════════════════════════════════════
        try {
            $currentMonth = date('Y-m');
            
            // Get most issued items this month
            $mostIssuedItems = collect(DB::select("
                SELECT TOP 10
                    d.ItemCode,
                    COALESCE(m.ItemName, d.ItemCode) as ItemName,
                    SUM(d.QtyOut) as TotalQty,
                    COUNT(DISTINCT h.TRX_UID) as TransactionCount
                FROM INV_MR_IssuedDetail d
                INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                LEFT JOIN FA_ItemMasterData m ON d.ItemCode = m.ItemCode
                WHERE FORMAT(h.TRX_Date, 'yyyy-MM') = ?
                AND d.QtyOut > 0
                GROUP BY d.ItemCode, m.ItemName
                ORDER BY SUM(d.QtyOut) DESC
            ", [$currentMonth]));
            
            // If no data this month, get from last 30 days
            if ($mostIssuedItems->isEmpty()) {
                $mostIssuedItems = collect(DB::select("
                    SELECT TOP 10
                        d.ItemCode,
                        COALESCE(m.ItemName, d.ItemCode) as ItemName,
                        SUM(d.QtyOut) as TotalQty,
                        COUNT(DISTINCT h.TRX_UID) as TransactionCount
                    FROM INV_MR_IssuedDetail d
                    INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                    LEFT JOIN FA_ItemMasterData m ON d.ItemCode = m.ItemCode
                    WHERE h.TRX_Date >= DATEADD(day, -30, GETDATE())
                    AND d.QtyOut > 0
                    GROUP BY d.ItemCode, m.ItemName
                    ORDER BY SUM(d.QtyOut) DESC
                "));
            }
            
        } catch (\Exception $e) {
            Log::error('Error getting most issued items: ' . $e->getMessage());
            $mostIssuedItems = collect([]);
        }

        return view('pages.dashboard', compact('user', 'pendingApprovals', 'lowStockItems', 'mostIssuedItems'));
    }
}
