# 🔍 QUICK REFERENCE - FITUR & LOKASI KODE

Dokumen ini memudahkan Anda menemukan kode untuk fitur tertentu dalam projek IMAP.

---

## 📍 STRUKTUR NAVIGASI SETELAH REFACTORING

### **HTTP Layer (Controllers)**
```
app/Http/Controllers/
├── AuthController.php              → Login, Logout, Session
├── DashboardController.php         → Dashboard, Statistics
└── Material/
    ├── IssuedController.php        → Material Issued (Pengeluaran)
    ├── ReceivedController.php      → Material Received (Penerimaan)
    └── StockController.php         → Material Stock (Laporan)
```

### **Business Logic (Services)**
```
app/Services/
├── DocumentNumberService.php       → Generate & Register DocNo
├── ExportService.php               → Export to Excel
└── Material/
    ├── IssuedService.php           → Issued business logic
    ├── ReceivedService.php         → Received business logic
    └── StockService.php            → Stock business logic
```

### **Data Access (Repositories)**
```
app/Repositories/
├── Contracts/
│   ├── DepartmentRepositoryInterface.php
│   ├── IssuedRepositoryInterface.php
│   ├── ReceivedRepositoryInterface.php
│   ├── StockRepositoryInterface.php
│   └── DocumentSeriesRepositoryInterface.php
└── Eloquent/
    ├── DepartmentRepository.php
    ├── IssuedRepository.php
    ├── ReceivedRepository.php
    ├── StockRepository.php
    └── DocumentSeriesRepository.php
```

---

## 🎯 FITUR & LOKASI KODE

### **1. AUTHENTICATION & AUTHORIZATION**

#### Login/Logout
```
Controller:  app/Http/Controllers/AuthController.php
Methods:     showLogin(), login(), logout()
View:        resources/views/auth/login.blade.php
Route:       GET/POST /login, GET /logout
```

#### Check Permission
```
Helper:      app/Helpers/AuthHelper.php
Functions:   can_access_module(), can_perform_action(), can_use_document_series()
Middleware:  app/Http/Middleware/CheckUserSession.php
            app/Http/Middleware/CheckModuleAccess.php
```

---

### **2. DASHBOARD**

#### Dashboard Page
```
Controller:  app/Http/Controllers/DashboardController.php
Method:      index()
View:        resources/views/pages/dashboard.blade.php
Route:       GET /dashboard
Features:    - Pending approvals
             - Low stock alerts
             - Statistics
```

---

### **3. MATERIAL ISSUED (Pengeluaran Barang)**

#### List View
```
Controller:  app/Http/Controllers/Material/IssuedController.php
Method:      index()
Service:     app/Services/Material/IssuedService.php → getAll()
Repository:  app/Repositories/Eloquent/IssuedRepository.php → getAll()
View:        resources/views/material/issued.blade.php
JS:          public/js/material-issued.js
Route:       GET /material/issued
```

#### Create Document
```
Controller:  IssuedController::store()
Request:     app/Http/Requests/Material/StoreIssuedRequest.php
Service:     IssuedService::create()
Repository:  IssuedRepository::createHeader(), createDetail()
SP:          SP_Save_INV_RMOUT, SP_Save_INV_RMOUT_Detail
Route:       POST /material/issued/store
```

#### Update Document
```
Controller:  IssuedController::update($trxUid)
Request:     app/Http/Requests/Material/UpdateIssuedRequest.php
Service:     IssuedService::update($trxUid, $data)
Repository:  IssuedRepository::updateHeader(), deleteDetails(), createDetail()
Route:       PUT /material/issued/update/{trxUid}
```

#### Delete Document
```
Controller:  IssuedController::destroy($trxUid)
Service:     IssuedService::delete($trxUid)
Repository:  IssuedRepository::deleteHeader(), deleteDetails()
Route:       DELETE /material/issued/destroy/{trxUid}
```

#### Generate Document Number
```
Controller:  IssuedController::generateDocNo()
Service:     app/Services/DocumentNumberService.php → generate()
SP:          SP_ZDocNumbering
Route:       POST /material/issued/generate-docno
```

#### Get Departments
```
Controller:  IssuedController::getDepartments()
Repository:  DepartmentRepository::getAll()
Route:       GET /material/issued/departments
```

