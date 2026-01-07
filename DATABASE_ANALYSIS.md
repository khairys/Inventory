# ANALISA DATABASE & HUBUNGANNYA DENGAN DASHBOARD IMAP

## 📊 RINGKASAN DATABASE

Database: **DB_TEST** (SQL Server 2014)
Server: 192.168.1.6:1433

### Total Objects
- **Functions**: 11 buah
- **Stored Procedures**: 480 buah  
- **Views**: 44 buah

---

## 🔧 FUNCTIONS (11 buah)

### 1. **Enkript** & **FDekript** (Dekript)
**Fungsi**: Enkripsi dan dekripsi string
**Keterkaitan Dashboard**: Digunakan untuk mengamankan password user saat login
- File terkait: [AuthController.php](app/Http/Controllers/AuthController.php)
- View: [login.blade.php](resources/views/auth/login.blade.php)

### 2. **FAmbilPriviledgeTertinggi**
**Fungsi**: Mengambil privilege/hak akses tertinggi user
**Keterkaitan Dashboard**: Menentukan menu dan fitur apa saja yang bisa diakses user

### 3. **FDocString** & **FDocStringFormula**
**Fungsi**: Generate string untuk document/formula
**Keterkaitan Dashboard**: Membuat nomor dokumen otomatis untuk Material Issued, Purchase Order, dll

### 4. **FRangkaiNoOrder**
**Fungsi**: Merangkai nomor order
**Keterkaitan Dashboard**: Digunakan saat generate Doc No di halaman Material Issued

### 5. **FTampilKomisi**
**Fungsi**: Menampilkan perhitungan komisi sales
**Keterkaitan Dashboard**: Untuk fitur komisi penjualan (belum ada di dashboard saat ini)

### 6. **GabungString** & **GROUP_CONCAT**
**Fungsi**: Menggabungkan multiple string menjadi satu
**Keterkaitan Dashboard**: Menampilkan data yang digabungkan di grid/table

### 7. **terbilang**
**Fungsi**: Convert angka menjadi terbilang (rupiah)
**Keterkaitan Dashboard**: Untuk print invoice/dokumen

### 8. **fn_diagramobjects**
**Fungsi**: Helper untuk database diagram (internal SQL Server)

---

## 📦 STORED PROCEDURES (480 buah)

### A. **CRUD Operations (45 procedures)**
Prefix: `SP_AddEdit_*`

#### Inventory Related (Terkait Dashboard Anda):

1. **SP_AddEdit_INV_FGIssued**
   - **Fungsi**: Insert/Update Material Issued (Pengeluaran Barang)
   - **Dashboard**: Halaman Material Issued
   - **Hubungan**: Saat user klik "Save" di form Material Issued

2. **SP_AddEdit_INV_FGReceive** 
   - **Fungsi**: Insert/Update Penerimaan Barang Jadi
   - **Dashboard**: Menu Item Received (yang belum ada)

3. **SP_AddEdit_INV_RMIN**
   - **Fungsi**: Insert/Update Raw Material IN (Bahan Baku Masuk)
   - **Dashboard**: Raw Material Stock

4. **SP_AddEdit_INV_RMOUT**
   - **Fungsi**: Insert/Update Raw Material OUT (Bahan Baku Keluar)
   - **Dashboard**: Material Issued untuk raw material

5. **SP_AddEdit_INV_STO**
   - **Fungsi**: Stock Transfer Order
   - **Dashboard**: Transfer antar gudang

#### Marketing/Sales Related:

6. **SP_AddEdit_MKT_DO**
   - **Fungsi**: Delivery Order
   - **Dashboard**: Dokumen pengiriman barang

7. **SP_AddEdit_MKT_SalesOrder**
   - **Fungsi**: Insert/Update Sales Order
   - **Dashboard**: Order penjualan

8. **SP_AddEdit_SalesInvoice**
   - **Fungsi**: Insert/Update Sales Invoice
   - **Dashboard**: Faktur penjualan

#### Production Related:

9. **SP_AddEdit_PROD_ProductionOrder**
   - **Fungsi**: Order produksi
   
10. **SP_AddEdit_PROD_ProductionPlanning**
    - **Fungsi**: Perencanaan produksi

