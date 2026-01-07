<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/test-db', function () {
    try {
        // Test connection
        DB::connection()->getPdo();
        
        // Get database name
        $dbName = DB::connection()->getDatabaseName();
        
        // Get tables
        $tables = DB::select("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_TYPE = 'BASE TABLE'");
        
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful!',
            'database' => $dbName,
            'tables' => $tables,
            'connection' => [
                'driver' => config('database.default'),
                'host' => config('database.connections.sqlsrv.host'),
                'port' => config('database.connections.sqlsrv.port'),
                'database' => config('database.connections.sqlsrv.database'),
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed!',
            'error' => $e->getMessage(),
            'connection' => [
                'driver' => config('database.default'),
                'host' => config('database.connections.sqlsrv.host'),
                'port' => config('database.connections.sqlsrv.port'),
                'database' => config('database.connections.sqlsrv.database'),
            ]
        ], 500);
    }
});
