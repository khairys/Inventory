<?php

namespace App\Services\MaterialReceived\Contracts;

use Illuminate\Http\Request;

/**
 * Interface for Material Received Document Service
 * Handles CRUD operations for Material Received documents
 */
interface ReceivedDocumentServiceInterface
{
    /**
     * Get paginated list of received documents
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    public function getList(array $filters): \Illuminate\Support\Collection;

    /**
     * Get single document by DocNo
     *
     * @param string $docNo
     * @return array
     */
    public function getByDocNo(string $docNo): array;

    /**
     * Get document details by TRX_UID
     *
     * @param string $trxUid
     * @return array
     */
    public function getDetails(string $trxUid): array;

    /**
     * Get document header by TRX_UID
     *
     * @param string $trxUid
     * @return object|null
     */
    public function getHeaderByTrxUid(string $trxUid): ?object;

    /**
     * Create new document
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array;

    /**
     * Update existing document
     *
     * @param string $trxUid
     * @param array $data
     * @return array
     */
    public function update(string $trxUid, array $data): array;

    /**
     * Delete document
     *
     * @param string $trxUid
     * @return bool
     */
    public function delete(string $trxUid): bool;

    /**
     * Generate new document number
     *
     * @param string $docType
     * @param string $date
     * @return array
     */
    public function generateDocNo(string $docType, string $date): array;

    /**
     * Generate next reference number
     *
     * @param int $deptId
     * @param string $trxDate
     * @return array
     */
    public function generateRefNumber(int $deptId, string $trxDate): array;
}
