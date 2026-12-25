# SIMPUS-Mini (Sistem Perpustakaan Mini) — Jobsheet 11

Aplikasi web sederhana berbasis PHP dan PostgreSQL untuk mengelola data buku serta anggota perpustakaan, dilengkapi dengan autentikasi petugas dan pengamanan aplikasi web pada Jobsheet 11.

## Fitur Utama

- **Beranda (`index.php`)**: Menampilkan ringkasan total buku dan total anggota dari database (kartu *Sedang Dipinjam* dan *Buku Terlambat* saat ini masih statis bernilai `0`).
- **Manajemen Buku (`buku/`)**:
  - Daftar buku dengan pencarian berdasarkan judul/pengarang (`ILIKE`) dan pagination (10 data per halaman).
  - Tambah, edit, dan hapus data buku (wajib login).
  - Validasi server-side untuk judul, pengarang, ISBN (angka dan tanda hubung), kategori (`fiksi`, `non-fiksi`, `referensi`), tahun (`1900–2026`), dan stok (`>= 0`).
- **Manajemen Anggota (`anggota/`)**:
  - Halaman daftar, tambah, edit, dan hapus anggota dilindungi autentikasi (`includes/auth.php`).
  - Pencarian berdasarkan nama (`ILIKE`) dan pagination (10 data per halaman).
  - Penghapusan data anggota (`anggota/hapus.php`) dibatasi hanya untuk pengguna dengan role `admin`.
- **Autentikasi (`auth/`)**:
  - Registrasi akun baru (`auth/register.php`) dengan hashing password (`password_hash` / `PASSWORD_DEFAULT`) dan role default `petugas`.
  - Login (`auth/login.php`) dengan pembatasan maksimal 3 kali percobaan gagal per sesi.
  - Logout (`auth/logout.php`).
- **Migrasi Data (`migrasi_buku.php`)**: Skrip sekali jalan untuk memindahkan data awal dari `data/buku.json` ke tabel `buku`.

## Fitur Keamanan (Jobsheet 11)

Detail audit dan pengujian keamanan tercatat di [docs/security-checklist.md](docs/security-checklist.md):

- **Anti SQL Injection**: Seluruh query database menggunakan PDO *prepared statement*.
- **Anti XSS**: Output data dari database, input pengguna, dan sesi dibungkus dengan helper `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) di `includes/helpers.php`.
- **Anti CSRF**: Semua form `POST` dilindungi token CSRF per sesi melalui `csrf_token()`, `csrf_field()`, dan `csrf_verify()` di `includes/csrf.php` (mengembalikan HTTP `403` jika token tidak valid).
- **Anti Session Fixation**: Memanggil `session_regenerate_id(true)` setelah login berhasil di `auth/proses_login.php`.
- **Penanganan Error Aman**: Kegagalan koneksi PostgreSQL dicatat melalui `error_log()` dan menampilkan pesan umum beserta HTTP `500` (`includes/koneksi.php`).
- **Content-Security-Policy (CSP)**: Header CSP diterapkan melalui `includes/header.php` (`default-src 'self'`, `script-src 'self'`, `style-src 'self'`, `object-src 'none'`, `frame-ancestors 'none'`).

## Teknologi yang Digunakan

- **Backend**: PHP (PDO `pgsql`)
- **Database**: PostgreSQL
- **Frontend**: HTML5, CSS3 (`assets/css/style.css`), Vanilla JavaScript (`assets/js/`)

## Struktur Proyek

```text
jobsheet-11/
├── anggota/                  # CRUD data anggota (list, tambah, edit, hapus, proses_*)
├── assets/
│   ├── css/style.css         # Stylesheet utama
│   └── js/                   # Script UI & validasi (app.js, buku.js, anggota.js)
├── auth/                     # Autentikasi (login, register, logout, proses_*)
├── buku/                     # CRUD data buku (list, tambah, edit, hapus, proses_*)
├── data/                     # Data JSON peninggalan jobsheet sebelumnya (anggota.json, buku.json)
├── docs/
│   ├── security-checklist.md # Daftar periksa & bukti perbaikan keamanan
│   └── wireframe.md          # Dokumentasi wireframe antarmuka
├── includes/
│   ├── auth.php              # Guard sesi login
│   ├── csrf.php              # Generator & verifikator token CSRF
│   ├── footer.php            # Template footer & script
│   ├── header.php            # Template header, navigasi, dan header CSP
│   ├── helpers.php           # Fungsi helper e() untuk escaping HTML
│   └── koneksi.php           # Konfigurasi koneksi PDO PostgreSQL
├── petugas/
│   └── login.php             # Halaman HTML statis peninggalan Jobsheet 5
├── sql/
│   ├── 01_buku_anggota.sql   # Skema tabel buku dan anggota
│   └── 02_users.sql          # Skema tabel users
├── csp_demo.php              # Halaman demo pengujian Content-Security-Policy
├── debug_session.php         # Alat bantu development untuk melihat isi $_SESSION
├── index.php                 # Halaman beranda & ringkasan data
├── migrasi_buku.php          # Skrip migrasi data dari data/buku.json ke PostgreSQL
└── reset_session.php         # Utilitas reset/destroy session saat development
```

## Cara Menjalankan di Lokal

### 1. Prasyarat
- Web server lokal dengan PHP (misalnya **Laragon**) dan ekstensi **`pdo_pgsql`** aktif.
- **PostgreSQL** berjalan di mesin lokal.

### 2. Setup Database
1. Buat database baru di PostgreSQL dengan nama `simpus_mini`.
2. Jalankan skrip SQL berikut secara berurutan:
   - `sql/01_buku_anggota.sql`
   - `sql/02_users.sql`
   > **Catatan**: Halaman `buku/list.php` menampilkan kolom `tanggal_ditambahkan` dari tabel `buku`. Jika belum ada di skema Anda, tambahkan kolom tersebut ke tabel `buku` (misalnya `ALTER TABLE buku ADD COLUMN tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP;`).
3. Sesuaikan kredensial database pada `includes/koneksi.php` jika berbeda dari konfigurasi bawaan:
   ```php
   $host = "localhost";
   $port = "5432";
   $db   = "simpus_mini";
   $user = "postgres";
   $pass = "12345678";
   ```

### 3. (Opsional) Migrasi Data Awal Buku
Jika ingin mengisi tabel `buku` dari `data/buku.json`, jalankan sekali melalui terminal atau browser:
```bash
php migrasi_buku.php
```

### 4. Akses Aplikasi
Letakkan folder proyek di root web server (misalnya `C:\laragon\www\jobsheet-11`), lalu buka di browser:
```text
http://localhost/jobsheet-11/
```

Untuk mencoba fitur penghapusan anggota, pastikan user memiliki `role = 'admin'` pada tabel `users` (akun yang dibuat melalui `auth/register.php` otomatis mendapatkan role `petugas`).

## Catatan Pengembangan

- File `debug_session.php`, `reset_session.php`, `csp_demo.php`, serta `petugas/login.php` disediakan sebagai alat bantu pengujian/peninggalan jobsheet. Sebaiknya hapus atau batasi aksesnya sebelum aplikasi dipublikasikan ke lingkungan produksi.
