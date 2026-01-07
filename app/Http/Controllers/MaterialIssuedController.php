<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialIssuedController extends Controller
{
    public function index()
    {
        $user = session('user');
        
        try {
            $documents = DB::select("EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?", [
                1,
                0,
                'SKI',
                date('Y-m-01'),
                date('Y-m-d'),
                0,
                $user->DeptId ?? 1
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

    public function export(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Export feature coming soon'
        ]);
    }
}
