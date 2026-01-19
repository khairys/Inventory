<?php
/**
 * FINAL VERIFICATION: Test SP_Cari_StockRM Series 275 Implementation
 * This verifies the EXACT query now used in IssuedController.php
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL VERIFICATION: Stock RM Modal Fix                     ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Simulate IssuedController.php getStockRM() parameters
$search = '';
$deptId = 14; // User's department
$location = 'SKI';
$series = 275; // CRITICAL: Desktop app uses Series 275!

echo "Parameters (as used in IssuedController.php):\n";
echo "  Search: '{$search}'\n";
echo "  DeptId: {$deptId}\n";
echo "  Location: {$location}\n";
echo "  Series: {$series} (Retur Pembelian logic - MATCHES DESKTOP APP)\n\n";

echo "Executing: EXEC SP_Cari_StockRM '{$search}', {$deptId}, '{$location}', {$series}\n\n";

$result = DB::select("EXEC SP_Cari_StockRM ?, ?, ?, ?", [
    $search,
    $deptId,
    $location,
    $series
]);

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  RESULTS                                                     ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✅ Total items: " . count($result) . "\n\n";

// Analyze results
$itemGroups = [];
$itemTypes = [];
$stockPackValues = ['1.00' => 0, 'other' => 0];

foreach ($result as $item) {
    $group = $item->ItemGroup ?? 'NULL';
    $type = $item->ItemType ?? 'NULL';
    
    $itemGroups[$group] = ($itemGroups[$group] ?? 0) + 1;
    $itemTypes[$type] = ($itemTypes[$type] ?? 0) + 1;
    
    if ($item->StockPack == 1.00) {
        $stockPackValues['1.00']++;
    } else {
        $stockPackValues['other']++;
    }
}

echo "ItemGroups Distribution:\n";
ksort($itemGroups);
foreach ($itemGroups as $group => $count) {
    $status = ($group == 9) ? '❌ SHOULD NOT EXIST!' : '✅';
    echo "  {$status} Group {$group}: {$count} items\n";
}
echo "\n";

if (!isset($itemGroups[9])) {
    echo "✅ SUCCESS: ItemGroup 9 is FILTERED OUT (matches desktop app!)\n\n";
} else {
    echo "❌ ERROR: ItemGroup 9 found! This should NOT happen with Series 275!\n\n";
}

echo "ItemTypes Distribution:\n";
foreach ($itemTypes as $type => $count) {
    $status = ($type == 1) ? '✅' : '❌';
    echo "  {$status} Type {$type}: {$count} items\n";
}
echo "\n";

echo "StockPack Analysis:\n";
echo "  ✅ StockPack = 1.00: {$stockPackValues['1.00']} items\n";
if ($stockPackValues['other'] > 0) {
    echo "  ❌ StockPack ≠ 1.00: {$stockPackValues['other']} items (SHOULD BE 0!)\n";
}
echo "\n";

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  COMPARISON WITH DESKTOP APP (PencarianInternship.txt)      ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "Expected (Desktop App):\n";
echo "  Total: 445 items\n";
echo "  ItemGroups: 4(221), 8(153), 0(2), 3(47), 5(21), 6(1) - NO Group 9\n";
echo "  ItemTypes: ALL Type 1\n";
echo "  StockPack: ALL 1.00\n\n";

echo "Got (Web App - Series 275):\n";
echo "  Total: " . count($result) . " items\n";
echo "  ItemGroups: ";
foreach ($itemGroups as $group => $count) {
    echo "{$group}({$count}), ";
}
echo "\n";
echo "  ItemTypes: " . json_encode($itemTypes) . "\n";
echo "  StockPack = 1.00: {$stockPackValues['1.00']} items\n\n";

// Read desktop app output and compare first items
$file = file("C:\\laragon\\www\\IMAP\\PencarianInternship .txt");
$desktopFirstItems = [];
for ($i = 1; $i <= 20; $i++) {
    $cols = explode("\t", $file[$i]);
    if (count($cols) >= 2) {
        $desktopFirstItems[] = trim($cols[1]);
    }
}

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  FIRST 20 ITEMS COMPARISON (Critical for correctness!)      ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$matches = 0;
foreach (array_slice($result, 0, 20) as $idx => $item) {
    $desktopItem = $desktopFirstItems[$idx] ?? 'N/A';
    $webItem = $item->ItemCode;
    $match = ($desktopItem === $webItem) ? '✅' : '❌';
    
    if ($match === '✅') $matches++;
    
    echo sprintf("%2d. %-15s | %-15s | %s | SP: %6s | SC: %8s\n",
        $idx + 1,
        $desktopItem,
        $webItem,
        $match,
        number_format($item->StockPack, 2),
        number_format($item->StockContent, 2)
    );
}

echo "\n";
echo "Match Rate: {$matches}/20 items = " . round(($matches/20)*100) . "%\n\n";

if ($matches >= 18) {
    echo "✅ EXCELLENT: First 20 items are {$matches}/20 matching!\n";
} elseif ($matches >= 15) {
    echo "⚠️  GOOD: First 20 items are {$matches}/20 matching (acceptable)\n";
} else {
    echo "❌ POOR: Only {$matches}/20 items matching - needs investigation\n";
}

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║  FINAL VERDICT                                               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$isSuccess = (
    !isset($itemGroups[9]) &&  // NO ItemGroup 9
    count($result) >= 430 && count($result) <= 450 &&  // Count ~438
    $stockPackValues['1.00'] === count($result) &&  // ALL StockPack = 1.00
    isset($itemTypes[1]) && count($itemTypes) === 1 &&  // ALL Type 1
    $matches >= 18  // At least 18/20 first items match
);

if ($isSuccess) {
    echo "✅✅✅ SUCCESS! Web app now MATCHES desktop app! ✅✅✅\n\n";
    echo "Implementation verified:\n";
    echo "  ✅ Series 275 logic working correctly\n";
    echo "  ✅ ItemGroup 9 filtered out\n";
    echo "  ✅ StockPack = 1.00 for all items\n";
    echo "  ✅ First items match desktop app\n";
    echo "  ✅ Count is within acceptable range\n\n";
    echo "Next step: Test in browser!\n";
    echo "  1. Refresh: Ctrl+F5\n";
    echo "  2. Navigate: Material Issued\n";
    echo "  3. Click: Add Stock button\n";
    echo "  4. Verify: ~438 items, StockPack ALL 1.00\n";
} else {
    echo "❌ VERIFICATION FAILED!\n\n";
    echo "Issues detected:\n";
    if (isset($itemGroups[9])) {
        echo "  ❌ ItemGroup 9 still present\n";
    }
    if (count($result) < 430 || count($result) > 450) {
        echo "  ❌ Count outside expected range: " . count($result) . "\n";
    }
    if ($stockPackValues['1.00'] !== count($result)) {
        echo "  ❌ Not all StockPack = 1.00\n";
    }
    if ($matches < 18) {
        echo "  ❌ First items don't match desktop app\n";
    }
}
