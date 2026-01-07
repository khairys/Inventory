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

        return view('pages.material-received', compact('user', 'receivedItems', 'dateFrom', 'dateTo', 'search'));
    }

    public function getDetails($trxUid)
    {
        $user = Session::get('user');
        
        // Menggunakan SP_Gridutama_RMIN dengan @nGrid=0 untuk mendapatkan detail items
        // Menggunakan parameter yang lebih luas untuk memastikan data ditemukan
        
        $deptId = $user['DeptId'] ?? 14; // Default ke 14 jika tidak ada
        
        // Gunakan range tahun yang lebar untuk memastikan data ditemukan
        $allDetails = collect(DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [0, 83, 'SKI', 0, $deptId, '2020-01-01', '2030-12-31']
        ));

        // Filter berdasarkan TRX_UID yang spesifik
        $details = $allDetails->filter(function($item) use ($trxUid) {
            return $item->TRX_UID === $trxUid;
        })->values();

        return response()->json([
            'success' => true,
            'details' => $details
        ]);
    }
}