#### Purchase Related:

11. **SP_AddEdit_PO**
    - **Fungsi**: Purchase Order
    
12. **SP_AddEdit_PurchaseInvoice**
    - **Fungsi**: Faktur pembelian

---

### B. **Search/Lookup Operations (93 procedures)**
Prefix: `SP_Cari_*` atau `SP_CariData*`

#### Untuk Material Issued Dashboard:

1. **SP_Cari_MultipleStok_UntukDO**
   - **Fungsi**: Cari multiple stok untuk Delivery Order
   - **Dashboard**: Saat user klik tombol lookup di Material Issued untuk memilih item
   - **Hubungan**: Popup item lookup ketika add row di detail table

2. **SP_Cari_MultipleStok_UntukDO_Barcode**
   - **Fungsi**: Scan barcode untuk DO
   - **Dashboard**: Fitur scan barcode (perlu diimplementasi)

3. **SP_CariItemMasterData**
   - **Fungsi**: Cari master data item
   - **Dashboard**: Lookup item code/name di form Material Issued

4. **SP_CariDataCustomer**
   - **Fungsi**: Cari data customer/ship to
   - **Dashboard**: Saat klik icon 🔍 di field "Ship To"

5. **SP_Cari_DataUntukSO**
   - **Fungsi**: Cari data untuk Sales Order
   
6. **SP_CariPeriode**
   - **Fungsi**: Cari periode aktif
   - **Dashboard**: Untuk filter tanggal di dashboard

7. **SP_Cari_StockRM**
   - **Fungsi**: Cari stock Raw Material
   - **Dashboard**: Menu Raw Material Stock

8. **SP_Cari_Product_FGIN**
   - **Fungsi**: Cari produk untuk Finished Good IN
   - **Dashboard**: Item Received

---

### C. **Grid/Display Operations (82 procedures)**
Prefix: `SP_Gridutama_*`

#### Dashboard Related:

1. **SP_Gridutama_INV_FGIssued**
   - **Fungsi**: Menampilkan grid list Material Issued
   - **Dashboard**: Table di halaman Material Issued (view-list)
   - **Kolom**: Date, Document Series, Doc No, Dept From, Dept To, Status
   - **Call dari**: Laravel Controller saat load halaman

2. **SP_Gridutama_INV_sSUM**
   - **Fungsi**: Summary inventory/stok
   - **Dashboard**: Low Stock Item List di Dashboard
   - **Hubungan**: Menampilkan item yang qty-nya di bawah minimum

3. **SP_Gridutama_ItemMasterData**
   - **Fungsi**: Grid master data item
   - **Dashboard**: Referensi data item

4. **SP_Gridutama_RMIN**
   - **Fungsi**: Grid Raw Material IN
   - **Dashboard**: Raw Material Stock

5. **SP_Gridutama_RMOUT**
   - **Fungsi**: Grid Raw Material OUT
   
6. **SP_Gridutama_BP**
   - **Fungsi**: Grid Business Partner
   - **Dashboard**: Data customer/vendor

7. **SP_Gridutama_MKT_SalesOrder**
   - **Fungsi**: Grid Sales Order
   
8. **SP_Gridutama_SalesInvoice**
   - **Fungsi**: Grid Sales Invoice

9. **SP_Gridutama_PO**
   - **Fungsi**: Grid Purchase Order

---

### D. **Validation/Business Logic (26+ procedures)**
Prefix: `SP_Val_*`

1. **SP_Val_ItemMasterData**
   - **Fungsi**: Validasi data item sebelum disimpan
   
2. **SP_Val_BolehApp**
   - **Fungsi**: Cek apakah user boleh approve dokumen
   - **Dashboard**: Button "Approve" di Material Issued

3. **SP_Val_BP**
   - **Fungsi**: Validasi Business Partner

---

### E. **Save/Process Operations (100+ procedures)**
Prefix: `SP_Save_*`

1. **SP_Save_ProcessIssued**
   - **Fungsi**: Proses pengeluaran barang
   - **Dashboard**: Saat save Material Issued dan update stock

2. **SP_Save_FGIssuedVerifying**
   - **Fungsi**: Verifikasi finished good yang dikeluarkan
   - **Dashboard**: Approval process

