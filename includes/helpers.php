<?php
// Jobsheet 11 - Pencegahan XSS.
// Bungkus SETIAP data dari database / $_GET / $_POST / $_SESSION
// yang dicetak ke HTML dengan fungsi ini.
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}