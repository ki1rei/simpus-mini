<?php

$host = "localhost";
$port = "5432";
$db = "simpus_mini";
$user = "postgres";
$pass = "12345678";

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    // Detail teknis dicatat di log server, TIDAK ditampilkan ke pengunjung.
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die('Terjadi gangguan pada server. Silakan coba lagi nanti.');
}