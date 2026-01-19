<?php
// Direct test of Stock RM endpoint
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate authenticated request
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/material/issued/stock-rm';

// Test the controller directly
use App\Http\Controllers\Material\IssuedController;
use Illuminate\Http\Request;

try {
    $controller = new IssuedController();
    $request = new Request(['search' => '']);
    
    $response = $controller->getStockRM($request);
    
    echo "=== Stock RM Test Result ===\n";
    echo "Response Type: " . get_class($response) . "\n";
    
    $data = $response->getData(true);
    echo "Success: " . ($data['success'] ? 'YES' : 'NO') . "\n";
    echo "Count: " . ($data['count'] ?? 0) . "\n";
    echo "Data Length: " . (isset($data['data']) ? count($data['data']) : 0) . "\n";
    
    if (isset($data['data']) && count($data['data']) > 0) {
        echo "\nFirst Item:\n";
        print_r($data['data'][0]);
        
        echo "\n\nFields Check:\n";
        $first = $data['data'][0];
        echo "ItemCode: " . ($first['ItemCode'] ?? 'missing') . "\n";
        echo "ItemName: " . ($first['ItemName'] ?? 'missing') . "\n";
        echo "StockPack: " . ($first['StockPack'] ?? 'missing') . "\n";
        echo "StockContent: " . ($first['StockContent'] ?? 'missing') . "\n";
        echo "Package: " . ($first['Package'] ?? 'missing') . "\n";
    }
    
    if (isset($data['error'])) {
        echo "\nError: " . $data['error'] . "\n";
    }
    
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}
