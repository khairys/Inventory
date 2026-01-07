<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RawMaterialController extends Controller
{
    /**
     * Display Raw Material Receive (RMIN) list
     */
    public function receive()
    {
        $user = session('user');
        
        try {
            $documents = DB::select("EXEC SP_Gridutama_RMIN ?, ?, ?, ?, ?, ?, ?", [
                1,                      // @nGrid
                0,                      // @nModuleId
                'SKI',                  // @cLocation
                0,                      // @nPeriode (0 = current period)
                $user->DeptId ?? 1,    // @nDeptId
                date('Y-m-01'),        // @nDateFrom
                date('Y-m-d')          // @nDateTo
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

    /**
     * Display Raw Material Issued (RMOUT) list
     */
    public function issued()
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
            
            return view('pages.raw-material-issued', compact('user', 'documents'));
        } catch (\Exception $e) {
            return view('pages.raw-material-issued', [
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
