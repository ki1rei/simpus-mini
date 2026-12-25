<?php
$page_title = "Demo CSP";
include __DIR__ . '/includes/header.php';
?>
        <section>
            <h2>Demo Content-Security-Policy</h2>
            <p>Halaman ini memuat inline script. Jika CSP aktif, script diblokir dan tidak ada pop-up.</p>
            <script>alert('Inline script ini dijalankan (CSP TIDAK aktif)');</script>
        </section>
<?php include __DIR__ . '/includes/footer.php'; ?>