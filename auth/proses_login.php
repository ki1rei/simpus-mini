<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/koneksi.php';

csrf_verify();

// Maksimal percobaan login
$max_attempts = 3;

// Ambil jumlah percobaan gagal
$login_attempts = $_SESSION['login_attempts'] ?? 0;

// Kalau sudah mencapai batas
if ($login_attempts >= $max_attempts) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Terlalu banyak percobaan login. Silakan coba lagi nanti.'
    ];

    header('Location: login.php');
    exit;
}

// Ambil input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi input kosong
if ($username === '' || $password === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'pesan' => 'Username dan password wajib diisi.'
    ];

    header('Location: login.php');
    exit;
}

// Cari user berdasarkan username
$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = :username"
);

$stmt->execute([
    'username' => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Cek username dan password
if ($user && password_verify($password, $user['password'])) {

    // Regenerasi session ID setelah login berhasil untuk mencegah session fixation.
    session_regenerate_id(true);

    // Login berhasil → reset percobaan gagal
    $_SESSION['login_attempts'] = 0;

    // Simpan data user ke session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];

    header('Location: ../index.php');
    exit;
}

// Login gagal → tambah jumlah percobaan
$_SESSION['login_attempts'] = $login_attempts + 1;

$sisa = $max_attempts - $_SESSION['login_attempts'];

if ($sisa > 0) {
    $pesan = "Username atau password salah. Sisa percobaan: $sisa kali.";
} else {
    $pesan = "Username atau password salah. Login diblokir karena terlalu banyak percobaan.";
}

$_SESSION['flash'] = [
    'type' => 'error',
    'pesan' => $pesan
];

header('Location: login.php');
exit;