<?php
require_once __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "<style>body{font-family:Arial; padding:20px; background:#f5f5f5;} table{border-collapse:collapse; width:100%; background:white; margin:20px 0;} th,td{border:1px solid #ddd; padding:12px; text-align:left;} th{background:#4CAF50; color:white;} h1,h2{color:#333;} .success{color:green; font-weight:bold;} pre{background:white; padding:15px; border:1px solid #ddd; overflow-x:auto;}</style>";

echo "<h1>📊 Database DB_TEST - Complete Information</h1>";

try {
    DB::connection()->getPdo();
    echo "<p class='success'>✓ Connected to DB_TEST</p>";
    
    // 1. Get all tables
    echo "<h2>📋 Tables List</h2>";
    $tables = DB::select("SELECT TABLE_SCHEMA, TABLE_NAME, TABLE_TYPE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_CATALOG = 'DB_TEST' ORDER BY TABLE_NAME");
    
    if (count($tables) > 0) {
        echo "<table><tr><th>#</th><th>Schema</th><th>Table Name</th><th>Type</th></tr>";
        foreach ($tables as $i => $table) {
            echo "<tr><td>" . ($i+1) . "</td><td>{$table->TABLE_SCHEMA}</td><td><strong>{$table->TABLE_NAME}</strong></td><td>{$table->TABLE_TYPE}</td></tr>";
        }
        echo "</table>";
        
        // 2. Get detailed structure for each table
        echo "<h2>🏗️ Table Structures</h2>";
        foreach ($tables as $table) {
            if ($table->TABLE_TYPE == 'BASE TABLE') {
                $tableName = $table->TABLE_NAME;
                echo "<h3>Table: {$tableName}</h3>";
                
                // Get columns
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
                echo "<tr><th>Column Name</th><th>Data Type</th><th>Length</th><th>Nullable</th><th>Default</th><th>Identity</th></tr>";
                foreach ($columns as $col) {
                    $length = $col->CHARACTER_MAXIMUM_LENGTH ?? '-';
                    $nullable = $col->IS_NULLABLE == 'YES' ? 'Yes' : 'No';
                    $default = $col->COLUMN_DEFAULT ?? '-';
                    $identity = $col->IS_IDENTITY ? 'Yes' : 'No';
                    echo "<tr><td><strong>{$col->COLUMN_NAME}</strong></td><td>{$col->DATA_TYPE}</td><td>{$length}</td><td>{$nullable}</td><td>{$default}</td><td>{$identity}</td></tr>";
                }
                echo "</table>";
                
                // Get row count
                try {
                    $count = DB::select("SELECT COUNT(*) as total FROM [{$tableName}]");
                    echo "<p><strong>Total Rows:</strong> {$count[0]->total}</p>";
                } catch (\Exception $e) {
                    echo "<p><em>Could not count rows</em></p>";
                }
            }
        }
        
    } else {
        echo "<p>No tables found.</p>";
    }
    
    // 3. Get Stored Procedures
    echo "<h2>⚙️ Stored Procedures & Functions</h2>";
    $procedures = DB::select("
        SELECT 
            ROUTINE_SCHEMA,
            ROUTINE_NAME,
            ROUTINE_TYPE,
            CREATED,
            LAST_ALTERED
        FROM INFORMATION_SCHEMA.ROUTINES 
        WHERE ROUTINE_CATALOG = 'DB_TEST'
        ORDER BY ROUTINE_TYPE, ROUTINE_NAME
    ");
    
    if (count($procedures) > 0) {
        echo "<table><tr><th>#</th><th>Schema</th><th>Name</th><th>Type</th><th>Created</th><th>Last Altered</th></tr>";
        foreach ($procedures as $i => $proc) {
            echo "<tr><td>" . ($i+1) . "</td><td>{$proc->ROUTINE_SCHEMA}</td><td><strong>{$proc->ROUTINE_NAME}</strong></td><td>{$proc->ROUTINE_TYPE}</td><td>{$proc->CREATED}</td><td>{$proc->LAST_ALTERED}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No stored procedures or functions found.</p>";
    }
    
    // 4. Get Foreign Keys
    echo "<h2>🔗 Foreign Key Relationships</h2>";
    $foreignKeys = DB::select("
        SELECT 
            fk.name AS FK_Name,
            tp.name AS Parent_Table,
            cp.name AS Parent_Column,
            tr.name AS Referenced_Table,
            cr.name AS Referenced_Column
        FROM sys.foreign_keys AS fk
        INNER JOIN sys.foreign_key_columns AS fkc ON fk.object_id = fkc.constraint_object_id
        INNER JOIN sys.tables AS tp ON fkc.parent_object_id = tp.object_id
        INNER JOIN sys.columns AS cp ON fkc.parent_object_id = cp.object_id AND fkc.parent_column_id = cp.column_id
        INNER JOIN sys.tables AS tr ON fkc.referenced_object_id = tr.object_id
        INNER JOIN sys.columns AS cr ON fkc.referenced_object_id = cr.object_id AND fkc.referenced_column_id = cr.column_id
        ORDER BY tp.name, fk.name
    ");
    
    if (count($foreignKeys) > 0) {
        echo "<table><tr><th>FK Name</th><th>From Table.Column</th><th>To Table.Column</th></tr>";
        foreach ($foreignKeys as $fk) {
            echo "<tr><td>{$fk->FK_Name}</td><td><strong>{$fk->Parent_Table}</strong>.{$fk->Parent_Column}</td><td><strong>{$fk->Referenced_Table}</strong>.{$fk->Referenced_Column}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No foreign key relationships found.</p>";
    }
    
    // 5. Export as JSON
    echo "<h2>📄 Export Data (JSON)</h2>";
    echo "<p>Copy code ini dan kirim ke saya untuk analisis lengkap:</p>";
    
    $export = [
        'database' => 'DB_TEST',
        'tables' => [],
        'procedures' => [],
        'foreign_keys' => []
    ];
    
    foreach ($tables as $table) {
        if ($table->TABLE_TYPE == 'BASE TABLE') {
            $tableName = $table->TABLE_NAME;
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
            
            $export['tables'][$tableName] = [
                'schema' => $table->TABLE_SCHEMA,
                'columns' => $columns
            ];
        }
    }
    
    foreach ($procedures as $proc) {
        $export['procedures'][] = [
            'name' => $proc->ROUTINE_NAME,
            'type' => $proc->ROUTINE_TYPE,
            'schema' => $proc->ROUTINE_SCHEMA
        ];
    }
    
    foreach ($foreignKeys as $fk) {
        $export['foreign_keys'][] = [
            'name' => $fk->FK_Name,
            'from' => "{$fk->Parent_Table}.{$fk->Parent_Column}",
            'to' => "{$fk->Referenced_Table}.{$fk->Referenced_Column}"
        ];
    }
    
    echo "<pre>" . json_encode($export, JSON_PRETTY_PRINT) . "</pre>";
    
} catch (\Exception $e) {
    echo "<p style='color:red;'><strong>Error:</strong> {$e->getMessage()}</p>";
}