3. **SP_Save_FGReceivedVerifying**
   - **Fungsi**: Verifikasi barang yang diterima

4. **SP_Save_ApprovePO**
   - **Fungsi**: Approve Purchase Order

5. **SP_Save_SIVerifying**
   - **Fungsi**: Verifikasi Sales Invoice

---

### F. **Print/Report Operations (49+ procedures)**
Prefix: `SP_Print*` atau `SP_ZZ_Report_*`

1. **SP_PrintFormSJ**
   - **Fungsi**: Print Surat Jalan
   - **Dashboard**: Tombol Print di Material Issued

2. **SP_PrintFormDO**
   - **Fungsi**: Print Delivery Order

3. **SP_ZZ_Report_BarcodeStock**
   - **Fungsi**: Print barcode stock

4. **spREPORT_BARCODE_PROD**
   - **Fungsi**: Print barcode produksi

5. **SP_ZZ_Report_I01**
   - **Fungsi**: Report Inventory

---

### G. **System/Utility Operations**
Prefix: `SP_Z*`

1. **SP_ZLoginAuthUser**
   - **Fungsi**: Autentikasi login user
   - **Dashboard**: Login page
   - **File**: [AuthController.php](app/Http/Controllers/AuthController.php)

2. **SP_ZPRIV_Main**
   - **Fungsi**: Main privilege/hak akses
   - **Dashboard**: Menentukan menu yang tampil di sidebar

3. **SP_ZPRIV_ButtonFormWeb**
   - **Fungsi**: Hak akses tombol di form web
   - **Dashboard**: Enable/disable tombol New, Edit, Save, Delete

4. **SP_DocumentNumbering**
   - **Fungsi**: Generate nomor dokumen otomatis
   - **Dashboard**: Auto-generate Doc No di Material Issued

5. **SP_ZUserAuth**
   - **Fungsi**: User authorization
   - **Dashboard**: Session management

---

### H. **Attendance/HR Operations (9 procedures)**

1. **SP_Att_Complete**
   - **Fungsi**: Lengkapi data absensi
   
2. **SP_HR_LoadAttendance**
   - **Fungsi**: Load data kehadiran karyawan

---

### I. **Web-Specific Operations**
Prefix: `SP_WEB_*`

1. **SP_WEB_CekLogin**
   - **Fungsi**: Cek kredensial login untuk web
   - **Dashboard**: Login validation

2. **SP_WEB_Menu**
   - **Fungsi**: Generate menu untuk web
   - **Dashboard**: Sidebar navigation

3. **SP_WEB_AppDoc**
   - **Fungsi**: Approve document via web
   - **Dashboard**: Approval workflow

---

## 📋 VIEWS (44 buah)

### A. **Master Data Views**

1. **V_FA_ItemMasterDataSpecUnpivot**
   - **Fungsi**: Data master item dengan spesifikasi
   - **Dashboard**: Referensi untuk item selection di Material Issued

2. **V_FA_mCOA**
   - **Fungsi**: Master Chart of Account
   - **Dashboard**: Akuntansi (future)

3. **V_FA_BisnisPartnerPIC**
   - **Fungsi**: PIC (Person In Charge) dari business partner
   - **Dashboard**: Contact person customer

### B. **HR Views**

4. **V_HR_Employee**
   - **Fungsi**: Data karyawan
   - **Dashboard**: User management, driver selection

5. **V_HR_Driver**
   - **Fungsi**: Data driver
   - **Dashboard**: Field "Driver" di Material Issued

6. **V_HR_Sales**
   - **Fungsi**: Data sales
   - **Dashboard**: Sales performance

### C. **Inventory Views**

7. **V_INV_Machine**
   - **Fungsi**: Data mesin
   - **Dashboard**: Production planning

8. **V_INV_FGRecevied_vs_INV_sDET**
   - **Fungsi**: Reconciliasi penerimaan barang vs detail stok
   - **Dashboard**: Stock verification

### D. **Marketing Views**

9. **V_MKT_PriceList**
   - **Fungsi**: Daftar harga
   - **Dashboard**: Price reference di sales order

