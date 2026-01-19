<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Document Number Registration Helper
 * 
 * Helper untuk register/save document numbers yang sudah digunakan
 * Memanggil SP_ZDOC_SaveRegisterNumber setelah berhasil save document
 */
class DocumentNumberHelper
{
    /**
     * Register document number ke database
     * WAJIB dipanggil setelah:
     * - Insert new document
     * - Update document dengan DocNo baru
     * 
     * @param int $moduleId Module ID (6=Stock, 7=Received, 8=Issued)
     * @param int $docSeries Document series number
     * @param string $docNumber Generated document number
     * @param int $userId User yang save document
     * @param string $trxDate Transaction date (Y-m-d format)
     * @param string $location Location code (default: SKI)
     * @return bool Success status
     */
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
            
            // Call SP_ZDOC_SaveRegisterNumber
            DB::statement("EXEC SP_ZDOC_SaveRegisterNumber ?, ?, ?, ?, ?, ?", [
                $moduleId,
                $docSeries,
                $docNumber,
                $userId,
                $trxDate,
                $location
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
    
    /**
     * Validate apakah document number sudah terdaftar
     * 
     * @param string $docNumber
     * @return bool True jika sudah terdaftar
     */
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
    
    /**
     * Get next available document number untuk series tertentu
     * 
     * @param int $series Document series number
     * @param string $date Transaction date
     * @return array|null ['DocNo' => string, 'DocNum' => int, 'NoUnik' => string]
     */
    public static function generateDocumentNumber(int $series, string $date): ?array
    {
        try {
            $result = DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [$date, $series]);
            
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
