<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialIssuedController extends Controller
{
    /**
     * Display Material Issued (RMOUT) list
     */
    public function index()
    {
        $user = session('user');
        
        try {
            $documents = DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1,                      // @nGrid
                0,                      // @nModuleId
                'SKI',                  // @cLocation
                date('Y-m-01'),        // @nDateFrom
                date('Y-m-d'),         // @nDateTo
                0,                      // @nPeriode
                $user->DeptId ?? 1     // @nDeptId
            ]);
            
            return view('pages.material-issued', compact('user', 'documents'));
        } catch (\Exception $e) {
            return view('pages.material-issued', [
                'user' => $user,
                'documents' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get document detail
     */
    public function show($docNo)
    {
        try {
            $detail = DB::select("SELECT * FROM INV_MR_Issued WHERE DocNo = ?", [$docNo]);
            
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
        // Implement Excel export logic here
        return response()->json([
            'success' => true,
            'message' => 'Export feature coming soon'
        ]);
    }
}
