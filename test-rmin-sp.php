<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Testing SP_Gridutama_RMIN with correct parameters ===\n\n";

try {
    // nGrid, nModuleId, cLocation, nPeriode, nDeptId, nDateFrom, nDateTo
    $result = DB::select("EXEC SP_Gridutama_RMIN 
        @nGrid = ?, 
        @nModuleId = ?, 
        @cLocation = ?, 
        @nPeriode = ?, 
        @nDeptId = ?,
        @nDateFrom = ?,
        @nDateTo = ?", 
        [0, 0, 'SKI', 0, 0, '2024-01-01', '2026-12-31']
    );
    
    echo "✅ Success! Found " . count($result) . " records\n\n";
    
    if(!empty($result)) {
        echo "Sample record:\n";
        $sample = $result[0];
        foreach($sample as $key => $value) {
            echo "  {$key}: {$value}\n";
        }
    }
} catch(\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
