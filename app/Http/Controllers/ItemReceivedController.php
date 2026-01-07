<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ItemReceivedController extends Controller
{
    public function index(Request $request)
    {
        $user = Session::get('user');
        
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $search = $request->input('search', '');

        // Menghitung periode dalam format YYYYMM
        $periode = (int) date('Ym', strtotime($dateFrom));
        
        // Parameter untuk SP_Gridutama_RMIN:
        // @nGrid = 1 untuk master data (list dokumen)
        // @nModuleId = 83 (Module ID untuk Material Receive)
        // @cLocation = 'SKI' (Location code dari data)
        // @nPeriode = periode dalam format YYYYMM
        // @nDeptId = User's DeptId atau 0 untuk semua department
        // @nDateFrom = tanggal awal
        // @nDateTo = tanggal akhir
        
        $deptId = $user['DeptId'] ?? 0;
        
        $receivedItems = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, 83, 'SKI', $periode, $deptId, $dateFrom, $dateTo]
        ));

        // Jika ada pencarian, filter hasil
        if (!empty($search)) {
            $receivedItems = $receivedItems->filter(function($item) use ($search) {
                return stripos($item->DocNo ?? '', $search) !== false || 
                       stripos($item->RefNumber ?? '', $search) !== false;
            });
        }

        return view('pages.item-received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search'));
    }

    public function getDetails($trxUid)
    {
        $user = Session::get('user');
        
        // Menggunakan SP_Gridutama_RMIN dengan @nGrid=0 untuk mendapatkan detail items
        // Berdasarkan analisa SP, @nGrid=0 akan return detail items untuk TRX_UID tertentu
        
        $deptId = $user['DeptId'] ?? 0;
        $periode = (int) date('Ym');
        
        $details = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', $periode, $deptId, date('Y-01-01'), date('Y-12-31')]
        ))->filter(function($item) use ($trxUid) {
            return $item->TRX_UID === $trxUid;
        })->values();

        return response()->json([
            'success' => true,
            'details' => $details
        ]);
    }
}
