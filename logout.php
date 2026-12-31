<?php
session_start();
include 'koneksi.php';
require_once 'includes/security.php';
require_once 'includes/audit.php';

if (isset($_SESSION['id_pengguna'])) {
    catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'LOGOUT', 'Role: ' . ($_SESSION['role'] ?? 'user'));
}

clear_remember_cookie($conn);

$_SESSION = [];

session_destroy();

header("Location: login.php");
exit;
?>
