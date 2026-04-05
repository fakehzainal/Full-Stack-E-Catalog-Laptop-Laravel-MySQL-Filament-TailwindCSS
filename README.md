# E-Catalog Laptop

Project ini adalah aplikasi katalog laptop berbasis Laravel 13 dan Filament. README ini ditulis sebagai panduan setup untuk orang lain agar project bisa dijalankan dengan lancar dari nol tanpa kebingungan.

## Gambaran Singkat

Fitur utama project ini:

- Admin panel di `/admin`
- Manajemen data `Merk`
- Manajemen data `Kategori`
- Manajemen data `Laptop`
- Upload gambar laptop ke disk `public`
- Dashboard statistik laptop

Tech stack yang digunakan:

- PHP `^8.3`
- Laravel `^13`
- Filament `~5.0`
- MySQL atau MariaDB
- Node.js + npm
- Vite + Tailwind CSS

## Persiapan Sebelum Setup

Pastikan di komputer yang akan digunakan sudah tersedia:

- PHP 8.3 atau lebih baru
- Composer
- Node.js versi LTS dan npm
- MySQL atau MariaDB aktif

Ekstensi PHP yang umum dibutuhkan Laravel:

- `bcmath`
- `ctype`
- `fileinfo`
- `json`
- `mbstring`
- `openssl`
- `pdo`
- `pdo_mysql`
- `tokenizer`
- `xml`

Jika menggunakan Laravel Herd di Windows, pastikan:

- Herd sudah berjalan
- Versi PHP yang aktif kompatibel
- MySQL sudah tersedia dan bisa diakses

## Langkah Setup Dari Nol

Ikuti urutan ini tanpa melewati langkah.

### 1. Ambil source code project

Jika project belum ada di komputer:

```bash
git clone <url-repository>
cd katalog-laptop
```

Jika project sudah ada, masuk ke folder project:

```bash
cd katalog-laptop
```

### 2. Install dependency backend dan frontend

```bash
composer install
npm install
```

Tunggu sampai proses selesai tanpa error.

### 3. Buat file environment

Copy file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

macOS atau Linux:

```bash
cp .env.example .env
```

Jika file `.env` sudah ada, langkah ini tidak perlu diulang.

### 4. Buat database MySQL

Buat database baru di MySQL atau MariaDB, misalnya:

```sql
CREATE DATABASE katalog_laptop;
```

Nama database boleh berbeda, tetapi harus sama dengan isi `DB_DATABASE` pada `.env`.

### 5. Atur koneksi database di `.env`

Buka file `.env`, lalu sesuaikan bagian ini:

```env
APP_NAME="E-Catalog Laptop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=katalog_laptop
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan:

- `DB_HOST` dengan host database
- `DB_PORT` dengan port MySQL
- `DB_DATABASE` dengan nama database yang sudah dibuat
- `DB_USERNAME` dan `DB_PASSWORD` dengan akun MySQL yang valid
- `APP_URL` dengan URL lokal yang dipakai

### 6. Generate application key

```bash
php artisan key:generate
```

Jika berhasil, Laravel akan mengisi `APP_KEY` otomatis di `.env`.

### 7. Jalankan migration

```bash
php artisan migrate
```

Perintah ini akan membuat seluruh tabel yang dibutuhkan project.

### 8. Isi data awal

```bash
php artisan db:seed
```

Seeder bawaan akan membuat user login default:

- Email: `test@example.com`
- Password: `password`

Jika nanti Anda mengubah seeder, kredensial ini bisa ikut berubah.

### 9. Buat symbolic link untuk file upload

```bash
php artisan storage:link
```

Langkah ini wajib karena gambar laptop disimpan di disk `public`. Tanpa langkah ini, gambar upload biasanya tidak tampil.

### 10. Build asset frontend

Untuk build production:

```bash
npm run build
```

Untuk development dengan hot reload:

```bash
npm run dev
```

## Cara Menjalankan Project

Ada dua cara yang aman dipakai.

### Opsi 1. Jalankan mode development lengkap

```bash
composer run dev
```

Perintah ini akan menjalankan:

- server Laravel
- queue listener
- Vite dev server

Mode ini cocok untuk pengembangan harian.

### Opsi 2. Jalankan manual per terminal

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Terminal 3:

```bash
php artisan queue:listen --tries=1
```

Jika project tidak sedang memakai proses queue tertentu, terminal ketiga bisa tidak terlalu penting, tetapi aman untuk tetap dijalankan karena sudah menjadi bagian script development project ini.

## Cara Akses Aplikasi

Jika menggunakan `php artisan serve`, buka:

- Frontend Laravel: `http://localhost:8000`
- Admin panel Filament: `http://localhost:8000/admin`

