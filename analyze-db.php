<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ANALISA DATABASE DB_TEST ===\n\n";

// 1. Ambil daftar FUNCTIONS
echo "=== FUNCTIONS ===\n";
$functions = DB::select("
    SELECT ROUTINE_NAME, CREATED, LAST_ALTERED
    FROM INFORMATION_SCHEMA.ROUTINES 
    WHERE ROUTINE_TYPE = 'FUNCTION'
    ORDER BY ROUTINE_NAME
");

echo "Total Functions: " . count($functions) . "\n\n";
foreach ($functions as $idx => $func) {
    echo ($idx + 1) . ". " . $func->ROUTINE_NAME . "\n";
}

echo "\n\n";

// 2. Ambil daftar STORED PROCEDURES
echo "=== STORED PROCEDURES ===\n";
$procedures = DB::select("
    SELECT ROUTINE_NAME, CREATED, LAST_ALTERED
    FROM INFORMATION_SCHEMA.ROUTINES 
    WHERE ROUTINE_TYPE = 'PROCEDURE'
    ORDER BY ROUTINE_NAME
");

echo "Total Procedures: " . count($procedures) . "\n\n";
$categorized = [];
foreach ($procedures as $proc) {
    $name = $proc->ROUTINE_NAME;
    
    // Kategorisasi berdasarkan prefix
    if (str_starts_with($name, 'SP_AddEdit_')) {
        $categorized['CRUD Operations'][] = $name;
    } elseif (str_starts_with($name, 'SP_Cari_') || str_contains($name, 'Cari')) {
        $categorized['Search/Lookup'][] = $name;
    } elseif (str_starts_with($name, 'SP_Gridutama_')) {
        $categorized['Grid/Display'][] = $name;
    } elseif (str_contains($name, 'Report') || str_contains($name, 'REPORT')) {
        $categorized['Reports'][] = $name;
    } elseif (str_contains($name, 'INV_')) {
        $categorized['Inventory'][] = $name;
    } elseif (str_contains($name, 'PROD_')) {
        $categorized['Production'][] = $name;
    } elseif (str_contains($name, 'MKT_') || str_contains($name, 'Sales')) {
        $categorized['Marketing/Sales'][] = $name;
    } elseif (str_contains($name, 'FA_') || str_contains($name, 'Finance')) {
        $categorized['Finance/Accounting'][] = $name;
    } elseif (str_contains($name, 'HR_') || str_contains($name, 'Att_')) {
        $categorized['HR/Attendance'][] = $name;
    } else {
        $categorized['Others'][] = $name;
    }
}

foreach ($categorized as $category => $procs) {
    echo "\n[$category] - Total: " . count($procs) . "\n";
    foreach ($procs as $idx => $procName) {
        echo "  " . ($idx + 1) . ". " . $procName . "\n";
    }
}

echo "\n\n";

// 3. Ambil daftar VIEWS
echo "=== VIEWS ===\n";
$views = DB::select("
    SELECT TABLE_NAME 
    FROM INFORMATION_SCHEMA.VIEWS 
    ORDER BY TABLE_NAME
");

echo "Total Views: " . count($views) . "\n\n";
foreach ($views as $idx => $view) {
    echo ($idx + 1) . ". " . $view->TABLE_NAME . "\n";
}

echo "\n\n=== ANALISA SELESAI ===\n";
