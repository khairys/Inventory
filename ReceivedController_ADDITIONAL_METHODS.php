<?php

namespace App\Http\Controllers\Material;

// TAMBAHAN METHOD UNTUK ReceivedController.php
// Letakkan di bagian bawah class, sebelum closing brace

/**
 * ========================================================================
 * ADDITIONAL METHODS - BELUM DIIMPLEMENTASI
 * ========================================================================
 */

/**
 * Get available actions untuk user berdasarkan module dan document status
 * 
 * @param Request $request
 * @return \Illuminate\Http\JsonResponse
 */
public function getAvailableActions(Request $request)
{
    if (!can_perform_action(self::MODULE_ID, 'Open')) {
        return response()->json([
            'success' => false,
            'message' => 'You do not have permission to access this resource'
        ], 403);
    }
    
    try {
        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;
        $docStatus = $request->input('doc_status', 1);
        $trxUid = $request->input('trx_uid', null);
        
        Log::info('📋 Getting available actions', [
            'userId' => $userId,
            'moduleId' => self::MODULE_ID,
            'docStatus' => $docStatus,
            'trxUid' => $trxUid
        ]);
        
        // Call SP_ZMODULE_ListActionGET
        $actions = DB::select('EXEC SP_ZMODULE_ListActionGET ?, ?, ?', [
            self::MODULE_ID,  // 83 = Material Received
            $userId,
            $docStatus
        ]);
        
        // Format actions for frontend
        $formattedActions = array_map(function($action) {
            return [
                'name' => $action->ActionName ?? '',
                'display' => $action->ActionDisplay ?? $action->ActionName,
                'enabled' => (bool)($action->IsEnabled ?? false),
                'icon' => $this->getActionIcon($action->ActionName ?? ''),
                'color' => $this->getActionColor($action->ActionName ?? '')
            ];
        }, $actions);
        
        return response()->json([
            'success' => true,
            'actions' => $formattedActions
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error getting available actions', [
            'error' => $e->getMessage(),
            'userId' => $user['UserId'] ?? null
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error getting available actions: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Get icon untuk action button
 * 
 * @param string $actionName
 * @return string
 */
private function getActionIcon($actionName)
{
    $iconMap = [
        'ADD' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>',
        'EDIT' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>',
        'DELETE' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>',
        'APPROVE' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>',
        'PRINT' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>',
        'VIEW' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>'
    ];
    
    return $iconMap[$actionName] ?? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>';
}

/**
 * Get color untuk action button
 * 
 * @param string $actionName
 * @return string
 */
private function getActionColor($actionName)
{
    $colorMap = [
        'ADD' => 'blue',
        'EDIT' => 'gray',
        'DELETE' => 'red',
        'APPROVE' => 'green',
        'PRINT' => 'emerald',
        'VIEW' => 'indigo'
    ];
    
    return $colorMap[$actionName] ?? 'gray';
}

/**
 * Approve Material Received document (khusus antar gudang)
 * 
 * @param Request $request
 * @param string $trxUid
 * @return \Illuminate\Http\JsonResponse
 */
public function approve(Request $request, $trxUid)
{
    // Check APPROVE permission
    if (!can_perform_action(self::MODULE_ID, 'APPROVE')) {
        return response()->json([
            'success' => false,
            'message' => 'You do not have permission to approve documents',
            'code' => 'PERMISSION_DENIED'
        ], 403);
    }
    
    try {
        DB::beginTransaction();
        
        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;
        
        Log::info('🔐 Approving Material Received document', [
            'trxUid' => $trxUid,
            'userId' => $userId,
            'userName' => $user['NamaUser'] ?? 'Unknown'
        ]);
        
        // Validate document adalah antar gudang
        $document = DB::selectOne(
            "SELECT 
                DocNo, 
                DeptIdFrom, 
                DeptIdTo, 
                LastDocStatus,
                (SELECT Department FROM V_HR_mOrganization WHERE Id = DeptIdFrom) as DeptFrom,
                (SELECT Department FROM V_HR_mOrganization WHERE Id = DeptIdTo) as DeptTo
             FROM INV_MR_Receive 
             WHERE TRX_UID = ?",
            [$trxUid]
        );
        
        if (!$document) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Document not found'
            ], 404);
        }
        
        // Cek apakah dokumen antar gudang
        if (empty($document->DeptIdFrom)) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'This document is not inter-warehouse transfer. Approval not required.',
                'code' => 'NOT_INTER_WAREHOUSE'
            ], 400);
        }
        
        // Cek status dokumen
        if ($document->LastDocStatus != 1) {
            DB::rollBack();
            $statusMap = [
                1 => 'Draft',
                2 => 'Approved/Verified',
                3 => 'Printed',
                4 => 'Closed'
            ];
            
            return response()->json([
                'success' => false,
                'message' => "Document status is '{$statusMap[$document->LastDocStatus]}'. Only Draft documents can be approved.",
                'code' => 'INVALID_STATUS'
            ], 400);
        }
        
        // Call SP_Save_ApproveRMIN
        $pdo = DB::connection()->getPdo();
        $stmt = $pdo->prepare("SET NOCOUNT ON; EXEC SP_Save_ApproveRMIN ?, ?, ?");
        $stmt->execute([
            $trxUid,
            $userId,
            $request->input('remarks', '')
        ]);
        $stmt->closeCursor();
        
        DB::commit();
        
        Log::info('✅ Material Received document approved successfully', [
            'trxUid' => $trxUid,
            'docNo' => $document->DocNo,
            'userId' => $userId,
            'deptFrom' => $document->DeptFrom,
            'deptTo' => $document->DeptTo
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Document approved successfully',
            'data' => [
                'doc_no' => $document->DocNo,
                'dept_from' => $document->DeptFrom,
                'dept_to' => $document->DeptTo,
                'approved_by' => $user['NamaUser'] ?? 'User',
                'approved_at' => now()->format('Y-m-d H:i:s')
            ]
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Failed to approve Material Received document', [
            'trxUid' => $trxUid,
            'error' => $e->getMessage(),
            'userId' => $user['UserId'] ?? null
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to approve document: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Get approval history for document
 * 
 * @param string $trxUid
 * @return \Illuminate\Http\JsonResponse
 */
public function getApprovalHistory($trxUid)
{
    if (!can_perform_action(self::MODULE_ID, 'Open')) {
        return response()->json([
            'success' => false,
            'message' => 'You do not have permission to view approval history'
        ], 403);
    }
    
    try {
        // Get approval history dari log table (jika ada)
        $history = DB::select("
            SELECT 
                ApprovedBy,
                ApprovedDate,
                Remarks,
                (SELECT NamaUser FROM ZUser WHERE UserId = ApprovedBy) as ApproverName
            FROM INV_RMIN_ApprovalLog
            WHERE TRX_UID = ?
            ORDER BY ApprovedDate DESC
        ", [$trxUid]);
        
        return response()->json([
            'success' => true,
            'history' => $history
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading approval history: ' . $e->getMessage()
        ], 500);
    }
}
