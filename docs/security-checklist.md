# Security Checklist — SIMPUS-Mini (Jobsheet 11)

## A. Lima kerentanan utama

| # | Kerentanan | Ditemukan di | Sebelum | Sesudah (perbaikan + bukti) |
|---|------------|--------------|---------|------------------------------|
| 1 | SQL Injection | `auth/`, `buku/`, `anggota/` | Semua query sudah memakai prepared statement sejak Jobsheet 8. | Diaudit ulang, tidak ada perubahan kode. Uji: login dengan username `' OR '1'='1` tetap "Username atau password salah". |
| 2 | XSS | `buku/list.php`, `buku/edit.php`, `anggota/list.php`, `anggota/edit.php`, `includes/header.php` | Data dicetak langsung dengan `echo`. | Semua data teks dibungkus `e()` di `includes/helpers.php`. Uji: judul `<script>alert(1)</script>` tampil sebagai teks tanpa pop-up. |
| 3 | CSRF | Semua form POST | Hanya dilindungi pengecekan metode POST. | Token per sesi (`csrf_token()`, `csrf_field()`, `csrf_verify()`). Uji: `curl -X POST .../buku/proses_tambah.php -d "judul=x"` dengan cookie login tanpa token mendapat HTTP 403. |
| 4 | Validasi & sanitasi input | `buku/proses_*.php`, `anggota/proses_*.php` | Wajib-isi dan `is_numeric()` sudah ada; `kategori` menerima teks apa pun; `id` tanpa casting. | Ditambah whitelist `kategori` dan type casting `(int)` pada `id`. |
| 5 | Session Fixation | `auth/proses_login.php` | ID sesi sama sebelum dan sesudah login. | `session_regenerate_id(true)` setelah `password_verify()` berhasil. Uji: nilai cookie `PHPSESSID` berubah setelah login. |

## B. Temuan tambahan (latihan mandiri)

| # | Kerentanan | Ditemukan di | Sebelum | Sesudah (perbaikan + bukti) |
|---|------------|--------------|---------|------------------------------|
| 6 | Kebocoran pesan error | `includes/koneksi.php` | `die("Koneksi database gagal: " . $e->getMessage())` menampilkan detail teknis ke pengunjung. | Detail dicatat lewat `error_log()`; pengunjung hanya melihat pesan umum + HTTP 500. Uji: hentikan PostgreSQL lalu buka `index.php`. |
| 7 | Output tanpa `e()` di luar daftar README | flash message, `$page_title`, `id` di `anggota/list.php`, `debug_session.php` | Dicetak apa adanya. | Dibungkus `e()` / `htmlspecialchars` / `(int)`. |
| 8 | Content-Security-Policy | `includes/header.php` | Tidak ada header CSP. | Header CSP `script-src 'self'; style-src 'self'; ...`. Uji: `csp_demo.php` — inline script diblokir, Console menampilkan "Refused to execute inline script". |

## Catatan implementasi
- Di halaman proses, `includes/auth.php` dijalankan sebelum `includes/csrf.php`, sehingga pengunjung yang belum login langsung dialihkan ke Login.
- Di `anggota/hapus.php` urutannya: login → token CSRF → hak akses (`role`) → database.
- `session_regenerate_id(true)` hanya di `proses_login.php`.
- Form pencarian (`method="get"`) sengaja tanpa token CSRF karena hanya membaca data.