<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TEST SP_Gridutama_INV_sSUM ===\n\n";

try {
    // SP_Gridutama_INV_sSUM hanya butuh 3 parameter:
    // @nGrid (1 = Summary, 2 = Detail, 3 = Per Period)
    // @nPeriod (format: YYYYMM)
    // @nFilterData (0 atau 1)
    
    $result = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?, ?", [
        1,          // @nGrid = 1 (Stock Summary)
        202601,     // @nPeriod = January 2026
        0           // @nFilterData
    ]);
    
    echo "Total rows: " . count($result) . "\n\n";
    
    if (count($result) > 0) {
        echo "Sample Data (First 3 rows):\n";
        echo str_repeat("=", 120) . "\n";
        
        for ($i = 0; $i < min(3, count($result)); $i++) {
            echo "\n[Row " . ($i + 1) . "]\n";
            foreach (get_object_vars($result[$i]) as $key => $val) {
                $displayVal = $val;
                if (is_string($val) && strlen($val) > 50) {
                    $displayVal = substr($val, 0, 50) . '...';
                }
                echo sprintf("  %-20s: %s\n", $key, $displayVal ?? 'NULL');
            }
        }
        
        echo "\n" . str_repeat("=", 120) . "\n";
        echo "\nAll Columns:\n";
        foreach (get_object_vars($result[0]) as $key => $val) {
            echo "- $key\n";
        }
    } else {
        echo "No data returned\n";
    }
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n\n=== TEST SELESAI ===\n";
