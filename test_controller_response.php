<?php
/**
 * TEST: Simulate exact getStockRM controller response
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== SIMULATE IssuedController::getStockRM() Response ===\n\n";

// Simulate request parameters
$search = '';
$location = 'SKI';
$deptId = 14;
$series = 275;

try {
    $stockItems = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
        $search,
        $deptId,
        $location,
        $series
    ]);
    
    $response = [
        'success' => true,
        'data' => $stockItems,
        'count' => count($stockItems)
    ];
    
    echo "Response JSON (first 3 items):\n";
    $preview = [
        'success' => $response['success'],
        'count' => $response['count'],
        'data' => array_slice($response['data'], 0, 3)
    ];
    
    echo json_encode($preview, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    echo "\n\n=== JAVASCRIPT FIELD MAPPING CHECK ===\n\n";
    
    if (count($stockItems) > 0) {
        $firstItem = $stockItems[0];
        
        echo "JavaScript expects these fields:\n";
        $jsFields = [
            'StockPack' => 'item.StockPack',
            'StockContent' => 'item.StockContent',
            'UnitPack' => 'item.UnitPack',
            'UnitContent' => 'item.UnitContent',
            'UomPack' => 'item.UomPack',
            'UomContent' => 'item.UomContent',
            'ItemCode' => 'item.ItemCode',
            'ItemName' => 'item.ItemName',
            'Brand' => 'item.Brand',
            'ItemGroup' => 'item.ItemGroup',
            'ItemType' => 'item.ItemType',
            'LineUID' => 'item.LineUID'
        ];
        
        foreach ($jsFields as $field => $jsCode) {
            $exists = isset($firstItem->$field);
            $value = $exists ? $firstItem->$field : 'MISSING!';
            $status = $exists ? '✅' : '❌';
            echo "  {$status} {$field}: {$value}\n";
        }
        
        echo "\n";
        
        if (isset($firstItem->StockPack) && isset($firstItem->StockContent)) {
            echo "✅ SUCCESS! Field names match JavaScript expectations!\n";
            echo "Data should display correctly in browser.\n\n";
            
            echo "Expected behavior:\n";
            echo "  - Total items: " . count($stockItems) . "\n";
            echo "  - StockPack values: ALL 1.00\n";
            echo "  - StockContent values: Real quantities\n";
            echo "  - First item: {$firstItem->ItemCode} - {$firstItem->ItemName}\n";
        } else {
            echo "❌ FIELD MISMATCH!\n";
            echo "Available fields in response:\n";
            foreach ($firstItem as $key => $val) {
                echo "  - {$key}\n";
            }
        }
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString();
}
