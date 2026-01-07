<?php
/**
 * ROUTE VERIFICATION TEST
 * Memverifikasi semua route sudah terdaftar dan tidak ada conflict
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ROUTE VERIFICATION TEST ===\n\n";

// Get all routes
$routes = app('router')->getRoutes();

echo "1. REGISTERED ROUTES:\n";
echo str_repeat("-", 80) . "\n";

$routeList = [];
foreach ($routes as $route) {
    $methods = implode('|', $route->methods());
    $uri = $route->uri();
    $name = $route->getName() ?? '(unnamed)';
    $action = $route->getActionName();
    
    // Skip system routes
    if (strpos($uri, '_ignition') === false && strpos($uri, 'sanctum') === false) {
        $routeList[] = [
            'methods' => $methods,
            'uri' => $uri,
            'name' => $name,
            'action' => $action
        ];
    }
}

foreach ($routeList as $route) {
    printf("%-12s %-30s %-25s\n", 
        $route['methods'], 
        $route['uri'], 
        $route['name']
    );
}

echo "\n2. ROUTE VERIFICATION:\n";
echo str_repeat("-", 80) . "\n";

$expectedRoutes = [
    'dashboard' => 'DashboardController@index',
    'material-received' => 'ItemReceivedController@index',
    'material-received.details' => 'ItemReceivedController@getDetails',
    'material-issued' => 'MaterialIssuedController@index',
    'material-issued.show' => 'MaterialIssuedController@show',
    'material-issued.export' => 'MaterialIssuedController@export',
    'material-stock' => 'RawMaterialController@stock',
];

$passed = 0;
$failed = 0;

foreach ($expectedRoutes as $routeName => $expectedAction) {
    $route = app('router')->getRoutes()->getByName($routeName);
    
    if ($route) {
        $actualAction = $route->getActionName();
        if (strpos($actualAction, $expectedAction) !== false) {
            echo "✅ {$routeName}: OK\n";
            $passed++;
        } else {
            echo "❌ {$routeName}: WRONG ACTION (expected: {$expectedAction}, got: {$actualAction})\n";
            $failed++;
        }
    } else {
        echo "❌ {$routeName}: NOT FOUND\n";
        $failed++;
    }
}

echo "\n3. CONFLICT CHECK:\n";
echo str_repeat("-", 80) . "\n";

// Check for old conflicting routes
$oldRoutes = ['item-received', 'raw-material.stock', 'raw-material.receive'];
$conflicts = 0;

foreach ($oldRoutes as $oldRoute) {
    $route = app('router')->getRoutes()->getByName($oldRoute);
    if ($route) {
        echo "⚠️  WARNING: Old route '{$oldRoute}' still exists!\n";
        $conflicts++;
    } else {
        echo "✅ '{$oldRoute}': Properly removed\n";
    }
}

echo "\n4. VIEW FILES CHECK:\n";
echo str_repeat("-", 80) . "\n";

$viewsPath = resource_path('views/pages');
$expectedViews = [
    'dashboard.blade.php',
    'item-received.blade.php',
    'material-issued.blade.php',
    'material-stock.blade.php'
];

$backupViews = [
    '_backup_raw-material-receive.blade.php',
    '_backup_raw-material-issued.blade.php'
];

foreach ($expectedViews as $view) {
    if (file_exists($viewsPath . '/' . $view)) {
        echo "✅ {$view}: Exists\n";
    } else {
        echo "❌ {$view}: MISSING\n";
    }
}

echo "\nBackup files:\n";
foreach ($backupViews as $backup) {
    if (file_exists($viewsPath . '/' . $backup)) {
        echo "ℹ️  {$backup}: Backed up\n";
    } else {
        echo "⚠️  {$backup}: Not found (might be deleted)\n";
    }
}

echo "\n" . str_repeat("=", 80) . "\n";
echo "SUMMARY:\n";
echo "- Total Routes Checked: " . count($expectedRoutes) . "\n";
echo "- Passed: {$passed}\n";
echo "- Failed: {$failed}\n";
echo "- Conflicts Found: {$conflicts}\n";
echo "- Status: " . ($failed === 0 && $conflicts === 0 ? "✅ ALL TESTS PASSED" : "❌ ISSUES FOUND") . "\n";
echo str_repeat("=", 80) . "\n";
