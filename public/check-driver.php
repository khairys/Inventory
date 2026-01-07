<?php
echo "<style>body{font-family:Arial; padding:20px; background:#f5f5f5;} .success{color:green; font-weight:bold;} .error{color:red; font-weight:bold;} .warning{color:orange; font-weight:bold;} pre{background:white; padding:15px; border:1px solid #ddd;} ul{line-height:1.8;}</style>";

echo "<h1>🔍 SQL Server Driver Check</h1>";

echo "<h2>1. PHP Version</h2>";
echo "<p><strong>Current PHP:</strong> " . PHP_VERSION . "</p>";

$phpDir = PHP_BINARY;
echo "<p><strong>PHP Path:</strong> " . dirname($phpDir) . "</p>";

echo "<h2>2. SQL Server Extensions Check</h2>";

$extensions = get_loaded_extensions();
$hasPdoSqlsrv = in_array('pdo_sqlsrv', $extensions);
$hasSqlsrv = in_array('sqlsrv', $extensions);

if ($hasPdoSqlsrv && $hasSqlsrv) {
    echo "<p class='success'>✓ SQL Server drivers are installed and loaded!</p>";
    echo "<ul>";
    echo "<li>pdo_sqlsrv: <strong>LOADED</strong></li>";
    echo "<li>sqlsrv: <strong>LOADED</strong></li>";
    echo "</ul>";
} else {
    echo "<p class='error'>✗ SQL Server drivers NOT found!</p>";
    echo "<ul>";
    echo "<li>pdo_sqlsrv: " . ($hasPdoSqlsrv ? '<strong class="success">LOADED</strong>' : '<strong class="error">NOT LOADED</strong>') . "</li>";
    echo "<li>sqlsrv: " . ($hasSqlsrv ? '<strong class="success">LOADED</strong>' : '<strong class="error">NOT LOADED</strong>') . "</li>";
    echo "</ul>";
}

echo "<h2>3. Available PDO Drivers</h2>";
$pdoDrivers = PDO::getAvailableDrivers();
echo "<pre>";
print_r($pdoDrivers);
echo "</pre>";

echo "<h2>4. All Loaded Extensions</h2>";
echo "<pre>";
foreach ($extensions as $ext) {
    echo $ext . "\n";
}
echo "</pre>";

echo "<h2>5. Diagnosis & Solution</h2>";

if (version_compare(PHP_VERSION, '8.5.0', '>=')) {
    echo "<p class='error'>⚠️ PROBLEM: PHP 8.5.1 is TOO NEW!</p>";
    echo "<p>Microsoft SQL Server driver tidak support PHP 8.5 (belum rilis).</p>";
    echo "<h3>SOLUSI - Switch ke PHP 8.3:</h3>";
    echo "<ol>";
    echo "<li><strong>Buka Laragon</strong> → Klik kanan icon di system tray</li>";
    echo "<li>Menu: <strong>PHP → Version → php-8.3.28</strong></li>";
    echo "<li><strong>Stop</strong> semua service</li>";
    echo "<li><strong>Start</strong> ulang semua service</li>";
    echo "<li>Refresh halaman ini untuk cek ulang</li>";
    echo "</ol>";
} elseif (!$hasPdoSqlsrv || !$hasSqlsrv) {
    echo "<p class='warning'>⚠️ Driver belum terinstall di PHP " . PHP_VERSION . "</p>";
    
    $phpVersion = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;
    $extDir = dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'ext';
    
    echo "<h3>SOLUSI - Install SQL Server Driver:</h3>";
    echo "<ol>";
    echo "<li><strong>Download:</strong> <a href='https://aka.ms/downloadmsphpsql' target='_blank'>Microsoft Drivers for PHP for SQL Server</a></li>";
    echo "<li><strong>Extract</strong> file ZIP</li>";
    echo "<li><strong>Copy</strong> 2 file ini ke: <code>" . $extDir . "</code>";
    echo "<ul>";
    
    if (version_compare(PHP_VERSION, '8.3.0', '>=') && version_compare(PHP_VERSION, '8.4.0', '<')) {
        echo "<li><code>php_pdo_sqlsrv_83_ts_x64.dll</code></li>";
        echo "<li><code>php_sqlsrv_83_ts_x64.dll</code></li>";
    } elseif (version_compare(PHP_VERSION, '8.2.0', '>=') && version_compare(PHP_VERSION, '8.3.0', '<')) {
        echo "<li><code>php_pdo_sqlsrv_82_ts_x64.dll</code></li>";
        echo "<li><code>php_sqlsrv_82_ts_x64.dll</code></li>";
    }
    
    echo "</ul>";
    echo "</li>";
    echo "<li><strong>Edit php.ini:</strong> <code>" . php_ini_loaded_file() . "</code>";
    echo "<br>Tambahkan di bagian extensions:";
    echo "<pre style='margin-top:10px;'>";
    if (version_compare(PHP_VERSION, '8.3.0', '>=') && version_compare(PHP_VERSION, '8.4.0', '<')) {
        echo "extension=php_pdo_sqlsrv_83_ts_x64\n";
        echo "extension=php_sqlsrv_83_ts_x64";
    } elseif (version_compare(PHP_VERSION, '8.2.0', '>=') && version_compare(PHP_VERSION, '8.3.0', '<')) {
        echo "extension=php_pdo_sqlsrv_82_ts_x64\n";
        echo "extension=php_sqlsrv_82_ts_x64";
    }
    echo "</pre>";
    echo "</li>";
    echo "<li><strong>Restart Laragon</strong> (Stop All → Start All)</li>";
    echo "<li><strong>Refresh</strong> halaman ini</li>";
    echo "</ol>";
    
    echo "<h3>File Locations:</h3>";
    echo "<ul>";
    echo "<li><strong>Extension folder:</strong> <code>" . $extDir . "</code></li>";
    echo "<li><strong>php.ini:</strong> <code>" . php_ini_loaded_file() . "</code></li>";
    echo "</ul>";
} else {
    echo "<p class='success'>✓ Semua driver sudah terinstall dengan benar!</p>";
    echo "<p>Sekarang coba test koneksi database: <a href='test-connection.php'>Test Connection</a></p>";
}

echo "<hr>";
echo "<p><em>Refresh halaman ini setelah melakukan perubahan untuk cek ulang status.</em></p>";
