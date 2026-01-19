<?php
/**
 * CRITICAL TEST: Direct HTTP simulation of Stock RM endpoint
 */

// Simulate Laravel request
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/material-issued/stock-rm';
$_GET['search'] = '';
$_GET['location'] = 'SKI';
$_GET['dept_id'] = 14;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

use Illuminate\Http\Request;
use App\Http\Controllers\Material\IssuedController;
use Illuminate\Support\Facades\Session;

echo "=== DIRECT API ENDPOINT TEST ===\n\n";

// Set user session
Session::put('user', [
    'UserId' => 1,
    'UserName' => 'test',
    'DeptId' => 14
]);

// Create controller instance
$controller = new IssuedController();

// Create request
$request = Request::create('/material-issued/stock-rm', 'GET', [
    'search' => '',
    'location' => 'SKI',
    'dept_id' => 14
]);

try {
    echo "Calling IssuedController::getStockRM()\n\n";
    
    $response = $controller->getStockRM($request);
    $content = $response->getContent();
    $data = json_decode($content, true);
    
    echo "HTTP Status: " . $response->getStatusCode() . "\n";
    echo "Content-Type: " . $response->headers->get('Content-Type') . "\n\n";
    
    echo "Response Data:\n";
    echo "  success: " . ($data['success'] ? 'true' : 'false') . "\n";
    echo "  count: " . ($data['count'] ?? 'N/A') . "\n";
    echo "  data exists: " . (isset($data['data']) ? 'YES' : 'NO') . "\n";
    echo "  data is array: " . (is_array($data['data'] ?? null) ? 'YES' : 'NO') . "\n";
    echo "  data length: " . (count($data['data'] ?? []) ) . "\n\n";
    
    if (isset($data['data']) && count($data['data']) > 0) {
        echo "✅ SUCCESS! Data returned\n\n";
        echo "First 3 items:\n";
        echo json_encode(array_slice($data['data'], 0, 3), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        echo "\n\nField validation:\n";
        $first = $data['data'][0];
        $fields = ['ItemCode', 'ItemName', 'StockPack', 'StockContent', 'UnitPack', 'UnitContent', 'LineUID'];
        foreach ($fields as $field) {
            $exists = isset($first[$field]) ? '✅' : '❌';
            $value = $first[$field] ?? 'MISSING';
            echo "  {$exists} {$field}: {$value}\n";
        }
    } else {
        echo "❌ NO DATA!\n\n";
        echo "Full response:\n";
        echo $content;
    }
    
} catch (\Exception $e) {
    echo "❌ EXCEPTION: " . $e->getMessage() . "\n";
    echo "\nTrace:\n" . $e->getTraceAsString();
}
