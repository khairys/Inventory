<?php
// Pastikan path ini sesuai dengan struktur folder Anda (misal file ini ada di folder public/)
require_once __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB; // Tambahkan import Facade DB agar lebih aman

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Analysis Report</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 1400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #2c3e50; border-bottom: 3px solid #3498db; padding-bottom: 10px; }
        h2 { color: #34495e; margin-top: 30px; border-left: 4px solid #3498db; padding-left: 15px; }
        h3 { color: #7f8c8d; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #3498db; color: white; font-weight: bold; }
        tr:nth-child(even) { background: #f9f9f9; }
        .success { color: #27ae60; font-weight: bold; }
        .error { color: #e74c3c; font-weight: bold; }
        .warning { color: #f39c12; font-weight: bold; }
        .info-box { background: #ecf0f1; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .code { background: #2c3e50; color: #ecf0f1; padding: 15px; border-radius: 5px; overflow-x: auto; }
        pre { margin: 0; white-space: pre-wrap; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .badge-sp { background: #3498db; color: white; }
        .badge-fn { background: #9b59b6; color: white; }
        .badge-view { background: #1abc9c; color: white; }
        .badge-table { background: #e67e22; color: white; }
        .match { background: #d5f4e6; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
<div class="container">
    <h1>📊 Database Analysis Report - DB_TEST</h1>
    <p><strong>Generated:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
    
    <?php
    try {
        // Cek koneksi
        DB::connection()->getPdo();
        echo "<p class='success'>✓ Database Connected: " . DB::connection()->getDatabaseName() . "</p>";
        
        // ===== 1. TABLES =====
        echo "<h2>📋 1. TABLES</h2>";
        // Query disesuaikan untuk SQL Server (berdasarkan syntax INFORMATION_SCHEMA yang Anda gunakan)
        $tables = DB::select("
            SELECT 
                TABLE_SCHEMA, 
                TABLE_NAME,
                (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = t.TABLE_NAME) as ColumnCount
            FROM INFORMATION_SCHEMA.TABLES t
            WHERE TABLE_TYPE = 'BASE TABLE' AND TABLE_CATALOG = '" . DB::connection()->getDatabaseName() . "'
            ORDER BY TABLE_NAME
        ");
        
        if (!empty($tables)) {
            echo "<p>Total Tables: <strong>" . count($tables) . "</strong></p>";
            echo "<table><tr><th>#</th><th>Schema</th><th>Table Name</th><th>Columns</th></tr>";
            foreach ($tables as $i => $table) {
                echo "<tr><td>" . ($i+1) . "</td><td>{$table->TABLE_SCHEMA}</td><td><strong>{$table->TABLE_NAME}</strong></td><td>{$table->ColumnCount}</td></tr>";
            }
            echo "</table>";
            
            // Detail struktur untuk setiap tabel
            echo "<h3>Table Structures:</h3>";
            foreach ($tables as $table) {
                $tableName = $table->TABLE_NAME;
                echo "<div class='info-box'>";
                echo "<h4><span class='badge badge-table'>TABLE</span> {$tableName}</h4>";
                
                $columns = DB::select("
                    SELECT 
                        COLUMN_NAME,
                        DATA_TYPE,
                        CHARACTER_MAXIMUM_LENGTH,
                        IS_NULLABLE,
                        COLUMN_DEFAULT,
                        COLUMNPROPERTY(OBJECT_ID(TABLE_SCHEMA + '.' + TABLE_NAME), COLUMN_NAME, 'IsIdentity') as IS_IDENTITY
                    FROM INFORMATION_SCHEMA.COLUMNS 
                    WHERE TABLE_NAME = ? 
                    ORDER BY ORDINAL_POSITION
                ", [$tableName]);
                
                echo "<table>";
                echo "<tr><th>Column</th><th>Type</th><th>Length</th><th>Nullable</th><th>Default</th><th>Identity</th></tr>";
                foreach ($columns as $col) {
                    $length = $col->CHARACTER_MAXIMUM_LENGTH ?? '-';
                    $nullable = $col->IS_NULLABLE == 'YES' ? 'Yes' : 'No';
                    $default = $col->COLUMN_DEFAULT ?? '-';
                    $identity = $col->IS_IDENTITY ? '<strong>PK</strong>' : '-';
                    echo "<tr><td><strong>{$col->COLUMN_NAME}</strong></td><td>{$col->DATA_TYPE}</td><td>{$length}</td><td>{$nullable}</td><td>{$default}</td><td>{$identity}</td></tr>";
                }
                echo "</table>";
                
                // Count rows (SQL Server Syntax [TableName])
                try {
                    $count = DB::select("SELECT COUNT(*) as total FROM [{$tableName}]");
                    echo "<p>Total Rows: <strong>{$count[0]->total}</strong></p>";
                } catch (\Exception $e) {
                    echo "<p class='warning'>Could not count rows (Check permissions or table name)</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<p class='warning'>No tables found or Catalog Name mismatch.</p>";
        }
        
        // ===== 2. STORED PROCEDURES =====
        echo "<h2>⚙️ 2. STORED PROCEDURES</h2>";
        $procedures = DB::select("
            SELECT 
                ROUTINE_SCHEMA,
                ROUTINE_NAME,
                CREATED,
                LAST_ALTERED
            FROM INFORMATION_SCHEMA.ROUTINES 
            WHERE ROUTINE_TYPE = 'PROCEDURE' AND ROUTINE_CATALOG = '" . DB::connection()->getDatabaseName() . "'
            ORDER BY ROUTINE_NAME
        ");
        
        if (!empty($procedures)) {
            echo "<p>Total Stored Procedures: <strong>" . count($procedures) . "</strong></p>";
            echo "<table><tr><th>#</th><th>Schema</th><th>Procedure Name</th><th>Created</th><th>Last Modified</th></tr>";
            foreach ($procedures as $i => $proc) {
                echo "<tr><td>" . ($i+1) . "</td><td>{$proc->ROUTINE_SCHEMA}</td><td><span class='badge badge-sp'>SP</span> <strong>{$proc->ROUTINE_NAME}</strong></td><td>{$proc->CREATED}</td><td>{$proc->LAST_ALTERED}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='warning'>No stored procedures found</p>";
        }
        
        // ===== 3. FUNCTIONS =====
        echo "<h2>🔧 3. FUNCTIONS</h2>";
        $functions = DB::select("
            SELECT 
                ROUTINE_SCHEMA,
                ROUTINE_NAME,
                DATA_TYPE,
                CREATED,
                LAST_ALTERED
            FROM INFORMATION_SCHEMA.ROUTINES 
            WHERE ROUTINE_TYPE = 'FUNCTION' AND ROUTINE_CATALOG = '" . DB::connection()->getDatabaseName() . "'
            ORDER BY ROUTINE_NAME
        ");
        
        if (!empty($functions)) {
            echo "<p>Total Functions: <strong>" . count($functions) . "</strong></p>";
            echo "<table><tr><th>#</th><th>Schema</th><th>Function Name</th><th>Return Type</th><th>Created</th></tr>";
            foreach ($functions as $i => $func) {
                echo "<tr><td>" . ($i+1) . "</td><td>{$func->ROUTINE_SCHEMA}</td><td><span class='badge badge-fn'>FN</span> <strong>{$func->ROUTINE_NAME}</strong></td><td>{$func->DATA_TYPE}</td><td>{$func->CREATED}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='warning'>No functions found</p>";
        }
        
        // ===== 4. VIEWS =====
        echo "<h2>👁️ 4. VIEWS</h2>";
        $views = DB::select("
            SELECT 
                TABLE_SCHEMA,
                TABLE_NAME
            FROM INFORMATION_SCHEMA.VIEWS 
            WHERE TABLE_CATALOG = '" . DB::connection()->getDatabaseName() . "'
            ORDER BY TABLE_NAME
        ");
        
        if (!empty($views)) {
            echo "<p>Total Views: <strong>" . count($views) . "</strong></p>";
            echo "<table><tr><th>#</th><th>Schema</th><th>View Name</th></tr>";
            foreach ($views as $i => $view) {
                echo "<tr><td>" . ($i+1) . "</td><td>{$view->TABLE_SCHEMA}</td><td><span class='badge badge-view'>VIEW</span> <strong>{$view->TABLE_NAME}</strong></td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='warning'>No views found</p>";
        }
        
        // ===== 5. APPLICATION PAGES ANALYSIS =====
        echo "<h2>📱 5. APPLICATION PAGES ANALYSIS</h2>";
        
        $pages = [
            [
                'name' => 'Login Page',
                'file' => 'resources/views/auth/login.blade.php',
                'route' => '/login',
                'purpose' => 'User authentication',
                'expected_db' => [
                    'SP_ZLoginAuthUser' => 'Stored Procedure untuk validasi user login dengan username dan password'
                ]
            ],
            [
                'name' => 'Dashboard Page',
                'file' => 'resources/views/pages/dashboard.blade.php',
                'route' => '/dashboard',
                'purpose' => 'Main dashboard - Approvals, Low Stock Alerts, Outgoing Items',
                'expected_db' => [
                    'Tables' => 'Approvals, Stock, OutgoingItems atau sejenisnya',
                    'SP/Functions' => 'SP untuk get pending approvals, low stock items, recent outgoing items'
                ]
            ],
            [
                'name' => 'Material Issued Page',
                'file' => 'resources/views/pages/material-issued.blade.php',
                'route' => '/material-issued',
                'purpose' => 'Material Issued Management - Document tracking, Item selection, Vehicle/Driver lookup',
                'expected_db' => [
                    'Tables' => 'MaterialIssued, Items, Vehicles, Drivers, Customers',
                    'SP/Functions' => 'SP untuk CRUD material issued, lookup vehicles, drivers, customers, items'
                ]
            ]
        ];
        
        echo "<table>";
        echo "<tr><th>Page</th><th>Route</th><th>Purpose</th><th>Expected Database Objects</th></tr>";
        foreach ($pages as $page) {
            echo "<tr>";
            echo "<td><strong>{$page['name']}</strong><br><small>{$page['file']}</small></td>";
            echo "<td><code>{$page['route']}</code></td>";
            echo "<td>{$page['purpose']}</td>";
            echo "<td><ul>";
            foreach ($page['expected_db'] as $key => $value) {
                echo "<li><strong>{$key}:</strong> {$value}</li>";
            }
            echo "</ul></td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // ===== 6. MATCHING ANALYSIS =====
        echo "<h2>🔍 6. DATABASE MATCHING ANALYSIS</h2>";
        echo "<p>Analisa keterkaitan antara aplikasi pages dengan database objects:</p>";
        
        // Login Page
        echo "<div class='info-box'>";
        echo "<h3>🔐 Login Page Analysis</h3>";
        $loginSP = 'SP_ZLoginAuthUser';
        $spExists = false;
        
        // Cek jika $procedures tidak kosong sebelum loop
        if (!empty($procedures)) {
            foreach ($procedures as $proc) {
                if ($proc->ROUTINE_NAME === $loginSP) {
                    $spExists = true;
                    break;
                }
            }
        }
        
        if ($spExists) {
            echo "<p class='success'>✓ Required SP found: <span class='match'>{$loginSP}</span></p>";
            echo "<p><strong>Usage:</strong> AuthController.php memanggil <code>EXEC SP_ZLoginAuthUser ?, ?</code> dengan parameter username dan password</p>";
            echo "<p><strong>Expected Return:</strong> LogonStatus, UserId, UserLogon, NamaUser, DeptId, DeptName, Location, Skin, WebDashboard, PasswordStatus</p>";
        } else {
            echo "<p class='error'>✗ Required SP NOT found: {$loginSP}</p>";
            echo "<p class='warning'>⚠️ Login will fail without this stored procedure!</p>";
        }
        echo "</div>";
        
        // Dashboard Page
        echo "<div class='info-box'>";
        echo "<h3>📊 Dashboard Page Analysis</h3>";
        echo "<p><strong>Expected Data:</strong></p>";
        echo "<ul>";
        echo "<li>Pending Approvals (with count)</li>";
        echo "<li>Low Stock Alerts (items below minimum stock)</li>";
        echo "<li>Recent Outgoing Items (today's shipments)</li>";
        echo "</ul>";
        
        echo "<p><strong>Suggested Database Objects to Create:</strong></p>";
        echo "<ul>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetPendingApprovals</code> - Return approval yang masih pending</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetLowStockItems</code> - Return items dengan stock < minimum</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetTodayOutgoingItems</code> - Return outgoing items hari ini</li>";
        echo "<li><span class='badge badge-view'>VIEW</span> <code>V_DashboardSummary</code> - View untuk dashboard summary</li>";
        echo "</ul>";
        echo "</div>";
        
        // Material Issued Page
        echo "<div class='info-box'>";
        echo "<h3>📦 Material Issued Page Analysis</h3>";
        echo "<p><strong>Required Functionalities:</strong></p>";
        echo "<ul>";
        echo "<li>Get all material issued documents</li>";
        echo "<li>Add new material issued</li>";
        echo "<li>Edit existing material issued</li>";
        echo "<li>Delete material issued</li>";
        echo "<li>Search vehicles by plate number</li>";
        echo "<li>Search drivers by name</li>";
        echo "<li>Search customers</li>";
        echo "<li>Select items from inventory</li>";
        echo "<li>Note history management</li>";
        echo "</ul>";
        
        echo "<p><strong>Suggested Database Objects to Create:</strong></p>";
        echo "<ul>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetMaterialIssuedList</code> - Get all material issued docs</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetMaterialIssuedById</code> - Get detail by ID</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_SaveMaterialIssued</code> - Insert/Update material issued</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_DeleteMaterialIssued</code> - Delete material issued</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_SearchVehicle</code> - Search vehicle by plate</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_SearchDriver</code> - Search driver by name</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_SearchCustomer</code> - Search customer</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetInventoryItems</code> - Get available items</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_SaveNote</code> - Save remark note</li>";
        echo "<li><span class='badge badge-sp'>SP</span> <code>SP_GetNoteHistory</code> - Get note history</li>";
        echo "</ul>";
        echo "</div>";

    } catch (\Exception $e) {
        // MENANGKAP ERROR JIKA KONEKSI/QUERY GAGAL
        echo "<div class='container' style='border-left: 5px solid #e74c3c;'>";
        echo "<h2 class='error'>❌ System Error</h2>";
        echo "<p>Terjadi kesalahan saat menjalankan skrip:</p>";
        echo "<div class='code'><pre>" . $e->getMessage() . "</pre></div>";
        echo "<p>Stack Trace:</p>";
        echo "<div class='code'><pre>" . $e->getTraceAsString() . "</pre></div>";
        echo "</div>";
    }
    ?>
    
    <hr style="margin: 40px 0;">
    <p><em>Report generated by IMAP Database Analyzer</em></p>
</div>
</body>
</html>