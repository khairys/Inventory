# ANALISIS MENDALAM: Stock RM Modal Issue

## MASALAH

### Yang Diharapkan (PencarianInternship.txt):
- Total items: **448 items**
- StockPack: **SEMUA 1.00**
- StockContent: **Nilai nyata** (1.00, 2.00, 81.00, 184.00, dll)
- **TIDAK ADA** nilai 99999999
- Filter: Hanya items dengan **stock > 0**

### Yang Saat Ini Ditampilkan (Web App):
- Total items: **7,516 items**
- StockPack: **SEMUA 99999999**
- StockContent: **SEMUA 99999999**
- Menampilkan **catalog items**, bukan stock aktual

---

## ROOT CAUSE ANALYSIS

### SP_Cari_StockRM Logic (dari fungsidb.txt):

```sql
IF @nSeriesNum in(273,235,247,243)
BEGIN
    -- BRANCH 1: CATALOG MODE
    SELECT 
        cast(99999999 as int) as StockPack,  -- ❌ HARDCODED 99999999
        cast(99999999 as int) as StockContent -- ❌ HARDCODED 99999999
    FROM FA_ItemMasterData
    -- Returns ALL items as catalog (no stock filter)
END
ELSE IF @nSeriesNum in(275)
BEGIN
    -- BRANCH 2: RETUR MODE
    SELECT 
        CAST(1 AS NUMERIC(10,0)) as StockPack,  -- ✅ HARDCODED 1
        (calculated stock) as StockContent        -- ✅ Real calculation
    FROM FA_ItemMasterData
    WHERE StockContent > 0  -- ✅ Filter hanya stock > 0
END
ELSE
BEGIN
    -- BRANCH 3: NORMAL STOCK MODE
    SELECT 
        (calculated) as StockPack,     -- ✅ Real calculation
        (calculated) as StockContent    -- ✅ Real calculation
    FROM FA_ItemMasterData
    WHERE StockPack > 0 OR StockContent > 0  -- ✅ Filter stock > 0
END
```

### Web App Saat Ini:
```php
$series = $request->input('series', 235); // ❌ Default MEI = Series 235
```

- Series **235** masuk ke **BRANCH 1** (CATALOG MODE)
- Mengembalikan **SEMUA items** dengan **99999999**
- **TIDAK** ada filter stock > 0

---

## KESIMPULAN KRITIS

### PencarianInternship.txt Pattern:
1. **StockPack = 1.00** (bukan calculated, bukan 99999999)
2. **StockContent = Real values**
3. **Total 448 items** (bukan 7,516)
4. **ItemType = 1** (semua)
5. **ItemGroups**: 4, 8, 0, 3, 5, 6

### Pattern Match Analysis:
- **TIDAK MATCH** dengan Series 235 (7,516 items, semua 99999999)
- **TIDAK MATCH** dengan Series 275 (0 items di dev database)
- **TIDAK MATCH** dengan ELSE block (0 items di dev database)

### Kemungkinan Penyebab:
1. **Desktop app menggunakan SP/View BERBEDA**
2. **Desktop app menggunakan database PRODUCTION** dengan data transaksi berbeda
3. **Desktop app melakukan filter client-side** untuk items dengan stock > 0
4. **SP di database production** berbeda dengan yang di development

---

## SOLUSI

### Opsi 1: Filter di Backend (RECOMMENDED)
Filter items dengan StockPack atau StockContent = 99999999 di controller:

```php
// Filter out catalog items (99999999)
$stockItems = array_filter($stockItems, function($item) {
    return $item->StockPack < 99999999 && $item->StockContent < 99999999;
});
```

**Pro:**
- ✅ Menghilangkan "Unlimited" items
- ✅ Hanya tampilkan items dengan stock nyata
- ✅ Sesuai dengan desktop app behavior

**Cons:**
- ❌ Jika user BUTUH lihat catalog items untuk Series 235, tidak bisa
- ❌ Mungkin bukan solusi yang tepat untuk semua use case

### Opsi 2: Gunakan Series Berbeda
Ubah default series dari 235 ke series yang menggunakan ELSE block:

```php
$series = $request->input('series', 244); // atau series lain
```

**Pro:**
- ✅ Menggunakan calculated stock
- ✅ Otomatis filter stock > 0

**Cons:**
- ❌ Series 244 (IADJ) mungkin tidak sesuai untuk Material Issued
- ❌ Butuh data transaksi di database

### Opsi 3: Buat SP/View Baru (BEST PRACTICE)
Buat stored procedure baru yang khusus mengembalikan stock aktual:

```sql
CREATE PROCEDURE SP_Cari_StockRM_ActualOnly
AS
BEGIN
    -- Query yang mengembalikan hanya items dengan stock > 0
    -- StockPack = calculated atau 1
    -- StockContent = calculated
    -- WHERE StockContent > 0
END
```

**Pro:**
- ✅ Solusi paling clean dan maintainable
- ✅ Tidak mengubah SP existing
- ✅ Bisa disesuaikan dengan kebutuhan web app

**Cons:**
- ❌ Butuh akses ke database
- ❌ Butuh testing ulang

### Opsi 4: Conditional Logic Based on Series
Tambahkan logic di frontend/backend untuk handle berbeda per series:

```php
// For catalog series (235, 243, 247, 273): Show "Unlimited"
// For stock series (275, ELSE): Show real stock
```

**Pro:**
- ✅ Flexible
- ✅ Support multiple use cases

**Cons:**
- ❌ Complex logic
- ❌ Harder to maintain

---

## REKOMENDASI

### Immediate Fix (Opsi 1):
Tambahkan filter di `IssuedController.php`:

```php
// Filter out catalog items (99999999) - match desktop app behavior
$stockItems = array_filter($stockItems, function($item) {
    // Only show items with real stock (not catalog placeholders)
    return $item->StockPack < 99999999 && $item->StockContent < 99999999;
});

// Re-index array after filter
$stockItems = array_values($stockItems);
```

### Long-term Solution (Opsi 3):
1. Koordinasi dengan DBA untuk buat `SP_Cari_StockRM_ActualStock`
2. Update web app untuk gunakan SP baru
3. Testing dengan data production

---

## TESTING RESULTS

### Database Development:
- Series 235: 7,516 items (semua 99999999)
- Series 243: 7,516 items (semua 99999999)
- Series 247: 12,251 items (mixed)
- Series 273: 7,516 items (semua 99999999)
- Series 275: 0 items
- Series 244, 250, 1, 100: 0 items

### Desktop App (PencarianInternship.txt):
- Total: 448 items
- StockPack: ALL 1.00
- StockContent: Real values
- ItemType: ALL 1
- ItemGroups: 4 (221), 8 (153), 3 (47), 5 (21), 0 (2), 6 (1)

### Conclusion:
**Desktop app menggunakan logic atau database yang BERBEDA dengan web app development database.**
