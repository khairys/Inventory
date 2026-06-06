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
            // Calculate actual stock directly from receive/issued transactions
            // Stock = Total Received - Total Issued (across all time)
            $stockData = DB::select("
                SELECT
                    m.ItemCode,
                    m.ItemName,
                    COALESCE(m.InvMinStock, 0) as MinStock,
                    COALESCE(m.InvMaxStock, 0) as MaxStock,
                    COALESCE(recv.TotalReceived, 0) as TotalReceived,
                    COALESCE(iss.TotalIssued, 0) as TotalIssued,
                    (COALESCE(recv.TotalReceived, 0) - COALESCE(iss.TotalIssued, 0)) as EndingStock
                FROM FA_ItemMasterData m
                LEFT JOIN (
                    SELECT rd.ItemCode, SUM(rd.QtyTotal) as TotalReceived
                    FROM INV_MR_ReceiveDetail rd
                    INNER JOIN INV_MR_Receive r ON rd.TRX_UID = r.TRX_UID
                    WHERE r.LastDocStatus >= 2
                    GROUP BY rd.ItemCode
                ) recv ON m.ItemCode = recv.ItemCode
                LEFT JOIN (
                    SELECT id.ItemCode, SUM(id.QtyOut) as TotalIssued
                    FROM INV_MR_IssuedDetail id
                    INNER JOIN INV_MR_Issued i ON id.TRX_UID = i.TRX_UID
                    WHERE i.LastDocStatus >= 2
                    GROUP BY id.ItemCode
                ) iss ON m.ItemCode = iss.ItemCode
                WHERE m.InventoryItem = 1
                AND m.Active = 1
                AND m.InvMinStock > 0
                ORDER BY m.ItemCode
            ");

            $lowStockItems = collect($stockData)
                ->map(function($item) {
                    $item->StockPercentage = round(($item->EndingStock / $item->MinStock) * 100, 1);
                    $item->IsLowStock = $item->EndingStock < $item->MinStock;
                    return $item;
                })
                ->filter(function($item) {
                    // Include ALL items below min stock (including 0 stock)
                    return $item->IsLowStock;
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
