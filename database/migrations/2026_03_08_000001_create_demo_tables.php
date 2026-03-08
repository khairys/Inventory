<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Migration untuk Demo Database IMAP — mereplikasi struktur DB_SISAP2_MEI_LIVE */
return new class extends Migration {
    public function up(): void
    {
        // ─── AUTH & USERS ─────────────────────────────────────────────────────
        Schema::create('Z_Users', function (Blueprint $table) {
            $table->integer('UserId')->primary();
            $table->string('UserLogon', 50)->unique();
            $table->string('UserPassword', 100);
            $table->string('NamaUser', 100);
            $table->integer('DeptId')->default(1);
            $table->string('Location', 10)->default('SKI');
            $table->string('Skin', 50)->default('Office 2016 Colorful');
            $table->string('WebDashboard', 200)->nullable();
            $table->boolean('Active')->default(true);
            $table->timestamps();
        });

        // ─── DEPARTMENTS / ORGANISATION ───────────────────────────────────────
        Schema::create('HR_mOrganization', function (Blueprint $table) {
            $table->integer('Id')->primary();
            $table->string('Department', 100);
            $table->string('Initial', 20)->nullable();
            $table->integer('ParentId')->nullable();
            $table->boolean('Active')->default(true);
        });

        // ─── EMPLOYEES ────────────────────────────────────────────────────────
        Schema::create('HR_Employee', function (Blueprint $table) {
            $table->string('EmployeeNo', 20)->primary();
            $table->string('FullName', 100);
            $table->integer('DeptId')->nullable();
            $table->boolean('IsDriver')->default(false);
            $table->boolean('Active')->default(true);
        });

        // ─── MODULES ──────────────────────────────────────────────────────────
        Schema::create('Z_Modules', function (Blueprint $table) {
            $table->integer('Id')->primary();
            $table->integer('ParentId')->nullable();
            $table->string('ModIcon', 50)->nullable();
            $table->string('ModInitial', 20)->nullable();
            $table->string('ModTitle', 100);
            $table->string('ObjectExection', 200)->nullable();
            $table->string('WebExecution', 200)->nullable();
            $table->integer('ModSequence')->default(0);
        });

        Schema::create('Z_UserModules', function (Blueprint $table) {
            $table->id();
            $table->integer('UserId');
            $table->integer('ModuleId');
            $table->boolean('CanOpen')->default(true);
            $table->boolean('CanAdd')->default(true);
            $table->boolean('CanEdit')->default(true);
            $table->boolean('CanDelete')->default(false);
            $table->boolean('CanPrint')->default(true);
        });

        // ─── DOCUMENT SERIES ──────────────────────────────────────────────────
        Schema::create('Z_DocSeries', function (Blueprint $table) {
            $table->integer('DocSeries')->primary();
            $table->integer('ModuleId');
            $table->string('DocDesc', 200);
            $table->string('Prefix', 20)->nullable();
            $table->boolean('Active')->default(true);
        });

        Schema::create('Z_UserDocSeries', function (Blueprint $table) {
            $table->id();
            $table->integer('UserId');
            $table->integer('DocSeries');
        });

        // ─── DOCUMENT NUMBER REGISTRY ─────────────────────────────────────────
        Schema::create('ZDOC_RegisterNumber', function (Blueprint $table) {
            $table->id();
            $table->integer('DocYear');
            $table->integer('DocSeries');
            $table->integer('DocNum');
            $table->string('DocNo', 50)->nullable();
            $table->integer('UserId')->nullable();
            $table->timestamp('CreatedAt')->nullable();
            $table->index(['DocYear', 'DocSeries']);
        });

        // ─── BUSINESS PARTNERS (SUPPLIERS) ────────────────────────────────────
        Schema::create('Z_BusinessPartners', function (Blueprint $table) {
            $table->string('BP_Code', 20)->primary();
            $table->string('Name', 200);
            $table->string('BPType', 10)->default('S'); // S=Supplier, C=Customer
            $table->boolean('Active')->default(true);
            $table->string('Address', 300)->nullable();
        });

        // ─── ITEM MASTER DATA ─────────────────────────────────────────────────
        Schema::create('FA_mSpec07', function (Blueprint $table) {
            $table->smallInteger('Id')->primary();
            $table->string('SpecDescription', 100);
        });

        Schema::create('INV_mUOM', function (Blueprint $table) {
            $table->smallInteger('Id')->primary();
            $table->string('Uom', 20);
        });

        Schema::create('INV_mCurrency', function (Blueprint $table) {
            $table->smallInteger('Id')->primary();
            $table->string('CurrCode', 10);
            $table->string('CurrName', 50);
        });

        Schema::create('FA_ItemMasterData', function (Blueprint $table) {
            $table->string('ItemCode', 20)->primary();
            $table->string('ItemName', 200);
            $table->smallInteger('Spec07')->nullable();  // → FA_mSpec07 (Brand)
            $table->integer('ItemGroup')->nullable();
            $table->string('ItemType', 20)->nullable();
            $table->boolean('InventoryItem')->default(true);
            $table->boolean('Active')->default(true);
            $table->decimal('BasePrice', 18, 2)->default(0);
            $table->decimal('InvMinStock', 10, 2)->default(0);
            $table->decimal('InvMaxStock', 10, 2)->default(0);
            $table->smallInteger('BaseUom')->nullable();  // → INV_mUOM
        });

        // ─── ACCOUNTING PERIODS ───────────────────────────────────────────────
        Schema::create('FA_mPeriod', function (Blueprint $table) {
            $table->id();
            $table->integer('PeriodCode');  // YYYYMM e.g. 202601
            $table->string('JournalPeriod', 20);  // "Jan 2026"
            $table->boolean('Posted')->default(false);
            $table->index('PeriodCode');
        });

        // ─── PURCHASE ORDER / PR (untuk Item POPR) ────────────────────────────
        Schema::create('FA_PurchaseOrder', function (Blueprint $table) {
            $table->string('DocNo', 50)->primary();
            $table->date('TRX_Date');
            $table->string('BP_Code', 20)->nullable();
            $table->string('BPName', 200)->nullable();
            $table->integer('DeptId')->nullable();
            $table->tinyInteger('LastDocStatus')->default(1);
        });

        Schema::create('FA_PurchaseOrderDetail', function (Blueprint $table) {
            $table->char('LineUID', 36)->primary();
            $table->string('DocNo', 50);
            $table->string('ItemCode', 20);
            $table->decimal('QtyPO', 10, 2)->default(0);
            $table->decimal('QtyReceived', 10, 2)->default(0);
            $table->decimal('Price', 18, 2)->default(0);
            $table->smallInteger('UomId')->default(1);
            $table->string('LineRemark', 200)->nullable();
            $table->index('DocNo');
            $table->index('ItemCode');
        });

        // ─── MATERIAL RECEIVED ────────────────────────────────────────────────
        Schema::create('INV_MR_Receive', function (Blueprint $table) {
            $table->char('TRX_UID', 36)->primary();
            $table->date('TRX_Date');
            $table->integer('ModuleId')->default(83);
            $table->integer('SeriesNum')->nullable();
            $table->integer('DocNum')->nullable();
            $table->string('DocNo', 50)->unique();
            $table->string('RefNumber', 100)->nullable();
            $table->string('DocSeriesName', 100)->nullable();
            $table->string('Location', 10)->default('SKI');
            $table->integer('DeptIdFrom')->nullable();
            $table->integer('DeptIdTo')->nullable();
            $table->string('BP_Code', 20)->nullable();
            $table->string('BPName', 200)->nullable();
            $table->string('Remarks', 500)->nullable();
            $table->integer('CreatedBy')->nullable();
            $table->string('Operator', 100)->nullable();
            $table->datetime('CreatedDate')->nullable();
            $table->date('PaymentDue')->nullable();
            $table->tinyInteger('LastDocStatus')->default(1);
            $table->string('DataStatus', 50)->default('Open Data');
            $table->boolean('Editable')->default(true);
            $table->timestamps();
        });

        Schema::create('INV_MR_ReceiveDetail', function (Blueprint $table) {
            $table->char('LineUID', 36)->primary();
            $table->char('TRX_UID', 36);
            $table->char('LineUIDJO', 36)->nullable();  // ref to PO line
            $table->string('ItemCode', 20);
            $table->decimal('QtyTotal', 10, 2)->default(0);
            $table->decimal('QtyPack', 10, 2)->default(0);
            $table->decimal('QtyPerPack', 10, 2)->default(1);
            $table->smallInteger('UomContent')->default(1);  // → INV_mUOM
            $table->decimal('Price', 18, 2)->default(0);
            $table->smallInteger('Cur')->default(1);    // → INV_mCurrency
            $table->decimal('QtyReject', 10, 2)->default(0);
            $table->string('DocPurchase', 50)->nullable();  // PO number
            $table->string('LineRemark', 200)->nullable();
            $table->string('Batch', 50)->nullable();
            $table->decimal('ReceiveRemain', 10, 2)->default(0);
            $table->index('TRX_UID');
            $table->index('ItemCode');
        });

        // ─── MATERIAL ISSUED ──────────────────────────────────────────────────
        Schema::create('INV_MR_Issued', function (Blueprint $table) {
            $table->char('TRX_UID', 36)->primary();
            $table->date('TRX_Date');
            $table->integer('ModuleId')->default(84);
            $table->integer('SeriesNum')->nullable();
            $table->integer('DocNum')->nullable();
            $table->string('DocNo', 50)->unique();
            $table->string('ReffNo', 100)->nullable();
            $table->string('DocSeriesName', 100)->nullable();
            $table->string('Location', 10)->default('SKI');
            $table->integer('DeptIdFrom')->nullable();
            $table->integer('DeptIdTo')->nullable();
            $table->string('BP_Code', 20)->nullable();
            $table->string('VehicleNo', 30)->nullable();
            $table->string('DriverName', 100)->nullable();
            $table->string('ShipTo', 200)->nullable();
            $table->string('Remarks', 500)->nullable();
            $table->integer('CreatedBy')->nullable();
            $table->datetime('CreatedDate')->nullable();
            $table->tinyInteger('LastDocStatus')->default(1);
            $table->string('DataStatus', 50)->default('Open Data');
            $table->boolean('Editable')->default(true);
            $table->timestamps();
        });

        Schema::create('INV_MR_IssuedDetail', function (Blueprint $table) {
            $table->char('LineUID', 36)->primary();
            $table->char('TRX_UID', 36);
            $table->char('LineUIDJO', 36)->nullable();
            $table->string('ItemCode', 20);
            $table->decimal('QtyOut', 10, 2)->default(0);
            $table->decimal('QtyPack', 10, 2)->default(0);
            $table->decimal('QtyPerPack', 10, 2)->default(1);
            $table->string('UnitPack', 20)->nullable();
            $table->smallInteger('UomOut')->default(1);  // → INV_mUOM
            $table->decimal('Price', 18, 2)->default(0);
            $table->smallInteger('Cur')->default(1);     // → INV_mCurrency
            $table->string('LineRemark', 200)->nullable();
            $table->index('TRX_UID');
            $table->index('ItemCode');
        });

        // ─── SCAN HISTORY (vehicles) ──────────────────────────────────────────
        Schema::create('INV_sDET_ScanHistory', function (Blueprint $table) {
            $table->id();
            $table->char('TRX_UID', 36)->nullable();
            $table->string('VehicleNo', 30)->nullable();
            $table->datetime('ScanDate')->nullable();
        });

        // ─── USER EMPLOYEE LINK ───────────────────────────────────────────────
        Schema::create('ZOPR', function (Blueprint $table) {
            $table->id();
            $table->integer('UserId');
            $table->string('LinkToEmployee', 20)->nullable();
        });

        // ─── TRANSACTION LOGS ─────────────────────────────────────────────────
        Schema::create('ZLOG_Tran', function (Blueprint $table) {
            $table->id();
            $table->char('TRX_UID', 36);
            $table->integer('IdAction')->default(1);
            $table->integer('UserId')->nullable();
            $table->datetime('DateTimeAction')->nullable();
            $table->string('MAC', 50)->nullable();
            $table->index('TRX_UID');
        });

        Schema::create('INV_TRX_LOG', function (Blueprint $table) {
            $table->id();
            $table->char('TRX_UID', 36);
            $table->string('ActionWhat', 100)->nullable();
            $table->datetime('ActionDate')->nullable();
            $table->integer('ActionBy')->nullable();
            $table->integer('ModuleId')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('INV_TRX_LOG');
        Schema::dropIfExists('ZLOG_Tran');
        Schema::dropIfExists('ZOPR');
        Schema::dropIfExists('INV_sDET_ScanHistory');
        Schema::dropIfExists('INV_MR_IssuedDetail');
        Schema::dropIfExists('INV_MR_Issued');
        Schema::dropIfExists('INV_MR_ReceiveDetail');
        Schema::dropIfExists('INV_MR_Receive');
        Schema::dropIfExists('FA_PurchaseOrderDetail');
        Schema::dropIfExists('FA_PurchaseOrder');
        Schema::dropIfExists('FA_mPeriod');
        Schema::dropIfExists('FA_ItemMasterData');
        Schema::dropIfExists('INV_mCurrency');
        Schema::dropIfExists('INV_mUOM');
        Schema::dropIfExists('FA_mSpec07');
        Schema::dropIfExists('Z_BusinessPartners');
        Schema::dropIfExists('ZDOC_RegisterNumber');
        Schema::dropIfExists('Z_UserDocSeries');
        Schema::dropIfExists('Z_DocSeries');
        Schema::dropIfExists('Z_UserModules');
        Schema::dropIfExists('Z_Modules');
        Schema::dropIfExists('HR_Employee');
        Schema::dropIfExists('HR_mOrganization');
        Schema::dropIfExists('Z_Users');
    }
};
