<?php

namespace App\Traits;

use Illuminate\Support\Facades\Session;

/**
 * Trait HasPeriodManagement
 * Provides period management methods for controllers
 */
trait HasPeriodManagement
{
    /**
     * Get current selected period from session
     *
     * @return int
     */
    protected function getCurrentPeriod(): int
    {
        $periode = Session::get('selected_period');
        
        if (!$periode) {
            $periode = (int) date('Ym');
            Session::put('selected_period', $periode);
        }
        
        return (int) $periode;
    }

    /**
     * Get current period name from session
     *
     * @return string
     */
    protected function getCurrentPeriodName(): string
    {
        return Session::get('selected_period_name', date('M Y'));
    }

    /**
     * Calculate date range from period
     *
     * @param int $periode Format: YYYYMM
     * @return array ['dateFrom' => 'Y-m-d', 'dateTo' => 'Y-m-d']
     */
    protected function getDateRangeFromPeriod(int $periode): array
    {
        $year = (int) substr($periode, 0, 4);
        $month = (int) substr($periode, 4, 2);
        
        $dateFrom = sprintf('%04d-%02d-01', $year, $month);
        $dateTo = date('Y-m-t', strtotime($dateFrom));
        
        return [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo
        ];
    }

    /**
     * Determine filter parameters based on request
     *
     * @param string|null $dateFromInput
     * @param string|null $dateToInput
     * @param int $periode
     * @return array
     */
    protected function resolveFilterParams(?string $dateFromInput, ?string $dateToInput, int $periode): array
    {
        $usingDateFilter = (!empty($dateFromInput) || !empty($dateToInput));
        
        if ($usingDateFilter) {
            return [
                'dateFrom' => $dateFromInput ?: date('Y-m-01'),
                'dateTo' => $dateToInput ?: date('Y-m-d'),
                'periodeParam' => 0,
                'usingDateFilter' => true
            ];
        }
        
        $dateRange = $this->getDateRangeFromPeriod($periode);
        
        return [
            'dateFrom' => $dateRange['dateFrom'],
            'dateTo' => $dateRange['dateTo'],
            'periodeParam' => $periode,
            'usingDateFilter' => false
        ];
    }

    /**
     * Save period to session
     *
     * @param int $periodCode
     * @param string $journalPeriod
     * @return void
     */
    protected function savePeriodToSession(int $periodCode, string $journalPeriod): void
    {
        Session::put('selected_period', $periodCode);
        Session::put('selected_period_name', $journalPeriod);
        Session::save();
    }
}