Login admin dengan akun seed:

- Email: `test@example.com`
- Password: `password`

## Urutan Setup Paling Aman Untuk Orang Baru

Jika ingin versi paling singkat, gunakan urutan ini:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
php artisan serve
```

Sebelum menjalankan perintah di atas, tetap pastikan file `.env` sudah ada dan konfigurasi MySQL sudah benar.

## Verifikasi Setelah Setup

Setelah setup selesai, pastikan hal-hal berikut berjalan:

1. `php artisan serve` berjalan tanpa error.
2. `http://localhost:8000/admin` bisa dibuka.
3. Login dengan `test@example.com` berhasil.
4. Data `Merk`, `Kategori`, dan `Laptop` bisa dibuka dari panel admin.
5. Upload gambar laptop berhasil dan gambarnya tampil.

## Troubleshooting

### 1. Error koneksi database

Jika muncul error seperti:

- `SQLSTATE[HY000] [1045] Access denied`
- `SQLSTATE[HY000] [2002] Connection refused`
- `Unknown database`

Periksa:

- service MySQL aktif
- host dan port benar
- username dan password benar
- database sudah dibuat
- ekstensi PHP `pdo_mysql` aktif

### 2. Error `Vite manifest not found`

Jalankan salah satu:

```bash
npm run build
```

atau

```bash
npm run dev
```

Error ini biasanya terjadi karena asset frontend belum dibuild.

### 3. Gambar upload tidak tampil

Jalankan:

```bash
php artisan storage:link
```

Lalu cek apakah folder `public/storage` sudah terbentuk.

### 4. Perubahan `.env` tidak terbaca

Jalankan:

```bash
php artisan optimize:clear
```

Kemudian restart server Laravel.

### 5. Error permission atau file tidak bisa ditulis

Pastikan folder berikut bisa ditulis oleh PHP:

- `storage`
- `bootstrap/cache`

### 6. Seeder atau migrate gagal

Coba jalankan ulang dari kondisi database bersih:

```bash
php artisan migrate:fresh --seed
```

Perhatian: perintah ini akan menghapus seluruh tabel yang ada di database project.

## Catatan Penting

- Project ini menggunakan MySQL, bukan SQLite.
- File `.env` lokal jangan di-commit ke repository.
- Setelah clone project, jangan langsung menjalankan aplikasi sebelum database dan `.env` selesai dikonfigurasi.
- Jika ada perubahan package baru dari repository, jalankan ulang `composer install` dan `npm install`.

## Ringkasan Cepat

Checklist setup:

1. Install PHP, Composer, Node.js, dan MySQL.
2. Copy `.env.example` menjadi `.env`.
3. Buat database MySQL.
4. Isi konfigurasi database di `.env`.
5. Jalankan `composer install`.
6. Jalankan `npm install`.
7. Jalankan `php artisan key:generate`.
8. Jalankan `php artisan migrate`.
9. Jalankan `php artisan db:seed`.
10. Jalankan `php artisan storage:link`.
11. Jalankan `npm run build` atau `npm run dev`.
12. Buka `/admin` dan login.

## Lisensi

Project ini mengikuti lisensi default Laravel, yaitu MIT.
