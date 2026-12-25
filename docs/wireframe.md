# Wireframe & User Flow — SIMPUS-Mini


Halaman yang sudah ada (Beranda, Daftar/Tambah Buku, Daftar/Tambah Anggota — Jobsheet 1-3) belum mencakup fitur Login, Dashboard Petugas, dan Peminjaman/Pengembalian. Dokumen ini merancang wireframe untuk halaman-halaman tersebut sebelum diimplementasikan mulai Jobsheet 5 dan seterusnya.

## Aktor
- **Tamu**: hanya bisa melihat katalog buku (Beranda, Daftar Buku) tanpa login.
- **Petugas**: login untuk mengakses seluruh fitur CRUD dan transaksi peminjaman.

## User Flow — Peminjaman Buku

```
[Petugas Login] -> [Dashboard] -> [Pilih menu "Peminjaman Baru"]
        -> [Pilih Anggota] -> [Pilih Buku (stok > 0)]
        -> [Simpan] -> [Stok buku berkurang 1] -> [Kembali ke Dashboard]
```

## User Flow — Pengembalian Buku

```
[Dashboard] -> [Menu "Pengembalian"] -> [Cari transaksi aktif (anggota/buku)]
        -> [Tandai "Dikembalikan"] -> [Stok buku bertambah 1]
        -> [Kembali ke Dashboard]
```

## Halaman Login Petugas

```
+----------------------------------------------+
|                 SIMPUS-Mini                  |
|----------------------------------------------|
|                                              |
|              LOGIN PETUGAS                   |
|                                              |
|  Username  : [________________________]      |
|                                              |
|  Password  : [________________________]      |
|                                              |
|                 [   MASUK   ]                |
|                                              |
|        Belum punya akun? Daftar di sini      |
|                                              |
+----------------------------------------------+
```

## Halaman Dashboard Petugas

```
+--------------------------------------------------------------------------+
| SIMPUS-Mini | Beranda | Buku | Anggota | Peminjaman | (Petugas) | Logout |
|--------------------------------------------------------------------------|
|                                                                          |
|  +----------------+  +----------------+  +---------------------------+   |
|  |   TOTAL BUKU   |  | TOTAL ANGGOTA  |  |    SEDANG DIPINJAM        |   |
|  |       120      |  |       85       |  |           23              |   |
|  +----------------+  +----------------+  +---------------------------+   |
|                                                                          |
|  AKSI CEPAT                                                              |
|                                                                          |
|  [ + PEMINJAMAN BARU ]        [ + PENGEMBALIAN ]                         |
|                                                                          |
|  TRANSAKSI TERBARU                                                       |
|  ----------------------------------------------------------------------  |
|  Anggota       | Buku             | Tgl Pinjam | Status                  |
|  ----------------------------------------------------------------------  |
|  Siti Aminah   | Laskar Pelangi   | 01/07/26   | Dipinjam                |
|  Budi Santoso  | Bumi Manusia     | 02/07/26   | Selesai                 |
|                                                                          |
+--------------------------------------------------------------------------+
```

## Halaman Form Peminjaman Buku

```
+----------------------------------------------+
|           FORM PEMINJAMAN BUKU               |
|----------------------------------------------|
|                                              |
|  Anggota       : [ Pilih Anggota       ▼ ]   |
|                                              |
|  Buku          : [ Pilih Buku          ▼ ]   |
|                  (Hanya buku stok > 0)       |
|                                              |
|  Tanggal Pinjam: [ 09/09/2026          ]     |
|                  (Otomatis hari ini)         |
|                                              |
|              [ SIMPAN PEMINJAMAN ]           |
|                                              |
+----------------------------------------------+
```

## Halaman Form Pengembalian Buku

```
+---------------------------------------------------------------+
|                    PENGEMBALIAN BUKU                          |
|---------------------------------------------------------------|
|                                                               |
|  Cari transaksi aktif:                                        |
|  [ Nama anggota / judul buku________________________ ] [Cari] |
|                                                               |
|  TRANSAKSI AKTIF                                              |
|  -----------------------------------------------------------  |
|  Anggota       | Buku             | Tgl Pinjam | Aksi         |
|  -----------------------------------------------------------  |
|  Siti Aminah   | Laskar Pelangi   | 01/07/26   | [Kembalikan] |
|  Budi Santoso  | Bumi Manusia     | 02/07/26   | [Kembalikan] |
|                                                               |
+---------------------------------------------------------------+
```

## Riwayat Peminjaman per Anggota

```
+-----------------------------------------------------------------+
|              RIWAYAT PEMINJAMAN — SITI AMINAH                   |
|-----------------------------------------------------------------|
|                                                                 |
|  Buku              | Pinjam     | Kembali    | Status           |
|  -------------------------------------------------------------  |
|  Laskar Pelangi    | 01/07/26   | 10/07/26   | Selesai          |
|  Bumi Manusia      | 15/07/26   | -          | Dipinjam         |
|  Negeri 5 Menara   | 20/07/26   | 25/07/26   | Selesai          |
|                                                                 |
+-----------------------------------------------------------------+
```

## Registrasi Anggota Baru
```
+--------------------------------------------------------------------------+
| SIMPUS-Mini          Beranda | Buku | Anggota | Peminjaman       Petugas |
+--------------------------------------------------------------------------+
|                                                                          |
|  Anggota / Tambah Anggota                                                |
|                                                                          |
|  Tambah Anggota Baru                                                     |
|  Lengkapi informasi berikut untuk menambahkan anggota !                  |
|                                                                          |
|  ┌────────────────────────────────────────────────────────────────────┐  |
|  │                                                                    │  |
|  │                                                                    │  |
|  │  Nama Lengkap                                                      │  |
|  │  [____________________________________________________________]    │  |
|  |                                                                    |  |
|  │  No. Anggota                                                       │  |
|  │  [____________________________________________________________]    │  |
|  |                                                                    |  |
|  │  Email                                                             │  |
|  │  [____________________________________________________________]    │  |
|  │                                                                    │  |
|  │  Alamat                                                            │  |
|  │  [____________________________________________________________]    │  |
|  │                                                                    │  |
|  │  No. HP                                                            │  |
|  │  [________________________]                                        │  |
|  │                                                                    │  |
|  │  ────────────────────────────────────────────────────────────────  │  |
|  │                                             [Batal]  [Simpan]      │  |
|  │                                                                    │  |
|  └────────────────────────────────────────────────────────────────────┘  |
|                                                                          |
+--------------------------------------------------------------------------+
```

## User Flow Mencari Anggota yang Memiliki Tunggakan

```
[Dashboard] -> [Menu "Anggota"] -> [Cari anggota]

-> [Pilih anggota] -> [Lihat riwayat peminjaman]

-> [Cek tunggakan] -> [Tampilkan buku yang terlambat]

-> [Tampilkan status tunggakan]
```

## Edge Case — Anggota Mencoba Meminjam Buku yang Masih Dipinjam
```
[Petugas memilih Anggota] -> [Petugas memilih Buku]

-> [Cek peminjaman aktif]

-> [Buku sudah dipinjam anggota?]

-> Ya: [Tolak peminjaman & tampilkan peringatan]
```