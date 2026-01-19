<?php
/**
 * Find UOM Tables and Analyze Column Mapping
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "========================================\n";
echo "FINDING UOM TABLES AND ANALYZING MAPPING\n";
echo "========================================\n\n";

// Find UOM-related tables
echo "Step 1: Finding UOM tables...\n";
$tables = DB::select("
    SELECT TABLE_NAME 
    FROM INFORMATION_SCHEMA.TABLES 
    WHERE TABLE_NAME LIKE '%UOM%' 
       OR TABLE_NAME LIKE '%Uom%'
       OR TABLE_NAME LIKE '%UNIT%'
       OR TABLE_NAME LIKE '%Unit%'
       OR TABLE_NAME LIKE '%SATUAN%'
       OR TABLE_NAME LIKE '%Satuan%'
    ORDER BY TABLE_NAME
");

echo "Found " . count($tables) . " tables:\n";
foreach ($tables as $table) {
    echo "  - " . $table->TABLE_NAME . "\n";
}
echo "\n";

// Check common UOM table names
$possibleNames = [
    'ZSYS_UomMaster',
    'ZINV_UomMaster', 
    'UomMaster',
    'Z_UOM',
    'ZSYS_Uom',
    'ZINV_Uom',
    'MasterUom',
    'ZGEN_Uom',
    'UOM'
];

echo "Step 2: Testing common UOM table names...\n";
$uomTable = null;

foreach ($possibleNames as $name) {
    try {
        $result = DB::select("SELECT TOP 5 * FROM $name");
        if (count($result) > 0) {
            echo "✓ FOUND: $name\n";
            $uomTable = $name;
            
            echo "\nColumns in $name:\n";
            $first = (array) $result[0];
            foreach (array_keys($first) as $col) {
                echo "  - $col\n";
            }
            
            echo "\nSample Data:\n";
            foreach ($result as $row) {
                $row = (array) $row;
                echo "  ";
                foreach ($row as $key => $val) {
                    echo "$key: " . ($val ?? 'NULL') . " | ";
                }
                echo "\n";
            }
            
            break;
        }
    } catch (\Exception $e) {
        // Table doesn't exist, continue
    }
}

if (!$uomTable) {
    echo "\n✗ UOM table not found in common names\n";
    echo "   Checking actual table list...\n";
}

// Now analyze the UnitPack/UomPack issue
echo "\n========================================\n";
echo "ANALYZING UnitPack vs UomPack\n";
echo "========================================\n\n";

echo "From SP_Cari_StockRM output:\n";
echo "  UnitPack   = 37.00 (NUMBER)\n";
echo "  UnitContent = 'Mtr' (TEXT)\n";
echo "  UomPack    = 37.00 (NUMBER)\n";
echo "  UomContent  = 37.00 (NUMBER)\n\n";

echo "From Desktop App Display:\n";
echo "  Unit Pack   = 'Pcs' (TEXT)\n";
echo "  Stock Pack  = 1.00\n";
echo "  Unit Content = 'Pcs' (TEXT)\n";
echo "  Stock Content = 2.00\n";
echo "  Uom Pack    = 43 (NUMBER)\n";
echo "  Uom Content  = 43 (NUMBER)\n\n";

echo "CONCLUSION:\n";
echo "  1. SP returns: UnitPack=37 (numeric), UnitContent='Mtr' (text)\n";
echo "  2. Desktop shows: Unit Pack='Pcs' (text from UOM lookup)\n";
echo "  3. There's a MISMATCH between SP column names and actual data types\n";
echo "  4. Desktop app likely does: SELECT UomCode FROM UomTable WHERE UomId = 37\n\n";

// Check if we can find the mapping
echo "Step 3: Testing UOM code lookups...\n";
if ($uomTable) {
    $testCodes = [37, 43, 62, 51, 40, 11, 26, 84];
    
    foreach ($testCodes as $code) {
        try {
            // Try different column name patterns
            $patterns = [
                "SELECT * FROM $uomTable WHERE IdUom = $code",
                "SELECT * FROM $uomTable WHERE UomId = $code",
                "SELECT * FROM $uomTable WHERE Id = $code",
                "SELECT * FROM $uomTable WHERE KodeUom = $code",
            ];
            
            foreach ($patterns as $query) {
                try {
                    $result = DB::select($query);
                    if (count($result) > 0) {
                        echo "Code $code: ";
                        $row = (array) $result[0];
                        echo json_encode($row) . "\n";
                        break;
                    }
                } catch (\Exception $e) {
                    // Try next pattern
                }
            }
        } catch (\Exception $e) {
            // Continue
        }
    }
}

echo "\n========================================\n";
echo "ANALYSIS COMPLETE\n";
echo "========================================\n";
