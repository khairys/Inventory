# IMPLEMENTASI RAW MATERIAL RECEIVE & ISSUED

## ✅ Yang Sudah Diimplementasi

### 1. **Controller** - `RawMaterialController.php`

```php
app/Http/Controllers/RawMaterialController.php
```

**Methods:**
- `receive()` - Display list RMIN menggunakan `SP_Gridutama_RMIN`
- `issued()` - Display list RMOUT menggunakan `SP_Gridutama_RMOUT`
- `show($docNo)` - Get document detail
- `export()` - Export to Excel (placeholder)

**Stored Procedures yang digunakan:**
- **SP_Gridutama_RMIN** (Raw Material IN)
  - Parameter: @nGrid, @nModuleId, @cLocation, @nPeriode, @nDeptId, @nDateFrom, @nDateTo
  - Returns: List dokumen penerimaan bahan baku
  
- **SP_Gridutama_RMOUT** (Raw Material OUT)
  - Parameter: @nGrid, @nModuleId, @cLocation, @nDateFrom, @nDateTo, @nPeriode, @nDeptId
  - Returns: List dokumen pengeluaran bahan baku

### 2. **Views**

**a. Raw Material Receive** - `raw-material-receive.blade.php`
```
resources/views/pages/raw-material-receive.blade.php
```
- Menampilkan list dokumen penerimaan (RMIN)
- Kolom: Date, Series, Doc No, Ref Number, Dept From, Dept To, Operator, Status
- Fitur: Search, Refresh, Export

**b. Raw Material Issued** - `raw-material-issued.blade.php`
```
resources/views/pages/raw-material-issued.blade.php
```
- Menampilkan list dokumen pengeluaran (RMOUT)
- Kolom: Date, Series, Doc No, Reff No, Dept From, Dept To, Ship To, Vehicle, Driver, Operator, Status
- Fitur: Search, Refresh, Export

### 3. **Routes** - Following webExecution Pattern

```php
// Raw Material Routes
Route::get('/raw-material/receive', [RawMaterialController::class, 'receive'])
    ->name('raw-material.receive');
    
Route::get('/raw-material/issued', [RawMaterialController::class, 'issued'])
    ->name('raw-material.stock');
    
Route::get('/raw-material/{docNo}', [RawMaterialController::class, 'show'])
    ->name('raw-material.show');
    
Route::get('/raw-material/export', [RawMaterialController::class, 'export'])
    ->name('raw-material.export');
```

**Route Names:**
- `raw-material.receive` → Item Received
- `raw-material.stock` → Raw Material Stock (RMOUT/Issued)
- `raw-material.show` → Document Detail
- `raw-material.export` → Export Excel

### 4. **Navigation Update**

Semua sidebar sudah diupdate:
- ✅ Dashboard
- ✅ Material Issued
- ✅ Raw Material Receive
- ✅ Raw Material Issued

---

## 🔗 URL Access

| Menu | URL | Route Name |
|------|-----|------------|
| Dashboard | `/dashboard` | `dashboard` |
| Item Received | `/raw-material/receive` | `raw-material.receive` |
| Raw Material Stock | `/raw-material/issued` | `raw-material.stock` |
| Material Issued | `/material-issued` | `material-issued` |

---

## 📊 Data Flow

### Raw Material Receive (RMIN)
```
User access /raw-material/receive
    ↓
RawMaterialController@receive
    ↓
EXEC SP_Gridutama_RMIN
    - @nGrid = 1
    - @nModuleId = 0
    - @cLocation = 'SKI'
    - @nPeriode = 0 (current period)
    - @nDeptId = from session
    - @nDateFrom = first day of month
    - @nDateTo = today
    ↓
Return documents array
    ↓
Display in raw-material-receive.blade.php
```

### Raw Material Issued (RMOUT)
```
User access /raw-material/issued
    ↓
RawMaterialController@issued
    ↓
EXEC SP_Gridutama_RMOUT
    - @nGrid = 1
    - @nModuleId = 0
    - @cLocation = 'SKI'
    - @nDateFrom = first day of month
    - @nDateTo = today
    - @nPeriode = 0
    - @nDeptId = from session
    ↓
Return documents array
    ↓
Display in raw-material-issued.blade.php
```

---

## 🎨 UI Features

### Implemented
✅ Table with data dari stored procedures
✅ Search functionality (client-side)
✅ Refresh button
✅ Status badges (color-coded)
✅ Responsive design
✅ Click row untuk detail (alert placeholder)
✅ Navigation active state

### Placeholder (Need Implementation)
⏳ New document form
⏳ Edit functionality
⏳ Save functionality
⏳ Delete functionality
⏳ Export to Excel
⏳ Detail view panel
⏳ Print document

---

## 🔧 Technical Details

### Session Variables Used
```php
$user = session('user');
$user->DeptId    // Department ID untuk filter
$user->UserLogon // Username untuk display
```

### Database Tables
- **INV_MR_Received** - Raw Material Received (RMIN)
- **INV_MR_Issued** - Raw Material Issued (RMOUT)

### Error Handling
- Try-catch pada controller
- Display error message jika SP gagal
- Fallback empty array jika data kosong

---

## 🚀 Testing

### Manual Test Steps

1. **Login** terlebih dahulu
2. **Access Raw Material Receive:**
   - URL: `http://localhost/IMAP/public/raw-material/receive`
   - Expected: List dokumen RMIN ditampilkan

3. **Access Raw Material Issued:**
   - URL: `http://localhost/IMAP/public/raw-material/issued`
   - Expected: List dokumen RMOUT ditampilkan

4. **Test Navigation:**
   - Click sidebar menu
   - Verify active state
   - Check all links working

5. **Test Search:**
   - Type in search box
   - Click Find button
   - Verify filtering works

---

## 📝 Next Steps

### Priority 1: Detail View
- [ ] Create detail panel (similar to material-issued)
- [ ] Call SP untuk get detail items
- [ ] Display header + items in form

### Priority 2: CRUD Operations
- [ ] Implement New document
- [ ] Implement Edit
- [ ] Implement Save (call SP_AddEdit_INV_RMIN / SP_AddEdit_INV_RMOUT)
- [ ] Implement Delete

### Priority 3: Export & Print
- [ ] Excel export functionality
- [ ] PDF/Print document
- [ ] Barcode printing

### Priority 4: Advanced Features
- [ ] Approval workflow
- [ ] Stock update integration
- [ ] Document numbering automation
- [ ] Attachment upload

---

## 🐛 Known Issues

1. **View V_Module columns** - Need to verify exact column names for webExecution
2. **User session structure** - Verify DeptId field exists
3. **Date format** - May need adjustment based on locale

---

## 📚 References

### Stored Procedures
- **SP_Gridutama_RMIN** - Line 27524 in fungsidb.txt
- **SP_Gridutama_RMOUT** - Line 28384 in fungsidb.txt
- **SP_AddEdit_INV_RMIN** - For save operation
- **SP_AddEdit_INV_RMOUT** - For save operation

### Related Files
- Controller: `app/Http/Controllers/RawMaterialController.php`
- Views: `resources/views/pages/raw-material-*.blade.php`
- Routes: `routes/web.php`
- Styles: `public/css/material-issued.css` (shared)

---

**Implemented by:** GitHub Copilot  
**Date:** 7 January 2026  
**Status:** ✅ Basic Implementation Complete
