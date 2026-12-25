<?php
/**
 * Script migrasi data lama.
 * Membaca data/buku.json (peninggalan jobsheet-06) lalu memasukkan
 * seluruh isinya ke tabel `buku` di database lewat INSERT.
 *
 * Cara pakai: jalankan langsung lewat browser atau CLI, sekali saja.
 *   - Browser : http://localhost/jobsheet-08/migrasi_buku.php
 *   - CLI     : php migrasi_buku.php
 */

require_once __DIR__ . '/includes/koneksi.php';

$pathJson = __DIR__ . '/data/buku.json';

if (!file_exists($pathJson)) {
    die("File tidak ditemukan: $pathJson");
}

$isiFile = file_get_contents($pathJson);
$daftarBukuLama = json_decode($isiFile, true);

if ($daftarBukuLama === null) {
    die("Gagal membaca JSON. Pastikan format file valid.");
}

$stmt = $pdo->prepare("
    INSERT INTO buku (judul, pengarang, tahun, stok, kategori)
    VALUES (:judul, :pengarang, :tahun, :stok, :kategori)
");

$berhasil = 0;
$gagal = 0;

foreach ($daftarBukuLama as $buku) {
    try {
        $stmt->execute([
            ':judul'     => $buku['judul'] ?? '',
            ':pengarang' => $buku['pengarang'] ?? '',
            ':tahun'     => $buku['tahun'] ?? null,
            ':stok'      => $buku['stok'] ?? 0,
            ':kategori'  => $buku['kategori'] ?? null,
        ]);
        $berhasil++;
        echo "Berhasil migrasi: " . htmlspecialchars($buku['judul'] ?? '(tanpa judul)') . "<br>";
    } catch (PDOException $e) {
        $gagal++;
        echo "Gagal migrasi: " . htmlspecialchars($buku['judul'] ?? '(tanpa judul)')
            . " - " . htmlspecialchars($e->getMessage()) . "<br>";
    }
}

echo "<hr>";
echo "Selesai. Total data: " . count($daftarBukuLama) . " | Berhasil: $berhasil | Gagal: $gagal";