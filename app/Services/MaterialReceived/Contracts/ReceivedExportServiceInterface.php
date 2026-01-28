<?php

namespace App\Services\MaterialReceived\Contracts;

/**
 * Interface for Material Received Export Service
 * Handles Excel export functionality
 */
interface ReceivedExportServiceInterface
{
    /**
     * Export received items to Excel
     *
     * @param array $filters
     * @return void
     */
    public function exportToExcel(array $filters): void;
}
