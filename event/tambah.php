<?php
require_once '../ticket_manager/cek_ticket_manager.php';
include '../koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_event'] ?? '');
    $tanggal = $_POST['tanggal_event'] ?? '';

    if ($nama === '' || $tanggal === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO `event` (nama_event, tanggal_event) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ss", $nama, $tanggal);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menambahkan event.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Event | TICKETIN</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #080b16;
    color: white;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 20px;
}

.form-box {
    width: 100%;
    max-width: 480px;
    background: #131a2c;
    border: 1px solid #ffffff20;
    padding: 35px;
    border-radius: 18px;
}

h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

p {
    color: #969db4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 10px;
    font-size: 13px;
}

input {
    width: 100%;
    padding: 14px;
    margin-bottom: 22px;
    border-radius: 9px;
    border: 1px solid #ffffff25;
    background: #202941;
    color: white;
    outline: none;
}

input:focus {
    border-color: #a78bfa;
}

button, .back {
    display: inline-block;
    padding: 13px 20px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(110deg,#8064e9,#4778ed);
    color: white;
    cursor: pointer;
    text-decoration: none;
    font-size: 13px;
}

.back {
    background: #252e46;
    margin-left: 7px;
}

.error {
    color: #ff7b8b;
    margin-bottom: 18px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="form-box">

    <h1>Tambah Event</h1>
    <p>Masukkan informasi event baru ke TICKETIN.</p>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST">
    <?= csrf_field() ?>

        <label>Nama Event</label>
        <input
            type="text"
            name="nama_event"
            placeholder="Contoh: SPARK Modern Dance"
            maxlength="150"
            required
        >

        <label>Tanggal Event</label>
        <input
            type="date"
            name="tanggal_event"
            required
        >

        <button type="submit">Simpan Event</button>

        <a href="index.php" class="back">Kembali</a>

    </form>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_form();

    $nama = trim($_POST['nama_event'] ?? '');
    $tanggal = $_POST['tanggal_event'] ?? '';

    if ($nama === '' || $tanggal === '') {
        $error = 'Semua kolom wajib diisi.';
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO `event` (nama_event, tanggal_event) VALUES (?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "ss", $nama, $tanggal);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menambahkan event.';
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Event | TICKETIN</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #080b16;
    color: white;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 20px;
}

.form-box {
    width: 100%;
    max-width: 480px;
    background: #131a2c;
    border: 1px solid #ffffff20;
    padding: 35px;
    border-radius: 18px;
}

h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

p {
    color: #969db4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 10px;
    font-size: 13px;
}

input {
    width: 100%;
    padding: 14px;
    margin-bottom: 22px;
    border-radius: 9px;
    border: 1px solid #ffffff25;
    background: #202941;
    color: white;
    outline: none;
}

input:focus {
    border-color: #a78bfa;
}

button, .back {
    display: inline-block;
    padding: 13px 20px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(110deg,#8064e9,#4778ed);
    color: white;
    cursor: pointer;
    text-decoration: none;
    font-size: 13px;
}

.back {
    background: #252e46;
    margin-left: 7px;
}

.error {
    color: #ff7b8b;
    margin-bottom: 18px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="form-box">

    <h1>Tambah Event</h1>
    <p>Masukkan informasi event baru ke TICKETIN.</p>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST">
    <?= csrf_field() ?>

        <label>Nama Event</label>
        <input
            type="text"
            name="nama_event"
            placeholder="Contoh: SPARK Modern Dance"
            maxlength="150"
            required
        >

        <label>Tanggal Event</label>
        <input
            type="date"
            name="tanggal_event"
            required
        >

        <button type="submit">Simpan Event</button>

        <a href="index.php" class="back">Kembali</a>

    </form>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
