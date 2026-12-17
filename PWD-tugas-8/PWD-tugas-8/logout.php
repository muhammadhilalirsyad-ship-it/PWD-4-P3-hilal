
<?php
require_once 'config.php';

// Menghapus seluruh session
$_SESSION = [];

// Mengakhiri session
session_destroy();

// Kembali ke halaman login
header("Location: login.php");
exit;
?>
