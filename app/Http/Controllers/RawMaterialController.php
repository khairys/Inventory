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
     * Display Material Stock Monitoring (Position Stock)
     */
    public function stock(Request $request)
    {
        $user = session('user');
        $dateFrom = $request->get('date_from', date('Y-m-01'));
        $dateTo = $request->get('date_to', date('Y-m-d'));
        $department = $request->get('department', 0);
        $period = date('Ym', strtotime($dateTo)); // Period based on end date
        
        try {
            // Get stock monitoring data using SP_Gridutama_INV_sSUM
            $rawStocks = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [
                1,          // @nGrid = 1 (Stock Summary)
                $period,    // @nPeriod (YYYYMM format)
                0           // @nFilterData
            ]);
            
            // Enrich with price information and calculate totals
            $stocks = collect($rawStocks)->map(function($stock) use ($dateFrom, $dateTo) {
                // Get price from FA_ItemMasterData (BasePrice column, NOT StandardCost)
                $priceData = DB::selectOne(
                    "SELECT BasePrice, InvMinStock FROM FA_ItemMasterData WHERE ItemCode = ?",
                    [$stock->ItemCode]
                );
                
                $stock->ItemPrice = $priceData->BasePrice ?? 0;
                $stock->MinStock = $priceData->InvMinStock ?? 0;
                
                // Get last PO information from INV_MR_IssuedDetail within date range
                $lastPO = DB::selectOne(
                    "SELECT TOP 1 d.QtyOut 
                     FROM INV_MR_IssuedDetail d
                     INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
                     WHERE d.ItemCode = ? AND h.TRX_Date BETWEEN ? AND ?
                     ORDER BY h.TRX_Date DESC",
                    [$stock->ItemCode, $dateFrom, $dateTo]
                );
                $stock->LastPO = $lastPO->QtyOut ?? 0;
                
                // Calculate stock positions
                $stock->EndUntil = $stock->OnhandStock; // Stock as of end date (OnhandStock)
                $stock->EndFor = $stock->OnhandStock + $stock->OnPacking; // Total ending position
                
                // Calculate financial values
                $stock->Subtotal = $stock->EndFor * $stock->ItemPrice;
                $stock->PPN = $stock->Subtotal * 0.11; // 11% VAT
                $stock->Total = $stock->Subtotal + $stock->PPN;
                
                return $stock;
            });
            
            // Apply department filter if specified
            if ($department > 0) {
                $stocks = $stocks->filter(function($stock) use ($department) {
                    // Department filtering - customize based on actual dept mapping
                    return true; // Show all for now
                });
            }
            
            return view('pages.material-stock', [
                'user' => $user,
                'stocks' => $stocks->values()->all(),
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'department' => $department
            ]);
        } catch (\Exception $e) {
            return view('pages.material-stock', [
                'user' => $user,
                'stocks' => [],
                'dateFrom' => $dateFrom,
                'dateTo' => $dateTo,
                'department' => $department,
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
