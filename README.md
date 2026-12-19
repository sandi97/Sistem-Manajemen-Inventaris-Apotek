# Panduan Instalasi & Penggunaan Sistem Manajemen Inventaris Apotek

Panduan ini menjelaskan cara mengunduh, memasang, mengonfigurasi, dan menjalankan project **Sistem Manajemen Inventaris Apotek** (Laravel 10) di komputer lokal, baik melalui **GitHub (Git Clone)** maupun file **ZIP**.

---

## 1. Prasyarat (Requirements)

Pastikan perangkat lunak berikut sudah terpasang di komputer Anda:

- **PHP** `>= 8.1` (disarankan PHP 8.1 atau 8.2) beserta ekstensi standar Laravel (`mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`).
- **Composer** (manajer dependensi PHP).
- **MySQL / MariaDB** (bisa menggunakan **Laragon**, **XAMPP**, atau service MySQL/MariaDB mandiri).
  > **Catatan penting:** Migration database pada project ini menggunakan **trigger** yang memerlukan **MySQL/MariaDB** (tidak mendukung SQLite).
- **Git** (wajib jika mengambil project dengan `git clone` dari GitHub).
- **Node.js & npm** *(opsional, diperlukan jika Anda ingin memodifikasi/build aset frontend via Vite)*.

---

## 2. Mendapatkan Project

Pilih salah satu cara berikut:

### Opsi A: Dari GitHub (Git Clone)

1. Buka terminal (Command Prompt / PowerShell / Git Bash).
2. Masuk ke folder tempat Anda menyimpan project (misalnya `C:\Dev` atau `C:\laragon\www` atau `C:\xampp\htdocs`).
3. Jalankan perintah:

```bash
git clone <URL_REPOSITORY_GITHUB>
cd "Sistem Manajemen Inventaris Apotek"
```

> Ganti `<URL_REPOSITORY_GITHUB>` dengan URL repository GitHub project ini. Jika nama folder hasil clone berbeda, sesuaikan perintah `cd`.

### Opsi B: Dari File ZIP

1. Pada halaman repository GitHub, klik tombol **Code** → **Download ZIP** (atau gunakan file `.zip` yang sudah Anda terima).
2. Ekstrak file ZIP ke folder yang Anda inginkan (misalnya `C:\Dev\Sistem Manajemen Inventaris Apotek`).
3. Buka terminal lalu masuk ke folder hasil ekstrak tersebut:

```bash
cd "C:\Dev\Sistem Manajemen Inventaris Apotek"
```

> **Tip:** Pastikan Anda berada di folder utama project (folder yang berisi file `artisan`, `composer.json`, dan `.env.example`).

---

## 3. Instalasi Dependensi

Jalankan perintah berikut di dalam folder project:

```bash
composer install
```

*(Opsional)* Jika Anda ingin meng-compile aset frontend dengan Vite:

```bash
npm install
npm run build
```

---

## 4. Konfigurasi Environment (`.env`)

1. Salin file `.env.example` menjadi `.env`:

   **Windows (PowerShell / CMD):**
   ```powershell
   copy .env.example .env
   ```

   **macOS / Linux / Git Bash:**
   ```bash
   cp .env.example .env
   ```

2. Buat application key Laravel:

```bash
php artisan key:generate
```

3. Buka file `.env` dan sesuaikan konfigurasi database MySQL/MariaDB Anda:

```env
APP_NAME="Sistem Manajemen Inventaris Apotek"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_inventaris_apotek
DB_USERNAME=root
DB_PASSWORD=
```

> Sesuaikan `DB_USERNAME`, `DB_PASSWORD`, dan `DB_PORT` dengan pengaturan MySQL/MariaDB lokal Anda (default XAMPP/Laragon biasanya `root` tanpa password di port `3306`).

---

## 5. Menyiapkan Database

1. Jalankan service **MySQL/MariaDB** (misalnya melalui XAMPP Control Panel atau Laragon).
2. Buat database kosong bernama `db_inventaris_apotek` (sesuai nilai `DB_DATABASE` di `.env`) melalui **phpMyAdmin**, **HeidiSQL**, **DBeaver**, atau perintah SQL:

