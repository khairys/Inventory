<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Session::get('user');
        $deptId = $user['DeptId'] ?? 14;

        // Pending Approvals - Menggunakan SP_Gridutama_FGIN
        // @nGrid=1 untuk master data, ModuleId=68 untuk Finished Goods
        $allDocuments = collect(DB::select(
            'EXEC SP_Gridutama_FGIN @nGrid=?, @nModuleId=?, @cLocation=?, @nDept=?, @nPeriode=?, @nDateFrom=?, @nDateTo=?',
            [1, 68, 'SKI', $deptId, 0, '2020-01-01', '2030-12-31']
        ));
        
        // Filter hanya yang pending (LastDocStatus < 3) dan tambahkan Department names
        $pendingApprovals = $allDocuments->filter(function($item) {
            return $item->LastDocStatus < 3;
        })->map(function($item) {
            // Ambil nama department berdasarkan ID
            $deptFrom = DB::selectOne("SELECT Department FROM HR_mOrganization WHERE Id = ?", [$item->DeptIdFrom]);
            $deptTo = DB::selectOne("SELECT Department FROM HR_mOrganization WHERE Id = ?", [$item->DeptIdTo]);
            
            $item->DeptFrom = $deptFrom->Department ?? 'No Dept Initialisation';
            $item->DeptTo = $deptTo->Department ?? 'OFFICE';
            
            return $item;
        })->take(10);

        // Low Stock Items
        $lowStockItems = collect([]);

        // Most Issued Items
        $mostIssuedItems = collect([]);

        return view('pages.dashboard', compact('user', 'pendingApprovals', 'lowStockItems', 'mostIssuedItems'));
    }
}
