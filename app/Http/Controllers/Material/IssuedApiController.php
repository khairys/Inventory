<?php

namespace App\Http\Controllers\Material;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * Material Issued API Controller
 * Handles API endpoints for AJAX requests, lookups, and helper functions
 */
class IssuedApiController extends Controller
{
    const MODULE_ID = 84;
    const MODULE_ID_FOR_SERIES = 84;

    /**
     * Get document series available for user
     */
    public function getDocumentSeries(Request $request)
    {
        try {
            $user = Session::get('user');
            $userId = $user['UserId'] ?? null;
            
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $series = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
                $userId,
                self::MODULE_ID_FOR_SERIES
            ]);
            
            $formattedSeries = array_map(function($item) {
                $code = $this->generateCodeFromDesc($item->DocDesc ?? '');
                
                return [
                    'id' => $code,
                    'name' => $item->DocDesc ?? '',
                    'code' => $code,
                    'series' => $item->DocSeries ?? 0,
                    'icon' => $this->getIconForSeries($code)
                ];
            }, $series);
            
            return response()->json([
                'success' => true,
                'series' => $formattedSeries
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting document series', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading document series: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get departments list
     */
    public function getDepartments()
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $departments = DB::select(
                "SELECT Id, Department, Initial FROM V_HR_mOrganization 
                 WHERE Department IS NOT NULL ORDER BY Department"
            );
            
            return response()->json(['success' => true, 'departments' => $departments]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get ship to business partners
     */
    public function getShipTo(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $businessPartners = collect(DB::select("EXEC SP_Gridutama_BP ?", [1]))
                ->filter(fn($bp) => $bp->Active == 1 && (
                    empty($search) || 
                    stripos($bp->Name, $search) !== false || 
                    stripos($bp->BP_Code, $search) !== false
                ))->values();
            
            return response()->json(['success' => true, 'data' => $businessPartners]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get available vehicles
     */
    public function getVehicles(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $query = "SELECT DISTINCT VehicleNo FROM INV_sDET_ScanHistory 
                      WHERE VehicleNo IS NOT NULL AND VehicleNo <> ''";
            
            $vehicles = empty($search) 
                ? DB::select($query . " ORDER BY VehicleNo")
                : DB::select($query . " AND VehicleNo LIKE ? ORDER BY VehicleNo", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $vehicles]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get available drivers
     */
    public function getDrivers(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $search = $request->input('search', '');
            $query = "SELECT Id as EmployeeNo, DriverName as FullName FROM V_HR_Driver";
            
            $drivers = empty($search)
                ? DB::select($query . " ORDER BY DriverName")
                : DB::select($query . " WHERE DriverName LIKE ? ORDER BY DriverName", ['%' . $search . '%']);
            
            return response()->json(['success' => true, 'data' => $drivers]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Get stock RM data
     */
    public function getStockRM(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'VIEW')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to access this resource'
            ], 403);
        }
        
        try {
            $user = Session::get('user');
            $search = $request->input('search', '');
            $location = $request->input('location', 'SKI');
            
            $deptId = 14;
            $series = 275;
            
            $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                '',
                $deptId,
                $location,
                $series
            ]);
            
            // Apply search filter if provided
            if (!empty($search)) {
                $searchLower = strtolower($search);
                $stockItems = array_filter($stockItems, function($item) use ($searchLower) {
                    return stripos($item->ItemCode, $searchLower) !== false ||
                           stripos($item->ItemName, $searchLower) !== false ||
                           stripos($item->Brand ?? '', $searchLower) !== false ||
                           stripos($item->ItemGroup ?? '', $searchLower) !== false ||
                           stripos($item->ItemType ?? '', $searchLower) !== false;
                });
                $stockItems = array_values($stockItems);
            }
            
            return response()->json([
                'success' => true, 
                'data' => $stockItems,
                'count' => count($stockItems)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error loading stock data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search stock items
     */
    public function searchStock(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to search stock items'
            ], 403);
        }
        
        try {
            $items = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
                $request->input('search', ''),
                $request->input('dept_id', 0),
                $request->input('location', 'SKI'),
                $request->input('series', 273)
            ]);
            
            return response()->json(['success' => true, 'items' => $items]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate document number
     */
    public function generateDocNo(Request $request)
    {
        if (!can_perform_action(self::MODULE_ID, 'ADD')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create new documents'
            ], 403);
        }
        
        try {
            $docType = $request->input('type', 'MEI');
            $date = $request->input('date', date('Y-m-d'));
            
            // Series mapping
            $seriesMap = [
                'MEI' => 235,
                'SKI-SKC' => 242,
                'MEI-PROSES' => 243,
                'MEI-ADJ' => 244,
                'NON-PO' => 247,
                'WIP-FG' => 273,
                'RTR' => 275
            ];
            
            $series = $seriesMap[$docType] ?? 235;
            
            Log::info('Material Issued - Generating DocNo', [
                'docType' => $docType,
                'series' => $series,
                'date' => $date,
                'userId' => session('user')['UserId'] ?? null
            ]);
            
            if (!can_use_document_series(self::MODULE_ID, $series)) {
                return response()->json([
                    'success' => false,
                    'message' => "You do not have permission to use document series {$series} ({$docType})",
                    'code' => 'DOC_SERIES_ACCESS_DENIED',
                    'series' => $series,
                    'docType' => $docType
                ], 403);
            }
            
            $docInfo = DB::selectOne("EXEC dbo.SP_ZDocNumbering ?, ?", [$date, $series]);
            
            if (!$docInfo || !isset($docInfo->DocNo)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Failed to generate document number from database'
                ], 500);
            }
            
            $docNo = trim($docInfo->DocNo);
            
            if (strlen($docNo) < 5 || stripos($docNo, 'error') !== false) {
                return response()->json([
                    'success' => false,
                    'message' => "Invalid DocNo format: {$docNo}. Series {$series} needs configuration."
                ], 500);
            }
            
            return response()->json([
                'success' => true,
                'docNo' => $docNo,
                'docNum' => $docInfo->DocNum ?? null,
                'uniqueId' => $docInfo->NoUnik ?? null,
                'type' => $docType,
                'series' => $series,
                'date' => $date
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error generating document number: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detailed items for document editing
     */
    public function getDetailItems($trxUid)
    {
        if (!can_perform_action(self::MODULE_ID, 'Open')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view detail items'
            ], 403);
        }
        
        $user = Session::get('user');
        $location = $user['Location'] ?? 'SKI';
        $deptId = $user['DeptId'] ?? 0;
        
        try {
            $items = DB::select('EXEC SP_Gridutama_RMOUT ?, ?, ?, ?, ?, ?, ?', [
                0, 0, $location, date('Y-01-01'), date('Y-12-31'), 0, $deptId
            ]);
            
            $filteredItems = array_filter($items, function($item) use ($trxUid) {
                return $item->TRX_UID === $trxUid;
            });
            
            return response()->json([
                'success' => true, 
                'items' => array_values($filteredItems)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to load detail items: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Generate code from description
     */
    private function generateCodeFromDesc($desc)
    {
        $descToCode = [
            'Penyerahan Barang Ke Gudang Lain (MEI)' => 'MEI-GDG',
            'Adjustment RM Stock OUT (MEI)' => 'MEI-ADJ',
            'Pengeluaran Barang Non Pembelian' => 'NON-PO',
            'Pengeluaran Barang (Retur/Dll)' => 'RETUR',
            'Bon Keluar Pemakaian Barang (SKI)' => 'SKI-BON',
            'Pemakaian Antar Gudang (SKI)' => 'SKI-GDG',
            'Pemakaian Antar Plant (Dari SKI)' => 'SKI-PLANT',
            'Konfirmasi Pengeluaran Non Barang / Jasa (SKI)' => 'SKI-NON',
            'Adjustment Stock OUT (SKI)' => 'SKI-ADJ',
            'Bon Keluar Pemakaian Barang (MEI)' => 'MEI-BON',
            'Pemakaian Antar Plant (Dari MEI)' => 'MEI-PLANT',
            'Konfirmasi Pengeluaran Non Barang / Jasa (MEI)' => 'MEI-NON'
        ];
        
        return $descToCode[$desc] ?? strtoupper(str_replace(' ', '-', substr($desc, 0, 10)));
    }
    
    /**
     * Helper: Get icon for series
     */
    private function getIconForSeries($code)
    {
        $iconMap = [
            'MEI-GDG' => '🏭',
            'MEI-ADJ' => '⚙️',
            'NON-PO' => '📤',
            'RETUR' => '↪️',
            'SKI-BON' => '📋',
            'SKI-GDG' => '🏬',
            'SKI-PLANT' => '🚚',
            'SKI-NON' => '📄',
            'SKI-ADJ' => '🔧',
            'MEI-BON' => '📦',
            'MEI-PLANT' => '🚛',
            'MEI-NON' => '📃'
        ];
        
        return $iconMap[$code] ?? '📄';
    }
}
