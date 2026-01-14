<?php

/**
 * ✅ WORKING SOLUTION CONFIRMED!
 * Pattern: DocPrefix='MI.', DocGroup='I', Reg1='Initial.', Reg2='Year2-', Reg3='DocNum'
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "\n";
echo "=============================================================\n";
echo "  ✅ WORKING SOLUTION: SERIES 277-283\n";
echo "  DocPrefix='PREFIX.', DocGroup='I', Reg1='Initial.'\n";
echo "=============================================================\n\n";

try {
    DB::beginTransaction();
    
    $updates = [
        [
            'SeriesNum' => 277,
            'DocPrefix' => 'ONP.',
            'DocGroup' => 'I',
            'DocDesc' => 'Non-PO Issue - Pengeluaran Barang Non Pembelian',
            'Expected' => 'ONP.I.26-0001'
        ],
        [
            'SeriesNum' => 278,
            'DocPrefix' => 'HPROD.',
            'DocGroup' => 'I',
            'DocDesc' => 'WIP to FG - Penyerahan Hasil Produksi',
            'Expected' => 'HPROD.I.26-0001'
        ],
        [
            'SeriesNum' => 279,
            'DocPrefix' => 'SJ.',
            'DocGroup' => 'I',
            'DocDesc' => 'Return - Pengeluaran Barang (Retur)',
            'Expected' => 'SJ.I.26-0001'
        ],
        [
            'SeriesNum' => 280,
            'DocPrefix' => 'MI.',
            'DocGroup' => 'I',
            'DocDesc' => 'Material Issue - Penyerahan Barang Ke Gudang Lain',
            'Expected' => 'MI.I.26-0001'
        ],
        [
            'SeriesNum' => 281,
            'DocPrefix' => 'IAGK.',          // ✅ KOREKSI: I bukan L
            'DocGroup' => 'I',
            'DocDesc' => 'Inter-plant Transfer - Pengiriman Antar Plant',
            'Expected' => 'IAGK.I.26-0001'
        ],
        [
            'SeriesNum' => 282,
            'DocPrefix' => 'IAPK.',
            'DocGroup' => 'I',
            'DocDesc' => 'Process Issue - Pengeluaran Barang Untuk Proses',
            'Expected' => 'IAPK.I.26-0001'
        ],
        [
            'SeriesNum' => 283,
            'DocPrefix' => 'IADJ.',
            'DocGroup' => 'I',
            'DocDesc' => 'Adjustment - Adjustment RM Stock OUT',
            'Expected' => 'IADJ.I.26-0001'
        ]
    ];
    
    echo "Applying WORKING configuration...\n";
    foreach ($updates as $config) {
        DB::update("
            UPDATE ZDOC_SettingNumber SET
                DocPrefix = ?,
                DocMidFix = '',
                DocSuffix = '',
                DocGroup = ?,
                Reg1 = 'Initial.',
                Reg2 = 'Year2-',
                Reg3 = 'DocNum',
                Reg4 = '',
                Reg5 = '',
                Reg6 = '',
                DocDesc = ?,
                ModuleId = 5,
                DocNumRegFrom = 1,
                DocNumRegUntil = 9999
            WHERE SeriesNum = ?
        ", [
            $config['DocPrefix'],  // 'MI.', 'IAGK.', dll
            $config['DocGroup'],    // 'I'
            $config['DocDesc'],
            $config['SeriesNum']
        ]);
        
        echo sprintf("   ✅ Series %d: %s\n", 
            $config['SeriesNum'], 
            $config['Expected']
        );
    }
    
    DB::commit();
    
    echo "\n";
    echo "=============================================================\n";
    echo "  TESTING DOCNO GENERATION\n";
    echo "=============================================================\n\n";
    
    $testDate = date('Y-m-d');
    $allSuccess = true;
    
    foreach ($updates as $config) {
        try {
            $result = DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [$testDate, $config['SeriesNum']]);
            
            if ($result && isset($result->DocNo)) {
                $docNo = $result->DocNo;
                
                if ($docNo === $config['Expected']) {
                    echo sprintf("✅ Series %d: %s\n", 
                        $config['SeriesNum'], 
                        $docNo
                    );
                } else {
                    echo sprintf("❌ Series %d: %s (Expected: %s)\n", 
                        $config['SeriesNum'], 
                        $docNo,
                        $config['Expected']
                    );
                    $allSuccess = false;
                }
            } else {
                echo sprintf("❌ Series %d: NO DOCNO RETURNED\n", 
                    $config['SeriesNum']
                );
                $allSuccess = false;
            }
        } catch (\Exception $e) {
            echo sprintf("❌ Series %d: ERROR - %s\n", 
                $config['SeriesNum'], 
                $e->getMessage()
            );
            $allSuccess = false;
        }
    }
    
    echo "\n";
    echo "=============================================================\n";
    if ($allSuccess) {
        echo "✅ ✅ ✅ ALL TESTS PASSED! ✅ ✅ ✅\n\n";
        echo "Configuration pattern (WORKING):\n";
        echo "- DocPrefix = 'PREFIX.' (e.g., 'MI.', 'IAGK.')\n";
        echo "- DocGroup = 'I' (initial value)\n";
        echo "- Reg1 = 'Initial.' (keyword → returns DocGroup+'.' = 'I.')\n";
        echo "- Reg2 = 'Year2-' (keyword → returns '26-')\n";
        echo "- Reg3 = 'DocNum' (keyword → returns '0001')\n\n";
        echo "Result formula:\n";
        echo "DocPrefix + Reg1 + Reg2 + Reg3\n";
        echo "= 'MI.' + 'I.' + '26-' + '0001'\n";
        echo "= 'MI.I.26-0001' ✅\n\n";
        echo "Next steps:\n";
        echo "1. Refresh browser (Ctrl+F5)\n";
        echo "2. Test dropdown - select each document type\n";
        echo "3. Verify all DocNo formats are correct\n";
        echo "4. ✅ SKI-SKC should show 'IAGK.I.26-XXXX' (I not L)\n\n";
    } else {
        echo "⚠️  SOME TESTS FAILED!\n\n";
    }
    
} catch (\Exception $e) {
    DB::rollBack();
    echo "❌ ERROR: " . $e->getMessage() . "\n\n";
    exit(1);
}
