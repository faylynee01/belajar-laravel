# Portal Akademik & E-Perpustakaan Universitas (Belajar Laravel)

Aplikasi web modern berbasis framework **Laravel 11** dan database **MySQL** yang dibangun sebagai implementasi pembelajaran komprehensif mata kuliah Pemrograman Web.

---

## 👤 Identitas Pengembang
- **Nama Mahasiswa**: Firman Alfa Rezy
- **NIM**: 231011403306
- **Program Studi**: Teknik Informatika
- **Email**: firmanalfarezy4@gmail.com

---

## 🚀 Fitur Aplikasi Berdasarkan Modul Pembelajaran

1. **Pertemuan 13: MVC & Routing Dasar**
   - Katalog Mata Kuliah (`/matakuliah`, `/matakuliah/{kode}`) dengan penanganan error 404.
   - Direktori Laboratorium (`/laboratorium`, `/laboratorium/status/{status}`) dengan filter ketersediaan.

2. **Pertemuan 14: Autentikasi & Multi-Role Middleware**
   - Portal Akademik (`/register`, `/login`, `/dashboard`) dengan proteksi role `admin` dan `mahasiswa`.
   - E-Perpustakaan (`/perpus/register`, `/perpus/login`, `/perpus/dashboard`) dengan role `pustakawan` dan `anggota`.
   - Middleware `CekRole` untuk membatasi hak akses halaman.

3. **Pertemuan 15: RESTful API & Frontend Fetch API**
   - API Data Mahasiswa (`/api/mahasiswa`) mendukung metode GET, POST, PUT, DELETE.
   - API Katalog Koleksi Buku (`/api/buku`).
   - Konsumen API interaktif berbasis JavaScript `fetch()` di `/client-mahasiswa` dan `/perpus/katalog-api`.

4. **Pertemuan 16: Error Handling, Logging, & Unit Testing**
   - Validasi logika transaksi peminjaman buku perpustakaan.
   - Pencatatan log kesalahan otomatis ke `storage/logs/laravel.log`.
   - Pengujian otomatis unit & feature testing menggunakan PHPUnit (`php artisan test`).

5. **Pertemuan 17: Pelaporan, Export PDF & Excel, serta Cetak Langsung**
   - Laporan Kas Keuangan Himpunan Mahasiswa (`/laporan`).
   - Laporan Inventaris Koleksi Buku E-Perpustakaan (`/perpus/laporan`).
   - Fitur Filter Kategori / Status secara dinamis.
   - Ekspor dokumen resmi PDF via `barryvdh/laravel-dompdf` (preview tab & download).
   - Ekspor Excel (.csv) berbasis UTF-8 BOM ramah Microsoft Excel.
   - Fitur cetak langsung (`window.print()`) dengan CSS `@media print`.

6. **Pertemuan 18: Pusat Layanan Informasi & Pengelolaan Git**
   - Halaman Pusat Kontak & Layanan Kampus (`/kontak`).
   - Pengelolaan kode menggunakan Git branching, merging, dan publikasi repositori GitHub.

---

## 🛠️ Panduan Instalasi & Menjalankan Proyek

### 1. Kloning Repositori
```bash
git clone https://github.com/USERNAME/belajar-laravel.git
cd belajar-laravel
```

### 2. Instal Dependensi
```bash
composer install
npm install
```

### 3. Konfigurasi Lingkungan (.env)
Salin `.env.example` menjadi `.env` lalu sesuaikan koneksi database MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=belajar_laravel
DB_USERNAME=root
DB_PASSWORD=
```
Generate Application Key:
```bash
php artisan key:generate
```

### 4. Migrasi Database & Seeder
Pastikan MySQL di XAMPP telah aktif, kemudian jalankan migrasi tabel:
```bash
php artisan migrate
```

### 5. Menjalankan Server Lokal
```bash
php artisan serve
```
Akses aplikasi melalui browser di: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🧪 Pengujian Otomatis
Jalankan perintah berikut pada terminal untuk memverifikasi seluruh unit & feature test:
```bash
php artisan test
```
