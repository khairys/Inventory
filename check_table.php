<?php
// Check FA_ItemMasterData columns
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== CHECKING FA_ItemMasterData TABLE STRUCTURE ===\n\n";
    
    $columns = DB::select("SELECT COLUMN_NAME, DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'FA_ItemMasterData' ORDER BY ORDINAL_POSITION");
    
    foreach ($columns as $col) {
        echo "{$col->COLUMN_NAME} ({$col->DATA_TYPE})\n";
    }
    
    echo "\n=== CHECKING IF DeptId EXISTS ===\n";
    $hasDeptId = collect($columns)->contains(fn($c) => strtolower($c->COLUMN_NAME) === 'deptid');
    echo $hasDeptId ? "DeptId EXISTS\n" : "DeptId DOES NOT EXIST\n";
    
    echo "\n=== SAMPLE DATA (first 5 rows) ===\n";
    $samples = DB::select("SELECT TOP 5 * FROM FA_ItemMasterData");
    
    if (count($samples) > 0) {
        $first = $samples[0];
        echo "Columns in result: " . implode(', ', array_keys((array)$first)) . "\n";
    }
    
} catch(\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
