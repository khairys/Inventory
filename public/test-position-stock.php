<?php
/**
 * Test Position Stock Analysis
 * Finding the correct stored procedure and parameters
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== POSITION STOCK ANALYSIS ===\n\n";

// Test 1: Check FA_ItemMasterData columns
echo "1. FA_ItemMasterData Table Structure:\n";
try {
    $columns = DB::select("
        SELECT COLUMN_NAME, DATA_TYPE 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_NAME = 'FA_ItemMasterData' 
        AND COLUMN_NAME LIKE '%Price%' OR COLUMN_NAME LIKE '%Cost%'
    ");
    foreach ($columns as $col) {
        echo "   - {$col->COLUMN_NAME}: {$col->DATA_TYPE}\n";
    }
} catch (\Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n2. Testing SP_Gridutama_INV_sSUM with actual date range:\n";
try {
    $dateFrom = '2026-01-01';
    $dateTo = '2026-01-07';
    $period = 202601;
    
    $result = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [1, $period, 0]);
    
    if (count($result) > 0) {
        echo "   SUCCESS: " . count($result) . " rows returned\n";
        echo "   Sample data (first row):\n";
        $first = $result[0];
        foreach ($first as $key => $value) {
            $displayValue = is_string($value) ? substr($value, 0, 30) : $value;
            echo "   - {$key}: {$displayValue}\n";
        }
        
        // Check if we can get price from FA_ItemMasterData
        echo "\n3. Price Information Test:\n";
        $itemCode = $first->ItemCode;
        $priceData = DB::selectOne("
            SELECT ItemCode, BasePrice, InvMinStock 
            FROM FA_ItemMasterData 
            WHERE ItemCode = ?
        ", [$itemCode]);
        
        if ($priceData) {
            echo "   ItemCode: {$priceData->ItemCode}\n";
            echo "   BasePrice: {$priceData->BasePrice}\n";
            echo "   InvMinStock: {$priceData->InvMinStock}\n";
        }
    }
} catch (\Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n4. Checking available SPs for Position Stock:\n";
try {
    $sps = DB::select("
        SELECT ROUTINE_NAME 
        FROM INFORMATION_SCHEMA.ROUTINES 
        WHERE ROUTINE_TYPE = 'PROCEDURE' 
        AND (ROUTINE_NAME LIKE '%Position%' OR ROUTINE_NAME LIKE '%Stock%' OR ROUTINE_NAME LIKE '%INV_s%')
        ORDER BY ROUTINE_NAME
    ");
    foreach ($sps as $sp) {
        echo "   - {$sp->ROUTINE_NAME}\n";
    }
} catch (\Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n=== END ANALYSIS ===\n";
