<?php
// Test Stock RM dengan DeptId 9 (user's actual DeptId)
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== Testing Stock RM with Different DeptIds ===\n\n";
    
    $testCases = [
        ['deptId' => 14, 'desc' => 'DeptId 14 (desktop app default)'],
        ['deptId' => 9, 'desc' => 'DeptId 9 (current user)'],
        ['deptId' => '', 'desc' => 'Empty DeptId'],
        ['deptId' => null, 'desc' => 'NULL DeptId']
    ];
    
    foreach ($testCases as $test) {
        echo "--- Test: {$test['desc']} ---\n";
        
        $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
            '',              // search
            $test['deptId'], // deptId
            'SKI',           // location
            275              // series
        ]);
        
        echo "Count: " . count($stockItems) . "\n";
        
        if (count($stockItems) > 0) {
            echo "First Item: {$stockItems[0]->ItemCode} - {$stockItems[0]->ItemName}\n";
            echo "StockPack: {$stockItems[0]->StockPack}\n";
        } else {
            echo "No items returned!\n";
        }
        
        echo "\n";
    }
    
    // Test dengan condition yang berbeda
    echo "=== Testing with Location variations ===\n\n";
    
    $locations = ['SKI', 'SKC', '', null];
    foreach ($locations as $loc) {
        echo "Location: " . ($loc ?: 'EMPTY/NULL') . "\n";
        
        $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
            '',   // search
            14,   // deptId (use 14 that works)
            $loc, // location
            275   // series
        ]);
        
        echo "Count: " . count($stockItems) . "\n\n";
    }
    
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}
