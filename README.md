# ☕ Cafe POS — Coffee Shop Management & Point of Sale System

Aplikasi sistem kasir (*Point of Sale*) dan manajemen operasional kedai kopi berbasis **Laravel 11/12**, dirancang dengan alur kerja kasir modern, pemisahan hak akses peran (*Role-Based Access Control*), pencatatan inventaris stok *real-time*, transaksi multi-metode pembayaran, hingga ekspor laporan penjualan.

---

## 🚀 Fitur Utama & Modul Sistem

Sistem ini telah dilengkapi dengan 12 fitur penyempurnaan sesuai spesifikasi pengujian mutu perangkat lunak:
1. **Autentikasi Aman & Show Password:** Dilengkapi tombol intip password (*eye toggle*) dan proteksi hash Bcrypt.
2. **Manajemen Pengguna (CRUD Staf):** Administrator dapat mendaftarkan kasir baru, mengedit hak akses, dan menonaktifkan akun staf.
3. **Katalog & Manajemen Kategori:** Pengelompokan produk dengan pencarian nama kategori.
4. **Manajemen Produk & Peringatan Stok:** Indikator visual stok *Habis* (merah) dan *Menipis* (kuning) serta filter status ketersediaan barang.
5. **Antarmuka Kasir (POS) Interaktif:**
   - Pencarian dan pemilihan produk cepat
   - Tombol **Kosongkan Keranjang (*Clear Cart*)**
   - Perhitungan diskon transaksi (nominal) dengan validasi batas subtotal
   - Input **Catatan Khusus Pesanan (*Order Notes*)**
   - Pilihan metode pembayaran: **Tunai**, **QRIS (Simulasi)**, dan **Debit (Simulasi)**
   - Proteksi **Anti Double-Click** saat checkout untuk mencegah transaksi ganda
6. **Riwayat Transaksi Penjualan:** Pencarian nomor invoice, filter rentang tanggal, filter status transaksi (`completed`, `pending`, `cancelled`), dan rincian transaksi lengkap.
7. **Laporan Penjualan & Ekspor CSV:** Analisis omzet, filter penjualan per kasir, dialog cetak struk, dan tombol **Ekspor CSV** untuk rekap data laporan.

---

## 🔑 Akun Demo Bawaan

| Role / Peran | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@cafepos.test` | `AdminCafe123!` | Akses penuh: Dashboard, Produk, Kategori, Pengguna, Laporan, Transaksi, POS |
| **Kasir (Cashier)** | `kasir@cafepos.test` | `KasirCafe123!` | Akses operasional: POS Kasir dan Riwayat Transaksi |

---

## 💻 Panduan Instalasi & Demo di Laptop Lain (2 Menit)

### Prasyarat:
- **PHP** versi 8.2 atau lebih tinggi (disarankan PHP 8.4)
- **Composer**
- **MySQL** (via Laragon, XAMPP, atau MySQL Server standalone)

### Langkah Cepat Setup:

1. **Clone Repositori:**
   ```bash
   git clone <URL_REPO_GITHUB_KAMU>
   cd cafe-pos
   ```

2. **Salin File Environment:**
   ```bash
   copy .env.example .env
   ```

3. **Install Dependensi Vendor:**
   ```bash
   composer install
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Setup Basis Data MySQL:**
   - Buka MySQL (Laragon / phpMyAdmin) dan buat database baru bernama: `cafe_pos`
   - Import file data dump bawaan yang sudah disediakan di folder `database/`:
     ```bash
     mysql -u root cafe_pos < database/cafe_pos_dump.sql
     ```
     *(Atau jika ingin migrasi bersih dari nol: `php artisan migrate --seed`)*

6. **Jalankan Aplikasi:**
   - Cukup klik dua kali berkas **`run.bat`**, atau ketik di terminal:
     ```bash
     php artisan serve --port=8085
     ```
   - Buka browser dan akses: **[http://127.0.0.1:8085](http://127.0.0.1:8085)**

---

## 🤖 Pengujian Otomatis (Selenium WebDriver Python)

Selain pengujian manual 200 Test Cases, sistem ini telah dilengkapi **Suite Pengujian Otomatis (E2E Automated UI Testing)** berbasis **Selenium WebDriver** dan **Python**:

### Daftar Skrip Otomasi (`automation/`):
- `test_login.py` : Otomasi login admin dan penolakan password salah (AUT-01, AUT-02)
- `test_role_access.py` : Otomasi hak akses kasir dan proteksi rute admin 403 (AUT-03, AUT-04)
- `test_search_product.py` : Otomasi pencarian produk via nama, SKU, dan kata kunci kosong (AUT-07A/B/C)
- `test_create_product.py` : Otomasi input penambahan produk baru ke katalog (AUT-05)
- `test_edit_product.py` : Otomasi pengubahan data nama, harga, dan stok produk (AUT-06)
- `test_delete_product.py` : Otomasi penghapusan menu produk dari sistem (AUT-08)

### Cara Menjalankan Pengujian Otomatis:
1. Pastikan server web sudah berjalan (`run.bat`).
2. **Cara 1 (1-Click Praktis):** Double-click file **`run_automation.bat`** di folder utama.
3. **Cara 2 (Via Terminal):**
   ```bash
   cd automation
   python run_all.py
   ```
   *(Untuk menjalankan skrip tertentu secara mandiri: `python test_login.py`)*

---

## 🎯 Panduan Skenario Presentasi / Demo Berdasarkan Dokumen QA

Jika kamu ingin mendemokan fitur sistem di depan dosen / penguji sesuai file Excel Test Cases:

1. **Demo Login & Keamanan (TC-001 s/d TC-020):**
   - Login dengan `admin@cafepos.test` -> masuk ke Dashboard Admin.
   - Coba tombol ikon mata pada password.
   - Logout, lalu login sebagai `kasir@cafepos.test` -> otomatis diarahkan ke antarmuka kasir.
2. **Demo Manajemen Pengguna (TC-021 s/d TC-035):**
   - Login sebagai Admin -> buka menu **Manajemen Pengguna**.
   - Tambah kasir baru, coba nonaktifkan akun, dan verifikasi akun nonaktif tidak bisa login.
3. **Demo Kasir & Transaksi POS (TC-081 s/d TC-150):**
   - Pilih menu makanan/minuman ke keranjang.
   - Masukkan nominal diskon, tulis catatan pesanan (*Less Sugar*).
   - Pilih metode pembayaran **QRIS** atau **Debit**, masukkan nominal pembayaran, dan klik **Proses Pembayaran**.
4. **Demo Riwayat Transaksi & Laporan (TC-161 s/d TC-180):**
   - Buka menu **Transaksi** -> tunjukkan filter status transaksi.
   - Buka menu **Laporan** -> filter omzet berdasarkan kasir dan klik tombol **Ekspor CSV** untuk mengunduh laporan spreadsheet secara instan.
