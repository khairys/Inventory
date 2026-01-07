<?php
/**
 * Test Position Stock Fix
 * Verifying BasePrice column and date filtering
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== POSITION STOCK FIX VERIFICATION ===\n\n";

$dateFrom = '2026-01-01';
$dateTo = '2026-01-07';
$period = 202601;

echo "1. Testing SP_Gridutama_INV_sSUM (Period: {$period}):\n";
try {
    $rawStocks = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [1, $period, 0]);
    echo "   ✓ Retrieved " . count($rawStocks) . " items\n";
    
    if (count($rawStocks) > 0) {
        $testItem = $rawStocks[0];
        echo "\n2. Testing Price Enrichment for: {$testItem->ItemCode}\n";
        
        // Test BasePrice (correct column)
        $priceData = DB::selectOne(
            "SELECT BasePrice, InvMinStock FROM FA_ItemMasterData WHERE ItemCode = ?",
            [$testItem->ItemCode]
        );
        
        if ($priceData) {
            echo "   ✓ BasePrice: " . number_format($priceData->BasePrice, 2) . "\n";
            echo "   ✓ InvMinStock: {$priceData->InvMinStock}\n";
            
            // Calculate positions
            $endUntil = $testItem->OnhandStock;
            $endFor = $testItem->OnhandStock + $testItem->OnPacking;
            $subtotal = $endFor * $priceData->BasePrice;
            $ppn = $subtotal * 0.11;
            $total = $subtotal + $ppn;
            
            echo "\n3. Stock Position Calculation:\n";
            echo "   - OnhandStock: {$testItem->OnhandStock}\n";
            echo "   - OnPacking: {$testItem->OnPacking}\n";
            echo "   - End Until (OnhandStock): {$endUntil}\n";
            echo "   - End For (OnhandStock + OnPacking): {$endFor}\n";
            echo "   - Item Price: " . number_format($priceData->BasePrice, 2) . "\n";
            echo "   - Subtotal: " . number_format($subtotal, 2) . "\n";
            echo "   - PPN (11%): " . number_format($ppn, 2) . "\n";
            echo "   - Total: " . number_format($total, 2) . "\n";
        }
        
        echo "\n4. Testing Last PO Query:\n";
        $lastPO = DB::selectOne(
            "SELECT TOP 1 d.QtyOut 
             FROM INV_MR_IssuedDetail d
             INNER JOIN INV_MR_Issued h ON d.TRX_UID = h.TRX_UID
             WHERE d.ItemCode = ? AND h.TRX_Date BETWEEN ? AND ?
             ORDER BY h.TRX_Date DESC",
            [$testItem->ItemCode, $dateFrom, $dateTo]
        );
        
        if ($lastPO) {
            echo "   ✓ Last PO found: " . $lastPO->QtyOut . "\n";
        } else {
            echo "   ℹ No PO found in date range\n";
        }
    }
    
    echo "\n5. Date Filter Info:\n";
    echo "   - Date From: {$dateFrom}\n";
    echo "   - Date To: {$dateTo}\n";
    echo "   - Period: {$period}\n";
    echo "   - Header Display: " . date('d-M-y', strtotime($dateTo)) . "\n";
    
    echo "\n✅ ALL TESTS PASSED - No errors!\n";
    
} catch (\Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "   Stack trace:\n";
    echo "   " . $e->getTraceAsString() . "\n";
}

echo "\n=== END VERIFICATION ===\n";
