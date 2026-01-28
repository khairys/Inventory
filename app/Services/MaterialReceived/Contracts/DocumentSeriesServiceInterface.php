<?php

namespace App\Services\MaterialReceived\Contracts;

/**
 * Interface for Document Series Service
 * Handles document series management
 */
interface DocumentSeriesServiceInterface
{
    /**
     * Get available document series for user
     *
     * @param int $userId
     * @param int $moduleId
     * @return array
     */
    public function getDocumentSeries(int $userId, int $moduleId): array;

    /**
     * Generate code from description
     *
     * @param string $desc
     * @return string
     */
    public function generateCodeFromDesc(string $desc): string;

    /**
     * Get icon for series code
     *
     * @param string $code
     * @return string
     */
    public function getIconForSeries(string $code): string;

    /**
     * Get series number by code
     *
     * @param string $code
     * @return int|null
     */
    public function getSeriesNumberByCode(string $code): ?int;
}
