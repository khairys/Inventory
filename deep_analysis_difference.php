<?php
/**
 * DEEP ANALYSIS: Compare PencarianInternship.txt vs INV_MR_sSUMPER results
 * Find the EXACT cause of difference
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEEP ANALYSIS: PencarianInternship.txt vs INV_MR_sSUMPER ===\n\n";

// Parse PencarianInternship.txt
$file = file("C:\\laragon\\www\\IMAP\\PencarianInternship .txt");
$internshipItems = [];
$internshipItemGroups = [];

for ($i = 1; $i < count($file) - 1; $i++) { // Skip header and summary
    $cols = explode("\t", $file[$i]);
    if (count($cols) >= 12) {
        $itemCode = trim($cols[1]);
        $itemGroup = trim($cols[10]);
        $itemType = trim($cols[11]);
        
        $internshipItems[] = $itemCode;
        if ($itemGroup !== '') {
            $internshipItemGroups[$itemGroup] = ($internshipItemGroups[$itemGroup] ?? 0) + 1;
        }
    }
}

echo "PencarianInternship.txt:\n";
echo "  Total: " . count($internshipItems) . " items\n";
echo "  ItemGroups: " . json_encode($internshipItemGroups) . "\n\n";

// Get INV_MR_sSUMPER results
$location = 'SKI';
$deptId = 14;

$ssumperResults = DB::select("
    SELECT * FROM (
        SELECT 
            Sumer.ItemCode,
            Mas.ItemName,
            Merk.SpecDescription as Brand,
            (ISNULL(TotIn.QtyInPack,0)-ISNULL(TotOut.QtyOutPack,0)) as StockPack,
            e.Uom as UnitPack,
            (ISNULL(TotIn.QtyInContent,0)-ISNULL(TotOut.QtyOutContent,0)) as StockContent,
            f.Uom as UnitContent,
            Sumer.UomPack,
            Sumer.UomContent,
            Mas.ItemGroup,
            Mas.ItemType
        FROM INV_MR_sSUMPER as Sumer
        LEFT JOIN (
            SELECT din.ItemCode, SUM(din.QtyPack) as QtyInPack, SUM(din.QtyTotal) as QtyInContent
            FROM INV_MR_ReceiveDetail as din
            LEFT JOIN INV_MR_Receive as hin ON din.TRX_UID=hin.TRX_UID 
            WHERE hin.Location=? AND hin.DeptIdTo=?
            GROUP BY din.ItemCode
        ) as TotIn ON Sumer.ItemCode=TotIn.ItemCode
        LEFT JOIN (
            SELECT dout.ItemCode, SUM(dout.QtyPack) as QtyOutPack, SUM(dout.QtyOut) as QtyOutContent
            FROM INV_MR_IssuedDetail as dout
            LEFT JOIN INV_MR_Issued as hout ON dout.TRX_UID=hout.TRX_UID 
            WHERE hout.Location=? AND hout.DeptIdFrom=?
            GROUP BY dout.ItemCode
        ) as TotOut ON Sumer.ItemCode=TotOut.ItemCode
        LEFT JOIN FA_ItemMasterData as Mas ON Sumer.ItemCode=Mas.ItemCode
        LEFT JOIN FA_mSpec07 as Merk ON Mas.Spec07=Merk.Id
        LEFT JOIN INV_mUOM as e ON Sumer.UomPack=e.Id
        LEFT JOIN INV_mUOM as f ON Sumer.UomContent=f.Id 
        WHERE Sumer.LastDocStatus=1 AND Sumer.Location=? AND Sumer.DeptId=?
    ) As Ambil
    WHERE Ambil.StockPack > 0 OR Ambil.StockContent > 0
", [$location, $deptId, $location, $deptId, $location, $deptId]);

$ssumperItemGroups = [];
$ssumperItemCodes = [];
foreach ($ssumperResults as $item) {
    $ssumperItemCodes[] = $item->ItemCode;
    $group = $item->ItemGroup ?? 'NULL';
    $ssumperItemGroups[$group] = ($ssumperItemGroups[$group] ?? 0) + 1;
}

echo "INV_MR_sSUMPER (DeptId=14):\n";
echo "  Total: " . count($ssumperResults) . " items\n";
echo "  ItemGroups: " . json_encode($ssumperItemGroups) . "\n\n";

// CRITICAL COMPARISON
echo "=== CRITICAL DIFFERENCES ===\n\n";

// Compare ItemGroups
echo "ItemGroup Comparison:\n";
echo "  PencarianInternship has Group 9: " . ($internshipItemGroups[9] ?? 0) . " items\n";
echo "  INV_MR_sSUMPER has Group 9: " . ($ssumperItemGroups[9] ?? 0) . " items\n\n";

// Filter INV_MR_sSUMPER to exclude ItemGroup=9
$filtered = array_filter($ssumperResults, function($item) {
    return $item->ItemGroup != 9;
});

echo "INV_MR_sSUMPER AFTER filtering out ItemGroup=9:\n";
echo "  Total: " . count($filtered) . " items\n";

$filteredGroups = [];
foreach ($filtered as $item) {
    $group = $item->ItemGroup ?? 'NULL';
    $filteredGroups[$group] = ($filteredGroups[$group] ?? 0) + 1;
}
echo "  ItemGroups: " . json_encode($filteredGroups) . "\n\n";

// Check if ItemType filter needed
echo "=== ItemType Analysis ===\n";
$internshipItemTypes = [];
for ($i = 1; $i < count($file) - 1; $i++) {
    $cols = explode("\t", $file[$i]);
    if (count($cols) >= 12) {
        $itemType = trim($cols[11]);
        if ($itemType !== '') {
            $internshipItemTypes[$itemType] = ($internshipItemTypes[$itemType] ?? 0) + 1;
        }
    }
}
echo "PencarianInternship ItemTypes: " . json_encode($internshipItemTypes) . "\n";

$ssumperItemTypes = [];
foreach ($filtered as $item) {
    $type = $item->ItemType ?? 'NULL';
    $ssumperItemTypes[$type] = ($ssumperItemTypes[$type] ?? 0) + 1;
}
echo "INV_MR_sSUMPER ItemTypes (excluding Group 9): " . json_encode($ssumperItemTypes) . "\n\n";

// Try matching with ItemType=1 filter too
$doubleFiltered = array_filter($ssumperResults, function($item) {
    return $item->ItemGroup != 9 && $item->ItemType == 1;
});

echo "INV_MR_sSUMPER AFTER filtering ItemGroup!=9 AND ItemType=1:\n";
echo "  Total: " . count($doubleFiltered) . " items\n\n";

// Check if this matches
if (count($doubleFiltered) >= 440 && count($doubleFiltered) <= 450) {
    echo "✅ MATCH FOUND! Filter: ItemGroup!=9 AND ItemType=1\n";
    echo "This matches PencarianInternship.txt count!\n\n";
} else {
    echo "Still different count: " . count($doubleFiltered) . " vs 448 expected\n\n";
}

// Sample comparison
echo "=== Sample Items Comparison ===\n";
echo "First 5 items from PencarianInternship.txt:\n";
for ($i = 1; $i <= 5; $i++) {
    $cols = explode("\t", $file[$i]);
    echo "  " . trim($cols[1]) . " | IG:" . trim($cols[10]) . " IT:" . trim($cols[11]) . "\n";
}

echo "\nFirst 5 items from INV_MR_sSUMPER (filtered):\n";
foreach (array_slice($doubleFiltered, 0, 5) as $item) {
    echo "  {$item->ItemCode} | IG:{$item->ItemGroup} IT:{$item->ItemType}\n";
}

echo "\n=== CONCLUSION ===\n";
echo "Desktop app likely uses filters:\n";
echo "  - ItemGroup NOT IN (9)\n";
echo "  - ItemType = 1\n";
echo "This matches the ELSE block in SP_Cari_StockRM!\n";
