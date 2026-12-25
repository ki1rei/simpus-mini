<?php
// ALAT BANTU DEVELOPMENT - hapus sebelum dikumpulkan/dipublikasikan.
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Debug Session</title>
</head>
<body>
    <h1>Isi Session</h1>
    <pre><?php echo htmlspecialchars(print_r($_SESSION, true), ENT_QUOTES, 'UTF-8'); ?></pre>
</body>
</html>