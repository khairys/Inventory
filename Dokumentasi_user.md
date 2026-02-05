# 📘 PANDUAN PENGGUNA SISTEM IMAP
## Inventory Management Application Project - MEI

**Versi:** 1.0  
**Tanggal:** Februari 2026  
**Sistem:** IMAP - IM MEI (Inventory Management)

---

## 📑 DAFTAR ISI

1. [Pengenalan Sistem](#1-pengenalan-sistem)
2. [Cara Login](#2-cara-login)
3. [Dashboard](#3-dashboard)
4. [Material Received (Penerimaan Material)](#4-material-received-penerimaan-material)
5. [Material Issued (Pengeluaran Material)](#5-material-issued-pengeluaran-material)
6. [Material Stock (Monitoring Stok)](#6-material-stock-monitoring-stok)


---

## 1. PENGENALAN SISTEM

### Apa itu IMAP?

**IMAP (Inventory Management Application Project)** adalah sistem manajemen inventori berbasis web yang dirancang untuk mengelola pergerakan material di lingkungan MEI. Sistem ini membantu Anda:

- ✅ Mencatat penerimaan material dari supplier atau departemen lain
- ✅ Mengelola pengeluaran material ke departemen atau project
- ✅ Monitoring stok material secara real-time
- ✅ Tracking approval dan history transaksi
- ✅ Generate laporan dan export data ke Excel

### Siapa yang Menggunakan Sistem Ini?

- **Staff Warehouse:** Mencatat penerimaan dan pengeluaran material
- **Supervisor:** Menyetujui transaksi material
- **Manager:** Monitoring stok dan analisis pergerakan material
- **Purchasing:** Tracking penerimaan material dari PO

### Persyaratan Sistem

- **Browser:** Chrome, Firefox, Edge (versi terbaru)
- **Koneksi Internet:** Diperlukan untuk akses sistem
- **Resolusi Layar:** Minimum 1024x768 (Responsive untuk mobile & tablet)

---

## 2. CARA LOGIN

### Langkah-langkah Login:

1. **Buka Browser**
   - Ketik alamat: `http://[alamat-server]/IMAP`
   - Atau klik shortcut yang disediakan

2. **Halaman Login**
   - Masukkan **Username** Anda (max 10 karakter)
   - Masukkan **Password** Anda (max 10 karakter)
   - Klik tombol **LOGIN**

3. **Jika Login Berhasil**
   - Anda akan diarahkan ke halaman Dashboard
   - Nama Anda akan muncul di pojok kanan atas

4. **Jika Login Gagal**
   - Periksa kembali username dan password
   - Pastikan CAPS LOCK tidak aktif
   - Hubungi IT Support jika lupa password


## 3. DASHBOARD

### Tampilan Dashboard

Setelah login, Anda akan melihat Dashboard utama yang menampilkan:

#### 3.1. Approval List Dokumen IN

**Fungsi:** Menampilkan daftar dokumen penerimaan yang menunggu persetujuan Anda.

**Informasi yang Ditampilkan:**
- Nomor Dokumen (Doc No)
- Jenis Dokumen (Doc Series)
- Referensi Dokumen
- Departemen Pengirim (From Dept)
- Departemen Penerima (To Dept)
- Pembuat Dokumen (Created By)
- Tanggal Dibuat (Created Date)
- Jatuh Tempo Pembayaran (Payment Due)
- Status Dokumen

**Status Dokumen:**
- 🟢 **Open Data** - Dokumen baru, belum diproses
- 🔵 **Dept Verified** - Sudah diverifikasi departemen

**Cara Menggunakan:**
1. Klik pada baris dokumen untuk melihat detail
2. Klik tombol **View Detail** untuk membuka halaman Material Received
3. Lakukan approval jika Anda memiliki hak akses

#### 3.2. Low Stock Items (Barang Stok Rendah)

**Fungsi:** Alert untuk barang-barang yang stoknya di bawah minimum.

**Informasi yang Ditampilkan:**
- Kode Barang (Item Code)
- Nama Barang (Item Name)
- Stok Saat Ini (Current Stock)
- Stok Minimum (Min Stock)
- Persentase Stok (%)
- Status Indikator (warna bar)

**Indikator Warna:**
- 🔴 **Merah (0-50%):** Stok sangat rendah - segera order
- 🟡 **Kuning (51-80%):** Stok rendah - perlu perhatian
- 🟢 **Hijau (81-100%):** Stok mencukupi

**Tindakan yang Perlu Dilakukan:**
- Segera buat Purchase Request (PR) untuk item dengan stok rendah
- Koordinasi dengan Purchasing Department
- Cek stock card untuk analisis lebih detail

#### 3.3. Most Issued Items (Barang Paling Banyak Keluar)

**Fungsi:** Menampilkan 10 barang yang paling banyak dikeluarkan dalam periode berjalan.

**Informasi yang Ditampilkan:**
- Kode Barang
- Nama Barang
- Total Quantity Keluar
- Jumlah Transaksi
- Persentase dari Total

**Kegunaan:**
- Identifikasi barang fast-moving
- Perencanaan stok untuk bulan depan
- Analisis pola konsumsi material

### Navigasi dari Dashboard

Gunakan **Sidebar Menu** di sebelah kiri untuk mengakses:
- 🏠 **Dashboard** - Kembali ke halaman utama
- 📥 **Material Received** - Kelola penerimaan material
- 📤 **Material Issued** - Kelola pengeluaran material
- 📊 **Material Stock** - Monitoring stok material

---

## 4. MATERIAL RECEIVED (Penerimaan Material)

### 4.1. Pengenalan Material Received

**Module ID:** 83  
**Fungsi:** Mencatat penerimaan material dari supplier eksternal atau transfer antar departemen internal.

**Jenis Dokumen Received:**
- **RMIN** - Penerimaan dari supplier (Purchase Order)
- **TRIN** - Transfer masuk dari departemen lain
- **RTRN** - Return material masuk
- **Dan lain-lain** (sesuai konfigurasi perusahaan)

### 4.2. Tampilan Utama

#### Filter dan Pencarian

**Filter Periode:**
- Pilih periode (bulan/tahun) dari dropdown
- Default: Periode berjalan (current month)
- Klik **Filter** untuk menerapkan

**Filter Tanggal:**
- Date From: Tanggal awal pencarian
- Date To: Tanggal akhir pencarian
- Default: 1 bulan terakhir

**Search Box:**
- Ketik keyword: nomor dokumen, supplier, atau keterangan
- Pencarian real-time saat Anda mengetik
- Support pencarian partial match

**Tombol Aksi:**
- 🔄 **Refresh** - Reload data terbaru
- 📊 **Export to Excel** - Export semua data ke file Excel
- ➕ **New Document** - Buat dokumen received baru

#### Tabel Grid Dokumen

**Kolom yang Ditampilkan:**
1. **No** - Nomor urut
2. **Doc No** - Nomor dokumen unik
3. **Doc Series** - Jenis dokumen (RMIN, TRIN, dll)
4. **Doc Reference** - Referensi dokumen (PO No, dll)
5. **Supplier** - Nama supplier atau departemen pengirim
6. **Doc Date** - Tanggal dokumen
7. **Posting Date** - Tanggal posting
8. **Periode** - Periode akuntansi (YYYYMM)
9. **Payment Due** - Jatuh tempo pembayaran
10. **Status** - Status approval dokumen
11. **Action** - Tombol aksi (View/Edit/Delete)

**Status Dokumen:**
- 🟢 **Open Data** - Baru dibuat, bisa diedit
- 🔵 **Dept Verified** - Sudah di-approve dept
- 🟡 **Waiting Approval** - Menunggu approval level berikutnya
- ✅ **Completed** - Selesai, sudah final

### 4.3. Membuat Dokumen Received Baru

#### Langkah 1: Inisialisasi Dokumen

1. Klik tombol **New Document** (➕)
2. Modal "Create New Document" akan muncul
3. **Pilih Document Series:**
   - RMIN - Untuk penerimaan dari supplier
   - TRIN - Untuk transfer masuk internal
   - RTRN - Untuk return material
4. Klik **Next**

#### Langkah 2: Pilih Metode Input

**Pilihan:**

**A. Manual Entry (Input Manual)**
- Untuk dokumen tanpa referensi PO/PR
- Anda input item satu per satu
- Cocok untuk: emergency receipt, small quantity

**B. Import from PO/PR**
- Import langsung dari Purchase Order atau Purchase Request
- System akan pull data item dari PO/PR
- Cocok untuk: penerimaan regular dari supplier

**Cara Import dari PO/PR:**
1. Pilih **Import from PO/PR**
2. Search PO/PR:
   - Ketik nomor PO/PR atau nama supplier
   - Pilih dari hasil pencarian
3. Sistem akan menampilkan items dari PO/PR
4. Centang items yang akan di-receive
5. Klik **Import Selected Items**

#### Langkah 3: Isi Header Dokumen

**Field yang Wajib Diisi:**

1. **Document Date** ⚠️ *Required*
   - Tanggal penerimaan material
   - Default: Hari ini
   - Format: DD/MM/YYYY

2. **Document Series** ⚠️ *Required*
   - Sudah terpilih dari langkah 1
   - Tidak bisa diubah setelah generate doc no

3. **Supplier/Department** ⚠️ *Required*
   - Jika dari supplier: Pilih dari master supplier
   - Jika dari dept: Pilih dari master department
   - Gunakan search box untuk mencari cepat

4. **Document Reference**
   - Nomor PO, Surat Jalan, atau referensi lain
   - Optional tapi sangat direkomendasikan

5. **Posting Date** ⚠️ *Required*
   - Tanggal posting ke accounting
   - Default: Sama dengan document date
   - Harus dalam periode yang terbuka

6. **Periode** ⚠️ *Required*
   - Format: YYYYMM (contoh: 202602)
   - Auto-generate dari posting date
   - Pastikan periode belum di-close

7. **Payment Due Date**
   - Jatuh tempo pembayaran (untuk supplier)
   - Optional untuk internal transfer
   - Format: DD/MM/YYYY

8. **Remarks/Notes**
   - Catatan tambahan
   - Max 500 karakter
   - Optional

**Tombol Generate Document Number:**
- Klik **Generate Doc No** setelah isi doc date dan series
- Sistem akan generate nomor otomatis
- Format: [SERIES]-[YYYY]-[NNNN] (contoh: RMIN-2026-0001)

#### Langkah 4: Input Items (Detail Barang)

**Cara Menambah Item:**

1. **Klik tombol Add Item (➕)**
2. **Search Item:**
   - Ketik kode atau nama barang
   - Pilih dari hasil pencarian
   - Sistem akan tampilkan info item (nama, unit, stok)

3. **Isi Detail Item:**
   
   **A. Quantity** ⚠️ *Required*
   - Jumlah yang diterima
   - Harus > 0
   - Perhatikan unit satuan

   **B. Unit of Measure** ⚠️ *Required*
   - Satuan barang (PCS, KG, M, dll)
   - Default: Unit dari master item
   - Bisa diubah jika perlu konversi

   **C. Price (Harga)** ⚠️ *Required untuk supplier*
   - Harga per unit
   - Dalam currency default (IDR)
   - Optional untuk internal transfer

   **D. Amount (Total)**
   - Auto-calculate: Qty × Price
   - Read-only
   - Format: Rp xxx,xxx

   **E. Warehouse/Location**
   - Lokasi penyimpanan
   - Default: Warehouse utama dept
   - Bisa dipilih dari dropdown

   **F. Batch/Lot Number**
   - Nomor batch (untuk item yang perlu tracking)
   - Optional
   - Max 50 karakter

   **G. Expiry Date**
   - Tanggal kadaluarsa (untuk consumable/chemical)
   - Optional
   - Format: DD/MM/YYYY

   **H. Notes per Item**
   - Catatan khusus untuk item ini
   - Optional
   - Max 200 karakter

4. **Klik Save Item**

**Mengedit Item:**
- Klik icon ✏️ (Edit) pada baris item
- Ubah data yang diperlukan
- Klik Save

**Menghapus Item:**
- Klik icon 🗑️ (Delete) pada baris item
- Konfirmasi penghapusan
- Item akan dihapus dari list

**Tips:**
- Gunakan TAB atau ENTER untuk navigasi cepat antar field
- Copy-paste data dari Excel didukung untuk quantity
- Minimal 1 item harus diinput sebelum save dokumen

#### Langkah 5: Review dan Save

**Sebelum Save, Pastikan:**
- ✅ Semua field required sudah diisi
- ✅ Minimal ada 1 item
- ✅ Total amount sudah benar
- ✅ Supplier/Department sudah tepat
- ✅ Periode masih open

**Tombol Save:**
1. **Save as Draft**
   - Simpan dokumen dengan status "Open Data"
   - Bisa diedit kembali
   - Belum mempengaruhi stok

2. **Save and Submit**
   - Simpan dan langsung submit untuk approval
   - Status berubah menjadi "Waiting Approval"
   - Tidak bisa diedit lagi (kecuali di-reject)

**Setelah Save:**
- Sistem akan tampilkan notifikasi sukses
- Dokumen akan muncul di grid list
- Anda bisa print atau export dokumen

### 4.4. Melihat dan Edit Dokumen

#### Membuka Dokumen:

**Cara 1: Dari Grid List**
- Klik pada baris dokumen
- Atau klik tombol 👁️ (View) di kolom Action

**Cara 2: Search Doc No**
- Ketik nomor dokumen di search box
- Klik hasil pencarian

#### Mode View vs Edit:

**Mode View (Read-Only):**
- Untuk dokumen yang sudah di-approve
- Untuk dokumen buatan user lain (jika tidak punya hak edit)
- Semua field disabled/read-only
- Hanya bisa print atau export

**Mode Edit:**
- Untuk dokumen status "Open Data"
- Untuk dokumen yang Anda buat sendiri
- Semua field bisa diubah
- Bisa tambah/edit/hapus items

#### Edit Dokumen:

1. Buka dokumen dalam mode edit
2. Ubah field yang diperlukan
3. Edit items jika perlu:
   - Edit quantity, price, dll
   - Tambah item baru
   - Hapus item yang salah
4. Klik **Update Document**
5. Konfirmasi perubahan

**Perhatian:**
- ⚠️ Dokumen yang sudah di-approve tidak bisa diedit
- ⚠️ Perubahan periode atau doc series akan generate doc no baru
- ⚠️ Edit dokumen akan tercatat di transaction log

### 4.5. Approval Dokumen

#### Proses Approval:

**Level Approval:**
1. **Dept Approval** - Oleh Supervisor/Head Dept
2. **Finance Approval** - Oleh Finance Team (jika ada nilai)
3. **Management Approval** - Oleh Manager (untuk nilai besar)

#### Cara Approve Dokumen:

**Langkah:**
1. Buka dokumen yang perlu di-approve
2. Review semua detail:
   - Header information
   - Items dan quantity
   - Price dan total amount
3. Klik tombol **Approve** di bagian atas
4. Masukkan catatan approval (optional)
5. Klik **Confirm Approval**

**Setelah Approve:**
- Status dokumen berubah
- Stok akan terupdate (jika final approval)
- Email notification terkirim (jika diaktifkan)
- Dokumen muncul di dashboard approver berikutnya

#### Reject Dokumen:

**Jika menemukan kesalahan:**
1. Klik tombol **Reject**
2. **Wajib** isi alasan reject
3. Klik **Confirm Reject**

**Setelah Reject:**
- Dokumen kembali ke pembuat
- Status: "Rejected"
- Pembuat bisa edit dan re-submit
- History reject tersimpan di log

### 4.6. Export dan Print

#### Export to Excel (Summary):

**Cara:**
1. Atur filter periode/tanggal sesuai kebutuhan
2. Klik tombol **Export to Excel** di toolbar
3. File akan otomatis download

**Isi File Excel:**
- Summary semua dokumen dalam periode
- Format: Excel (.xlsx)
- Sheet: List of Material Received
- Columns: Semua kolom yang tampil di grid

**Kegunaan:**
- Laporan bulanan ke management
- Reconciliation dengan accounting
- Backup data

#### Export Detail Dokumen:

**Cara:**
1. Buka dokumen yang ingin di-export
2. Klik tombol **Export Detail** di toolbar dokumen
3. File akan download dengan format: `Material_Received_Detail_[DocNo]_[DateTime].xlsx`

**Isi File Excel:**
- Sheet 1: Header Information
- Sheet 2: Item Details
- Lengkap dengan:
  - Item code, name
  - Quantity, unit
  - Price, amount
  - Warehouse, batch, expiry
  - Totals dan summary

#### Print Dokumen:

**Cara:**
1. Buka dokumen yang ingin di-print
2. Klik tombol **Print** (🖨️)
3. Print preview akan muncul
4. Pilih printer dan setting
5. Klik Print

**Format Print:**
- Layout: A4 Portrait
- Sections:
  - Header dengan logo perusahaan
  - Document information
  - Supplier/Department info
  - Table items dengan columns
  - Totals
  - Signature boxes (Prepared By, Checked By, Approved By)
- Footer: Page number, print date/time

**Tips:**
- Print preview untuk cek sebelum print fisik
- Print to PDF untuk simpan soft copy
- Include barcode doc no untuk tracking

### 4.7. Transaction Log & History

#### Melihat History Dokumen:

**Cara:**
1. Buka dokumen
2. Klik tombol **Transaction Log** (📜)
3. Modal history akan muncul

**Informasi yang Ditampilkan:**
- **Timestamp** - Tanggal dan waktu aksi
- **User** - User yang melakukan aksi
- **Action** - Jenis aksi:
  - Created - Dokumen dibuat
  - Updated - Dokumen diubah
  - Submitted - Submit untuk approval
  - Approved - Di-approve
  - Rejected - Di-reject
  - Printed - Di-print
  - Deleted - Dihapus (soft delete)
- **Changes** - Detail perubahan (field apa yang diubah)
- **Notes** - Catatan dari user
- **IP Address** - IP komputer user

**Kegunaan:**
- Audit trail
- Tracking siapa yang approve/reject
- Investigasi jika ada masalah
- Compliance dan dokumentasi

#### Approval History:

**Melihat Approval Flow:**
1. Buka dokumen
2. Klik tab **Approval History**
3. Lihat timeline approval:
   - Level approval
   - Approver name
   - Approval date/time
   - Status (Approved/Rejected/Pending)
   - Comments dari approver

**Visual Timeline:**
- ✅ Green: Approved
- ❌ Red: Rejected
- ⏳ Yellow: Pending/Waiting
- Garis connecting: Flow sequence

### 4.8. Period Management

#### Fungsi Period:

Period adalah periode akuntansi (bulan/tahun) untuk posting transaksi.
- Format: YYYYMM (contoh: 202602 = Februari 2026)
- Setiap transaksi harus punya periode
- Periode bisa di-close untuk mencegah transaksi backdated

#### Melihat Status Periode:

**Cara:**
1. Klik menu **Period Management** di toolbar
2. Tabel periode akan muncul

**Kolom:**
- **Period** - Kode periode (YYYYMM)
- **Period Name** - Nama periode (MMM YYYY)
- **Date From** - Tanggal mulai
- **Date To** - Tanggal akhir
- **Status** - Open/Closed
- **Closed By** - User yang close
- **Closed Date** - Tanggal closing

**Status:**
- 🟢 **Open** - Bisa input/edit transaksi
- 🔴 **Closed** - Tidak bisa input/edit (final)

#### Open/Close Periode:

**⚠️ Hanya untuk Finance/Administrator**

**Close Period:**
1. Pilih periode yang akan di-close
2. Klik **Close Period**
3. Konfirmasi:
   - "Are you sure? Semua transaksi dalam periode ini akan di-freeze"
4. Masukkan password konfirmasi
5. Klik **Confirm Close**

**Effect Closing:**
- Tidak bisa buat dokumen baru di periode tersebut
- Tidak bisa edit dokumen existing
- Data menjadi final untuk reporting

**Re-open Period:**
1. Pilih periode yang closed
2. Klik **Re-open Period**
3. Masukkan alasan re-open
4. Approval dari manager diperlukan
5. Periode kembali open

**Best Practice:**
- Close periode setelah month-end closing
- Pastikan semua transaksi sudah complete
- Coordinate dengan accounting sebelum close
- Dokumentasikan alasan jika re-open

---

## 5. MATERIAL ISSUED (Pengeluaran Material)

### 5.1. Pengenalan Material Issued

**Module ID:** 84  
**Fungsi:** Mencatat pengeluaran material dari warehouse ke departemen, project, atau customer.

**Jenis Dokumen Issued:**
- **MOUT** - Material Out regular ke departemen
- **TROUT** - Transfer keluar ke warehouse lain
- **WOUT** - Work Order Issue ke production
- **Dan lain-lain** (sesuai konfigurasi)

**Kegunaan:**
- Tracking konsumsi material per departemen
- Cost allocation per project
- Stock reduction
- Delivery scheduling

### 5.2. Tampilan Utama

Mirip dengan Material Received, dengan perbedaan:

**Kolom Spesifik Material Issued:**
- **From Dept** - Departemen pengirim (warehouse)
- **To Dept** - Departemen penerima
- **Ship To** - Alamat tujuan pengiriman
- **Vehicle** - Nomor kendaraan pengiriman
- **Driver** - Nama driver
- **Delivery Date** - Tanggal pengiriman

**Status Workflow:**
1. 🟢 **Open** - Draft, bisa diedit
2. 🔵 **Dept Verified** - Di-approve dept asal
3. 🟡 **Ready to Ship** - Siap dikirim
4. 🚚 **In Transit** - Dalam pengiriman
5. ✅ **Delivered** - Sudah diterima

### 5.3. Membuat Dokumen Issued

#### Langkah 1: Klik New Document

1. Klik tombol ➕ **New Document**
2. Pilih **Document Series** (MOUT, TROUT, dll)
3. Klik Next

#### Langkah 2: Isi Header

**Field Khusus Material Issued:**

1. **From Department** ⚠️ *Required*
   - Departemen pengirim (biasanya warehouse Anda)
   - Default: Department Anda saat login

2. **To Department** ⚠️ *Required*
   - Departemen penerima
   - Pilih dari dropdown
   - Search by name atau code

3. **Ship To** (Optional)
   - Alamat pengiriman lengkap
   - Autocomplete dari master ship-to
   - Bisa input manual jika alamat baru

4. **Vehicle & Driver** (Optional untuk delivery)
   - **Vehicle Plate No** - Nomor polisi kendaraan
   - **Driver Name** - Nama pengemudi
   - Search dari master atau input manual

5. **Delivery Date** (Optional)
   - Tanggal rencana/actual pengiriman
   - Default: Document date
   - Format: DD/MM/YYYY

6. **Request Reference**
   - Nomor permintaan material (Material Request)
   - Nomor Work Order
   - Atau referensi lainnya

7. **Document Date** ⚠️ *Required*
   - Tanggal pengeluaran
   - Default: Hari ini

8. **Posting Date & Periode** ⚠️ *Required*
   - Same as Material Received
   - Auto-generate dari doc date

9. **Remarks**
   - Tujuan penggunaan
   - Project name
   - Special instructions

#### Langkah 3: Tambah Items

**Cara Tambah Item:**

1. **Klik Add Item** (➕)

2. **Search dan Pilih Item:**
   - Ketik kode atau nama item
   - Hasil search menampilkan:
     - Item code & name
     - **Available Stock** - Stok yang bisa dikeluarkan ⚠️ PENTING
     - Unit
     - Warehouse location
   
3. **Isi Detail:**

   **A. Quantity Out** ⚠️ *Required*
   - Jumlah yang dikeluarkan
   - **Tidak boleh melebihi available stock** ⚠️
   - Validasi real-time:
     - ✅ Green: Stock cukup
     - ❌ Red: Stock tidak cukup (tidak bisa save)
   
   **B. Unit of Measure** ⚠️ *Required*
   - Satuan keluar
   - Default: Base unit item
   - Support multi-unit conversion
   
   **C. Price (Harga Keluar)**
   - Auto-fill dari harga terakhir/average
   - Bisa di-override jika perlu
   - Optional (tergantung setting)
   
   **D. Warehouse/Bin Location**
   - Lokasi pengambilan barang
   - Default: Primary warehouse
   - Dropdown list available locations
   
   **E. Batch/Lot Selection**
   - Untuk item dengan batch tracking
   - Pilih batch mana yang dikeluarkan
   - System tampilkan:
     - Batch number
     - Expiry date
     - Available qty per batch
   - FIFO method: Batch paling lama keluar duluan
   
   **F. Serial Numbers** (untuk serialized items)
   - Input serial number satu per satu
   - Atau scan barcode
   - Qty harus match jumlah serial numbers
   
   **G. Cost Center / Project Code** (optional)
   - Untuk cost allocation
   - Pilih dari master cost center
   - Wajib untuk beberapa departments

4. **Klik Save Item**

**Stock Check Real-Time:**
- Saat pilih item, sistem langsung cek stok
- Warning muncul jika stok tidak cukup
- Bisa lihat stock detail per warehouse
- Klik **View Stock Card** untuk detail

**Multiple Items:**
- Bisa tambah multiple items sekaligus
- Bulk add dari Excel template (jika diaktifkan)
- Copy dari issued document lain

#### Langkah 4: Review Total

**Summary Box:**
- Total Items: Jumlah jenis barang
- Total Quantity: Total qty keluar
- Total Amount: Total nilai (jika ada price)
- Weight (jika applicable)
- Volume (jika applicable)

**Validasi Sebelum Save:**
- ✅ Stock semua item cukup
- ✅ Department tujuan sudah benar
- ✅ Vehicle & driver (jika delivery)
- ✅ Periode masih open

#### Langkah 5: Save dan Process

**Opsi Save:**

1. **Save as Draft**
   - Status: Open
   - Stock belum berkurang
   - Bisa diedit lagi

2. **Save and Reserve**
   - Reserve stock untuk dokumen ini
   - Stock ter-reserve, tidak bisa dipakai dokumen lain
   - Status: Reserved

3. **Save and Issue**
   - Langsung keluarkan material
   - Stock langsung berkurang
   - Status: Issued
   - Generate picking slip

4. **Save and Submit for Approval**
   - Submit ke supervisor
   - Menunggu approval
   - Stock belum berkurang

**Setelah Save:**
- Print Delivery Order (DO)
- Print Picking Slip
- Print Labels (jika perlu)
- Email notification ke penerima

### 5.4. Stock Check dan Availability

#### View Stock Before Issue:

**Cara:**
1. Saat add item, klik **Check Stock**
2. Modal stock info muncul:

**Info Ditampilkan:**
- **On Hand Stock** - Total stok fisik
- **Reserved Stock** - Stok yang sudah di-reserve
- **Available Stock** - Stok yang bisa dikeluarkan
  - Formula: On Hand - Reserved - Safety Stock
- **On Order** - Stok dalam PO (belum datang)
- **Safety Stock** - Buffer stock minimum

**Per Warehouse:**
- Jika multi-warehouse, tampilkan breakdown per location
- Bisa transfer stock antar warehouse dulu jika perlu

**Per Batch:**
- List semua batch dengan qty dan expiry date
- Pilih batch yang akan dikeluarkan

#### Alternative Stock:

**Jika Stock Tidak Cukup:**

System akan suggest:
1. **Alternative Items** - Barang pengganti
2. **Substitute Items** - Barang equivalent
3. **Split Delivery** - Kirim parsial dulu
4. **Wait for PO** - Tunggu penerimaan

**Aksi:**
- Create Material Request (MR) untuk purchasing
- Partial issue dengan sisa backorder
- Use alternative item dengan approval

### 5.5. Delivery Process

#### Print Delivery Documents:

**Setelah issue material:**

1. **Delivery Order (DO)**
   - Dokumen utama pengiriman
   - Include:
     - Doc no, date
     - From/To address
     - Items list dengan qty
     - Vehicle & driver info
     - Signature boxes (pengirim, driver, penerima)
   - Print rangkap 3:
     - Original: Customer/Dept penerima
     - Copy 1: Driver
     - Copy 2: Warehouse file

2. **Picking Slip**
   - Untuk warehouse team
   - Urutan per bin location (untuk efficient picking)
   - Checklist untuk picker
   - Barcode untuk scan

3. **Packing List**
   - Detail packing per box/pallet
   - Weight dan dimension
   - Handling instructions

**Barcode/QR Code:**
- Setiap dokumen ada barcode
- Untuk tracking dan proof of delivery (POD)

#### Track Delivery:

**Update Status:**
1. **Ready to Ship** - Material sudah di-pick, siap kirim
2. **In Transit** - Material dalam perjalanan
3. **Delivered** - Sudah sampai tujuan

**Update Status (untuk driver/sender):**
1. Buka dokumen issued
2. Klik **Update Delivery Status**
3. Pilih status baru
4. Upload bukti (optional):
   - Photo material
   - Signature penerima
   - GPS location
5. Save

**Notification:**
- Email/SMS ke penerima saat status update
- Real-time tracking (jika GPS enabled)

#### Proof of Delivery (POD):

**Setelah Material Sampai:**

**Cara Upload POD:**
1. Buka dokumen issued
2. Tab **Proof of Delivery**
3. Upload:
   - Scan DO yang sudah ditanda-tangani
   - Photo material delivered
   - Signature digital penerima
4. Isi:
   - Nama penerima
   - Tanggal terima
   - Kondisi material
   - Remarks jika ada issue
5. Submit POD

**After POD Upload:**
- Status dokumen: Completed ✅
- Material sudah officially diterima
- Document bisa di-close

### 5.6. Return Material (Return In)

**Jika Material Di-Return:**

Material bisa di-return karena:
- Salah kirim
- Kelebihan
- Defect/cacat
- Tidak terpakai (sisa project)

**Cara Create Return Document:**

1. **Dari Dokumen Issued:**
   - Buka dokumen issued original
   - Klik **Create Return**
   - System auto-create return document dengan:
     - Doc series: RTRN (Return)
     - Reference: Nomor issued original
     - Items: Copy dari issued (bisa adjust qty)

2. **Input Return Details:**
   - Qty yang di-return
   - Alasan return (dropdown + remarks)
   - Kondisi material:
     - ✅ Good condition (masuk stok lagi)
     - ⚠️ Damaged (tidak masuk stok/scrap)
   - Photo bukti (jika damaged)

3. **Process Return:**
   - Save return document
   - Material masuk kembali ke stok (jika good condition)
   - Create credit note (jika perlu)

**Return Workflow:**
1. Dept penerima create return request
2. Warehouse approve/reject
3. Material dikirim kembali
4. QC check (jika perlu)
5. Stok di-update

### 5.7. Approval Material Issued

**Approval Flow:**

Berbeda dengan received, issued biasanya perlu approval dari:
1. **Requestor** - Yang minta material
2. **Warehouse Supervisor** - Yang approve pengeluaran
3. **Cost Center Owner** - Yang approve biaya (untuk expensive items)
4. **Manager** - Untuk qty besar atau restricted items

**Cara Approve:**
(Sama seperti Material Received - lihat bagian 4.5)

**Special Rules:**
- Restricted items perlu approval khusus
- Consignment items perlu approval supplier
- Export material perlu approval customs

---

## 6. MATERIAL STOCK (Monitoring Stok)

### 6.1. Pengenalan Material Stock

**Module ID:** 85  
**Fungsi:** Monitoring posisi stok material secara real-time, stock movement, dan analysis.

**Fitur Utama:**
- Real-time stock position
- Stock card per item
- Price history
- Stock movement analysis
- Min/Max stock alerts
- ABC analysis
- Stock aging report

### 6.2. Tampilan Utama

#### Filter Panel:

**Filter by Item Group:**
- All Groups
- Raw Material
- Packaging
- Consumable
- Spare Part
- Finished Goods
- dll (sesuai master)

**Filter by Warehouse:**
- All Warehouse
- Main Warehouse
- WH 2, WH 3, dll

**Filter by Stock Status:**
- All Stock
- Normal Stock
- Low Stock (below min)
- Over Stock (above max)
- Zero Stock
- Negative Stock (issue untuk investigasi!)

**Search Item:**
- By item code
- By item name
- By specification

#### Stock Grid:

**Kolom yang Ditampilkan:**

1. **Item Code** - Kode barang
2. **Item Name** - Nama barang
3. **Item Group** - Kelompok barang
4. **Unit** - Satuan
5. **Opening Stock** - Stok awal periode
6. **In Qty** - Total penerimaan
7. **Out Qty** - Total pengeluaran
8. **Adjustment** - Penyesuaian stok
9. **Ending Stock** - Stok akhir (current)
10. **Min Stock** - Stok minimum
11. **Max Stock** - Stok maximum
12. **Stock Status** - Indicator status:
    - 🔴 Below Min
    - 🟢 Normal
    - 🟡 Above Max
13. **Avg Price** - Harga rata-rata
14. **Stock Value** - Nilai stok (Qty × Avg Price)
15. **Last Movement** - Tanggal transaksi terakhir
16. **Action** - View details

**Color Coding:**
- 🔴 **Red row** - Low stock (action required)
- 🟢 **Green row** - Normal stock
- 🟡 **Yellow row** - Over stock
- ⚫ **Gray row** - Zero stock
- 🔵 **Blue row** - New item (first stock)

#### Summary Cards (Top):

**Card 1: Total Items**
- Jumlah jenis item
- Total SKU aktif

**Card 2: Total Stock Value**
- Total nilai semua stok
- Format: Rp xxx,xxx,xxx

**Card 3: Low Stock Items**
- Jumlah item dengan stok rendah
- Link ke filter low stock

**Card 4: Zero Stock Items**
- Jumlah item habis
- Alert indicator

### 6.3. Stock Card (Kartu Stok)

#### Membuka Stock Card:

**Cara:**
1. Klik pada item di grid
2. Atau klik icon 📋 **Stock Card** di kolom action

#### Informasi Stock Card:

**Header:**
- Item code & name
- Item group & specification
- Current stock
- Unit of measure
- Average price
- Stock value

**Stock Movement Table:**

Tampilkan semua transaksi yang mempengaruhi stok item ini:

**Kolom:**
1. **Date** - Tanggal transaksi
2. **Doc Type** - Jenis dokumen:
   - RMIN - Received
   - MOUT - Issued
   - SADJ - Stock Adjustment
   - OPNB - Opening Balance
3. **Doc No** - Nomor dokumen (clickable - buka dokumen)
4. **Reference** - Referensi (PO No, dll)
5. **Supplier/Department** - Dari/Ke siapa
6. **Qty In** - Jumlah masuk
7. **Qty Out** - Jumlah keluar
8. **Balance** - Saldo setelah transaksi
9. **Price** - Harga transaksi
10. **Amount** - Nilai transaksi
11. **User** - User yang input

**Running Balance:**
- Setiap baris menunjukkan balance setelah transaksi
- Urutan: Oldest to newest (FIFO)
- Bisa sort by date, doc type, dll

**Filter Stock Card:**
- Date range: Custom period
- Doc type: Specific transaction type
- Warehouse: Specific location

**Export Stock Card:**
- Export to Excel untuk analisis
- Include all transactions dalam periode

#### Stock Card Uses:

- **Audit stok** - Verifikasi setiap movement
- **Reconciliation** - Cocokkan dengan fisik
- **Analysis konsumsi** - Pattern usage
- **Investigation** - Cari transaksi tertentu
- **Reporting** - Ke management atau auditor

### 6.4. Price History

#### Membuka Price History:

**Cara:**
1. Dari stock card, klik tab **Price History**
2. Atau klik icon 💰 **Price History** dari grid

#### Informasi Price History:

**Chart:**
- Line chart: Price trend over time
- X-axis: Time (bulan)
- Y-axis: Price
- Visual trend: Naik/turun/stabil

**Price Table:**

**Kolom:**
1. **Date** - Tanggal perubahan harga
2. **Doc Type** - Jenis dokumen (RMIN, PINV, SADJ)
3. **Doc No** - Nomor dokumen
4. **Supplier** - Supplier (untuk received)
5. **Qty** - Quantity transaksi
6. **Price** - Harga per unit
7. **Currency** - Mata uang
8. **Exchange Rate** - Kurs (jika foreign currency)
9. **Price in IDR** - Harga dalam rupiah
10. **Change %** - Persentase perubahan dari harga sebelumnya
11. **Remarks** - Catatan

**Statistics:**
- **Lowest Price** - Harga terendah ever
- **Highest Price** - Harga tertinggi
- **Average Price** - Harga rata-rata
- **Current Price** - Harga terakhir
- **Last Change** - Perubahan terakhir (% dan tanggal)

**Filter:**
- Date range
- Supplier specific
- Exclude adjustment (hanya dari purchase)

#### Use Cases:

- **Price negotiation** - Benchmark dengan supplier
- **Budget planning** - Estimasi cost material
- **Variance analysis** - Analisa penyebab perubahan
- **Supplier evaluation** - Compare harga antar supplier



## GLOSSARY 

| Istilah | Penjelasan |
|---------|------------|
| **Doc No** | Nomor dokumen unik yang auto-generate oleh system |
| **Doc Series** | Jenis dokumen (RMIN, MOUT, dll) - seperti kategori transaksi |
| **TRX_UID** | Transaction Unique ID - ID internal system untuk setiap transaksi |
| **Periode** | Periode akuntansi dalam format YYYYMM (contoh: 202602) |
| **Posting Date** | Tanggal posting ke accounting, berpengaruh ke periode dan GL |
| **Draft** | Status dokumen yang baru disimpan, masih bisa diedit |
| **Submit** | Action untuk kirim dokumen ke approval workflow |
| **Approve** | Menyetujui dokumen |
| **Reject** | Menolak dokumen dan kembalikan ke pembuat |
| **POD** | Proof of Delivery - bukti penerimaan material |
| **Stock Card** | Kartu stok - history semua movement per item |
| **Reserved Stock** | Stok yang sudah di-reserve untuk dokumen tertentu, tidak bisa dipakai untuk transaksi lain |
| **Available Stock** | Stok yang bisa digunakan (On Hand - Reserved) |
| **FIFO** | First In First Out - metode keluar stok (yang masuk dulu keluar duluan) |
| **Batch/Lot** | Nomor batch produksi, untuk tracking quality dan expiry |
| **Serial Number** | Nomor seri unik per unit barang (untuk high-value items) |
| **Bin Location** | Lokasi spesifik di warehouse (rak, baris, kolom) |
| **PR** | Purchase Request - permintaan pembelian |
| **PO** | Purchase Order - order pembelian ke supplier |
| **DO** | Delivery Order - surat jalan pengiriman |
| **ABC Analysis** | Klasifikasi item berdasarkan value contribution |
| **Dead Stock** | Stok yang tidak ada movement dalam waktu lama |
| **Slow Moving** | Barang dengan perputaran lambat |
| **Fast Moving** | Barang dengan perputaran cepat |

---
