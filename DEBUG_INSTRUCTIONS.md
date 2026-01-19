# CRITICAL DEBUGGING STEPS

## User: Masih tidak ada data yang muncul

Berdasarkan screenshot, modal terbuka tapi menampilkan "No stock data found".

## Penyebab Kemungkinan:

### 1. **Browser Cache Belum Clear** (PALING MUNGKIN!)
JavaScript lama masih ter-cache di browser.

### 2. **API Route/Permission Issue**
Backend tidak mengembalikan data karena permission atau route error.

### 3. **JavaScript Error**
Ada error di console yang prevent rendering.

---

## LANGKAH DEBUG (IKUTI URUTAN INI):

### STEP 1: HARD REFRESH BROWSER (WAJIB!)

**Windows:**
```
1. Tekan Ctrl+Shift+Delete
2. Pilih "Cached images and files"
3. Klik "Clear data"
4. TUTUP browser SEPENUHNYA
5. Buka browser lagi
6. Navigate ke Material Issued page
7. Tekan Ctrl+F5 (hard refresh)
```

**ATAU gunakan Incognito Mode:**
```
1. Buka Incognito/Private window (Ctrl+Shift+N)
2. Navigate ke http://localhost/IMAP (atau URL Anda)
3. Test di sana
```

---

### STEP 2: OPEN BROWSER CONSOLE (F12)

1. Buka halaman Material Issued
2. Tekan **F12**
3. Klik tab **Console**
4. Klik tombol "Add Stock" (yang buka modal)
5. **LIHAT OUTPUT DI CONSOLE:**

**Expected output (JIKA BENAR):**
```
=== Stock RM API Response ===
Success: true
Count: 438
Data length: 438
Data type: object
Is Array: true
First item: {Choice: "0", ItemCode: "ITM-ADP-5V2A", ...}
✅ Calling renderStockRMTable with 438 items

=== renderStockRMTable called ===
Data: Array(438)
Data length: 438
✅ Rendering 438 items
```

**BAD output (JIKA MASALAH):**
```
❌ No data condition triggered
Reason: success= true , data exists= true , length= 0
```
ATAU
```
Error: Failed to fetch
```

**SCREENSHOT console output dan kirim ke saya!**

---

### STEP 3: CHECK NETWORK TAB

Di DevTools (F12):
1. Klik tab **Network**
2. Filter: **XHR**
3. Klik tombol "Add Stock"
4. Cari request ke `/material-issued/stock-rm`
5. Klik request tersebut
6. Klik tab **Response**

**Expected response:**
```json
{
    "success": true,
    "count": 438,
    "data": [
        {
            "Choice": "0",
            "ItemCode": "ITM-ADP-5V2A",
            "ItemName": "Adaptor Ncomputing 5V-2A",
            "Brand": "--",
            "StockPack": "1",
            "UnitPack": "Pcs",
            "StockContent": "1.00",
            ...
        }
    ]
}
```

**BAD response:**
```json
{
    "success": false,
    "message": "Permission denied"
}
```
ATAU
```json
{
    "success": true,
    "count": 0,
    "data": []
}
```

**SCREENSHOT network response dan kirim ke saya!**

---

### STEP 4: TEST API DIRECTLY (Advanced)

Buka browser console (F12) dan paste script ini:

```javascript
fetch('/material-issued/stock-rm?search=', {
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
    }
})
.then(r => r.json())
.then(result => {
    console.log('=== MANUAL API TEST ===');
    console.log('Success:', result.success);
    console.log('Count:', result.count);
    console.log('Data length:', result.data?.length);
    if (result.data && result.data.length > 0) {
        console.log('✅ DATA EXISTS!');
        console.log('First item:', result.data[0]);
    } else {
        console.log('❌ NO DATA!');
        console.log('Full result:', result);
    }
});
```

---

## JIKA TETAP TIDAK MUNCUL:

### Opsi A: Check Laravel Log

File: `storage/logs/laravel.log`

Cari error terakhir:
```bash
tail -n 50 storage/logs/laravel.log
```

ATAU di Windows:
```powershell
Get-Content storage\logs\laravel.log -Tail 50
```

### Opsi B: Clear ALL Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
```

### Opsi C: Restart Web Server

```bash
# Jika pakai Laravel dev server
php artisan serve

# Jika pakai Laragon
Restart Laragon
```

---

## SUMMARY CHANGES MADE:

### 1. Backend (IssuedController.php)
✅ Using `SP_Cari_StockRM` with Series 275
✅ Returns 438 items
✅ Added debug logging

### 2. Frontend (material-issued.js)
✅ Fixed typo: `StokPack` → `StockPack`
✅ Fixed typo: `StokContent` → `StockContent`
✅ Added console.log debug output

### 3. Cache
✅ Cleared Laravel cache
❓ Browser cache NEEDS to be cleared by user!

---

## YANG PERLU USER LAKUKAN:

1. ✅ **CLEAR BROWSER CACHE** (Ctrl+Shift+Delete)
2. ✅ **HARD REFRESH** (Ctrl+F5)
3. ✅ **OPEN CONSOLE** (F12)
4. ✅ **SCREENSHOT console output**
5. ✅ **SCREENSHOT network response**
6. ✅ **KIRIM ke saya untuk analisa**

---

## EXPECTED FINAL RESULT:

Setelah clear cache dan refresh, modal harus menampilkan:

```
╔══════════════════════════════════════════════════════════════╗
║ Find dan choice Raw Material Item                            ║
╚══════════════════════════════════════════════════════════════╝

┌─────────────────────────────────────────────────────────────┐
│ Choice │ Item Code    │ Item Name          │ Stock Pack ... │
├─────────────────────────────────────────────────────────────┤
│   ☐    │ ITM-ADP-5V2A │ Adaptor Ncomputing │   1.00    ...  │
│   ☐    │ CA1          │ Adaptor Universal  │   1.00    ...  │
│   ☐    │ ITM-00004890 │ Air Compressor     │   1.00    ...  │
│  ...   │     ...      │        ...         │   ...     ...  │
│        │              │   (438 items)      │                │
└─────────────────────────────────────────────────────────────┘

Total Stock Pack: 438.00  |  Total Stock Content: XXXX.XX
Selected: 0 items
```

**JIKA MASIH TIDAK MUNCUL, KIRIM SCREENSHOT CONSOLE + NETWORK!**
