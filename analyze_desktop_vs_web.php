<?php
/**
 * Deep Analysis: Desktop vs Web App Column Mapping
 * Compare actual desktop data with web implementation
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "========================================\n";
echo "DESKTOP vs WEB APP ANALYSIS\n";
echo "========================================\n\n";

// Test different series numbers from desktop app
$testCases = [
    ['name' => 'MEI (Default)', 'series' => 235, 'location' => 'SKI'],
    ['name' => 'RETUR (Screenshot)', 'series' => 275, 'location' => 'SKI'],
    ['name' => 'SKI-SKC', 'series' => 242, 'location' => 'SKI'],
    ['name' => 'MEI-PROSES', 'series' => 243, 'location' => 'SKI'],
];

foreach ($testCases as $test) {
    echo "=== TEST: {$test['name']} ===\n";
    echo "Series: {$test['series']}, Location: {$test['location']}\n\n";
    
    try {
        $results = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
            '',  // search
            0,   // deptId
            $test['location'],
            $test['series']
        ]);
        
        echo "Total Records: " . count($results) . "\n";
        
        if (count($results) > 0) {
            // Show first record details
            echo "\nFirst Record Analysis:\n";
            echo "----------------------------------------\n";
            
            $first = (array) $results[0];
            foreach ($first as $key => $value) {
                $display = is_numeric($value) ? number_format((float)$value, 2) : ($value ?? 'NULL');
                echo sprintf("  %-20s : %s\n", $key, $display);
            }
            
            // Check stock values
            $hasNormalStock = false;
            foreach ($results as $record) {
                $record = (array) $record;
                $stockPack = (float)($record['StockPack'] ?? 0);
                $stockContent = (float)($record['StockContent'] ?? 0);
                
                if ($stockPack > 0 && $stockPack < 99999999) {
                    $hasNormalStock = true;
                    echo "\n✓ FOUND NORMAL STOCK!\n";
                    echo "  ItemCode: " . ($record['ItemCode'] ?? 'N/A') . "\n";
                    echo "  ItemName: " . ($record['ItemName'] ?? 'N/A') . "\n";
                    echo "  StockPack: " . number_format($stockPack, 2) . "\n";
                    echo "  StockContent: " . number_format($stockContent, 2) . "\n";
                    break;
                }
            }
            
            if (!$hasNormalStock) {
                echo "\n✗ All records have StockPack = 99999999\n";
            }
        }
        
        echo "\n";
        
    } catch (\Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n\n";
    }
}

// Now check column order from SP documentation
echo "========================================\n";
echo "COLUMN ORDER FROM DOCUMENTATION\n";
echo "========================================\n\n";

echo "According to STORED_PROCEDURES_MAPPING.md:\n";
echo "SP_Cari_StockRM Returns:\n";
echo "  1. Choice\n";
echo "  2. ItemCode\n";
echo "  3. ItemName\n";
echo "  4. Brand\n";
echo "  5. StockPack\n";
echo "  6. UnitPack\n";
echo "  7. StockContent\n";
echo "  8. UnitContent\n";
echo "  9. UomPack\n";
echo " 10. UomContent\n";
echo " 11. DocNo\n";
echo " 12. LineUID\n\n";

echo "Desktop App Shows:\n";
echo "Screenshot 1 (scrolled right):\n";
echo "  - Brand (empty/--)\n";
echo "  - Stock Pack (1.00, NOT 99999999!)\n";
echo "  - Unit Pack (Pcs, Unit, Set, Pak, etc)\n";
echo "  - Stock Content (1.00, 2.00, 81.00, etc)\n";
echo "  - Unit Content (Pcs, Unit, Set, etc)\n";
echo "  - Uom Pack (43, 62, 51, 40, etc)\n";
echo "  - Uom Content (43, 62, 51, 40, etc)\n";
echo "  - Item Group (4, 8, 0, 3, etc)\n";
echo "  - Item Type (1, 1, 1, etc)\n";
echo "  - Line UID (GUID)\n\n";

echo "Screenshot 2 (scrolled left):\n";
echo "  - Choice (checkbox)\n";
echo "  - Item Code (ITM-ADP-5V2A, CA1, etc)\n";
echo "  - Item Name (Adaptor Ncomputing, Adaptor Universal, etc)\n";
echo "  - Brand (empty/--)\n";
echo "  - Stock Pack (1.00)\n";
echo "  - Unit Pack (Pcs, Unit, Set, etc)\n";
echo "  - ...\n\n";

echo "========================================\n";
echo "KEY FINDINGS\n";
echo "========================================\n\n";

echo "1. Desktop app shows StockPack = 1.00 (NOT 99999999)\n";
echo "2. Desktop app shows varying StockContent (1.00, 2.00, 81.00, etc)\n";
echo "3. Brand column is EMPTY in desktop (shows '--')\n";
echo "4. Document type in screenshot: 'Pengeluaran Barang (Retur/DII)'\n";
echo "   → This is series 275 (RETUR)\n\n";

echo "HYPOTHESIS:\n";
echo "  - Different series number returns different data\n";
echo "  - OR there's a different stored procedure for desktop\n";
echo "  - OR desktop applies post-processing to hide 99999999 values\n\n";

echo "========================================\n";
echo "ANALYSIS COMPLETE\n";
echo "========================================\n";
