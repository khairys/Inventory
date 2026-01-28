<?php

namespace App\Repositories\MaterialReceived;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Received Detail Repository
 * Handles data access for Material Received detail table
 */
class ReceivedDetailRepository
{
    /**
     * Get details by TRX_UID from appropriate table
     *
     * @param string $trxUid
     * @param string $sourceTable
     * @return array
     */
    public function getByTrxUid(string $trxUid, string $sourceTable = 'INV_MR_Receive'): array
    {
        if ($sourceTable === 'INV_MR_Issued') {
            return DB::select(
                "SELECT * FROM INV_MR_IssuedDetail WHERE TRX_UID = ?",
                [$trxUid]
            );
        }
        
        return DB::select(
            "SELECT * FROM INV_MR_ReceiveDetail WHERE TRX_UID = ?",
            [$trxUid]
        );
    }

    /**
     * Get details with item info for editing
     *
     * @param string $trxUid
     * @param string $sourceTable
     * @return array
     */
    public function getDetailsByTrxUid(string $trxUid, string $sourceTable = 'INV_MR_Receive'): array
    {
        if ($sourceTable === 'INV_MR_Issued') {
            return DB::select("
                SELECT 
                    d.TRX_UID,
                    d.LineUID as LINE_UID,
                    d.ItemCode,
                    ISNULL(i.ItemName, 'Unknown Item') as ItemName,
                    ISNULL(CAST(i.Spec07 as VARCHAR), '') as Brand,
                    d.QtyOut as QtyTotal,
                    d.QtyPack,
                    d.QtyPerPack,
                    CASE 
                        WHEN d.UomOut = 11 THEN 'PCS'
                        WHEN d.UomOut = 12 THEN 'LOT'
                        WHEN d.UomOut = 1 THEN 'KG'
                        WHEN d.UomOut = 2 THEN 'M'
                        WHEN d.UomOut = 13 THEN 'SET'
                        ELSE 'UNIT'
                    END as UnitContent,
                    ISNULL(d.Price, 0) as Price,
                    ISNULL(d.Cur, 0) as Cur,
                    ISNULL(d.LineRemark, '') as LineRemark
                FROM INV_MR_IssuedDetail d
                LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
                WHERE d.TRX_UID = ?
            ", [$trxUid]);
        }
        
        return DB::select("
            SELECT 
                d.TRX_UID,
                d.LineUID as LINE_UID,
                d.ItemCode,
                ISNULL(i.ItemName, 'Unknown Item') as ItemName,
                ISNULL(CAST(i.Spec07 as VARCHAR), '') as Brand,
                d.QtyTotal,
                d.QtyPack,
                d.QtyPerPack,
                CASE 
                    WHEN d.UomContent = 11 THEN 'PCS'
                    WHEN d.UomContent = 12 THEN 'LOT'
                    WHEN d.UomContent = 1 THEN 'KG'
                    WHEN d.UomContent = 2 THEN 'M'
                    WHEN d.UomContent = 13 THEN 'SET'
                    ELSE 'UNIT'
                END as UnitContent,
                ISNULL(d.Price, 0) as Price,
                ISNULL(d.Cur, 0) as Cur,
                ISNULL(d.DocNoApp, '') as DocNoApp,
                ISNULL(d.LineRemark, '') as LineRemark
            FROM INV_MR_ReceiveDetail d
            LEFT JOIN FA_ItemMasterData i ON d.ItemCode = i.ItemCode
            WHERE d.TRX_UID = ?
        ", [$trxUid]);
    }

    /**
     * Delete all details by TRX_UID
     *
     * @param string $trxUid
     * @return int
     */
    public function deleteByTrxUid(string $trxUid): int
    {
        return DB::delete("DELETE FROM INV_MR_ReceiveDetail WHERE TRX_UID = ?", [$trxUid]);
    }

    /**
     * Update detail item
     *
     * @param string $lineUid
     * @param array $data
     * @return int
     */
    public function update(string $lineUid, array $data): int
    {
        $updateFields = [];
        $updateValues = [];
        
        $allowedFields = ['TRX_Date', 'Brand', 'QtyTotal', 'Unit', 'LineRemarks', 'RefNumber'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateFields[] = "$field = ?";
                $updateValues[] = $data[$field];
            }
        }
        
        if (empty($updateFields)) {
            return 0;
        }
        
        $updateValues[] = $lineUid;
        
        $sql = "UPDATE IM_RMIN_Detail SET " . implode(', ', $updateFields) . " WHERE LINE_UID = ?";
        
        return DB::update($sql, $updateValues);
    }

    /**
     * Get detail by LINE_UID
     *
     * @param string $lineUid
     * @return object|null
     */
    public function findByLineUid(string $lineUid): ?object
    {
        return DB::selectOne(
            "SELECT * FROM INV_MR_ReceiveDetail WHERE LineUID = ?",
            [$lineUid]
        );
    }
}