10. **V_MKT_PriceListGroup**
    - **Fungsi**: Grup harga per customer group

### E. **System Views**

11. **V_Module**
    - **Fungsi**: Daftar modul aplikasi
    - **Dashboard**: Navigation menu

12. **V_ZOpr**
    - **Fungsi**: Data operator/user
    - **Dashboard**: User profile di header

13. **V_ZPRIV_MainActionUser**
    - **Fungsi**: Hak akses user per action
    - **Dashboard**: Enable/disable buttons based on privilege

---

## 🔗 HUBUNGAN DENGAN DASHBOARD SAAT INI

### 1. **Login Flow**
```
User Input (login.blade.php)
    ↓
AuthController.php
    ↓
CALL SP_WEB_CekLogin(@username, Enkript(@password))
    ↓
Return user data + privilege
    ↓
Store to session
    ↓
Redirect to dashboard
```

### 2. **Dashboard - Overview**
```
dashboard.blade.php
    ↓
Controller should call:
    - SP_Gridutama_INV_sSUM → Low Stock Items
    - SP_GridUtama_Approval (custom) → Pending Approvals
    - SP_XML_RealSalesByCategory → Most Outgoing Items
```

**Catatan**: Saat ini dashboard masih static/hardcoded. Perlu dibuat:
- [DashboardController.php](app/Http/Controllers/DashboardController.php) 
- Panggil stored procedures untuk data real-time

### 3. **Material Issued Flow**

#### A. List View
```
GET /material-issued
    ↓
MaterialIssuedController@index
    ↓
CALL SP_Gridutama_INV_FGIssued(@dateFrom, @dateTo, @status)
    ↓
Return list of documents
    ↓
Display in material-issued.blade.php (table)
```

#### B. Detail View (New/Edit)
```
User clicks "New" or row
    ↓
MaterialIssuedController@show($docNo)
    ↓
IF new:
    CALL SP_DocumentNumbering('INV_FGISSUED')
ELSE:
    CALL SP_Cari_DataDetail($docNo)
    ↓
Return document data
    ↓
Display in form
```

#### C. Lookup Item
```
User clicks 🔍 on item lookup
    ↓
AJAX call to ItemController@search
    ↓
CALL SP_CariItemMasterData(@keyword, @warehouse)
    ↓
Return items list
    ↓
Display in modal/popup
    ↓
User select item → fill row
```

#### D. Save Process
```
User fills form and clicks Save
    ↓
POST to MaterialIssuedController@store
    ↓
Validate input
    ↓
BEGIN TRANSACTION
    ↓
CALL SP_AddEdit_INV_FGIssued(
    @docNo, @date, @deptFrom, @deptTo, 
    @shipTo, @vehicle, @driver, @items
)
    ↓
IF success:
    CALL SP_Save_ProcessIssued(@docNo) → Update stock
    COMMIT
ELSE:
    ROLLBACK
    ↓
Return response → Update UI
```

### 4. **Stock Information**
```
Raw Material Stock Page
    ↓
CALL SP_Gridutama_RMIN(@periodId, @warehouse)
    ↓
Display current stock
```

---

## 🎯 IMPLEMENTASI YANG PERLU DILAKUKAN

### Prioritas 1: Material Issued (Sudah ada view, perlu controller)

**File yang perlu dibuat:**

1. **app/Http/Controllers/MaterialIssuedController.php**
```php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class MaterialIssuedController extends Controller
{
    public function index()
    {
        $documents = DB::select("EXEC SP_Gridutama_INV_FGIssued ?, ?, ?", [
            date('Y-m-01'), // date from
            date('Y-m-d'),  // date to  
            'ALL'           // status
        ]);
        
        return view('pages.material-issued', compact('documents'));
    }
    
    public function show($docNo)
    {
        $header = DB::select("EXEC SP_Cari_DataDetail ?", [$docNo]);
        $items = DB::select("EXEC SP_Cari_ItemDetail ?", [$docNo]);
        
        return response()->json([
            'header' => $header[0] ?? null,
            'items' => $items
        ]);
    }
    
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $result = DB::select("EXEC SP_AddEdit_INV_FGIssued ?, ?, ?, ?, ?, ?, ?, ?", [
                $request->docNo,
                $request->docDate,
                $request->deptFrom,
                $request->deptTo,
                $request->shipTo,
                $request->vehicle,
                $request->driver,
                json_encode($request->items)
            ]);
            
            // Process stock update
            DB::select("EXEC SP_Save_ProcessIssued ?", [$request->docNo]);
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data saved']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
```

