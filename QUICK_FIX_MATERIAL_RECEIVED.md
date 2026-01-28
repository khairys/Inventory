# QUICK FIX GUIDE - MATERIAL RECEIVED

## 🚨 MASALAH: Semua fitur tidak bisa diklik

## ✅ SOLUSI CEPAT (3 STEPS):

### 1. **Add jQuery & DataTables** di blade HEAD
```html
<!-- BEFORE Tailwind CSS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
```

### 2. **Export functions** di main.js SEBELUM module exports:
```javascript
// === GLOBAL EXPORTS ===
window.selectRow = function(...) { ... };
window.toggleDetails = function(...) { ... };
window.toggleActionDropdown = function(...) { ... };
window.handleAction = async function(...) { ... };
window.editSelectedRow = function() { ... };
window.viewDocument = async function(...) { ... };
window.editDocument = async function(...) { ... };
window.deleteDocument = async function(...) { ... };
window.printDocument = function(...) { ... };
window.approveDept = async function(...) { ... };
window.showTransactionLog = async function(...) { ... };
window.handleSave = async function() { ... };
window.handleCancel = async function() { ... };
window.handleBack = function() { ... };
window.openItemPOPRLookup = function() { ... };
window.closeItemPOPRLookup = function() { ... };
window.filterItemPOPR = function() { ... };
window.customAlert = uiHelpers.customAlert;
window.customConfirm = uiHelpers.customConfirm;
window.closeCustomAlert = uiHelpers.closeCustomAlert;
```

### 3. **Remove inline scripts** yang konflik
HAPUS semua `<script>` inline di blade yang define:
- window.customAlert
- window.customConfirm  
- window.handleAction
- handlePrint, handleAppDept, handleAppCEO

---

## 🧪 TEST:
1. Hard refresh: `Ctrl + Shift + R`
2. Console check: `window.MaterialReceived` harus ada
3. Click any button → harus respond (atau toast message)

---

## 📝 TOTAL EXPORTS: 26 Functions

**Row Ops:** selectRow, toggleDetails, toggleActionDropdown, editSelectedRow

**Doc Ops:** handleAction, viewDocument, editDocument, deleteDocument, printDocument, approveDept, showTransactionLog

**Form Ops:** handleSave, handleCancel, handleBack (with stubs)

**Modal Ops:** openItemPOPRLookup, closeItemPOPRLookup, filterItemPOPR (with stubs)

**UI:** customAlert, customConfirm, closeCustomAlert, showToast

**Dropdown:** toggleReceivedDocTypeDropdown, selectReceivedDocumentType

**Lookup:** selectItemFromLookup, selectSupplierFromLookup, selectPeriod

---

✅ **DONE!** Refresh browser dan test.
