<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * Controller untuk halaman Dashboard
 * Menggunakan SP: SP_Gridutama_FGIN, SP_Gridutama_INV_sSUM
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan 3 widget:
     * 1. Daftar dokumen pending approval (SP_Gridutama_FGIN)
     * 2. Item dengan stok rendah (SP_Gridutama_INV_sSUM)
     * 3. Item paling banyak keluar bulan ini (query langsung)
     */
    public function index()
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;

        // ═══════════════════════════════════════════════════════════════════
        // 1. APPROVAL LIST DOKUMEN
        // ═══════════════════════════════════════════════════════════════════
        // Ambil semua dokumen dan filter yang masih pending
        $allDocuments = collect(DB::select(
            'EXEC SP_Gridutama_FGIN @nGrid=?, @nModuleId=?, @cLocation=?, @nDept=?, @nPeriode=?, @nDateFrom=?, @nDateTo=?',
            [1, 68, 'SKI', $deptId, 0, '2020-01-01', '2030-12-31']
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

        // ═══════════════════════════════════════════════════════════════════
        // 2. LOW STOCK ITEM LIST
        // ═══════════════════════════════════════════════════════════════════
        // Ambil data barang yang stoknya di bawah minimum
        try {
            $currentPeriod = (int)date('Ym');
            
            $allStocks = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [1, $currentPeriod, 0]);
            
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
            
            $stockMap = [];
            foreach ($allStocks as $stock) {
                $stockMap[$stock->ItemCode] = $stock->OnhandStock ?? 0;
            }
            
            $lowStockItems = collect($stockWithMinMax)
                ->map(function($item) use ($stockMap) {
                    $item->EndingStock = $stockMap[$item->ItemCode] ?? 0;
                    $item->StockPercentage = $item->MinStock > 0 
                        ? round(($item->EndingStock / $item->MinStock) * 100, 1)
                        : 100;
                    return $item;
                })
                ->filter(function($item) {
                    return $item->EndingStock < $item->MinStock;
                })
                ->sortBy('StockPercentage')
                ->take(10);
                
        } catch (\Exception $e) {
            Log::error('Error getting low stock items: ' . $e->getMessage());
            $lowStockItems = collect([]);
        }

        // ═══════════════════════════════════════════════════════════════════
        // 3. MOST OUTGOING ITEM THIS MONTH
        // ═══════════════════════════════════════════════════════════════════
        // Ambil data barang yang paling banyak keluar bulan ini
        try {
            $currentMonth = date('Y-m');
            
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
