<?php
require_once '../admin/cek_admin.php';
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

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM pengguna WHERE id_pengguna = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Pengguna | TICKETIN</title>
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
    <h2>Pengguna Tidak Dapat Dihapus</h2>
    <p>
        Data pengguna mungkin sudah digunakan dalam pemesanan.
        Hapus tidak dapat dilakukan karena perlindungan relasi database.
    </p>
    <a href="index.php">Kembali ke Daftar Pengguna</a>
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

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM pengguna WHERE id_pengguna = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hapus Pengguna | TICKETIN</title>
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
    <h2>Pengguna Tidak Dapat Dihapus</h2>
    <p>
        Data pengguna mungkin sudah digunakan dalam pemesanan.
        Hapus tidak dapat dilakukan karena perlindungan relasi database.
    </p>
    <a href="index.php">Kembali ke Daftar Pengguna</a>
</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