2. **app/Http/Controllers/ItemController.php** (untuk lookup)
```php
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class ItemController extends Controller
{
    public function search(Request $request)
    {
        $items = DB::select("EXEC SP_CariItemMasterData ?, ?", [
            $request->keyword ?? '',
            $request->warehouse ?? 'ALL'
        ]);
        
        return response()->json($items);
    }
}
```

3. **Update routes/web.php**
```php
Route::middleware(['user.session'])->group(function () {
    // ... existing routes
    
    Route::get('/material-issued', [MaterialIssuedController::class, 'index'])
        ->name('material-issued');
    Route::get('/material-issued/{docNo}', [MaterialIssuedController::class, 'show']);
    Route::post('/material-issued', [MaterialIssuedController::class, 'store']);
    
    Route::get('/api/items/search', [ItemController::class, 'search']);
});
```

### Prioritas 2: Dashboard Real Data

**Update DashboardController:**
```php
public function index()
{
    $user = session('user');
    
    // Pending approvals
    $approvals = DB::select("EXEC SP_GridUtama_PendingApproval ?", [$user->userId]);
    
    // Low stock items
    $lowStock = DB::select("EXEC SP_Gridutama_INV_sSUM ?, ?", [
        'LOW_STOCK',
        5 // limit
    ]);
    
    // Most outgoing items this month
    $outgoing = DB::select("EXEC SP_XML_RealSalesByItem ?, ?", [
        date('Y-m-01'),
        date('Y-m-d')
    ]);
    
    return view('pages.dashboard', compact('user', 'approvals', 'lowStock', 'outgoing'));
}
```

### Prioritas 3: Item Received & Raw Material Stock

Mengikuti pola yang sama dengan Material Issued.

---

## 📊 SUMMARY KETERKAITAN

### Dashboard Current Features ↔ Database Objects

| Dashboard Feature | Stored Procedure | Function | View |
|------------------|------------------|----------|------|
| **Login** | SP_WEB_CekLogin | Enkript | V_ZOpr |
| **User Profile** | SP_ZUserAuth | - | V_ZOpr |
| **Navigation Menu** | SP_WEB_Menu, SP_ZPRIV_Main | FAmbilPriviledgeTertinggi | V_Module |
| **Approval List** | SP_Gridutama_Approval* | - | - |
| **Low Stock Alert** | SP_Gridutama_INV_sSUM | - | - |
| **Most Outgoing** | SP_XML_RealSalesByItem | - | - |
| **Material Issued List** | SP_Gridutama_INV_FGIssued | - | - |
| **Material Issued Form** | SP_AddEdit_INV_FGIssued | FDocString | V_FA_ItemMasterDataSpecUnpivot |
| **Item Lookup** | SP_CariItemMasterData | - | V_FA_ItemMasterDataSpecUnpivot |
| **Customer Lookup** | SP_CariDataCustomer | - | V_FA_BisnisPartnerPIC |
| **Driver Lookup** | SP_CariDriver* | - | V_HR_Driver |
| **Save & Process** | SP_Save_ProcessIssued | - | - |
| **Print Document** | SP_PrintFormSJ | - | - |
| **Document Numbering** | SP_DocumentNumbering | FDocString | - |

*Note: SP yang ditandai * mungkin perlu dibuat/disesuaikan

---

## 🚀 NEXT STEPS

1. ✅ **Analisa Database** - Selesai
2. ⏳ **Buat Controllers** untuk Material Issued
3. ⏳ **Implementasi AJAX** untuk item lookup
4. ⏳ **Connect Dashboard** ke real data via SP
5. ⏳ **Implementasi Item Received**
6. ⏳ **Implementasi Raw Material Stock**

---

**Author**: GitHub Copilot  
**Date**: 7 Januari 2026  
**Project**: IMAP - Inventory Management Application
