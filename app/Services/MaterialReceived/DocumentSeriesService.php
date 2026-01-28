<?php

namespace App\Services\MaterialReceived;

use App\Services\MaterialReceived\Contracts\DocumentSeriesServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Document Series Service
 * Handles document series management for Material Received
 */
class DocumentSeriesService implements DocumentSeriesServiceInterface
{
    /**
     * Map of document series codes to series numbers
     */
    protected array $codeToSeriesMap = [
        'MEI-PO' => 234,
        'MEI-NON' => 240,
        'MEI-GDG' => 229,
        'SKC-PLANT' => 226,
        'BUKTI-PENE' => 234,
        'KONFIRMASI' => 240,
    ];

    /**
     * Map of description to codes
     */
    protected array $descToCodeMap = [
        'Bukti Penerimaan Barang Pembelian (MEI)' => 'MEI-PO',
        'Konfirmasi Penerimaan Non Barang / Jasa (MEI)' => 'MEI-NON',
        'Penerimaan Barang Antar Gudang (MEI)' => 'MEI-GDG',
        'Penerimaan Antar Plant (Dari SKC)' => 'SKC-PLANT',
        'Adjustment RM Stock IN (MEI)' => 'MEI-ADJ',
        'Bukti Penerimaan Barang Retur' => 'RETUR',
        'Penerimaan Barang Antar Gudang (SKC)' => 'SKC-GDG',
        'Penerimaan Antar Plant (Dari SKI)' => 'SKI-PLANT',
        'Konfirmasi Penerimaan Non Barang / Jasa (SKC)' => 'SKC-NON',
        'Penerimaan Barang Non Pembelian' => 'NON-PO',
    ];

    /**
     * Map of series codes to icons
     */
    protected array $iconMap = [
        'MEI-PO' => '📦',
        'MEI-NON' => '📄',
        'MEI-GDG' => '🏭',
        'SKC-PLANT' => '🌐',
        'MEI-ADJ' => '⚙️',
        'RETUR' => '↩️',
        'SKC-GDG' => '🏪',
        'SKI-PLANT' => '🗺️',
        'SKC-NON' => '📋',
        'NON-PO' => '📥',
    ];

    /**
     * Get available document series for user
     *
     * @param int $userId
     * @param int $moduleId
     * @return array
     */
    public function getDocumentSeries(int $userId, int $moduleId): array
    {
        try {
            $series = DB::select('EXEC dbo.SP_ZOpenDocSeries ?, ?', [
                $userId,
                $moduleId
            ]);
            
            return array_map(function($item) {
                $docSeries = $item->DocSeries ?? 0;
                
                // Map document series to codes
                $codeFromSeries = [
                    234 => 'MEI-PO',
                    240 => 'MEI-NON',
                    229 => 'MEI-GDG',
                    226 => 'SKC-PLANT'
                ];
                
                $code = $codeFromSeries[$docSeries] ?? $this->generateCodeFromDesc($item->DocDesc ?? '');
                
                return [
                    'id' => $code,
                    'name' => $item->DocDesc ?? '',
                    'code' => $code,
                    'series' => $docSeries,
                    'icon' => $this->getIconForSeries($code)
                ];
            }, $series);
            
        } catch (\Exception $e) {
            Log::error('Error loading document series', [
                'error' => $e->getMessage(),
                'userId' => $userId,
                'moduleId' => $moduleId
            ]);
            throw $e;
        }
    }

    /**
     * Generate code from description
     *
     * @param string $desc
     * @return string
     */
    public function generateCodeFromDesc(string $desc): string
    {
        return $this->descToCodeMap[$desc] ?? strtoupper(str_replace(' ', '-', substr($desc, 0, 10)));
    }

    /**
     * Get icon for series code
     *
     * @param string $code
     * @return string
     */
    public function getIconForSeries(string $code): string
    {
        return $this->iconMap[$code] ?? '📄';
    }

    /**
     * Get series number by code
     *
     * @param string $code
     * @return int|null
     */
    public function getSeriesNumberByCode(string $code): ?int
    {
        return $this->codeToSeriesMap[$code] ?? null;
    }

    /**
     * Check if series code requires manual input
     *
     * @param string $code
     * @return bool
     */
    public function isManualInputRequired(string $code): bool
    {
        return !isset($this->codeToSeriesMap[$code]);
    }
}
