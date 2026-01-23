<?php
/**
 * Test Database Connection untuk Material Stock
 * Jalankan: php test-stock-db.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST DATABASE CONNECTION - MATERIAL STOCK ===\n\n";

try {
    // Test koneksi database
    echo "1. Testing Database Connection...\n";
    $pdo = DB::connection()->getPdo();
    echo "   ✓ Database connected successfully\n\n";
    
    // Test query stock data
    echo "2. Testing Stock Data Query...\n";
    $dateFrom = '2026-01-01';
    $dateTo = '2026-01-31';
    
    $query = "
        SELECT TOP 10
            ItemCode,
            ItemName,
            Unit,
            Category,
            ItemPrice,
            LastPO,
            EndUntil,
            EndFor,
            Subtotal,
            PPN,
            Total
        FROM ViewStockMonitoring
        WHERE EndFor BETWEEN ? AND ?
        ORDER BY ItemCode
    ";
    
    $results = DB::select($query, [$dateFrom, $dateTo]);
    echo "   ✓ Query executed successfully\n";
    echo "   ✓ Found " . count($results) . " records\n\n";
    
    if (count($results) > 0) {
        echo "3. Sample Data (First 3 records):\n";
        foreach(array_slice($results, 0, 3) as $index => $row) {
            echo "   Record " . ($index + 1) . ":\n";
            echo "     - ItemCode: " . ($row->ItemCode ?? 'NULL') . "\n";
            echo "     - ItemName: " . ($row->ItemName ?? 'NULL') . "\n";
            echo "     - Category: " . ($row->Category ?? 'NULL') . "\n";
            echo "     - EndFor: " . ($row->EndFor ?? 'NULL') . "\n\n";
        }
    }
    
    // Test department filter
    echo "4. Testing Department Filter...\n";
    $deptQuery = "SELECT DISTINCT Department FROM ViewStockMonitoring WHERE Department IS NOT NULL";
    $departments = DB::select($deptQuery);
    echo "   ✓ Found " . count($departments) . " departments\n\n";
    
    echo "=== ALL TESTS PASSED ✓ ===\n";
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    exit(1);
}
