<?php

namespace App\Services\MaterialReceived\Contracts;

/**
 * Interface for Material Received Approval Service
 * Handles approval workflow for Material Received documents
 */
interface ReceivedApprovalServiceInterface
{
    /**
     * Print document (status 1 -> 2)
     *
     * @param string $trxUid
     * @param int $userId
     * @return array
     */
    public function printDocument(string $trxUid, int $userId): array;

    /**
     * Approve document by department (status 2 -> 3)
     *
     * @param string $trxUid
     * @param int $userId
     * @return array
     */
    public function approveDept(string $trxUid, int $userId): array;

    /**
     * Approve inter-warehouse transfer
     *
     * @param string $trxUid
     * @param int $userId
     * @param int $deptIdTo
     * @return array
     */
    public function approveInterWarehouse(string $trxUid, int $userId, int $deptIdTo): array;

    /**
     * Get transaction log/history
     *
     * @param string $trxUid
     * @return array
     */
    public function getTransactionLog(string $trxUid): array;

    /**
     * Get approval history
     *
     * @param string $trxUid
     * @return array
     */
    public function getApprovalHistory(string $trxUid): array;

    /**
     * Get available actions based on document status
     *
     * @param int $userId
     * @param int $docStatus
     * @return array
     */
    public function getAvailableActions(int $userId, int $docStatus): array;
}
