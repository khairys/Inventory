<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== EXPLORING INV_MR_sSUMPER TABLE ===\n\n";

// Total records
$total = DB::select('SELECT COUNT(*) as total FROM INV_MR_sSUMPER')[0]->total;
echo "Total records: $total\n\n";

// Sample data
echo "Sample 10 records:\n";
$samples = DB::select('SELECT TOP 10 * FROM INV_MR_sSUMPER');
foreach ($samples as $row) {
    echo sprintf(
        "ItemCode: %-20s | Loc: %-5s | Dept: %2d | Status: %d\n",
        $row->ItemCode,
        $row->Location ?? '?',
        $row->DeptId ?? 0,
        $row->LastDocStatus ?? 0
    );
}

// Check by Location and DeptId
echo "\n=== BY LOCATION AND DEPT ===\n";
$byLocDept = DB::select("
    SELECT Location, DeptId, LastDocStatus, COUNT(*) as total
    FROM INV_MR_sSUMPER
    GROUP BY Location, DeptId, LastDocStatus
    ORDER BY Location, DeptId, LastDocStatus
");

foreach ($byLocDept as $row) {
    echo sprintf(
        "Loc: %-5s | Dept: %2d | Status: %d | Count: %4d\n",
        $row->Location ?? '?',
        $row->DeptId ?? 0,
        $row->LastDocStatus ?? 0,
        $row->total
    );
}

// Find Location=SKI and DeptId=2
echo "\n=== LOCATION='SKI' AND DEPTID=2 ===\n";
$ski2 = DB::select("
    SELECT LastDocStatus, COUNT(*) as total
    FROM INV_MR_sSUMPER
    WHERE Location='SKI' AND DeptId=2
    GROUP BY LastDocStatus
");

if (count($ski2) > 0) {
    foreach ($ski2 as $row) {
        echo "LastDocStatus = " . $row->LastDocStatus . ": " . $row->total . " items\n";
    }
} else {
    echo "No records found for Location='SKI' AND DeptId=2\n";
}

// Try different locations/depts
echo "\n=== TRYING DIFFERENT LOCATIONS/DEPTS ===\n";
$combos = [
    ['SKI', 1],
    ['SKI', 2],
    ['SKI', 3],
    ['SKC', 2],
    ['SKC', 1],
];

foreach ($combos as $combo) {
    $count = DB::select("
        SELECT COUNT(*) as total
        FROM INV_MR_sSUMPER
        WHERE Location=? AND DeptId=? AND LastDocStatus=1
    ", $combo)[0]->total;
    
    echo sprintf("Location: %-5s | DeptId: %2d | Status=1: %4d items\n", $combo[0], $combo[1], $count);
}