#### Get Document Series
```
Controller:  IssuedController::getDocumentSeries()
Repository:  DocumentSeriesRepository::getUserSeries()
SP:          SP_ZOpenDocSeries
Route:       GET /material/issued/document-series
```

#### Get Stock RM
```
Controller:  IssuedController::getStockRM()
SP:          SP_Cari_StockRM
Route:       GET /material/issued/stock-rm
```

#### Export to Excel
```
Controller:  IssuedController::export()
Service:     app/Services/ExportService.php → exportIssuedDocuments()
Route:       GET /material/issued/export
```

---

### **4. MATERIAL RECEIVED (Penerimaan Barang)**

#### List View
```
Controller:  app/Http/Controllers/Material/ReceivedController.php
Method:      index()
Service:     app/Services/Material/ReceivedService.php → getAll()
Repository:  app/Repositories/Eloquent/ReceivedRepository.php → getAll()
View:        resources/views/material/received.blade.php
JS:          public/js/material-received.js
Route:       GET /material/received
```

#### Create Document
```
Controller:  ReceivedController::store()
Request:     app/Http/Requests/Material/StoreReceivedRequest.php
Service:     ReceivedService::create()
Repository:  ReceivedRepository::createHeader(), createDetail()
SP:          SP_Save_INV_RMIN, SP_Save_INV_RMIN_Detail
Route:       POST /material/received/store
```

#### Update Document
```
Controller:  ReceivedController::update($trxUid)
Request:     app/Http/Requests/Material/UpdateReceivedRequest.php
Service:     ReceivedService::update($trxUid, $data)
Repository:  ReceivedRepository::updateHeader(), deleteDetails(), createDetail()
Route:       PUT /material/received/update/{trxUid}
```

#### Get Item PO/PR
```
Controller:  ReceivedController::getItemPOPR()
SP:          SP_ZPO_DetailItemStockReceipt
Route:       GET /material/received/get-item-popr
```

#### Generate RefNumber
```
Controller:  ReceivedController::getNextRefNumber()
Logic:       Format: NNNN/DEPT/MONTH/YEAR
Route:       POST /material/received/get-next-refnumber
```

---

### **5. MATERIAL STOCK (Laporan Stok)**

#### Stock Report
```
Controller:  app/Http/Controllers/Material/StockController.php
Method:      index(), getData()
Service:     app/Services/Material/StockService.php → getStockData()
Repository:  app/Repositories/Eloquent/StockRepository.php → getStockSummary()
View:        resources/views/material/stock.blade.php
JS:          public/js/material-stock.js
SP:          SP_Gridutama_INV_MR_sSUMxx
Route:       GET /material/stock
            GET /material/stock/data
```

#### Stock Card
```
Controller:  StockController::getStockCard()
Service:     StockService::getStockCard($itemCode)
SP:          SP_Gridutama_INV_MR_sSUMxx (with ItemCode filter)
Route:       GET /material/stock/stock-card
```

#### Price History
```
Controller:  StockController::getPriceHistory()
Service:     StockService::getPriceHistory($itemCode)
Route:       GET /material/stock/price-history
```

#### Export Stock Report
```
Controller:  StockController::export()
Service:     ExportService::exportStockReport()
Route:       GET /material/stock/export
```

---

## 🔧 COMMON FUNCTIONS & HELPERS

### **Authorization**
```php
Location: app/Helpers/AuthHelper.php

// Check module access
can_access_module($moduleId)

// Check action permission (Open, ADD, EDIT, DELETE, Print)
can_perform_action($moduleId, $actionInitial)

// Check document series access
can_use_document_series($moduleId, $docSeries)

// Get user modules for sidebar
get_user_modules()
```

### **Document Numbering**
```php
Location: app/Services/DocumentNumberService.php

// Generate new document number
$docInfo = $documentNumberService->generate($series, $date);
// Returns: ['DocNo' => string, 'DocNum' => int, 'NoUnik' => string]

// Register document number
$documentNumberService->register($year, $series, $docNum, $userId);

// Extract DocNum from DocNo
$docNum = $documentNumberService->extractDocNum($docNo);
```

### **Export to Excel**
```php
Location: app/Services/ExportService.php

// Export Material Issued
$exportService->exportIssuedDocuments($documents, $filename);

// Export Material Received
$exportService->exportReceivedDocuments($documents, $filename);

// Export Stock Report
$exportService->exportStockReport($stockData, $filename);

// Generic export
$exportService->exportToExcel($data, $filename, $title, $headers, $rowCallback);
```

