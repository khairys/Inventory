<?php
/**
 * Analyze PencarianInternship.txt pattern and find correct parameters
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== ANALYZING PencarianInternship.txt ===\n\n";

// Read the file
$file = file("C:\\laragon\\www\\IMAP\\PencarianInternship .txt");
echo "Total lines: " . count($file) . "\n";
echo "Total items: " . (count($file) - 1) . " (excluding header)\n\n";

// Analyze patterns
$firstItem = explode("\t", $file[1]);
$lastItem = explode("\t", end($file));

echo "First item:\n";
echo "  ItemCode: " . trim($firstItem[1]) . "\n";
echo "  StockPack: " . trim($firstItem[4]) . "\n";
echo "  StockContent: " . trim($firstItem[6]) . "\n";
echo "  ItemGroup: " . trim($firstItem[10]) . "\n";
echo "  ItemType: " . trim($firstItem[11]) . "\n\n";

echo "Last item (summary line):\n";
echo "  Raw: " . $file[count($file)-1] . "\n\n";

// Count StockPack = 1.00
$stockPack1Count = 0;
$itemGroups = [];
$itemTypes = [];

for ($i = 1; $i < count($file) - 1; $i++) { // Skip header and last summary
    $cols = explode("\t", $file[$i]);
    if (count($cols) >= 12) {
        $stockPack = trim($cols[4]);
        $itemGroup = trim($cols[10]);
        $itemType = trim($cols[11]);
        
        if ($stockPack == '1.00') $stockPack1Count++;
        if ($itemGroup !== '') $itemGroups[$itemGroup] = ($itemGroups[$itemGroup] ?? 0) + 1;
        if ($itemType !== '') $itemTypes[$itemType] = ($itemTypes[$itemType] ?? 0) + 1;
    }
}

echo "Analysis:\n";
echo "  Items with StockPack=1.00: $stockPack1Count\n";
echo "  ItemGroups distribution: " . json_encode($itemGroups) . "\n";
echo "  ItemTypes distribution: " . json_encode($itemTypes) . "\n\n";

echo "=== TESTING ELSE BLOCK (Other Series) ===\n\n";

// Based on SP logic, ELSE block is triggered when series NOT IN (273,235,247,243,275)
$testParams = [
    ['series' => 244, 'name' => 'IADJ (Adjustment)', 'deptId' => 2, 'location' => 'SKI'],
    ['series' => 250, 'name' => 'Unknown Series', 'deptId' => 2, 'location' => 'SKI'],
    ['series' => 1, 'name' => 'Series 1', 'deptId' => 2, 'location' => 'SKI'],
    ['series' => 100, 'name' => 'Series 100', 'deptId' => 2, 'location' => 'SKI'],
];

foreach ($testParams as $params) {
    echo "Testing Series {$params['series']} ({$params['name']}):\n";
    echo str_repeat('-', 80) . "\n";
    
    try {
        $results = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
            '',
            $params['deptId'],
            $params['location'],
            $params['series']
        ]);
        
        $totalItems = count($results);
        echo "  Total Items: $totalItems\n";
        
        if ($totalItems > 0) {
            // Count StockPack = 1
            $sp1 = collect($results)->filter(function($item) {
                return $item->StockPack > 0 && $item->StockPack < 10;
            })->count();
            
            // Count StockPack = 99999999
            $sp99 = collect($results)->where('StockPack', 99999999)->count();
            
            // Count real stock content
            $scReal = collect($results)->filter(function($item) {
                return $item->StockContent > 0 && $item->StockContent < 99999999;
            })->count();
            
            echo "  StockPack 1-10: $sp1\n";
            echo "  StockPack 99999999: $sp99\n";
            echo "  StockContent (real): $scReal\n";
            
            // Check if matches pattern
            $matches = (
                $totalItems >= 400 && $totalItems <= 500 &&
                $sp1 > 0 &&
                $scReal > 0
            );
            
            if ($matches) {
                echo "\n  ✅ MATCHES PencarianInternship.txt pattern!\n";
                echo "  This is likely the correct series!\n";
                
                // Show sample
                echo "\n  Sample 5 items:\n";
                foreach (array_slice($results, 0, 5) as $item) {
                    echo sprintf(
                        "    %-20s | SP:%.2f | SC:%.2f | IG:%s | IT:%s\n",
                        substr($item->ItemCode, 0, 20),
                        $item->StockPack,
                        $item->StockContent,
                        $item->ItemGroup ?? 'N/A',
                        $item->ItemType ?? 'N/A'
                    );
                }
            }
        } else {
            echo "  No items returned\n";
        }
        
    } catch (\Exception $e) {
        echo "  Error: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "\n=== CONCLUSION ===\n";
echo "Based on SP_Cari_StockRM logic:\n";
echo "- Series 235, 243, 247, 273: Returns ALL items with StockPack=99999999 (catalog)\n";
echo "- Series 275: Returns items with StockPack=1, calculated StockContent (ELSE IF)\n";
echo "- Other series: Returns items with calculated StockPack and StockContent (ELSE)\n\n";
echo "PencarianInternship.txt shows StockPack=1.00 consistently,\n";
echo "which suggests it's using the ELSE block with a different series number.\n";
