# Document Type Selection Feature - Material Issued

## 📋 Overview
Fitur ini menambahkan dropdown menu untuk memilih tipe dokumen ketika membuat Material Issued baru. Setiap tipe dokumen akan men-generate DocNo dengan series yang berbeda sesuai dengan kategorinya.

## ✨ Fitur yang Ditambahkan

### 1. **Dropdown Menu Document Types**
Ketika tombol "New" diklik, sistem akan menampilkan dropdown menu dengan 7 tipe dokumen:

1. 📦 **Penyerahan Barang Ke Gudang Lain (MEI)** - Series: 273
2. 🚚 **Pengiriman Antar Plant (SKI-SKC)** - Series: 274
3. ⚙️ **Pengeluaran Barang Untuk Proses (MEI)** - Series: 275
4. 📊 **Adjustment RM Stock OUT (MEI)** - Series: 276
5. 📋 **Pengeluaran Barang Non Pembelian** - Series: 277
6. 🏭 **Penyerahan Hasil Produksi (WIP/FG)** - Series: 278
7. ↩️ **Pengeluaran Barang (Retur/Dll)** - Series: 279

### 2. **Auto Generate DocNo by Type**
- Setiap tipe dokumen memiliki series number yang unik
- DocNo di-generate menggunakan stored procedure `SP_ZDocNumbering`
- Format DocNo otomatis disesuaikan dengan tipe yang dipilih

### 3. **Visual Indicator**
- Menampilkan indikator tipe dokumen yang dipilih di bagian atas form
- Animasi smooth saat dropdown muncul dan hilang
- Responsive design untuk mobile dan desktop

## 🔧 File yang Dimodifikasi

### 1. **Frontend (View)**
**File:** `resources/views/material/issued.blade.php`

**Perubahan:**
- Menambahkan container untuk dropdown di tombol "New" (mobile & desktop)
- Menambahkan route baru `materialIssuedGenerateDocNo`
- Menambahkan div `docTypeInfo` untuk menampilkan tipe dokumen yang dipilih

```html
<!-- Mobile -->
<div class="relative w-full" id="newButtonWrapper">
    <button onclick="toggleDocTypeDropdown()">New</button>
    <div id="docTypeDropdown" class="doc-type-dropdown hidden">
        <!-- Dropdown items -->
    </div>
</div>

<!-- Desktop -->
<div class="relative" id="newButtonWrapperDesktop">
    <button onclick="toggleDocTypeDropdown()">New</button>
    <div id="docTypeDropdownDesktop" class="doc-type-dropdown hidden">
        <!-- Dropdown items -->
    </div>
</div>
```

### 2. **JavaScript Logic**
**File:** `public/js/material-issued.js`

**Fungsi Baru:**
1. `documentTypes` - Array definisi tipe dokumen
2. `toggleDocTypeDropdown()` - Toggle tampilan dropdown
3. `closeDropdownOnClickOutside()` - Close dropdown saat klik di luar
4. `selectDocumentType(docTypeId)` - Handle pemilihan tipe dokumen
5. `openDetailWithDocType(docType)` - Buka form dengan tipe dokumen tertentu
6. `generateDocNoForType(docType)` - Generate DocNo sesuai tipe

**Modifikasi:**
- `openDetail()` - Sekarang menampilkan dropdown jika dipanggil tanpa parameter
- `clearFormData()` - Membersihkan info tipe dokumen

### 3. **CSS Styling**
**File:** `public/css/material-issued.css`

**Styles Baru:**
```css
.doc-type-dropdown - Container dropdown
.doc-type-item - Item dalam dropdown
.doc-type-item:hover - Hover effect
.doc-type-icon - Icon tipe dokumen
.doc-type-content - Konten teks
.doc-type-title - Judul tipe dokumen
.doc-type-code - Kode tipe dokumen
@keyframes dropdownSlideDown - Animasi slide down
```

### 4. **Backend (Controller)**
**File:** `app/Http/Controllers/Material/IssuedController.php`

**Fungsi yang Dimodifikasi:**
```php
public function generateDocNo(Request $request)
{
    // Mapping tipe dokumen ke series number
    $seriesMap = [
        'MEI' => 273,
        'SKI-SKC' => 274,
        'MEI-PROSES' => 275,
        'MEI-ADJ' => 276,
        'NON-PO' => 277,
        'WIP-FG' => 278,
        'RTR' => 279
    ];
    
    // Generate DocNo dengan series yang sesuai
    $series = $seriesMap[$docType] ?? 273;
    
    // Call stored procedure
    DB::selectOne("EXEC SP_ZDocNumbering ?, ?", [$date, $series]);
}
```

## 🚀 Cara Penggunaan

1. **Buka halaman Material Issued**
2. **Klik tombol "New"**
3. **Pilih tipe dokumen dari dropdown** (contoh: "Pengiriman Antar Plant (SKI-SKC)")
4. **System akan:**
   - Membuka form detail
   - Generate DocNo dengan series yang sesuai
   - Menampilkan indikator tipe dokumen yang dipilih
5. **Isi data form** seperti biasa
6. **Save** dokumen

## 📱 Responsive Design

### Mobile (< 768px)
- Dropdown full width
- Item dengan padding yang lebih besar untuk kemudahan touch
- Layout vertikal yang optimal

### Desktop (≥ 768px)
- Dropdown dengan min-width 350px
- Animasi smooth slide down
- Hover effect yang jelas

## 🔍 Technical Details

### Document Type Structure
```javascript
{
    id: 'SKI-SKC',              // Unique identifier
    name: 'Pengiriman Antar...', // Display name
    code: 'SKI-SKC',            // Code untuk API
    icon: '🚚'                  // Icon emoji
}
```

### API Endpoint
```
GET /material/issued/generate-docno?type={code}&date={date}

Response:
{
    "success": true,
    "docNo": "SKI-20260114-0001",
    "docNum": 1,
    "uniqueId": "...",
    "type": "SKI-SKC",
    "series": 274
}
```

## ⚠️ Notes

1. **Series Numbers** dapat disesuaikan di `IssuedController.php` sesuai konfigurasi database
2. **Stored Procedure** `SP_ZDocNumbering` harus sudah tersedia di database
3. **Icon emoji** dapat diganti dengan icon SVG jika diperlukan
4. **Backward Compatibility** dijaga - klik dari list dokumen masih berfungsi normal

## 🎨 UI/UX Improvements

- **Animasi smooth** saat dropdown muncul
- **Hover effect** yang jelas untuk setiap item
- **Border kiri berwarna** saat hover untuk visual feedback
- **Icon emoji** untuk memudahkan identifikasi
- **Close on click outside** untuk UX yang lebih baik
- **Loading state** saat generate DocNo

## 🐛 Error Handling

- Jika generate DocNo gagal, akan menampilkan alert error
- Jika tipe dokumen tidak ditemukan, akan menampilkan pesan error
- Network error ditangani dengan proper error message

---

**Developed:** January 14, 2026  
**Feature:** Document Type Selection for Material Issued  
**Version:** 1.0