```sql
CREATE DATABASE db_inventaris_apotek CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Pilih **salah satu** metode pengisian database berikut:

### Opsi 1: Migration & Seeder (Direkomendasikan)

Untuk database lokal yang masih kosong, jalankan:

```bash
php artisan migrate --seed
```

Perintah ini akan:
- Membuat seluruh tabel beserta trigger MySQL/MariaDB.
- Menjalankan `ApotekSeeder` (data peran & permission).
- Menjalankan `RoleAccountsSeeder` (akun default untuk setiap peran).
- Menjalankan `MockDataSeeder` (data contoh lokasi, pemasok, obat, batch, transaksi masuk/keluar, dan koreksi stok).

> **Peringatan:**
> - Jangan menjalankan `--seed` berulang kali pada database yang sudah terisi data produksi.
> - Perintah `php artisan migrate:fresh --seed` akan **menghapus seluruh tabel** pada database yang aktif di `.env`. Gunakan hanya pada database kosong/testing.

### Opsi 2: Import File SQL (`db_inventaris_apotek.sql`)

Jika Anda ingin menggunakan dump database bawaan:

- **Via phpMyAdmin:**
  1. Pilih database `db_inventaris_apotek`.
  2. Buka tab **Import**.
  3. Pilih file `db_inventaris_apotek.sql` dari root folder project.
  4. Klik **Import / Go**.

- **Via Terminal (MySQL CLI):**
  ```bash
  mysql -u root -p db_inventaris_apotek < db_inventaris_apotek.sql
  ```

Setelah import, jalankan perintah ini agar migration terbaru tetap sinkron (aman, tidak menghapus data):

```bash
php artisan migrate
```

---

## 6. Menjalankan Aplikasi

Jalankan server development Laravel:

```bash
php artisan serve
```

Lalu buka browser dan akses:

```text
http://127.0.0.1:8000
```

Halaman utama (`/`) akan otomatis mengarahkan Anda ke halaman login (`/backend/login`).

*(Opsional)* Jika Anda ingin menjalankan di port lain, misalnya `8080`:

```bash
php artisan serve --port=8080
```

---

## 7. Akun Login Default (Jika Menggunakan Seeder)

Login aplikasi apotek menggunakan **`username`** (bukan email).

Berikut daftar akun yang dibuat oleh `RoleAccountsSeeder`:

| Peran | Username | Password | Nama Pengguna |
| :--- | :--- | :--- | :--- |
| Pemilik | `pemilik` | `Pemilik@12345` | Pemilik Apotek |
| Apoteker | `apoteker` | `Apoteker@1234` | Apoteker Utama |
| Gudang | `gudang` | `Gudang@12345` | Staff Gudang |
| Pembelian | `pembelian` | `Pembelian@123` | Staff Pembelian |
| Kasir | `kasir` | `Kasir@123456` | Kasir Apotek |
| Teknis | `teknis` | `Teknis@12345` | Admin Teknis |

Selain itu, `MockDataSeeder` juga menambahkan akun contoh:
- `kasir02` / `Kasir@123456` (status: **aktif**)
- `gudang02` / `Gudang@12345` (status: **nonaktif** — tidak bisa digunakan untuk login)

> **Catatan keamanan:** Ganti seluruh password default di atas sebelum aplikasi digunakan di lingkungan production. Jika Anda menggunakan file import `db_inventaris_apotek.sql` tanpa menjalankan seeder, gunakan kredensial akun yang tersimpan di dump tersebut. Akun legacy dengan hash `SHA-256(password + salt)` akan otomatis ditingkatkan ke hash Laravel saat pertama kali berhasil login.

---

## 8. Ringkasan Menu & Fitur Utama

Akses setiap menu dibatasi berdasarkan **peran & permission** pengguna:

| Modul | Path URL | Fungsi |
| :--- | :--- | :--- |
| Beranda | `/backend/beranda` | Ringkasan dashboard |
| Pengguna | `/backend/pengguna` | Manajemen akun & peran pengguna |
| Obat | `/backend/obat` | Katalog & master data obat (kasir tanpa `harga_beli`) |
| Lokasi | `/backend/lokasi` | Master lokasi penyimpanan/rak |
| Pemasok | `/backend/pemasok` | Master data pemasok |
| Batch Obat | `/backend/batch-obat` | Daftar batch & stok persediaan |
| Obat Masuk | `/backend/obat-masuk` | Pencatatan penerimaan stok dari pemasok |
| POS / Kasir | `/backend/pos` | Transaksi penjualan obat keluar |
| Riwayat Obat Keluar | `/backend/obat-keluar` | Daftar transaksi & cetak struk |
| Koreksi Stok | `/backend/koreksi-stok` | Pengajuan & persetujuan penyesuaian stok |
| Laporan Persediaan | `/backend/laporan/persediaan` | Laporan stok & batch obat |
| Laporan Penerimaan | `/backend/laporan/penerimaan` | Laporan obat masuk |
| Laporan Penjualan | `/backend/laporan/penjualan` | Laporan obat keluar / penjualan |
| Laporan Koreksi | `/backend/laporan/koreksi-stok` | Laporan koreksi stok |
| Audit | `/backend/audit` | Log audit aktivitas sistem |

---

## 9. Menjalankan Pengujian (Opsional)

Untuk memastikan instalasi berjalan dengan baik, Anda dapat menjalankan test suite:

```bash
php artisan test
```

---

## 10. Troubleshooting Umum

- **Error: `No application encryption key has been specified`**
  Jalankan `php artisan key:generate`, lalu pastikan `APP_KEY` di `.env` sudah terisi.

- **Error koneksi database (`SQLSTATE[HY000] [2002]` / `Access denied`)**
  Pastikan service MySQL/MariaDB sudah aktif, database `db_inventaris_apotek` sudah dibuat, dan nilai `DB_HOST`, `DB_PORT`, `DB_USERNAME`, serta `DB_PASSWORD` di `.env` sudah benar.

- **Error: `vendor/autoload.php` tidak ditemukan**
  Anda belum menjalankan `composer install` (folder `vendor/` tidak ikut ter-upload ke GitHub).

- **Error saat migrasi trigger di SQLite**
  Project ini memerlukan **MySQL/MariaDB** karena menggunakan trigger database. Ubah `DB_CONNECTION=mysql` di `.env`.

- **Perubahan `.env` tidak terbaca**
  Bersihkan cache konfigurasi dengan:
  ```bash
  php artisan config:clear
  php artisan cache:clear
  ```

- **Port `8000` sudah digunakan**
  Jalankan server dengan port lain:
  ```bash
  php artisan serve --port=8080
  ```

- **Masalah izin tulis pada folder `storage` atau `bootstrap/cache`** *(Linux/macOS)*
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```
