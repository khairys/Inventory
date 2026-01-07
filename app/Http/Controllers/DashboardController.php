<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Session::get('user');

        $pendingApprovals = collect(DB::select("
            SELECT TOP 10 
                DocNo, 
                TRX_Date, 
                LastDocStatus,
                Remarks,
                CreatedDate
            FROM INV_FGReceive 
            WHERE LastDocStatus < 3
            ORDER BY CreatedDate DESC
        "));

        $lowStockItems = collect(DB::select("
            SELECT TOP 10 
                s.ItemCode,
                i.ItemName,
                s.EndingStock,
                s.Location
            FROM INV_sSUMPER s
            LEFT JOIN FA_ItemMasterData i ON s.ItemCode = i.ItemCode
            WHERE s.EndingStock < 10 
            AND s.EndingStock > 0
            AND s.nPeriod = (SELECT MAX(nPeriod) FROM INV_sSUMPER)
            ORDER BY s.EndingStock ASC
        "));

        $mostIssuedItems = collect(DB::select("
            SELECT TOP 5
                d.ItemCode,
                i.ItemName,
                SUM(d.QtyOut) as TotalQty
            FROM INV_FGIssuedDetail d
            JOIN INV_FGIssued h ON d.TRX_UID = h.TRX_UID
            LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
            WHERE MONTH(h.TRX_Date) = MONTH(GETDATE())
            AND YEAR(h.TRX_Date) = YEAR(GETDATE())
            AND d.ItemCode IS NOT NULL
            GROUP BY d.ItemCode, i.ItemName
            ORDER BY TotalQty DESC
        "));

        return view('pages.dashboard', compact('user', 'pendingApprovals', 'lowStockItems', 'mostIssuedItems'));
    }
}
