# FIX MATERIAL RECEIVED - ALL BUGS

## 🐛 BUGS DITEMUKAN

### 1. **CRITICAL: jQuery tidak di-load** ❌
```
Error: $ is not defined
```
- Material Received menggunakan jQuery DataTable
- Tapi jQuery tidak di-load di blade file
- Menyebabkan table-manager.js gagal initialize

### 2. **CRITICAL: Fungsi tidak di-export ke window** ❌
Semua fungsi onclick di blade tidak tersedia di window:
- `toggleDetails()` - line 334
- `editSelectedRow()` - lines 168, 221
- `selectRow()` - line 288
- `toggleActionDropdown()` - line 292
- `handleAction()` - lines 299, 305, 311, 317, 323
- `showTransactionLog()` - line 368
- `handleSave()` - line 428
- `handleCancel()` - line 431
- `handleBack()` - line 412
- `openItemPOPRLookup()` - lines 474, 475
- `closeItemPOPRLookup()` - line 538
- `filterItemPOPR()` - line 548

### 3. **SVG Path Error** ❌
```
Error: <path> attribute d: Expected arc flag ('0' or '1')
```
SVG path di alertTitle punya syntax error

---

## ✅ SOLUSI

### STEP 1: Tambah jQuery & DataTables di blade
```html
<!-- jQuery (REQUIRED for DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
```

### STEP 2: Export semua fungsi ke window di main.js

Contoh dari Material Issued yang berhasil:
```javascript
// Export document operations
window.selectDocumentType = documentOps.selectDocumentType;
window.openDetail = documentOps.openDetail;
window.editSelectedRow = documentOps.editSelectedRow;
window.deleteDocument = documentOps.deleteDocument;
// ... dst
```

### STEP 3: Fix SVG path

Cari SVG di customAlert dan perbaiki syntax

---

## 📝 DAFTAR LENGKAP FUNGSI YANG HARUS DI-EXPORT

### Dari document-operations.js:
- [ ] selectReceivedDocumentType (sudah ✅)
- [ ] editDocument
- [ ] deleteDocument  
- [ ] viewDocument
- [ ] printDocument
- [ ] approveDocument

### Dari ui-helpers.js:
- [ ] customAlert (sudah ada ✅)
- [ ] customConfirm
- [ ] closeCustomAlert
- [ ] showToast
- [ ] selectRow
- [ ] toggleDetails
- [ ] toggleActionDropdown

### Dari modal-manager.js:
- [ ] openItemLookup
- [ ] closeItemLookup
- [ ] openSupplierLookup
- [ ] closeSupplierLookup
- [ ] openPeriodModal
- [ ] closePeriodModal
- [ ] openItemPOPRLookup
- [ ] closeItemPOPRLookup
- [ ] filterItemPOPR
- [ ] showTransactionLog

### Dari form-manager.js:
- [ ] handleSave
- [ ] handleCancel
- [ ] handleBack
- [ ] addItem
- [ ] deleteItem

### Dari table-manager.js:
- [ ] refreshTable
- [ ] getSelectedRow

### Generic handlers:
- [ ] handleAction
- [ ] editSelectedRow

---

## 🚀 IMPLEMENTATION ORDER

1. ✅ Add jQuery + DataTables to blade  
2. ✅ Export all functions in main.js
3. ✅ Fix SVG path error
4. ✅ Test each button functionality

