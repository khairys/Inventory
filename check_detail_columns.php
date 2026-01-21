<?php

try {
    $pdo = new PDO('sqlsrv:Server=192.168.1.6;Database=DB_TEST', 'internship', 'intMEI2026');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Testing SP_AddEdit_INV_RMOUT...\n\n";
    
    $stmt = $pdo->query("EXEC SP_Gridutama_RMOUT 1, 0, 'SKI', '2026-01-01', '2026-01-21', 0, 14");
    $header = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($header) {
        echo "Using TRX_UID: " . $header['TRX_UID'] . "\n\n";
        
        $stmt2 = $pdo->query("EXEC SP_AddEdit_INV_RMOUT '" . $header['TRX_UID'] . "', 'SKI', 14");
        $row = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    if ($row) {
        echo "Column Names:\n";
        echo "=============\n";
        foreach (array_keys($row) as $index => $col) {
            echo ($index + 1) . ". " . $col . "\n";
        }
        
        echo "\n\nFirst Row Sample Data:\n";
        echo "======================\n";
        foreach ($row as $k => $v) {
            echo "$k: " . ($v ?? 'NULL') . "\n";
        }
        
        // Check if there are more rows
        echo "\n\nAll Rows Count: ";
        $count = 1;
        while ($stmt2->fetch()) {
            $count++;
        }
        echo $count . "\n";
    } else {
        echo "No detail data returned\n";
    }
    } else {
        echo "No header data to get TRX_UID\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
