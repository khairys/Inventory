<?php
// Simple database connection test
require_once __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<h1>SQL Server Connection Test</h1>";
echo "<style>body{font-family:Arial; padding:20px;} .success{color:green;} .error{color:red;} pre{background:#f5f5f5;padding:15px;border-radius:5px;}</style>";

try {
    // Test connection
    $pdo = DB::connection()->getPdo();
    
    echo "<p class='success'>✓ Connection Successful!</p>";
    
    // Get database info
    $dbName = DB::connection()->getDatabaseName();
    echo "<p><strong>Database:</strong> $dbName</p>";
    
    // Get connection info
    $config = config('database.connections.sqlsrv');
    echo "<p><strong>Host:</strong> {$config['host']}:{$config['port']}</p>";
    echo "<p><strong>Driver:</strong> " . config('database.default') . "</p>";
    
    // Get tables
    echo "<h2>Available Tables:</h2>";
    $tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE' ORDER BY TABLE_NAME");
    
    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>{$table->TABLE_NAME}</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No tables found.</p>";
    }
    
} catch (\Exception $e) {
    echo "<p class='error'>✗ Connection Failed!</p>";
    echo "<p><strong>Error:</strong></p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    
    echo "<h3>Configuration:</h3>";
    $config = config('database.connections.sqlsrv');
    echo "<pre>";
    echo "Driver: " . config('database.default') . "\n";
    echo "Host: {$config['host']}\n";
    echo "Port: {$config['port']}\n";
    echo "Database: {$config['database']}\n";
    echo "Username: {$config['username']}\n";
    echo "</pre>";
    
    echo "<h3>Possible Solutions:</h3>";
    echo "<ul>";
    echo "<li>Install SQL Server drivers for PHP: <a href='https://learn.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server'>Microsoft Drivers for PHP for SQL Server</a></li>";
    echo "<li>Enable pdo_sqlsrv extension in php.ini</li>";
    echo "<li>Check if SQL Server is accessible from this machine</li>";
    echo "<li>Verify credentials and database name</li>";
    echo "</ul>";
}