---

## 📦 DATABASE STORED PROCEDURES

### **Authentication**
```sql
SP_ZLoginAuthUserWeb                 → Validate user login
SP_ZUserAuth                         → Get user authorized modules
```

### **Document Series**
```sql
SP_ZOpenDocSeries                    → Get document series for user
SP_ZDocNumbering                     → Generate document number
SP_ZDOC_SaveRegisterNumber           → Register document number
```

### **Material Issued**
```sql
SP_Gridutama_RMOUT                   → Get issued documents (list/detail)
SP_Save_INV_RMOUT                    → Save issued document header
SP_Save_INV_RMOUT_Detail             → Save issued document detail
SP_Cari_StockRM                      → Search stock items
```

### **Material Received**
```sql
SP_Gridutama_RMIN                    → Get received documents
SP_Save_INV_RMIN                     → Save received document header
SP_Save_INV_RMIN_Detail              → Save received document detail
SP_ZPO_DetailItemStockReceipt        → Get PO/PR items for receiving
```

### **Stock**
```sql
SP_Gridutama_INV_MR_sSUMxx           → Get stock summary
SP_Gridutama_INV_sSUM                → Get stock by period
```

### **Master Data**
```sql
V_HR_mOrganization                   → Departments
FA_ItemMasterData                    → Items master
INV_mUOM                             → Units of measure
```

---

## 🛣️ ROUTING

### **Public Routes**
```
GET  /                               → Redirect to dashboard
GET  /login                          → Login page
POST /login                          → Process login
GET  /logout                         → Logout
```

### **Protected Routes (user.session middleware)**
```
GET  /dashboard                      → Dashboard

Material Issued (module.access:84)
  GET    /material/issued            → List view
  GET    /material/issued/{docNo}    → Show document
  POST   /material/issued/store      → Create document
  PUT    /material/issued/update/{trxUid}   → Update document
  DELETE /material/issued/destroy/{trxUid}  → Delete document
  GET    /material/issued/export     → Export to Excel
  GET    /material/issued/departments → Get departments
  GET    /material/issued/document-series → Get doc series
  GET    /material/issued/stock-rm   → Get stock items
  POST   /material/issued/generate-docno → Generate DocNo

Material Received (module.access:83)
  GET    /material/received          → List view
  GET    /material/received/show/{docNo} → Show document
  POST   /material/received/store    → Create document
  PUT    /material/received/update/{trxUid} → Update document
  DELETE /material/received/destroy/{trxUid} → Delete document
  GET    /material/received/export   → Export to Excel
  GET    /material/received/get-item-popr → Get PO/PR items
  POST   /material/received/get-next-refnumber → Generate RefNumber

Material Stock (module.access:85)
  GET    /material/stock              → List view
  GET    /material/stock/data         → Get stock data
  GET    /material/stock/stock-card   → Get stock card
  GET    /material/stock/price-history → Get price history
  GET    /material/stock/export       → Export to Excel
```

---

## 📝 VIEWS & TEMPLATES

### **Layouts**
```
resources/views/
  (No layouts folder - inline HTML)
```

### **Pages**
```
resources/views/
├── auth/
│   └── login.blade.php              → Login page
├── pages/
│   └── dashboard.blade.php          → Dashboard page
├── material/
│   ├── issued.blade.php             → Material Issued page
│   ├── received.blade.php           → Material Received page
│   └── stock.blade.php              → Material Stock page
├── components/
│   ├── sidebar.blade.php            → Sidebar navigation
│   ├── footer.blade.php             → Footer
│   └── modal-not-permitted.blade.php → Permission modal
└── errors/
    └── 403.blade.php                → Forbidden error page
```

---

## 🎨 FRONTEND ASSETS

### **CSS Files**
```
public/css/
├── global.css                       → Global styles
├── login.css                        → Login page styles
├── dashboard.css                    → Dashboard styles
├── material-issued.css              → Issued page styles
├── material-received.css            → Received page styles
└── material-stock.css               → Stock page styles
```

### **JavaScript Files**
```
public/js/
├── material-issued.js               → Issued page functionality (2286 lines)
├── material-received.js             → Received page functionality (2600+ lines)
└── material-stock.js                → Stock page functionality
```

