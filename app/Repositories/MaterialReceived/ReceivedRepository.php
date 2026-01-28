<?php

namespace App\Repositories\MaterialReceived;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Received Repository
 * Handles data access for Material Received header table
 */
class ReceivedRepository
{
    /**
     * Find document by TRX_UID
     *
     * @param string $trxUid
     * @return object|null
     */
    public function findByTrxUid(string $trxUid): ?object
    {
        return DB::selectOne(
            "SELECT * FROM INV_MR_Receive WHERE TRX_UID = ?",
            [$trxUid]
        );
    }

    /**
     * Find document by DocNo
     *
     * @param string $docNo
     * @return object|null
     */
    public function findByDocNo(string $docNo): ?object
    {
        return DB::selectOne(
            "SELECT * FROM INV_MR_Receive WHERE DocNo = ?",
            [$docNo]
        );
    }

    /**
     * Find document in both tables (INV_MR_Receive and INV_MR_Issued)
     *
     * @param string $trxUid
     * @return array
     */
    public function findInBothTables(string $trxUid): array
    {
        $sourceTable = 'INV_MR_Receive';
        
        $document = DB::selectOne(
            "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE TRX_UID = ?",
            [$trxUid]
        );
        
        if (!$document) {
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE TRX_UID = ?",
                [$trxUid]
            );
            
            if ($document) {
                $sourceTable = 'INV_MR_Issued';
            }
        }
        
        return [
            'document' => $document,
            'sourceTable' => $sourceTable
        ];
    }

    /**
     * Find document by DocNo in both tables
     *
     * @param string $docNo
     * @return array
     */
    public function findByDocNoInBothTables(string $docNo): array
    {
        $sourceTable = 'INV_MR_Receive';
        
        $document = DB::selectOne(
            "SELECT *, 'INV_MR_Receive' as SourceTable FROM INV_MR_Receive WHERE DocNo = ?",
            [$docNo]
        );
        
        if (!$document) {
            $document = DB::selectOne(
                "SELECT *, 'INV_MR_Issued' as SourceTable FROM INV_MR_Issued WHERE DocNo = ?",
                [$docNo]
            );
            
            if ($document) {
                $sourceTable = 'INV_MR_Issued';
                
                Log::info('📄 Document found in INV_MR_Issued', [
                    'docNo' => $docNo,
                    'trxUid' => $document->TRX_UID
                ]);
            }
        }
        
        return [
            'document' => $document,
            'sourceTable' => $sourceTable
        ];
    }

    /**
     * Delete document by TRX_UID
     *
     * @param string $trxUid
     * @return int
     */
    public function delete(string $trxUid): int
    {
        return DB::delete("DELETE FROM INV_MR_Receive WHERE TRX_UID = ?", [$trxUid]);
    }

    /**
     * Update document status
     *
     * @param string $trxUid
     * @param int $status
     * @param int $editable
     * @param string $table
     * @return int
     */
    public function updateStatus(string $trxUid, int $status, int $editable = 0, string $table = 'INV_MR_Receive'): int
    {
        return DB::update(
            "UPDATE dbo.$table SET LastDocStatus = ?, Editable = ? WHERE TRX_UID = ?",
            [$status, $editable, $trxUid]
        );
    }

    /**
     * Get document header with status info
     *
     * @param string $trxUid
     * @param string $table
     * @return object|null
     */
    public function getStatusInfo(string $trxUid, string $table = 'INV_MR_Receive'): ?object
    {
        return DB::selectOne(
            "SELECT TRX_UID, DocNo, LastDocStatus, Editable FROM dbo.$table WHERE TRX_UID = ?",
            [$trxUid]
        );
    }

    /**
     * Get list of documents with filters
     *
     * @param int $moduleId
     * @param string $location
     * @param int $periode
     * @param int $deptId
     * @param string $dateFrom
     * @param string $dateTo
     * @return array
     */
    public function getList(int $moduleId, string $location, int $periode, int $deptId, string $dateFrom, string $dateTo): array
    {
        return DB::select(
            'EXEC SP_Gridutama_RMIN @nGrid=?, @nModuleId=?, @cLocation=?, @nPeriode=?, @nDeptId=?, @nDateFrom=?, @nDateTo=?',
            [1, $moduleId, $location, $periode, $deptId, $dateFrom, $dateTo]
        );
    }
}
