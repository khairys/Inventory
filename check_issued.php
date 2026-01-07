<?php
// Check INV_MR_IssuedDetail and INV_MR_Issued table structure
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== CHECKING INV_MR_IssuedDetail COLUMNS ===\n";
    $cols1 = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'INV_MR_IssuedDetail' ORDER BY ORDINAL_POSITION");
    foreach ($cols1 as $c) echo "- {$c->COLUMN_NAME}\n";
    
    echo "\n=== CHECKING INV_MR_Issued COLUMNS ===\n";
    $cols2 = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'INV_MR_Issued' ORDER BY ORDINAL_POSITION");
    foreach ($cols2 as $c) echo "- {$c->COLUMN_NAME}\n";
    
    echo "\n=== SAMPLE FROM INV_MR_Issued (looking for DeptId) ===\n";
    $sample = DB::select("SELECT TOP 1 * FROM INV_MR_Issued");
    if (count($sample) > 0) {
        $keys = array_keys((array)$sample[0]);
        echo "Columns: " . implode(', ', $keys) . "\n";
    }
    
} catch(\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
