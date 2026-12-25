<?php
// Jobsheet 11 - Pencegahan CSRF (token per sesi).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Membuat token acak SEKALI per sesi, lalu dipakai ulang.
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Menghasilkan <input type="hidden"> untuk disisipkan di dalam <form method="post">.
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Dipanggil di awal setiap halaman proses (POST). Token salah/tidak ada => 403 + berhenti.
function csrf_verify()
{
    $token = $_POST['csrf_token'] ?? '';

    if ($token === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        die('Permintaan ditolak: token CSRF tidak valid atau kedaluwarsa.');
    }
}