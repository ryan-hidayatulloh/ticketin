<?php
require_once '../admin/cek_admin.php';
require_once '../includes/audit.php';
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

$oldStmt = mysqli_prepare($conn, "SELECT id_event, nama_tiket, harga, kuota FROM tiket WHERE id_tiket = ? LIMIT 1");
mysqli_stmt_bind_param($oldStmt, "i", $id);
mysqli_stmt_execute($oldStmt);
$oldRow = mysqli_fetch_assoc(mysqli_stmt_get_result($oldStmt));
mysqli_stmt_close($oldStmt);

$stmt = mysqli_prepare($conn, "DELETE FROM tiket WHERE id_tiket = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    if ($oldRow) {
        $oldSnap = format_tiket_snapshot((int)$oldRow['id_event'], (string)$oldRow['nama_tiket'], $oldRow['harga'], (int)$oldRow['kuota']);
        catat_log_histori_tiket($conn, 'DELETE', $id, $oldSnap, null);
    }
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

$error = "Tiket tidak dapat dihapus karena mungkin sudah digunakan dalam pemesanan.";

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Tiket | TICKETIN</title>
<style>
body {
    background: #080b16;
    color: white;
    font-family: Arial, sans-serif;
    display: grid;
    place-items: center;
    min-height: 100vh;
    padding: 20px;
}
.box {
    background: #131a2c;
    border: 1px solid #ffffff20;
    border-radius: 15px;
    padding: 30px;
    max-width: 450px;
}
p {
    color: #ff9ca9;
    line-height: 1.6;
    margin-bottom: 25px;
}
a {
    background: #4778ed;
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    text-decoration: none;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>
<body>
<div class="box">
    <h2>Tiket Tidak Dapat Dihapus</h2>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">Kembali ke Daftar Tiket</a>
</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}
require_csrf_form();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

$oldStmt = mysqli_prepare($conn, "SELECT id_event, nama_tiket, harga, kuota FROM tiket WHERE id_tiket = ? LIMIT 1");
mysqli_stmt_bind_param($oldStmt, "i", $id);
mysqli_stmt_execute($oldStmt);
$oldRow = mysqli_fetch_assoc(mysqli_stmt_get_result($oldStmt));
mysqli_stmt_close($oldStmt);

$stmt = mysqli_prepare($conn, "DELETE FROM tiket WHERE id_tiket = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    if ($oldRow) {
        $oldSnap = format_tiket_snapshot((int)$oldRow['id_event'], (string)$oldRow['nama_tiket'], $oldRow['harga'], (int)$oldRow['kuota']);
        catat_log_histori_tiket($conn, 'DELETE', $id, $oldSnap, null);
    }
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

$error = "Tiket tidak dapat dihapus karena mungkin sudah digunakan dalam pemesanan.";

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Tiket | TICKETIN</title>
<style>
body {
    background: #080b16;
    color: white;
    font-family: Arial, sans-serif;
    display: grid;
    place-items: center;
    min-height: 100vh;
    padding: 20px;
}
.box {
    background: #131a2c;
    border: 1px solid #ffffff20;
    border-radius: 15px;
    padding: 30px;
    max-width: 450px;
}
p {
    color: #ff9ca9;
    line-height: 1.6;
    margin-bottom: 25px;
}
a {
    background: #4778ed;
    color: white;
    padding: 12px 18px;
    border-radius: 8px;
    text-decoration: none;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>
<body>
<div class="box">
    <h2>Tiket Tidak Dapat Dihapus</h2>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">Kembali ke Daftar Tiket</a>
</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
