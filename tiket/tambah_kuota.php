<?php
require_once '../ticket_manager/cek_ticket_manager.php';
require_once '../includes/audit.php';

include '../koneksi.php';

$id_tiket = (int) ($_GET['id'] ?? 0);
$pesan = '';

$stmt = mysqli_prepare($conn, "
    SELECT tiket.id_event, tiket.nama_tiket, tiket.harga, tiket.kuota, `event`.nama_event
    FROM tiket
    JOIN `event` ON tiket.id_event = `event`.id_event
    WHERE tiket.id_tiket = ?
");

mysqli_stmt_bind_param($stmt, "i", $id_tiket);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tiket = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$tiket) {
    die("Data tiket tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tambahan = (int) ($_POST['tambahan'] ?? 0);

    if ($tambahan <= 0) {
        $pesan = "Jumlah tambahan harus lebih dari 0.";
    } else {
        $stmt = mysqli_prepare($conn, "
            UPDATE tiket
            SET kuota = kuota + ?
            WHERE id_tiket = ?
        ");

        mysqli_stmt_bind_param($stmt, "ii", $tambahan, $id_tiket);

        if (mysqli_stmt_execute($stmt)) {
            $oldQ = (int)$tiket['kuota'];
            $oldSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], $oldQ);
            $newSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], $oldQ + $tambahan);
            catat_log_histori_tiket($conn, 'UPDATE', $id_tiket, $oldSnap, $newSnap);
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menambahkan kuota.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kuota - TICKETIN</title>

<style>
body {
    margin: 0;
    padding: 30px;
    background: #0b1020;
    color: white;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: #171d35;
    border: 1px solid #343b5c;
    border-radius: 15px;
}

h2 {
    color: #b9a5ff;
}

input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    margin: 12px 0 20px;
    background: #0b1020;
    color: white;
    border: 1px solid #454e72;
    border-radius: 8px;
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(90deg, #7657e8, #3989e8);
}

a {
    display: inline-block;
    margin-top: 20px;
    color: #b9a5ff;
    text-decoration: none;
}

.pesan {
    color: #ff9ca8;
    margin-bottom: 15px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>
<div class="container">

    <h2>Tambah Kuota Tiket</h2>

    <p>Event: <?= htmlspecialchars($tiket['nama_event']) ?></p>
    <p>Jenis Tiket: <?= htmlspecialchars($tiket['nama_tiket']) ?></p>
    <p>Kuota Saat Ini: <b><?= $tiket['kuota'] ?></b></p>

    <?php if ($pesan): ?>
        <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">
    <?= csrf_field() ?>
        <label>Jumlah Kuota yang Ditambahkan</label>

        <input
            type="number"
            name="tambahan"
            min="1"
            placeholder="Contoh: 20"
            required
        >

        <button type="submit">Tambah Kuota</button>
    </form>

    <a href="index.php">← Kembali ke Kelola Tiket</a>

</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_form();
    $tambahan = (int) ($_POST['tambahan'] ?? 0);

    if ($tambahan <= 0) {
        $pesan = "Jumlah tambahan harus lebih dari 0.";
    } else {
        $stmt = mysqli_prepare($conn, "
            UPDATE tiket
            SET kuota = kuota + ?
            WHERE id_tiket = ?
        ");

        mysqli_stmt_bind_param($stmt, "ii", $tambahan, $id_tiket);

        if (mysqli_stmt_execute($stmt)) {
            $oldQ = (int)$tiket['kuota'];
            $oldSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], $oldQ);
            $newSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], $oldQ + $tambahan);
            catat_log_histori_tiket($conn, 'UPDATE', $id_tiket, $oldSnap, $newSnap);
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menambahkan kuota.";
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Kuota - TICKETIN</title>

<style>
body {
    margin: 0;
    padding: 30px;
    background: #0b1020;
    color: white;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: #171d35;
    border: 1px solid #343b5c;
    border-radius: 15px;
}

h2 {
    color: #b9a5ff;
}

input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    margin: 12px 0 20px;
    background: #0b1020;
    color: white;
    border: 1px solid #454e72;
    border-radius: 8px;
}

button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    background: linear-gradient(90deg, #7657e8, #3989e8);
}

a {
    display: inline-block;
    margin-top: 20px;
    color: #b9a5ff;
    text-decoration: none;
}

.pesan {
    color: #ff9ca8;
    margin-bottom: 15px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>
<div class="container">

    <h2>Tambah Kuota Tiket</h2>

    <p>Event: <?= htmlspecialchars($tiket['nama_event']) ?></p>
    <p>Jenis Tiket: <?= htmlspecialchars($tiket['nama_tiket']) ?></p>
    <p>Kuota Saat Ini: <b><?= $tiket['kuota'] ?></b></p>

    <?php if ($pesan): ?>
        <p class="pesan"><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">
    <?= csrf_field() ?>
        <label>Jumlah Kuota yang Ditambahkan</label>

        <input
            type="number"
            name="tambahan"
            min="1"
            placeholder="Contoh: 20"
            required
        >

        <button type="submit">Tambah Kuota</button>
    </form>

    <a href="index.php">← Kembali ke Kelola Tiket</a>

</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
