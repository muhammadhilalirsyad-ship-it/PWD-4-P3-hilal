<?php
session_start();

// Koneksi ke database
$koneksi = new PDO(
    "mysql:host=localhost;dbname=perpustakaan;charset=utf8mb4",
    "root",
    ""
);

// Mengaktifkan error PDO
$koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fungsi keamanan tampilan
function aman($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>
