<?php

namespace App\Services\MaterialReceived;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

/**
 * Received Lookup Service
 * Handles lookup operations for Items, Departments, Suppliers, and Periods
 */
class ReceivedLookupService
{
    const MODULE_ID = 83;

    /**
     * Get departments list
     *
     * @return array
     */
    public function getDepartments(): array
    {
        $departments = DB::select("SELECT Id, Department FROM V_HR_mOrganization ORDER BY Department");
        return $departments;
    }

    /**
     * Get suppliers list
     *
     * @param string|null $search
     * @return array
     */
    public function getSuppliers(?string $search = ''): array
    {
        $search = $search ?? '';
        $suppliers = DB::select(
            'EXEC SP_Gridutama_BP @nGrid=?, @nModuleId=?, @cKeyword=?',
            [1, self::MODULE_ID, $search]
        );
        
        return $suppliers;
    }

    /**
     * Search items
     *
     * @param int $deptId
     * @param string|null $keyword
     * @return array
     */
    public function searchItems(int $deptId, ?string $keyword = ''): array
    {
        $keyword = $keyword ?? '';
        $items = DB::select('EXEC SP_Cari_ItemPOPR ?', [$deptId]);
        
        if (!empty($keyword)) {
            $items = array_filter($items, function($item) use ($keyword) {
                return stripos($item->ItemName ?? '', $keyword) !== false ||
                       stripos($item->ItemCode ?? '', $keyword) !== false ||
                       stripos($item->DocPurchase ?? '', $keyword) !== false ||
                       stripos($item->Brand ?? '', $keyword) !== false;
            });
            
            $items = array_values($items);
        }
        
        Log::info('Search items result', [
            'deptId' => $deptId,
            'keyword' => $keyword,
            'count' => count($items)
        ]);
        
        return $items;
    }

    /**
     * Get Item PO/PR data for Add Items modal
     *
     * @param string|null $search
     * @param int|string|null $deptId
     * @param string|null $docSeries
     * @return array
     */
    public function getItemPOPR(?string $search = '', int|string|null $deptId = null, ?string $docSeries = ''): array
    {
        // Use dept 14 to show all items
        $userDeptId = 14;
        
        $items = DB::select('EXEC dbo.SP_Cari_ItemPOPR ?', [$userDeptId]);
        
        // Normalize search to empty string if null
        $search = $search ?? '';
        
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
        
        return $items;
    }

    /**
     * Get periods list
     *
     * @param string $sortBy
     * @param string $sortOrder
     * @return array
     */
    public function getPeriods(string $sortBy = 'PeriodCode', string $sortOrder = 'DESC'): array
    {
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
        
        return $periods;
    }

    /**
     * Save selected period to session
     *
     * @param int $periodCode
     * @param string $journalPeriod
     * @return void
     */
    public function savePeriod(int $periodCode, string $journalPeriod): void
    {
        Session::put('selected_period', $periodCode);
        Session::put('selected_period_name', $journalPeriod);
        Session::save();
        
        Log::info('Period saved to session', [
            'period_code' => $periodCode,
            'journal_period' => $journalPeriod,
            'session_check' => Session::get('selected_period')
        ]);
    }

    /**
     * Update detail items
     *
     * @param string $trxUid
     * @param array $changes
     * @return array
     */
    public function updateDetails(string $trxUid, array $changes): array
    {
        Log::info('Updating Material Received Details', [
            'trx_uid' => $trxUid,
            'changes_count' => count($changes),
            'changes' => $changes
        ]);
        
        $updatedCount = 0;
        $errors = [];
        
        foreach ($changes as $change) {
            try {
                $lineUid = $change['LINE_UID'] ?? null;
                
                if (!$lineUid) {
                    $errors[] = 'Missing LINE_UID';
                    continue;
                }
                
                $updateFields = [];
                $updateValues = [];
                
                if (isset($change['TRX_Date'])) {
                    $updateFields[] = 'TRX_Date = ?';
                    $updateValues[] = $change['TRX_Date'];
                }
                if (isset($change['Brand'])) {
                    $updateFields[] = 'Brand = ?';
                    $updateValues[] = $change['Brand'];
                }
                if (isset($change['QtyTotal'])) {
                    $updateFields[] = 'QtyTotal = ?';
                    $updateValues[] = $change['QtyTotal'];
                }
                if (isset($change['Unit'])) {
                    $updateFields[] = 'Unit = ?';
                    $updateValues[] = $change['Unit'];
                }
                if (isset($change['LineRemarks'])) {
                    $updateFields[] = 'LineRemarks = ?';
                    $updateValues[] = $change['LineRemarks'];
                }
                if (isset($change['RefNumber'])) {
                    $updateFields[] = 'RefNumber = ?';
                    $updateValues[] = $change['RefNumber'];
                }
                
                if (empty($updateFields)) {
                    continue;
                }
                
                $updateValues[] = $lineUid;
                
                $sql = "UPDATE IM_RMIN_Detail SET " . implode(', ', $updateFields) . " WHERE LINE_UID = ?";
                
                DB::update($sql, $updateValues);
                $updatedCount++;
                
            } catch (\Exception $e) {
                $errors[] = "Error updating LINE_UID {$lineUid}: " . $e->getMessage();
                Log::error('Error updating detail', [
                    'line_uid' => $lineUid,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return [
            'updated_count' => $updatedCount,
            'errors' => $errors
        ];
    }
}
