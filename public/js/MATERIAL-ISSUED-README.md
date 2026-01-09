# Material Issued - File Organization

## 📁 Struktur File

### CSS Styles
**Lokasi:** `public/css/material-issued.css` (884 lines)

Berisi semua custom styling untuk halaman Material Issued:
- Layout dan viewport configuration
- Sidebar dan navigation styles
- Button styles (btn-icon-table, delete-btn)
- Table styles (table-input, scrollbar customization)
- Modal styles (body.modal-open)
- Responsive design breakpoints
- Note item styles

### JavaScript Functions
**Lokasi:** `public/js/material-issued.js` (1221 lines)

Berisi semua fungsi JavaScript untuk Material Issued:

#### Alert System
- `customAlert()` - Tampilkan alert custom
- `customConfirm()` - Tampilkan confirmation dialog
- `closeCustomAlert()` - Tutup alert/confirm

#### Search & Filter
- `filterByDate()` - Filter data berdasarkan tanggal
- `doSearch()` - Trigger pencarian
- `filterCustomers()`, `filterVehicles()`, `filterDrivers()`, `filterItems()` - Filter modal data

#### Data Loading
- `loadDepartments()` - Load data departemen
- `loadShipToData()` - Load data customer
- `loadVehicleData()` - Load data kendaraan
- `loadDriverData()` - Load data driver
- `loadDocumentData()` - Load detail dokumen

#### Navigation
- `openDetail()` - Buka form detail/edit
- `closeDetail()` - Tutup form detail
- `setNewMode()` - Set form ke mode new document
- `setViewMode()` - Set form ke mode view document

#### Form Handling
- `captureFormData()` - Simpan state form
- `checkFormChanged()` - Cek apakah form berubah
- `markFormChanged()` - Tandai form sudah berubah
- `handleBack()`, `handleSave()`, `handleCancel()` - Handler tombol form

#### Table Operations
- `addNewRow()` - Tambah baris baru
- `deleteRow()` - Hapus baris
- `addSelectedItems()` - Tambah item yang dipilih
- `toggleDetail()` - Toggle expand/collapse detail row
- `sortTable()`, `sortVehicleTable()`, `sortDriverTable()`, `sortItemTable()`, `sortDetailTable()` - Sorting columns

#### Modal Lookups
- `openCustomerLookup()`, `closeCustomerLookup()`, `selectCustomer()` - Customer lookup
- `openVehicleLookup()`, `closeVehicleLookup()`, `selectVehicle()` - Vehicle lookup
- `openDriverLookup()`, `closeDriverLookup()`, `selectDriver()` - Driver lookup
- `openItemLookup()`, `closeItemLookup()` - Item lookup
- `choiceAllItems()`, `updateSelectedCount()` - Item selection

#### Notes Management
- `handleRemarkEnter()` - Handle Enter key pada textarea
- `addRemarkNote()` - Tambah catatan dari remark
- `addNoteToList()` - Tambah note ke list
- `removeNote()` - Hapus note

### Blade Template
**Lokasi:** `resources/views/material/issued.blade.php` (1835 lines)

Hanya berisi:
- HTML structure
- Blade directives ({{ }}, @include, @foreach, dll)
- Link ke CSS eksternal: `<link rel="stylesheet" href="{{ asset('css/material-issued.css') }}">`
- Link ke JS eksternal: `<script src="{{ asset('js/material-issued.js') }}"></script>`
- Configuration untuk Laravel routes: `window.APP_ROUTES = {...}`

## 🔧 Debugging Guide

### 1. Debugging CSS Issues
File: `public/css/material-issued.css`
- Gunakan Chrome DevTools > Elements > Styles
- Search class name (e.g., `btn-icon-table`, `table-input`)
- Edit langsung di file CSS, refresh browser dengan Ctrl+F5

### 2. Debugging JavaScript Issues
File: `public/js/material-issued.js`
- Buka Chrome DevTools > Console untuk melihat error
- Gunakan breakpoint di Sources tab
- console.log() sudah ada di berbagai fungsi penting
- Fungsi yang sering bermasalah:
  - `loadDepartments()` - Line ~73
  - `loadDocumentData()` - Line ~247
  - `toggleDetail()` - Line ~1052

### 3. Debugging Blade Template
File: `resources/views/material/issued.blade.php`
- Jika tampilan tidak muncul, cek: `php artisan view:clear`
- Cek error di Laravel log: `storage/logs/laravel.log`
- Pastikan route sudah benar di `window.APP_ROUTES`

## 🌐 Laravel Routes Configuration

Routes didefinisikan di blade template sebagai global variable:

```javascript
window.APP_ROUTES = {
    materialIssuedIndex: '{{ route("material.issued.index") }}',
    materialIssuedDepartments: '/material/issued/departments',
    materialIssuedShipTo: '/material/issued/shipto',
    materialIssuedVehicles: '/material/issued/vehicles',
    materialIssuedDrivers: '/material/issued/drivers',
    materialIssuedDetailItems: '/material/issued/detail-items',
    materialIssuedShow: '/material/issued'
};
```

Digunakan di JavaScript:
```javascript
window.location.href = window.APP_ROUTES.materialIssuedIndex + '?' + params.toString();
```

## 📝 Commit History

- **f6f0e44** - Separate CSS and JavaScript into external files for Material Issued
- **a060638** - Improve Detail Items table styling to match reference design
- **420a7d0** - Hide Filter & Search section in edit mode
- **55846f5** - Remove duplicate code and standardize icons

## ✅ Verifikasi

Setelah perubahan, pastikan:
1. ✓ CSS link ada di blade: `<link rel="stylesheet" href="{{ asset('css/material-issued.css') }}">`
2. ✓ JS link ada di blade: `<script src="{{ asset('js/material-issued.js') }}"></script>`
3. ✓ APP_ROUTES configuration ada di blade
4. ✓ Tidak ada inline `<style>` atau `<script>` lagi di blade
5. ✓ Clear view cache: `php artisan view:clear`
6. ✓ Test semua fungsi masih bekerja (filter, modal, CRUD)
