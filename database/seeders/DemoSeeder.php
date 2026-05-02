<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Seeder untuk demo database — data realistis meniru DB_SISAP2_MEI_LIVE */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate semua tabel sebelum insert agar seeder bisa dijalankan ulang
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('INV_TRX_LOG')->truncate();
        DB::table('ZLOG_Tran')->truncate();
        DB::table('ZOPR')->truncate();
        DB::table('INV_sDET_ScanHistory')->truncate();
        DB::table('INV_MR_IssuedDetail')->truncate();
        DB::table('INV_MR_Issued')->truncate();
        DB::table('INV_MR_ReceiveDetail')->truncate();
        DB::table('INV_MR_Receive')->truncate();
        DB::table('FA_PurchaseOrderDetail')->truncate();
        DB::table('FA_PurchaseOrder')->truncate();
        DB::table('FA_mPeriod')->truncate();
        DB::table('FA_ItemMasterData')->truncate();
        DB::table('INV_mCurrency')->truncate();
        DB::table('INV_mUOM')->truncate();
        DB::table('FA_mSpec07')->truncate();
        DB::table('Z_BusinessPartners')->truncate();
        DB::table('ZDOC_RegisterNumber')->truncate();
        DB::table('Z_UserDocSeries')->truncate();
        DB::table('Z_DocSeries')->truncate();
        DB::table('Z_UserModules')->truncate();
        DB::table('Z_Modules')->truncate();
        DB::table('HR_Employee')->truncate();
        DB::table('HR_mOrganization')->truncate();
        DB::table('Z_Users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── Users ────────────────────────────────────────────────────────────
        DB::table('Z_Users')->insert([
            ['UserId' => 1,  'UserLogon' => 'admin',    'UserPassword' => 'admin123',  'NamaUser' => 'Administrator',      'DeptId' => 1,  'Location' => 'SKI', 'Active' => true],
            ['UserId' => 2,  'UserLogon' => 'budi',     'UserPassword' => 'budi123',   'NamaUser' => 'Budi Santoso',       'DeptId' => 14, 'Location' => 'SKI', 'Active' => true],
            ['UserId' => 3,  'UserLogon' => 'sari',     'UserPassword' => 'sari123',   'NamaUser' => 'Sari Wulandari',     'DeptId' => 14, 'Location' => 'SKI', 'Active' => true],
            ['UserId' => 4,  'UserLogon' => 'andi',     'UserPassword' => 'andi123',   'NamaUser' => 'Andi Prasetyo',      'DeptId' => 5,  'Location' => 'MEI', 'Active' => true],
            ['UserId' => 5,  'UserLogon' => 'demo',     'UserPassword' => 'demo123',   'NamaUser' => 'Demo User',          'DeptId' => 14, 'Location' => 'SKI', 'Active' => true],
        ]);

        // ── Departments ───────────────────────────────────────────────────────
        DB::table('HR_mOrganization')->insert([
            ['Id' => 1,  'Department' => 'Board of Directors',    'Initial' => 'BOD',   'ParentId' => null, 'Active' => true],
            ['Id' => 2,  'Department' => 'Finance & Accounting',  'Initial' => 'FIN',   'ParentId' => 1,    'Active' => true],
            ['Id' => 3,  'Department' => 'Human Resources',       'Initial' => 'HRD',   'ParentId' => 1,    'Active' => true],
            ['Id' => 4,  'Department' => 'Information Technology','Initial' => 'IT',    'ParentId' => 1,    'Active' => true],
            ['Id' => 5,  'Department' => 'Production',            'Initial' => 'PROD',  'ParentId' => 1,    'Active' => true],
            ['Id' => 6,  'Department' => 'Quality Control',       'Initial' => 'QC',    'ParentId' => 1,    'Active' => true],
            ['Id' => 7,  'Department' => 'Engineering',           'Initial' => 'ENG',   'ParentId' => 1,    'Active' => true],
            ['Id' => 8,  'Department' => 'Maintenance',           'Initial' => 'MNT',   'ParentId' => 1,    'Active' => true],
            ['Id' => 9,  'Department' => 'Purchasing',            'Initial' => 'PUR',   'ParentId' => 1,    'Active' => true],
            ['Id' => 10, 'Department' => 'Marketing & Sales',     'Initial' => 'MKT',   'ParentId' => 1,    'Active' => true],
            ['Id' => 11, 'Department' => 'Research & Development','Initial' => 'R&D',   'ParentId' => 1,    'Active' => true],
            ['Id' => 12, 'Department' => 'Logistics',             'Initial' => 'LOG',   'ParentId' => 1,    'Active' => true],
            ['Id' => 13, 'Department' => 'General Affairs',       'Initial' => 'GA',    'ParentId' => 1,    'Active' => true],
            ['Id' => 14, 'Department' => 'Warehouse SKI',         'Initial' => 'WH-SKI','ParentId' => 1,    'Active' => true],
            ['Id' => 15, 'Department' => 'Warehouse MEI',         'Initial' => 'WH-MEI','ParentId' => 1,    'Active' => true],
        ]);

        // ── Employees ─────────────────────────────────────────────────────────
        DB::table('HR_Employee')->insert([
            ['EmployeeNo' => 'EMP001', 'FullName' => 'Budi Santoso',       'DeptId' => 14, 'IsDriver' => false, 'Active' => true],
            ['EmployeeNo' => 'EMP002', 'FullName' => 'Joko Widodo',        'DeptId' => 12, 'IsDriver' => true,  'Active' => true],
            ['EmployeeNo' => 'EMP003', 'FullName' => 'Agus Salim',         'DeptId' => 12, 'IsDriver' => true,  'Active' => true],
            ['EmployeeNo' => 'EMP004', 'FullName' => 'Hendra Gunawan',     'DeptId' => 12, 'IsDriver' => true,  'Active' => true],
            ['EmployeeNo' => 'EMP005', 'FullName' => 'Rudi Hermawan',      'DeptId' => 12, 'IsDriver' => true,  'Active' => true],
            ['EmployeeNo' => 'EMP006', 'FullName' => 'Sari Wulandari',     'DeptId' => 14, 'IsDriver' => false, 'Active' => true],
        ]);

        // ── Modules ───────────────────────────────────────────────────────────
        DB::table('Z_Modules')->insert([
            ['Id' => 1,  'ParentId' => null, 'ModIcon' => 'home',       'ModInitial' => 'DASH',  'ModTitle' => 'Dashboard',        'WebExecution' => '/dashboard', 'ModSequence' => 1],
            ['Id' => 80, 'ParentId' => null, 'ModIcon' => 'box',        'ModInitial' => 'MATL',  'ModTitle' => 'Material',         'WebExecution' => null,         'ModSequence' => 10],
            ['Id' => 83, 'ParentId' => 80,   'ModIcon' => 'download',   'ModInitial' => 'RMIN',  'ModTitle' => 'Material Received', 'WebExecution' => '/material/received', 'ModSequence' => 1],
            ['Id' => 84, 'ParentId' => 80,   'ModIcon' => 'upload',     'ModInitial' => 'RMOUT', 'ModTitle' => 'Material Issued',  'WebExecution' => '/material/issued',   'ModSequence' => 2],
            ['Id' => 85, 'ParentId' => 80,   'ModIcon' => 'layers',     'ModInitial' => 'STOCK', 'ModTitle' => 'Material Stock',   'WebExecution' => '/material/stock',    'ModSequence' => 3],
        ]);

        // Semua user dapat akses semua module untuk demo
        $userIds = [1, 2, 3, 4, 5];
        $moduleIds = [1, 80, 83, 84, 85];
        foreach ($userIds as $uid) {
            foreach ($moduleIds as $mid) {
                DB::table('Z_UserModules')->insert([
                    'UserId' => $uid, 'ModuleId' => $mid,
                    'CanOpen' => true, 'CanAdd' => true, 'CanEdit' => true,
                    'CanDelete' => ($uid == 1), 'CanPrint' => true,
                ]);
            }
        }

        // ── Document Series ───────────────────────────────────────────────────
        DB::table('Z_DocSeries')->insert([
            // Material Received (Module 83)
            ['DocSeries' => 234, 'ModuleId' => 83, 'DocDesc' => 'Bukti Penerimaan Barang Pembelian (MEI)', 'Prefix' => 'MEI-PO'],
            ['DocSeries' => 240, 'ModuleId' => 83, 'DocDesc' => 'Konfirmasi Penerimaan Non Barang / Jasa (MEI)', 'Prefix' => 'MEI-NON'],
            ['DocSeries' => 229, 'ModuleId' => 83, 'DocDesc' => 'Penerimaan Barang Antar Gudang (MEI)', 'Prefix' => 'MEI-GDG'],
            ['DocSeries' => 226, 'ModuleId' => 83, 'DocDesc' => 'Penerimaan Antar Plant (Dari SKC)', 'Prefix' => 'SKC-PLANT'],
            // Material Issued (Module 84)
            ['DocSeries' => 235, 'ModuleId' => 84, 'DocDesc' => 'Penyerahan Barang Ke Gudang Lain (MEI)', 'Prefix' => 'MEI-BON'],
            ['DocSeries' => 242, 'ModuleId' => 84, 'DocDesc' => 'Pengiriman Antar Plant (SKI-SKC)', 'Prefix' => 'SKI-GDG'],
            ['DocSeries' => 243, 'ModuleId' => 84, 'DocDesc' => 'Pengeluaran Barang Untuk Proses (MEI)', 'Prefix' => 'MEI-PROSES'],
            ['DocSeries' => 244, 'ModuleId' => 84, 'DocDesc' => 'Adjustment RM Stock OUT (MEI)', 'Prefix' => 'MEI-ADJ'],
            ['DocSeries' => 275, 'ModuleId' => 84, 'DocDesc' => 'Pengeluaran Barang (Retur/Dll)', 'Prefix' => 'RETUR'],
            ['DocSeries' => 273, 'ModuleId' => 84, 'DocDesc' => 'Penyerahan Hasil Produksi (WIP/FG)', 'Prefix' => 'SKI-BON'],
            ['DocSeries' => 247, 'ModuleId' => 84, 'DocDesc' => 'Pengeluaran Barang Non Pembelian', 'Prefix' => 'NON-PO'],
        ]);

        // Semua user dapat akses semua series
        foreach ($userIds as $uid) {
            foreach ([234, 240, 229, 226, 235, 242, 243, 244, 247, 275, 273] as $series) {
                DB::table('Z_UserDocSeries')->insert(['UserId' => $uid, 'DocSeries' => $series]);
            }
        }

        // ── Brand / Spec ──────────────────────────────────────────────────────
        DB::table('FA_mSpec07')->insert([
            ['Id' => 1,  'SpecDescription' => 'SCHNEIDER'],
            ['Id' => 2,  'SpecDescription' => 'ABB'],
            ['Id' => 3,  'SpecDescription' => 'SIEMENS'],
            ['Id' => 4,  'SpecDescription' => 'OMRON'],
            ['Id' => 5,  'SpecDescription' => 'LEGRAND'],
            ['Id' => 6,  'SpecDescription' => 'PANASONIC'],
            ['Id' => 7,  'SpecDescription' => 'MITSUBISHI'],
            ['Id' => 8,  'SpecDescription' => 'PHILIPS'],
            ['Id' => 9,  'SpecDescription' => 'GENERAL'],
            ['Id' => 10, 'SpecDescription' => 'LOCAL'],
        ]);

        // ── Units of Measure ──────────────────────────────────────────────────
        DB::table('INV_mUOM')->insert([
            ['Id' => 1,  'Uom' => 'PCS'],
            ['Id' => 2,  'Uom' => 'M'],
            ['Id' => 3,  'Uom' => 'KG'],
            ['Id' => 4,  'Uom' => 'LITER'],
            ['Id' => 5,  'Uom' => 'BOX'],
            ['Id' => 6,  'Uom' => 'ROLL'],
            ['Id' => 7,  'Uom' => 'SET'],
            ['Id' => 8,  'Uom' => 'CAN'],
            ['Id' => 9,  'Uom' => 'DRUM'],
            ['Id' => 10, 'Uom' => 'PAK'],
            ['Id' => 11, 'Uom' => 'PCS'],
            ['Id' => 12, 'Uom' => 'LOT'],
            ['Id' => 13, 'Uom' => 'SET'],
        ]);

        // ── Currencies ────────────────────────────────────────────────────────
        DB::table('INV_mCurrency')->insert([
            ['Id' => 1, 'CurrCode' => 'IDR', 'CurrName' => 'Rupiah'],
            ['Id' => 2, 'CurrCode' => 'USD', 'CurrName' => 'US Dollar'],
        ]);

        // ── Item Master Data ──────────────────────────────────────────────────
        DB::table('FA_ItemMasterData')->insert([
            ['ItemCode' => 'ELC-001', 'ItemName' => 'MCB 1 Phase 10A',              'Spec07' => 1,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 85000,   'InvMinStock' => 50,  'InvMaxStock' => 200, 'BaseUom' => 1],
            ['ItemCode' => 'ELC-002', 'ItemName' => 'MCB 3 Phase 32A',              'Spec07' => 1,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 350000,  'InvMinStock' => 20,  'InvMaxStock' => 100, 'BaseUom' => 1],
            ['ItemCode' => 'ELC-003', 'ItemName' => 'Kabel NYY 4x2.5mm 100m',      'Spec07' => 9,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 950000,  'InvMinStock' => 5,   'InvMaxStock' => 30,  'BaseUom' => 6],
            ['ItemCode' => 'ELC-004', 'ItemName' => 'Contactor 3P 25A',             'Spec07' => 3,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 480000,  'InvMinStock' => 15,  'InvMaxStock' => 60,  'BaseUom' => 1],
            ['ItemCode' => 'ELC-005', 'ItemName' => 'Push Button ON/OFF 22mm',      'Spec07' => 4,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 55000,   'InvMinStock' => 100, 'InvMaxStock' => 500, 'BaseUom' => 1],
            ['ItemCode' => 'ELC-006', 'ItemName' => 'Pilot Lamp 220V Merah',        'Spec07' => 4,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 35000,   'InvMinStock' => 50,  'InvMaxStock' => 300, 'BaseUom' => 1],
            ['ItemCode' => 'ELC-007', 'ItemName' => 'Terminal Block 4mm',           'Spec07' => 5,  'ItemGroup' => 3, 'ItemType' => 'Electrical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 8500,    'InvMinStock' => 200, 'InvMaxStock' => 1000,'BaseUom' => 1],
            ['ItemCode' => 'MEC-001', 'ItemName' => 'Bearing 6205-2RS',             'Spec07' => 9,  'ItemGroup' => 4, 'ItemType' => 'Mechanical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 65000,   'InvMinStock' => 20,  'InvMaxStock' => 100, 'BaseUom' => 1],
            ['ItemCode' => 'MEC-002', 'ItemName' => 'V-Belt A-42',                  'Spec07' => 9,  'ItemGroup' => 4, 'ItemType' => 'Mechanical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 75000,   'InvMinStock' => 30,  'InvMaxStock' => 150, 'BaseUom' => 1],
            ['ItemCode' => 'MEC-003', 'ItemName' => 'Gear Box 1:10',                'Spec07' => 7,  'ItemGroup' => 4, 'ItemType' => 'Mechanical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 2500000, 'InvMinStock' => 3,   'InvMaxStock' => 15,  'BaseUom' => 1],
            ['ItemCode' => 'MEC-004', 'ItemName' => 'Seal NBR 50x65x8',             'Spec07' => 9,  'ItemGroup' => 4, 'ItemType' => 'Mechanical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 25000,   'InvMinStock' => 50,  'InvMaxStock' => 200, 'BaseUom' => 1],
            ['ItemCode' => 'MEC-005', 'ItemName' => 'Bolt M10x50 Stainless',        'Spec07' => 9,  'ItemGroup' => 4, 'ItemType' => 'Mechanical', 'InventoryItem' => true, 'Active' => true, 'BasePrice' => 3500,    'InvMinStock' => 100, 'InvMaxStock' => 500, 'BaseUom' => 1],
            ['ItemCode' => 'CHM-001', 'ItemName' => 'Oli Mesin SAE 40 Drum 200L',   'Spec07' => 6,  'ItemGroup' => 5, 'ItemType' => 'Chemical',   'InventoryItem' => true, 'Active' => true, 'BasePrice' => 3800000, 'InvMinStock' => 2,   'InvMaxStock' => 10,  'BaseUom' => 9],
            ['ItemCode' => 'CHM-002', 'ItemName' => 'Grease Lithium 1kg',           'Spec07' => 6,  'ItemGroup' => 5, 'ItemType' => 'Chemical',   'InventoryItem' => true, 'Active' => true, 'BasePrice' => 95000,   'InvMinStock' => 20,  'InvMaxStock' => 80,  'BaseUom' => 8],
            ['ItemCode' => 'CHM-003', 'ItemName' => 'Thinner A Spesial 5L',         'Spec07' => 9,  'ItemGroup' => 5, 'ItemType' => 'Chemical',   'InventoryItem' => true, 'Active' => true, 'BasePrice' => 120000,  'InvMinStock' => 10,  'InvMaxStock' => 50,  'BaseUom' => 8],
            ['ItemCode' => 'SAF-001', 'ItemName' => 'Helm Safety Kuning',           'Spec07' => 9,  'ItemGroup' => 6, 'ItemType' => 'Safety',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 85000,   'InvMinStock' => 30,  'InvMaxStock' => 100, 'BaseUom' => 1],
            ['ItemCode' => 'SAF-002', 'ItemName' => 'Sepatu Safety Ukuran 42',      'Spec07' => 9,  'ItemGroup' => 6, 'ItemType' => 'Safety',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 350000,  'InvMinStock' => 20,  'InvMaxStock' => 60,  'BaseUom' => 1],
            ['ItemCode' => 'SAF-003', 'ItemName' => 'Sarung Tangan Katun',          'Spec07' => 9,  'ItemGroup' => 6, 'ItemType' => 'Safety',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 15000,   'InvMinStock' => 100, 'InvMaxStock' => 500, 'BaseUom' => 10],
            ['ItemCode' => 'SAF-004', 'ItemName' => 'Masker N95',                   'Spec07' => 8,  'ItemGroup' => 6, 'ItemType' => 'Safety',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 25000,   'InvMinStock' => 100, 'InvMaxStock' => 500, 'BaseUom' => 1],
            ['ItemCode' => 'OFC-001', 'ItemName' => 'Kertas A4 80gr (Rim)',         'Spec07' => 9,  'ItemGroup' => 8, 'ItemType' => 'Office',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 55000,   'InvMinStock' => 20,  'InvMaxStock' => 100, 'BaseUom' => 10],
            ['ItemCode' => 'OFC-002', 'ItemName' => 'Toner Printer HP 85A',         'Spec07' => 8,  'ItemGroup' => 8, 'ItemType' => 'Office',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 680000,  'InvMinStock' => 5,   'InvMaxStock' => 20,  'BaseUom' => 1],
            ['ItemCode' => 'OFC-003', 'ItemName' => 'Ballpoint Pilot BPS-GP',       'Spec07' => 9,  'ItemGroup' => 8, 'ItemType' => 'Office',     'InventoryItem' => true, 'Active' => true, 'BasePrice' => 8500,    'InvMinStock' => 50,  'InvMaxStock' => 200, 'BaseUom' => 1],
        ]);

        // ── Business Partners ─────────────────────────────────────────────────
        DB::table('Z_BusinessPartners')->insert([
            ['BP_Code' => 'SUP-001', 'Name' => 'PT Sumber Listrik Abadi',    'BPType' => 'S', 'Active' => true, 'Address' => 'Jl. Industri No. 12, Jakarta'],
            ['BP_Code' => 'SUP-002', 'Name' => 'CV Teknik Mandiri Jaya',     'BPType' => 'S', 'Active' => true, 'Address' => 'Jl. Raya Bogor KM 32, Bogor'],
            ['BP_Code' => 'SUP-003', 'Name' => 'PT Graha Mekanikal Sejati',  'BPType' => 'S', 'Active' => true, 'Address' => 'Kawasan Industri MM2100, Bekasi'],
            ['BP_Code' => 'SUP-004', 'Name' => 'UD Kimia Bersama',           'BPType' => 'S', 'Active' => true, 'Address' => 'Jl. Cikokol No. 5, Tangerang'],
            ['BP_Code' => 'SUP-005', 'Name' => 'PT Aneka Keselamatan Kerja', 'BPType' => 'S', 'Active' => true, 'Address' => 'Jl. Gatot Subroto No. 88, Jakarta'],
            ['BP_Code' => 'SUP-006', 'Name' => 'CV Alat Tulis Murah',        'BPType' => 'S', 'Active' => true, 'Address' => 'Jl. Pahlawan No. 22, Bekasi'],
        ]);

        // ── Accounting Periods ────────────────────────────────────────────────
        $periods = [];
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        for ($year = 2024; $year <= 2026; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                if ($year == 2026 && $month > 3) break;
                $periods[] = [
                    'PeriodCode'    => $year * 100 + $month,
                    'JournalPeriod' => $monthNames[$month - 1] . ' ' . $year,
                    'Posted'        => ($year < 2026 || ($year == 2026 && $month < 3)),
                ];
            }
        }
        DB::table('FA_mPeriod')->insert($periods);

        // ── Purchase Orders ───────────────────────────────────────────────────
        DB::table('FA_PurchaseOrder')->insert([
            ['DocNo' => 'PO-2026/001', 'TRX_Date' => '2026-01-10', 'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi',    'DeptId' => 14, 'LastDocStatus' => 3],
            ['DocNo' => 'PO-2026/002', 'TRX_Date' => '2026-01-15', 'BP_Code' => 'SUP-003', 'BPName' => 'PT Graha Mekanikal Sejati',  'DeptId' => 14, 'LastDocStatus' => 3],
            ['DocNo' => 'PO-2026/003', 'TRX_Date' => '2026-02-05', 'BP_Code' => 'SUP-002', 'BPName' => 'CV Teknik Mandiri Jaya',     'DeptId' => 14, 'LastDocStatus' => 2],
            ['DocNo' => 'PO-2026/004', 'TRX_Date' => '2026-02-20', 'BP_Code' => 'SUP-004', 'BPName' => 'UD Kimia Bersama',           'DeptId' => 14, 'LastDocStatus' => 2],
            ['DocNo' => 'PO-2026/005', 'TRX_Date' => '2026-03-01', 'BP_Code' => 'SUP-005', 'BPName' => 'PT Aneka Keselamatan Kerja', 'DeptId' => 14, 'LastDocStatus' => 1],
        ]);

        DB::table('FA_PurchaseOrderDetail')->insert([
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/001', 'ItemCode' => 'ELC-001', 'QtyPO' => 100, 'QtyReceived' => 80,  'Price' => 85000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/001', 'ItemCode' => 'ELC-002', 'QtyPO' => 30,  'QtyReceived' => 30,  'Price' => 350000,  'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/001', 'ItemCode' => 'ELC-004', 'QtyPO' => 20,  'QtyReceived' => 15,  'Price' => 480000,  'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/002', 'ItemCode' => 'MEC-001', 'QtyPO' => 50,  'QtyReceived' => 50,  'Price' => 65000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/002', 'ItemCode' => 'MEC-002', 'QtyPO' => 60,  'QtyReceived' => 60,  'Price' => 75000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/003', 'ItemCode' => 'ELC-005', 'QtyPO' => 200, 'QtyReceived' => 0,   'Price' => 55000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/003', 'ItemCode' => 'ELC-006', 'QtyPO' => 150, 'QtyReceived' => 0,   'Price' => 35000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/004', 'ItemCode' => 'CHM-001', 'QtyPO' => 5,   'QtyReceived' => 0,   'Price' => 3800000, 'UomId' => 9],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/004', 'ItemCode' => 'CHM-002', 'QtyPO' => 30,  'QtyReceived' => 0,   'Price' => 95000,   'UomId' => 8],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/005', 'ItemCode' => 'SAF-001', 'QtyPO' => 50,  'QtyReceived' => 0,   'Price' => 85000,   'UomId' => 1],
            ['LineUID' => Str::uuid(), 'DocNo' => 'PO-2026/005', 'ItemCode' => 'SAF-002', 'QtyPO' => 30,  'QtyReceived' => 0,   'Price' => 350000,  'UomId' => 1],
        ]);

        // ── Document Number Registry ──────────────────────────────────────────
        // Pre-populate some used doc numbers
        DB::table('ZDOC_RegisterNumber')->insert([
            ['DocYear' => 2026, 'DocSeries' => 234, 'DocNum' => 1, 'DocNo' => 'MEI-PO/2026/0001', 'UserId' => 2],
            ['DocYear' => 2026, 'DocSeries' => 234, 'DocNum' => 2, 'DocNo' => 'MEI-PO/2026/0002', 'UserId' => 2],
            ['DocYear' => 2026, 'DocSeries' => 235, 'DocNum' => 1, 'DocNo' => 'MEI-BON/2026/0001', 'UserId' => 2],
            ['DocYear' => 2026, 'DocSeries' => 235, 'DocNum' => 2, 'DocNo' => 'MEI-BON/2026/0002', 'UserId' => 2],
            ['DocYear' => 2026, 'DocSeries' => 273, 'DocNum' => 1, 'DocNo' => 'SKI-BON/2026/0001', 'UserId' => 2],
        ]);

        // ── Material Received (sample docs) ───────────────────────────────────
        $recv1 = Str::uuid()->toString();
        $recv2 = Str::uuid()->toString();
        $recv3 = Str::uuid()->toString();
        $recv4 = Str::uuid()->toString();

        DB::table('INV_MR_Receive')->insert([
            [
                'TRX_UID' => $recv1, 'TRX_Date' => '2026-01-20', 'ModuleId' => 83,
                'SeriesNum' => 234, 'DocNum' => 1, 'DocNo' => 'MEI-PO/2026/0001',
                'RefNumber' => 'PO-2026/001', 'DocSeriesName' => 'Bukti Penerimaan Barang Pembelian (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14,
                'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi',
                'Remarks' => 'Penerimaan barang sesuai PO-2026/001',
                'CreatedBy' => 2, 'Operator' => 'Budi Santoso',
                'CreatedDate' => '2026-01-20 09:30:00', 'PaymentDue' => '2026-02-20',
                'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false,
            ],
            [
                'TRX_UID' => $recv2, 'TRX_Date' => '2026-01-25', 'ModuleId' => 83,
                'SeriesNum' => 234, 'DocNum' => 2, 'DocNo' => 'MEI-PO/2026/0002',
                'RefNumber' => 'PO-2026/002', 'DocSeriesName' => 'Bukti Penerimaan Barang Pembelian (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14,
                'BP_Code' => 'SUP-003', 'BPName' => 'PT Graha Mekanikal Sejati',
                'Remarks' => 'Penerimaan spare part mekanik',
                'CreatedBy' => 2, 'Operator' => 'Budi Santoso',
                'CreatedDate' => '2026-01-25 10:15:00', 'PaymentDue' => '2026-02-25',
                'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false,
            ],
            [
                'TRX_UID' => $recv3, 'TRX_Date' => '2026-02-10', 'ModuleId' => 83,
                'SeriesNum' => 234, 'DocNum' => 3, 'DocNo' => 'MEI-PO/2026/0003',
                'RefNumber' => 'PO-2026/003', 'DocSeriesName' => 'Bukti Penerimaan Barang Pembelian (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14,
                'BP_Code' => 'SUP-001', 'BPName' => 'PT Sumber Listrik Abadi',
                'Remarks' => 'Partial delivery dari PO-2026/003',
                'CreatedBy' => 3, 'Operator' => 'Sari Wulandari',
                'CreatedDate' => '2026-02-10 14:00:00', 'PaymentDue' => '2026-03-10',
                'LastDocStatus' => 1, 'DataStatus' => 'Open Data', 'Editable' => true,
            ],
            [
                'TRX_UID' => $recv4, 'TRX_Date' => '2026-03-03', 'ModuleId' => 83,
                'SeriesNum' => 234, 'DocNum' => 4, 'DocNo' => 'MEI-PO/2026/0004',
                'RefNumber' => 'INV/SUPP/2026-089', 'DocSeriesName' => 'Bukti Penerimaan Barang Pembelian (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 9, 'DeptIdTo' => 14,
                'BP_Code' => 'SUP-005', 'BPName' => 'PT Aneka Keselamatan Kerja',
                'Remarks' => 'Penerimaan perlengkapan safety',
                'CreatedBy' => 2, 'Operator' => 'Budi Santoso',
                'CreatedDate' => '2026-03-03 08:45:00', 'PaymentDue' => '2026-04-03',
                'LastDocStatus' => 1, 'DataStatus' => 'Open Data', 'Editable' => true,
            ],
        ]);

        DB::table('INV_MR_ReceiveDetail')->insert([
            // recv1 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv1, 'ItemCode' => 'ELC-001', 'QtyTotal' => 50, 'QtyPack' => 5,  'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 85000,   'Cur' => 1, 'DocPurchase' => 'PO-2026/001', 'LineRemark' => '', 'ReceiveRemain' => 30],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv1, 'ItemCode' => 'ELC-002', 'QtyTotal' => 30, 'QtyPack' => 3,  'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 350000,  'Cur' => 1, 'DocPurchase' => 'PO-2026/001', 'LineRemark' => '', 'ReceiveRemain' => 0],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv1, 'ItemCode' => 'ELC-004', 'QtyTotal' => 15, 'QtyPack' => 0,  'QtyPerPack' => 1,  'UomContent' => 1, 'Price' => 480000,  'Cur' => 1, 'DocPurchase' => 'PO-2026/001', 'LineRemark' => 'Partial', 'ReceiveRemain' => 5],
            // recv2 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv2, 'ItemCode' => 'MEC-001', 'QtyTotal' => 50, 'QtyPack' => 5,  'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 65000,   'Cur' => 1, 'DocPurchase' => 'PO-2026/002', 'LineRemark' => '', 'ReceiveRemain' => 0],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv2, 'ItemCode' => 'MEC-002', 'QtyTotal' => 60, 'QtyPack' => 6,  'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 75000,   'Cur' => 1, 'DocPurchase' => 'PO-2026/002', 'LineRemark' => '', 'ReceiveRemain' => 0],
            // recv3 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv3, 'ItemCode' => 'ELC-005', 'QtyTotal' => 100,'QtyPack' => 10, 'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 55000,   'Cur' => 1, 'DocPurchase' => 'PO-2026/003', 'LineRemark' => '', 'ReceiveRemain' => 100],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv3, 'ItemCode' => 'ELC-006', 'QtyTotal' => 80, 'QtyPack' => 0,  'QtyPerPack' => 1,  'UomContent' => 1, 'Price' => 35000,   'Cur' => 1, 'DocPurchase' => 'PO-2026/003', 'LineRemark' => '', 'ReceiveRemain' => 70],
            // recv4 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv4, 'ItemCode' => 'SAF-001', 'QtyTotal' => 30, 'QtyPack' => 3,  'QtyPerPack' => 10, 'UomContent' => 1, 'Price' => 85000,   'Cur' => 1, 'DocPurchase' => '', 'LineRemark' => '', 'ReceiveRemain' => 20],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $recv4, 'ItemCode' => 'SAF-003', 'QtyTotal' => 200,'QtyPack' => 10, 'QtyPerPack' => 20, 'UomContent' => 10, 'Price' => 15000,  'Cur' => 1, 'DocPurchase' => '', 'LineRemark' => '', 'ReceiveRemain' => 300],
        ]);

        // ── Material Issued (sample docs) ─────────────────────────────────────
        $iss1 = Str::uuid()->toString();
        $iss2 = Str::uuid()->toString();
        $iss3 = Str::uuid()->toString();

        DB::table('INV_MR_Issued')->insert([
            [
                'TRX_UID' => $iss1, 'TRX_Date' => '2026-01-22', 'ModuleId' => 84,
                'SeriesNum' => 235, 'DocNum' => 1, 'DocNo' => 'MEI-BON/2026/0001',
                'ReffNo' => 'WO-2026/012', 'DocSeriesName' => 'Penyerahan Barang Ke Gudang Lain (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 14, 'DeptIdTo' => 8,
                'VehicleNo' => 'B-1234-ABC', 'DriverName' => 'Joko Widodo',
                'ShipTo' => 'Maintenance Area Lt.2',
                'Remarks' => 'Pengeluaran material untuk WO maintenance',
                'CreatedBy' => 2, 'CreatedDate' => '2026-01-22 10:00:00',
                'LastDocStatus' => 3, 'DataStatus' => 'Dept Verified', 'Editable' => false,
            ],
            [
                'TRX_UID' => $iss2, 'TRX_Date' => '2026-02-15', 'ModuleId' => 84,
                'SeriesNum' => 235, 'DocNum' => 2, 'DocNo' => 'MEI-BON/2026/0002',
                'ReffNo' => 'WO-2026/025', 'DocSeriesName' => 'Penyerahan Barang Ke Gudang Lain (MEI)',
                'Location' => 'SKI', 'DeptIdFrom' => 14, 'DeptIdTo' => 5,
                'VehicleNo' => 'B-5678-DEF', 'DriverName' => 'Agus Salim',
                'ShipTo' => 'Production Line 3',
                'Remarks' => 'Pengeluaran material ke produksi',
                'CreatedBy' => 2, 'CreatedDate' => '2026-02-15 13:30:00',
                'LastDocStatus' => 2, 'DataStatus' => 'Printed', 'Editable' => false,
            ],
            [
                'TRX_UID' => $iss3, 'TRX_Date' => '2026-03-05', 'ModuleId' => 84,
                'SeriesNum' => 273, 'DocNum' => 1, 'DocNo' => 'SKI-BON/2026/0001',
                'ReffNo' => null, 'DocSeriesName' => 'Penyerahan Hasil Produksi (WIP/FG)',
                'Location' => 'SKI', 'DeptIdFrom' => 14, 'DeptIdTo' => 7,
                'VehicleNo' => null, 'DriverName' => null, 'ShipTo' => 'Engineering Workshop',
                'Remarks' => 'Pengeluaran tools ke engineering',
                'CreatedBy' => 3, 'CreatedDate' => '2026-03-05 09:15:00',
                'LastDocStatus' => 1, 'DataStatus' => 'Open Data', 'Editable' => true,
            ],
        ]);

        DB::table('INV_MR_IssuedDetail')->insert([
            // iss1 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss1, 'ItemCode' => 'ELC-001', 'QtyOut' => 10, 'QtyPack' => 1, 'QtyPerPack' => 10, 'UomOut' => 1, 'Price' => 85000,   'Cur' => 1, 'LineRemark' => 'Ganti MCB panel MCC-01'],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss1, 'ItemCode' => 'ELC-004', 'QtyOut' => 3,  'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 1, 'Price' => 480000,  'Cur' => 1, 'LineRemark' => ''],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss1, 'ItemCode' => 'MEC-001', 'QtyOut' => 5,  'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 1, 'Price' => 65000,   'Cur' => 1, 'LineRemark' => 'Bearing pompa air'],
            // iss2 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss2, 'ItemCode' => 'MEC-002', 'QtyOut' => 8,  'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 1, 'Price' => 75000,   'Cur' => 1, 'LineRemark' => 'V-belt mesin stamping'],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss2, 'ItemCode' => 'CHM-001', 'QtyOut' => 1,  'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 9, 'Price' => 3800000, 'Cur' => 1, 'LineRemark' => 'Ganti oli mesin produksi'],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss2, 'ItemCode' => 'SAF-003', 'QtyOut' => 50, 'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 10,'Price' => 15000,   'Cur' => 1, 'LineRemark' => ''],
            // iss3 items
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss3, 'ItemCode' => 'ELC-005', 'QtyOut' => 20, 'QtyPack' => 2, 'QtyPerPack' => 10, 'UomOut' => 1, 'Price' => 55000,   'Cur' => 1, 'LineRemark' => ''],
            ['LineUID' => Str::uuid(), 'TRX_UID' => $iss3, 'ItemCode' => 'ELC-007', 'QtyOut' => 50, 'QtyPack' => 0, 'QtyPerPack' => 1,  'UomOut' => 1, 'Price' => 8500,    'Cur' => 1, 'LineRemark' => 'Terminal block panel baru'],
        ]);

        // ── Vehicle scan history ───────────────────────────────────────────────
        DB::table('INV_sDET_ScanHistory')->insert([
            ['TRX_UID' => $iss1, 'VehicleNo' => 'B-1234-ABC', 'ScanDate' => '2026-01-22 10:30:00'],
            ['TRX_UID' => $iss2, 'VehicleNo' => 'B-5678-DEF', 'ScanDate' => '2026-02-15 14:00:00'],
            ['TRX_UID' => null,  'VehicleNo' => 'D-9012-GHI', 'ScanDate' => '2026-02-20 08:00:00'],
            ['TRX_UID' => null,  'VehicleNo' => 'B-3456-JKL', 'ScanDate' => '2026-03-01 07:30:00'],
        ]);

        // ── ZOPR (user-employee link) ──────────────────────────────────────────
        DB::table('ZOPR')->insert([
            ['UserId' => 2, 'LinkToEmployee' => 'EMP001'],
            ['UserId' => 3, 'LinkToEmployee' => 'EMP006'],
        ]);

        // ── Transaction Logs ───────────────────────────────────────────────────
        DB::table('ZLOG_Tran')->insert([
            ['TRX_UID' => $recv1, 'IdAction' => 1, 'UserId' => 2, 'DateTimeAction' => '2026-01-20 09:30:00'],
            ['TRX_UID' => $recv1, 'IdAction' => 3, 'UserId' => 2, 'DateTimeAction' => '2026-01-20 16:00:00'],
            ['TRX_UID' => $recv2, 'IdAction' => 1, 'UserId' => 2, 'DateTimeAction' => '2026-01-25 10:15:00'],
            ['TRX_UID' => $recv2, 'IdAction' => 3, 'UserId' => 1, 'DateTimeAction' => '2026-01-26 09:00:00'],
            ['TRX_UID' => $iss1,  'IdAction' => 1, 'UserId' => 2, 'DateTimeAction' => '2026-01-22 10:00:00'],
            ['TRX_UID' => $iss1,  'IdAction' => 2, 'UserId' => 2, 'DateTimeAction' => '2026-01-22 11:00:00'],
            ['TRX_UID' => $iss1,  'IdAction' => 3, 'UserId' => 1, 'DateTimeAction' => '2026-01-23 08:30:00'],
            ['TRX_UID' => $iss2,  'IdAction' => 1, 'UserId' => 2, 'DateTimeAction' => '2026-02-15 13:30:00'],
            ['TRX_UID' => $iss2,  'IdAction' => 2, 'UserId' => 2, 'DateTimeAction' => '2026-02-15 14:00:00'],
            ['TRX_UID' => $iss3,  'IdAction' => 1, 'UserId' => 3, 'DateTimeAction' => '2026-03-05 09:15:00'],
        ]);
    }
}
