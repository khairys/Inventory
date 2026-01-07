<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Checking SP_Gridutama_RMIN ===\n\n";

// Check parameters
$params = DB::select("
    SELECT PARAMETER_NAME, DATA_TYPE, PARAMETER_MODE, CHARACTER_MAXIMUM_LENGTH
    FROM INFORMATION_SCHEMA.PARAMETERS 
    WHERE SPECIFIC_NAME = 'SP_Gridutama_RMIN'
    ORDER BY ORDINAL_POSITION
");

echo "Parameters:\n";
foreach($params as $p) {
    $len = $p->CHARACTER_MAXIMUM_LENGTH ?? '';
    echo "  {$p->PARAMETER_MODE} {$p->PARAMETER_NAME}: {$p->DATA_TYPE}({$len})\n";
}

// Test execute
echo "\n\nTesting SP_Gridutama_RMIN:\n";
try {
    $result = DB::select("EXEC SP_Gridutama_RMIN @nPeriodeSaring = ?, @cLocationAsal = ?", [0, 'SKI']);
    
    echo "Success! Found " . count($result) . " records\n\n";
    if(!empty($result)) {
        echo "Sample record:\n";
        print_r($result[0]);
    }
} catch(\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Check INV_MR_Receive table structure
echo "\n\n=== INV_MR_Receive Structure ===\n";
$cols = DB::select("
    SELECT TOP 5 COLUMN_NAME 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_NAME = 'INV_MR_Receive'
    ORDER BY ORDINAL_POSITION
");
foreach($cols as $c) echo "  - {$c->COLUMN_NAME}\n";
