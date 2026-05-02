<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FullDummySeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan base demo data terpasang
        $this->call(DemoSeeder::class);

        // Tambah beberapa skenario edge-case yang berguna untuk pengujian
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 1) Pengguna non-aktif dan pengguna tanpa hak akses
        DB::table('Z_Users')->insert([
            ['UserId' => 99, 'UserLogon' => 'edge_inactive', 'UserPassword' => 'edge123', 'NamaUser' => 'Edge Inactive', 'DeptId' => 14, 'Location' => 'SKI', 'Active' => false],
            ['UserId' => 100,'UserLogon' => 'edge_noaccess',  'UserPassword' => 'edge123', 'NamaUser' => 'Edge NoAccess',  'DeptId' => 14, 'Location' => 'SKI', 'Active' => true],
        ]);

        // 2) PO dengan item yang tidak ada (invalid item) — untuk menguji validasi
        DB::table('FA_PurchaseOrder')->insert([
            ['DocNo' => 'PO-EDGE/999', 'TRX_Date' => now()->toDateString(), 'BP_Code' => 'SUP-999', 'BPName' => 'Unknown Supplier', 'DeptId' => 14, 'LastDocStatus' => 1],
        ]);
        DB::table('FA_PurchaseOrderDetail')->insert([
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-EDGE/999', 'ItemCode' => 'NON-999', 'QtyPO' => 10, 'QtyReceived' => 0, 'Price' => 1000, 'UomId' => 1],
        ]);

        // 3) PO dengan kuantitas yang realistis untuk demo
        DB::table('FA_PurchaseOrder')->insert([
            ['DocNo' => 'PO-DEMO/LARGE', 'TRX_Date' => now()->toDateString(), 'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi', 'DeptId' => 14, 'LastDocStatus' => 1],
        ]);
        DB::table('FA_PurchaseOrderDetail')->insert([
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-DEMO/LARGE', 'ItemCode' => 'ELC-001', 'QtyPO' => 100, 'QtyReceived' => 0, 'Price' => 85000, 'UomId' => 1],
        ]);

        // 4) Receive dengan referensi yang tidak cocok (mismatch) — untuk menguji cek referensi
        $badRecv = Str::uuid()->toString();
        DB::table('INV_MR_Receive')->insert([
            ['TRX_UID' => $badRecv, 'TRX_Date' => now()->toDateString(), 'ModuleId' => 83, 'SeriesNum' => 234, 'DocNum' => 999, 'DocNo' => 'MEI-EDGE/999', 'RefNumber' => 'PO-NOT-EXIST', 'DocSeriesName' => 'MEI Edge', 'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14, 'BP_Code' => 'SUP-999', 'BPName' => 'Unknown Supplier', 'Remarks' => 'Receive with invalid ref', 'CreatedBy' => 99, 'CreatedDate' => now()->toDateTimeString(), 'LastDocStatus' => 1, 'DataStatus' => 'Open Data', 'Editable' => true],
        ]);
        DB::table('INV_MR_ReceiveDetail')->insert([
            ['LineUID' => Str::uuid(), 'TRX_UID' => $badRecv, 'ItemCode' => 'NON-999', 'QtyTotal' => 5, 'QtyPack' => 0, 'QtyPerPack' => 1, 'UomContent' => 1, 'Price' => 1000, 'Cur' => 1, 'DocPurchase' => 'PO-NOT-EXIST', 'LineRemark' => 'Invalid item on receive', 'ReceiveRemain' => 5],
        ]);

        // 5) Issue mendekati sisa stok - buat dokumen issue yang jumlahnya masuk akal
        $overIss = Str::uuid()->toString();
        DB::table('INV_MR_Issued')->insert([
            ['TRX_UID' => $overIss, 'TRX_Date' => now()->toDateString(), 'ModuleId' => 84, 'SeriesNum' => 235, 'DocNum' => 99, 'DocNo' => 'MEI-DEMO-ISS/99', 'DocSeriesName' => 'MEI Issue Demo', 'Location' => 'SKI', 'DeptIdFrom' => 14, 'DeptIdTo' => 8, 'Remarks' => 'Issue mendekati stok maksimal', 'CreatedBy' => 2, 'CreatedDate' => now()->toDateTimeString(), 'LastDocStatus' => 1, 'DataStatus' => 'Open Data', 'Editable' => true],
        ]);
        DB::table('INV_MR_IssuedDetail')->insert([
            ['LineUID' => Str::uuid(), 'TRX_UID' => $overIss, 'ItemCode' => 'ELC-002', 'QtyOut' => 5, 'QtyPack' => 0, 'QtyPerPack' => 1, 'UomOut' => 1, 'Price' => 350000, 'Cur' => 1, 'LineRemark' => 'Issue normal untuk demo'],
        ]);

        // 6) Tambah beberapa entri log transaksi untuk edge-case (sesuaikan kolom INV_TRX_LOG)
        DB::table('INV_TRX_LOG')->insert([
            ['TRX_UID' => $overIss, 'ActionWhat' => 'CreateIssue', 'ActionDate' => now()->toDateTimeString(), 'ActionBy' => 2,  'ModuleId' => 84],
            ['TRX_UID' => $badRecv, 'ActionWhat' => 'CreateReceive', 'ActionDate' => now()->toDateTimeString(), 'ActionBy' => 99, 'ModuleId' => 83],
        ]);

        // 7) SETUP SEMUA ITEM UNTUK DEMO STOCK CARD DAN PRICE HISTORY LENGKAP
        // Akan membuat transaksi penerimaan berulang untuk semua item selama 3 bulan mundur
        // supaya grafik Price History dan rincian mutasi Stock Card terisi.
        
        $items = DB::table('FA_ItemMasterData')->get();
        
        $monthsToMock = [
            now()->subMonths(2)->format('Y-m-25'),
            now()->subMonth()->format('Y-m-15'),
            now()->format('Y-m-d')
        ];
        
        foreach ($monthsToMock as $index => $mockDate) {
            // Bulk Receive (Masuk)
            $recvUid = Str::uuid()->toString();
            $poRef = 'PO-BULK/2026/0' . ($index + 1);
            
            DB::table('INV_MR_Receive')->insert([
                [
                    'TRX_UID' => $recvUid, 'TRX_Date' => $mockDate, 'ModuleId' => 83, 
                    'SeriesNum' => 234, 'DocNum' => 900 + $index, 
                    'DocNo' => 'MEI-PO/2026/90' . $index, 'RefNumber' => $poRef, 
                    'DocSeriesName' => 'Penerimaan Rutin Bulk (Demo)', 
                    'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14, 
                    'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi', 
                    'Remarks' => 'Bulk Insert Demo History ' . $mockDate, 
                    'CreatedBy' => 1, 'CreatedDate' => $mockDate . ' 10:00:00',
                    'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false
                ]
            ]);

            $recvDetails = [];
            foreach ($items as $item) {
                // Manipulasi harga agar terlihat ada kenaikan/penurunan harga 
                // untuk demo Price History yang dinamis
                $priceFluctuation = $item->BasePrice * (1 + (rand(-10, 15) / 100)); // +/- harga acak
                $qtyIn = rand(50, 200);

                $recvDetails[] = [
                    'LineUID' => Str::uuid(), 'TRX_UID' => $recvUid, 
                    'ItemCode' => $item->ItemCode, 'QtyTotal' => $qtyIn, 
                    'QtyPack' => ceil($qtyIn / 10), 'QtyPerPack' => 10, 
                    'UomContent' => $item->BaseUom, 'Price' => $priceFluctuation, 
                    'Cur' => 1, 'DocPurchase' => $poRef, 
                    'LineRemark' => 'Penerimaan Stok Demo ' . $index, 'ReceiveRemain' => 0
                ];
            }
            // Insert chunk to avoid max parameter limits
            foreach (array_chunk($recvDetails, 100) as $chunk) {
                DB::table('INV_MR_ReceiveDetail')->insert($chunk);
            }

            // Bulk Issued (Keluar) - Agar Stock Card mencatat mutasi keluar
            // Digeser +1 hari dari Receive
            $issueDate = date('Y-m-d', strtotime($mockDate . ' +1 day'));
            $issUid = Str::uuid()->toString();
            
            DB::table('INV_MR_Issued')->insert([
                [
                    'TRX_UID' => $issUid, 'TRX_Date' => $issueDate, 'ModuleId' => 84, 
                    'SeriesNum' => 235, 'DocNum' => 900 + $index, 
                    'DocNo' => 'MEI-BON/2026/90' . $index, 'DocSeriesName' => 'Pengeluaran Bulk (Demo)', 
                    'Location' => 'SKI', 'DeptIdFrom' => 14, 'DeptIdTo' => 5, 
                    'Remarks' => 'Pengeluaran Routine ' . $issueDate, 
                    'CreatedBy' => 1, 'CreatedDate' => $issueDate . ' 09:00:00',
                    'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false
                ]
            ]);
            
            $issueDetails = [];
            foreach ($items as $item) {
                // Pengeluaran lebih kecil dari input agar sisa stock tetap riil
                $qtyOut = rand(10, 40);
                
                $issueDetails[] = [
                    'LineUID' => Str::uuid(), 'TRX_UID' => $issUid, 
                    'ItemCode' => $item->ItemCode, 'QtyOut' => $qtyOut, 
                    'QtyPack' => 0, 'QtyPerPack' => 1, 
                    'UomOut' => $item->BaseUom, 'Price' => $item->BasePrice, 
                    'Cur' => 1, 'LineRemark' => 'Pengeluaran Stok Demo'
                ];
            }
            foreach (array_chunk($issueDetails, 100) as $chunk) {
                DB::table('INV_MR_IssuedDetail')->insert($chunk);
            }
        }

        // 8) Final pass: ensure every item has at least one ReceiveDetail for complete stock/price history
        $missingItems = DB::table('FA_ItemMasterData as im')
            ->leftJoin('INV_MR_ReceiveDetail as rd', 'rd.ItemCode', '=', 'im.ItemCode')
            ->whereNull('rd.ItemCode')
            ->select('im.ItemCode', 'im.BaseUom', 'im.BasePrice')
            ->get();

        if ($missingItems->count() > 0) {
            $ensureRecvUid = Str::uuid()->toString();
            $ensureDocNo = 'MEI-PO/2026/ENSURE';
            DB::table('INV_MR_Receive')->insert([
                ['TRX_UID' => $ensureRecvUid, 'TRX_Date' => now()->toDateString(), 'ModuleId' => 83,
                 'SeriesNum' => 234, 'DocNum' => 998, 'DocNo' => $ensureDocNo, 'RefNumber' => 'PO-ENSURE',
                 'DocSeriesName' => 'Bulk Ensure Receive', 'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14,
                 'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi', 'Remarks' => 'Auto-insert to ensure price/stock history',
                 'CreatedBy' => 1, 'CreatedDate' => now()->toDateTimeString(), 'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false]
            ]);

            $ensureDetails = [];
            foreach ($missingItems as $mi) {
                $price = $mi->BasePrice ?? 1000;
                $qty = 20;
                $ensureDetails[] = [
                    'LineUID' => Str::uuid(), 'TRX_UID' => $ensureRecvUid,
                    'ItemCode' => $mi->ItemCode, 'QtyTotal' => $qty, 'QtyPack' => ceil($qty / 10), 'QtyPerPack' => 10,
                    'UomContent' => $mi->BaseUom ?? 1, 'Price' => $price, 'Cur' => 1, 'DocPurchase' => 'PO-ENSURE',
                    'LineRemark' => 'Ensured by FullDummySeeder', 'ReceiveRemain' => 0
                ];
            }
            foreach (array_chunk($ensureDetails, 100) as $chunk) {
                DB::table('INV_MR_ReceiveDetail')->insert($chunk);
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
