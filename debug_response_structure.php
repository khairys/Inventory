<?php
/**
 * DEBUG: Check exact response structure from SP_Cari_StockRM Series 275
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUG: SP_Cari_StockRM Series 275 Response Structure ===\n\n";

$search = '';
$deptId = 14;
$location = 'SKI';
$series = 275;

$result = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
    $search, $deptId, $location, $series
]);

echo "Total items: " . count($result) . "\n\n";

if (count($result) > 0) {
    echo "First item structure:\n";
    $firstItem = $result[0];
    
    echo "Object properties:\n";
    foreach ($firstItem as $key => $value) {
        $type = gettype($value);
        $displayValue = is_numeric($value) ? $value : (strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value);
        echo "  '{$key}' => {$displayValue} ({$type})\n";
    }
    
    echo "\n\nFirst 3 items full data:\n";
    echo json_encode(array_slice($result, 0, 3), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
    echo "\n\n=== Checking for common field names ===\n";
    $commonFields = ['Choice', 'ItemCode', 'ItemName', 'Brand', 'StockPack', 'UnitPack', 
                     'StockContent', 'UnitContent', 'UomPack', 'UomContent', 'LineUID',
                     'ItemGroup', 'ItemType', 'DocNo'];
    
    echo "\nField existence check:\n";
    foreach ($commonFields as $field) {
        $exists = isset($firstItem->$field) ? '✅' : '❌';
        $value = isset($firstItem->$field) ? $firstItem->$field : 'N/A';
        echo "  {$exists} {$field}: {$value}\n";
    }
} else {
    echo "❌ NO DATA RETURNED!\n";
    echo "This means the query executed but returned 0 rows.\n\n";
    
    echo "Possible reasons:\n";
    echo "  1. DeptId={$deptId} has no data for Series 275\n";
    echo "  2. Location='{$location}' is incorrect\n";
    echo "  3. Series 275 logic filters out all items\n";
}
