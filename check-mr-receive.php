<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Sample INV_MR_Receive Data ===\n\n";

$data = DB::select("
    SELECT TOP 10 
        r.TRX_UID,
        r.TRX_Date,
        r.DocNo,
        r.DocReff,
        r.Remarks,
        r.LastDocStatus,
        r.CreatedBy,
        r.CreatedDate,
        r.DeptIdFrom,
        r.DeptIdTo,
        df.Department as DeptFrom,
        dt.Department as DeptTo,
        u.UserLogon as Operator
    FROM INV_MR_Receive r
    LEFT JOIN HR_mOrganization df ON r.DeptIdFrom = df.Id
    LEFT JOIN HR_mOrganization dt ON r.DeptIdTo = dt.Id
    LEFT JOIN ZOPR u ON r.CreatedBy = u.UserId
    ORDER BY r.CreatedDate DESC
");

echo "Found " . count($data) . " records\n\n";

if(!empty($data)) {
    foreach($data as $d) {
        echo "DocNo: {$d->DocNo}\n";
        echo "Date: {$d->TRX_Date}\n";
        echo "Ref: {$d->DocReff}\n";
        echo "From: " . ($d->DeptFrom ?? 'N/A') . " → To: " . ($d->DeptTo ?? 'N/A') . "\n";
        echo "Operator: " . ($d->Operator ?? 'N/A') . "\n";
        echo "Status: {$d->LastDocStatus}\n";
        echo "---\n";
    }
}
