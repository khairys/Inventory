<?php
/**
 * Check INV_mUOM table structure and UOM mapping
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "========================================\n";
echo "INV_mUOM TABLE ANALYSIS\n";
echo "========================================\n\n";

// Get table structure
echo "Table Structure:\n";
$columns = DB::select("
    SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_NAME = 'INV_mUOM'
    ORDER BY ORDINAL_POSITION
");

foreach ($columns as $col) {
    $length = $col->CHARACTER_MAXIMUM_LENGTH ? "($col->CHARACTER_MAXIMUM_LENGTH)" : "";
    echo "  - {$col->COLUMN_NAME}: {$col->DATA_TYPE}{$length}\n";
}

// Get sample data
echo "\n\nSample UOM Data (First 30 records):\n";
echo "----------------------------------------\n";
$uoms = DB::select("SELECT TOP 30 * FROM INV_mUOM ORDER BY IdUom");

foreach ($uoms as $uom) {
    $uom = (array) $uom;
    echo sprintf("ID: %-5s | Code: %-10s | Name: %-20s\n", 
        $uom['IdUom'] ?? 'N/A',
        $uom['UomCode'] ?? $uom['CodeUom'] ?? $uom['Code'] ?? 'N/A',
        $uom['UomName'] ?? $uom['NamaUom'] ?? $uom['Name'] ?? 'N/A'
    );
}

// Check specific UOM codes from screenshots
echo "\n\nMapping UOM IDs from Screenshot:\n";
echo "----------------------------------------\n";
$testIds = [37, 43, 62, 51, 40, 11, 26, 84];

foreach ($testIds as $id) {
    $result = DB::select("SELECT * FROM INV_mUOM WHERE IdUom = ?", [$id]);
    if (count($result) > 0) {
        $uom = (array) $result[0];
        echo sprintf("ID %2d → Code: %-8s → Name: %s\n", 
            $id,
            $uom['UomCode'] ?? $uom['CodeUom'] ?? 'N/A',
            $uom['UomName'] ?? $uom['NamaUom'] ?? 'N/A'
        );
    } else {
        echo "ID $id → NOT FOUND\n";
    }
}

// Now let's understand the SP_Cari_StockRM column mapping issue
echo "\n\n========================================\n";
echo "SP_Cari_StockRM COLUMN MAPPING ISSUE\n";
echo "========================================\n\n";

echo "PROBLEM IDENTIFIED:\n";
echo "  SP returns columns in this order:\n";
echo "    Choice, ItemCode, ItemName, Brand, StockPack, UnitPack, \n";
echo "    StockContent, UnitContent, UomPack, UomContent, DocNo, LineUID\n\n";

echo "  BUT actual data shows:\n";
echo "    UnitPack   = 37 (NUMERIC - this is UOM ID!)\n";
echo "    UnitContent = 'Mtr' (TEXT - this is UOM Code!)\n";
echo "    UomPack    = 37 (NUMERIC - this is UOM ID!)\n";
echo "    UomContent  = 37 (NUMERIC - this is UOM ID!)\n\n";

echo "CONCLUSION:\n";
echo "  The stored procedure has CONFUSING column names!\n";
echo "  - UnitPack is actually UOM ID (should lookup to get 'Mtr')\n";
echo "  - UnitContent is actually UOM Code (already text, ready to display)\n";
echo "  - UomPack is UOM ID  (duplicate of UnitPack)\n";
echo "  - UomContent is UOM ID (should lookup to get code)\n\n";

echo "FIX REQUIRED:\n";
echo "  Web app needs to:\n";
echo "  1. Use UnitContent AS-IS (it's already the text like 'Mtr', 'Pcs')\n";
echo "  2. Ignore UnitPack (it's just numeric ID)\n";
echo "  3. Display UomPack/UomContent as numeric codes (for reference)\n\n";

echo "========================================\n";
echo "ANALYSIS COMPLETE\n";
echo "========================================\n";
