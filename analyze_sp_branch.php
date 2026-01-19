<?php
/**
 * Analisis branch mana dari SP_Cari_StockRM yang menghasilkan output seperti PencarianInternship.txt
 * 
 * Karakteristik output yang diharapkan:
 * - StockPack: SELALU 1.00
 * - StockContent: Nilai nyata (calculated)
 * - Total items: ~450 (bukan 7,516)
 * - Hanya items dengan stock > 0
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== TESTING DIFFERENT SERIES NUMBERS ===\n\n";

$testSeries = [
    235 => 'MEI (Material Equipment Issued)',
    242 => 'IAGK (Issued Alat Ganti Ke)',  
    243 => 'IAPK (Issued Alat Produksi Ke)',
    244 => 'IADJ (Issued Adjustment)',
    247 => 'ONP (Out Non Pembelian)',
    273 => 'HPROD (Hasil Produksi)',
    275 => 'RETUR (Retur Pembelian)',
    999 => 'UNKNOWN (Other series - ELSE block)'
];

$deptId = 2; // Dept Inventory
$location = 'SKI';
$search = '';

foreach ($testSeries as $series => $name) {
    echo "Testing Series $series ($name):\n";
    echo str_repeat('-', 80) . "\n";
    
    try {
        $results = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
            $search,
            $deptId,
            $location,
            $series
        ]);
        
        $totalItems = count($results);
        echo "  Total Items: $totalItems\n";
        
        if ($totalItems > 0) {
            // Analisis StockPack values
            $stockPack1 = collect($results)->where('StockPack', 1)->count();
            $stockPack99999999 = collect($results)->where('StockPack', 99999999)->count();
            $stockPackOther = $totalItems - $stockPack1 - $stockPack99999999;
            
            echo "  StockPack = 1: $stockPack1 items\n";
            echo "  StockPack = 99999999: $stockPack99999999 items\n";
            echo "  StockPack = Other: $stockPackOther items\n";
            
            // Analisis StockContent values
            $stockContent99999999 = collect($results)->where('StockContent', 99999999)->count();
            $stockContentReal = $totalItems - $stockContent99999999;
            
            echo "  StockContent = 99999999: $stockContent99999999 items\n";
            echo "  StockContent = Real value: $stockContentReal items\n";
            
            // Sample 5 items
            echo "\n  Sample 5 items:\n";
            foreach (array_slice($results, 0, 5) as $item) {
                echo sprintf(
                    "    %-20s | SP:%10s | SC:%10s | UP:%-10s | UC:%-10s\n",
                    substr($item->ItemCode, 0, 20),
                    number_format($item->StockPack, 2),
                    number_format($item->StockContent, 2),
                    $item->UnitPack ?? 'N/A',
                    $item->UnitContent ?? 'N/A'
                );
            }
            
            // Check if matches PencarianInternship.txt pattern
            $matches = (
                $totalItems >= 440 && $totalItems <= 460 &&
                $stockPack1 > 0 &&
                $stockContentReal > 0 &&
                $stockPack99999999 == 0
            );
            
            if ($matches) {
                echo "\n  ✅ MATCHES PencarianInternship.txt pattern!\n";
                echo "  ✅ This is the CORRECT series to use!\n";
            }
        } else {
            echo "  No items returned\n";
        }
        
    } catch (\Exception $e) {
        echo "  Error: " . $e->getMessage() . "\n";
    }
    
    echo "\n\n";
}

echo "\n=== CONCLUSION ===\n";
echo "Based on PencarianInternship.txt:\n";
echo "- Total items: 448 (excluding header)\n";
echo "- StockPack: ALL are 1.00\n";
echo "- StockContent: Real calculated values\n";
echo "- No 99999999 values anywhere\n";
echo "\nThe series that matches this pattern should be used in the web app.\n";
echo "Currently web app uses Series 235 (MEI) which goes to the wrong branch.\n";
