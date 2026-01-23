<?php

namespace App\Http\Controllers\Material;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * Get transaction log for Material Issued document
 * Returns log entries from ZLOG_Tran table
 */
class IssuedLogController
{
    public function getDocumentLog($trxUid)
    {
        try {
            // Query ZLOG_Tran with user and action details
            $logs = DB::select("
                SELECT 
                    l.TRX_UID,
                    l.IdAction,
                    a.ActionDescription,
                    l.UserId,
                    u.UserLogon,
                    u.FirstName,
                    l.DateTimeAction,
                    l.MAC,
                    m.PCName
                FROM ZLOG_Tran as l
                LEFT JOIN ZMODULE_RecordAction as a ON l.IdAction = a.Id
                LEFT JOIN ZOPR as u ON l.UserId = u.UserId
                LEFT JOIN ZMAC_Master as m ON l.MAC = m.MAC
                WHERE l.TRX_UID = ?
                ORDER BY l.DateTimeAction DESC
            ", [$trxUid]);
            
            return response()->json([
                'success' => true,
                'logs' => $logs
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting document log', [
                'trxUid' => $trxUid,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load document log: ' . $e->getMessage()
            ], 500);
        }
    }
}