---

## 🔍 CARA MENCARI FITUR

### **Contoh 1: Mencari kode untuk "Generate Document Number"**

1. **Controller:** `app/Http/Controllers/Material/IssuedController.php`
   - Method: `generateDocNo()`
   - Line: ~360

2. **Service:** `app/Services/DocumentNumberService.php`
   - Method: `generate($series, $date)`

3. **Database:** Stored Procedure `SP_ZDocNumbering`

4. **Route:** `POST /material/issued/generate-docno`

5. **JavaScript:** `public/js/material-issued.js`
   - Function: `generateNewDocNo()`

---

### **Contoh 2: Mencari kode untuk "Export to Excel"**

1. **Controller:** `app/Http/Controllers/Material/IssuedController.php`
   - Method: `export()`

2. **Service:** `app/Services/ExportService.php`
   - Method: `exportIssuedDocuments()`

3. **Library:** PHPSpreadsheet (`composer.json`)

4. **Route:** `GET /material/issued/export`

5. **Permission:** `can_perform_action(MODULE_ID, 'Print')`

---

### **Contoh 3: Mencari kode untuk "Check Permission"**

1. **Helper:** `app/Helpers/AuthHelper.php`
   - Functions: `can_access_module()`, `can_perform_action()`

2. **Middleware:** `app/Http/Middleware/CheckModuleAccess.php`

3. **Usage di Controller:**
   ```php
   if (!can_perform_action(self::MODULE_ID, 'ADD')) {
       abort(403);
   }
   ```

4. **Database:** `SP_ZUserAuth`

---

## 🧪 TESTING

### **Unit Tests**
```
tests/Unit/
├── Services/
│   ├── IssuedServiceTest.php
│   ├── ReceivedServiceTest.php
│   ├── StockServiceTest.php
│   └── DocumentNumberServiceTest.php
└── Repositories/
    ├── IssuedRepositoryTest.php
    ├── ReceivedRepositoryTest.php
    └── DepartmentRepositoryTest.php
```

### **Integration Tests**
```
tests/Feature/
├── AuthControllerTest.php
├── DashboardControllerTest.php
└── Material/
    ├── IssuedControllerTest.php
    ├── ReceivedControllerTest.php
    └── StockControllerTest.php
```

### **Run Tests**
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Unit/Services/IssuedServiceTest.php

# Run with coverage
php artisan test --coverage
```

---

## 🔧 CONFIGURATION

### **Environment Variables (.env)**
```
APP_NAME=IMAP
APP_ENV=production
APP_DEBUG=false
APP_AUTH_ENABLED=true
APP_SUPERADMIN_BYPASS=false

DB_CONNECTION=sqlsrv
DB_HOST=192.168.1.6
DB_PORT=1433
DB_DATABASE=DB_IMAP
DB_USERNAME=sa
DB_PASSWORD=******
```

### **Config Files**
```
config/
├── app.php                          → App configuration
├── database.php                     → Database connections
├── auth.php                         → Authentication
└── session.php                      → Session management
```

---

## 📚 DOKUMENTASI TAMBAHAN

1. **ANALISIS_PROJEK_DAN_REKOMENDASI.md** - Analisis lengkap projek & masalah
2. **PANDUAN_IMPLEMENTASI_REFACTORING.md** - Step-by-step implementasi refactoring
3. **QUICK_REFERENCE.md** (file ini) - Panduan cepat mencari fitur

---

## 💡 TIPS PENCARIAN

### **Mencari Function/Method**
```bash
# Di VS Code: Ctrl+Shift+F (Search in Files)
# Cari nama function, misalnya: "generateDocNo"
```

### **Mencari Class**
```bash
# Di VS Code: Ctrl+P (Quick Open)
# Ketik nama class: "IssuedController"
```

### **Mencari Route**
```bash
# Lihat file: routes/web.php
# Atau gunakan artisan:
php artisan route:list
php artisan route:list --path=material
```

### **Mencari Stored Procedure**
```bash
# Cari di workspace: Ctrl+Shift+F
# Search: "EXEC SP_"
```

### **Mencari Permission Check**
```bash
# Search: "can_perform_action"
# atau: "can_access_module"
```

---

**Last Updated:** 27 Januari 2026  
**Version:** 1.0
