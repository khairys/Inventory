<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * ReceivedApiController
 * 
 * Handle API endpoints dan lookup operations untuk Material Received module
 * Dipisahkan dari ReceivedController untuk mengurangi kompleksitas
 */
class ReceivedApiController extends Controller
{
    const MODULE_ID = 83;
    
    /**
     * Get departments list untuk dropdown
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDepartments()
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $departments = DB::select("SELECT Id, Department FROM V_HR_mOrganization ORDER BY Department");
            
            return response()->json([
                'success' => true,
                'departments' => $departments
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get suppliers list untuk lookup modal
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSuppliers(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access supplier list'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            
            $suppliers = DB::select(
                'EXEC SP_Gridutama_BP @nGrid=?, @nModuleId=?, @cKeyword=?',
                [1, 83, $search]
            );
            
            return response()->json([
                'success' => true,
                'suppliers' => $suppliers
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search items untuk item lookup modal
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchItems(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search items'
            ], 403);
        }
        
        try {
            $user = Session::get('user');
            $deptId = $user['DeptId'] ?? 0;
            $keyword = $request->input('search', '');
            
            // Fix: SP asli hanya punya 1 parameter @nDept (bukan @cKeyword dan @nTypeOrder)
            $items = DB::select('EXEC SP_Cari_ItemPOPR ?', [$deptId]);
            
            // Filter di PHP jika ada keyword search
            if (!empty($keyword)) {
                $items = array_filter($items, function($item) use ($keyword) {
                    return stripos($item->ItemName ?? '', $keyword) !== false ||
                           stripos($item->ItemCode ?? '', $keyword) !== false ||
                           stripos($item->DocPurchase ?? '', $keyword) !== false ||
                           stripos($item->Brand ?? '', $keyword) !== false;
                });
                
                // Re-index array after filter
                $items = array_values($items);
            }
            
            Log::info('Search items result', [
                'deptId' => $deptId,
                'keyword' => $keyword,
                'count' => count($items)
            ]);
            
            return response()->json([
                'success' => true,
                'items' => $items
            ]);
        } catch (\Exception $e) {
            Log::error('Error searching items', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Item PO/PR data untuk item lookup modal
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getItemPOPR(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $deptId = $request->input('dept_id', '');
            $docSeries = $request->input('doc_series', '');
            
            // Get user session
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Get employee department from user
            $employeeInfo = DB::table('ZOPR')
                ->leftJoin('HR_Employee', 'ZOPR.LinkToEmployee', '=', 'HR_Employee.EmployeeNo')
                ->where('ZOPR.UserId', $userId)
                ->select('HR_Employee.DeptId')
                ->first();
            
            // Use dept 14 to show all items (same logic as Material Issued)
            // Dept 14 triggers SP to return items from all departments (0-999)
            // This ensures we get all 2426 rows like Brillyan Hidayat
            $userDeptId = 14;
            
            // Call SP_Cari_ItemPOPR
            $items = DB::select('EXEC dbo.SP_Cari_ItemPOPR ?', [$userDeptId]);
            
            // NOTE: SP_Cari_ItemPOPR returns UNION of:
            // 1. PO items (from MRP_PurchaseOrder) - has LineUIDPO, may have Vendor
            // 2. PR items (from MRP_MRPR) - LineUIDPO is empty string, no Vendor
            // Both types should be shown regardless of doc_series selected
            // Filter by doc_series removed to show all items (2426 rows expected)
            
            // Filter by search if provided
            if (!empty($search)) {
                $items = array_filter($items, function($item) use ($search) {
                    $searchLower = strtolower($search);
                    return stripos($item->ItemCode ?? '', $search) !== false ||
                           stripos($item->ItemName ?? '', $search) !== false ||
                           stripos($item->Brand ?? '', $search) !== false ||
                           stripos($item->DocPurchase ?? '', $search) !== false ||
                           stripos($item->Vendor ?? '', $search) !== false;
                });
                $items = array_values($items);
            }
            
            return response()->json([
                'success' => true,
                'items' => $items,
                'count' => count($items),
                'doc_series' => $docSeries
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getItemPOPR:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load item data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get periods list untuk period modal
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPeriods(Request $request)
    {
        // Check VIEW permission
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access periods'
            ], 403);
        }
        
        try {
            $sortBy = $request->input('sort_by', 'PeriodCode');
            $sortOrder = $request->input('sort_order', 'DESC');
            
            $allowedColumns = ['JournalPeriod', 'PeriodCode', 'Posted'];
            if (!in_array($sortBy, $allowedColumns)) {
                $sortBy = 'PeriodCode';
            }
            
            $sortOrder = strtoupper($sortOrder) === 'ASC' ? 'ASC' : 'DESC';
            
            $periods = DB::select("
                SELECT 
                    JournalPeriod,
                    PeriodCode,
                    Posted
                FROM V_FA_mPeriod 
                WHERE PeriodCode >= 202101
                ORDER BY {$sortBy} {$sortOrder}
            ");
            
            return response()->json([
                'success' => true,
                'periods' => $periods
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save selected period to session
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function savePeriod(Request $request)
    {
        // Check EDIT permission (changing period affects data access)
        if (!can_perform_action(self::MODULE_ID, 'EDIT')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to change period settings'
            ], 403);
        }
        
        try {
            $periodCode = $request->input('period_code');
            $journalPeriod = $request->input('journal_period');
            
            if (empty($periodCode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Period code is required'
                ], 400);
            }
            
            $periodCode = (int) $periodCode;
            
            Session::put('selected_period', $periodCode);
            Session::put('selected_period_name', $journalPeriod);
            
            Session::save();
            
            \Log::info('Period saved to session', [
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod,
                'session_check' => Session::get('selected_period')
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Period saved successfully',
                'period_code' => $periodCode,
                'journal_period' => $journalPeriod
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error saving period', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
