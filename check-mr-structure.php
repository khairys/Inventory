<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== INV_MR_Receive Full Structure ===\n";
$cols = DB::select("
    SELECT COLUMN_NAME 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_NAME = 'INV_MR_Receive'
    ORDER BY ORDINAL_POSITION
");
foreach($cols as $c) echo "  - {$c->COLUMN_NAME}\n";

echo "\n=== Sample Data ===\n";
$data = DB::select("SELECT TOP 3 * FROM INV_MR_Receive ORDER BY CreatedDate DESC");
if(!empty($data)) print_r($data[0]);
