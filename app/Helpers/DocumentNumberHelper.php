<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Helper untuk generate dan registrasi nomor dokumen
 * Menggunakan stored procedure SP_ZDocNumbering dan SP_ZDOC_SaveRegisterNumber
 */
class DocumentNumberHelper
{
    /** Registrasi nomor dokumen ke database */
    public static function registerDocumentNumber(
        int $moduleId,
        int $docSeries,
        string $docNumber,
        int $userId,
        string $trxDate,
        string $location = 'SKI'
    ): bool {
        try {
            Log::info('Registering document number', [
                'moduleId' => $moduleId,
                'docSeries' => $docSeries,
                'docNumber' => $docNumber,
                'userId' => $userId,
                'trxDate' => $trxDate,
                'location' => $location
            ]);
            
            $docYear = (int)date('Y', strtotime($trxDate));
            DB::statement("CALL SP_ZDOC_SaveRegisterNumber(?, ?, ?, ?)", [
                $docYear,
                $docSeries,
                $docNumber,
                $userId
            ]);
            
            Log::info('Document number registered successfully', [
                'docNumber' => $docNumber
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Failed to register document number', [
                'error' => $e->getMessage(),
                'moduleId' => $moduleId,
                'docSeries' => $docSeries,
                'docNumber' => $docNumber
            ]);
            
            return false;
        }
    }
    
    /** Cek apakah nomor dokumen sudah terdaftar */
    public static function isDocumentNumberRegistered(string $docNumber): bool
    {
        try {
            $result = DB::selectOne(
                "SELECT COUNT(*) as count FROM ZDOC_RegisterNumber WHERE DocNo = ?",
                [$docNumber]
            );
            
            return $result && $result->count > 0;
            
        } catch (\Exception $e) {
            Log::error('Error checking document number registration', [
                'error' => $e->getMessage(),
                'docNumber' => $docNumber
            ]);
            
            return false;
        }
    }
    
    /** Generate nomor dokumen baru untuk series tertentu */
    public static function generateDocumentNumber(int $series, string $date): ?array
    {
        try {
            $result = DB::selectOne("CALL SP_ZDocNumbering(?, ?)", [$date, $series]);
            
            if (!$result || !isset($result->DocNo)) {
                Log::error('Failed to generate document number', [
                    'series' => $series,
                    'date' => $date
                ]);
                return null;
            }
            
            return [
                'DocNo' => trim($result->DocNo),
                'DocNum' => $result->DocNum ?? null,
                'NoUnik' => $result->NoUnik ?? null
            ];
            
        } catch (\Exception $e) {
            Log::error('Error generating document number', [
                'error' => $e->getMessage(),
                'series' => $series,
                'date' => $date
            ]);
            
            return null;
        }
    }
}
