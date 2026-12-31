<?php
require_once '../ticket_manager/cek_ticket_manager.php';
require_once '../includes/audit.php';
include '../koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID tiket tidak valid.");
}

$stmt = mysqli_prepare($conn, "SELECT * FROM tiket WHERE id_tiket = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tiket = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$tiket) {
    die("Data tiket tidak ditemukan.");
}

$events = mysqli_query($conn, "SELECT * FROM `event` ORDER BY nama_event ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_event = filter_input(INPUT_POST, 'id_event', FILTER_VALIDATE_INT);
    $nama = trim($_POST['nama_tiket'] ?? '');
    $harga = $_POST['harga'] ?? '';
    $kuota = filter_input(INPUT_POST, 'kuota', FILTER_VALIDATE_INT);

    if (!$id_event || $nama === '' || !is_numeric($harga)
        || (float)$harga < 0 || $kuota === false || $kuota === null || $kuota < 0) {

        $error = "Periksa kembali data tiket.";

    } else {

        $check = mysqli_prepare($conn, "SELECT id_event FROM `event` WHERE id_event = ?");
        mysqli_stmt_bind_param($check, "i", $id_event);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            $error = "Event tidak ditemukan.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE tiket
                 SET id_event = ?, nama_tiket = ?, harga = ?, kuota = ?
                 WHERE id_tiket = ?"
            );

            $harga = (float)$harga;

            mysqli_stmt_bind_param(
                $stmt, "isdii",
                $id_event, $nama, $harga, $kuota, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                $oldSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], (int)$tiket['kuota']);
                $newSnap = format_tiket_snapshot($id_event, $nama, $harga, $kuota);
                catat_log_histori_tiket($conn, 'UPDATE', $id, $oldSnap, $newSnap);
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);
                header("Location: index.php");
                exit;
            }

            $error = "Gagal memperbarui tiket.";
            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Tiket | TICKETIN</title>

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }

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

h1 { margin-bottom: 10px; }

p {
    color: #969db4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 9px;
    font-size: 13px;
}

input, select {
    width: 100%;
    padding: 14px;
    margin-bottom: 21px;
    border-radius: 9px;
    border: 1px solid #ffffff25;
    background: #202941;
    color: white;
}

button, .back {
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
    display: inline-block;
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

<h1>Edit Tiket</h1>
<p>Perbarui informasi jenis tiket TICKETIN.</p>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Pilih Event</label>
    <select name="id_event" required>
        <?php while ($event = mysqli_fetch_assoc($events)): ?>
            <option value="<?= (int)$event['id_event'] ?>"
                <?= (int)$tiket['id_event'] === (int)$event['id_event'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($event['nama_event'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Nama Tiket</label>
    <input type="text" name="nama_tiket"
        maxlength="80" required
        value="<?= htmlspecialchars($tiket['nama_tiket'], ENT_QUOTES, 'UTF-8') ?>">

    <label>Harga Tiket (Rp)</label>
    <input type="number" name="harga"
        min="0" step="0.01" required
        value="<?= htmlspecialchars($tiket['harga'], ENT_QUOTES, 'UTF-8') ?>">

    <label>Kuota Tiket</label>
    <input type="number" name="kuota"
        min="0" required
        value="<?= (int)$tiket['kuota'] ?>">

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php" class="back">Kembali</a>

</form>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_form();

    $id_event = filter_input(INPUT_POST, 'id_event', FILTER_VALIDATE_INT);
    $nama = trim($_POST['nama_tiket'] ?? '');
    $harga = $_POST['harga'] ?? '';
    $kuota = filter_input(INPUT_POST, 'kuota', FILTER_VALIDATE_INT);

    if (!$id_event || $nama === '' || !is_numeric($harga)
        || (float)$harga < 0 || $kuota === false || $kuota === null || $kuota < 0) {

        $error = "Periksa kembali data tiket.";

    } else {

        $check = mysqli_prepare($conn, "SELECT id_event FROM `event` WHERE id_event = ?");
        mysqli_stmt_bind_param($check, "i", $id_event);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            $error = "Event tidak ditemukan.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE tiket
                 SET id_event = ?, nama_tiket = ?, harga = ?, kuota = ?
                 WHERE id_tiket = ?"
            );

            $harga = (float)$harga;

            mysqli_stmt_bind_param(
                $stmt, "isdii",
                $id_event, $nama, $harga, $kuota, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                $oldSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], (int)$tiket['kuota']);
                $newSnap = format_tiket_snapshot($id_event, $nama, $harga, $kuota);
                catat_log_histori_tiket($conn, 'UPDATE', $id, $oldSnap, $newSnap);
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);
                header("Location: index.php");
                exit;
            }

            $error = "Gagal memperbarui tiket.";
            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Tiket | TICKETIN</title>

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }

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

h1 { margin-bottom: 10px; }

p {
    color: #969db4;
    font-size: 13px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-bottom: 9px;
    font-size: 13px;
}

input, select {
    width: 100%;
    padding: 14px;
    margin-bottom: 21px;
    border-radius: 9px;
    border: 1px solid #ffffff25;
    background: #202941;
    color: white;
}

button, .back {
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
    display: inline-block;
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

<h1>Edit Tiket</h1>
<p>Perbarui informasi jenis tiket TICKETIN.</p>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Pilih Event</label>
    <select name="id_event" required>
        <?php while ($event = mysqli_fetch_assoc($events)): ?>
            <option value="<?= (int)$event['id_event'] ?>"
                <?= (int)$tiket['id_event'] === (int)$event['id_event'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($event['nama_event'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Nama Tiket</label>
    <input type="text" name="nama_tiket"
        maxlength="80" required
        value="<?= htmlspecialchars($tiket['nama_tiket'], ENT_QUOTES, 'UTF-8') ?>">

    <label>Harga Tiket (Rp)</label>
    <input type="number" name="harga"
        min="0" step="0.01" required
        value="<?= htmlspecialchars($tiket['harga'], ENT_QUOTES, 'UTF-8') ?>">

    <label>Kuota Tiket</label>
    <input type="number" name="kuota"
        min="0" required
        value="<?= (int)$tiket['kuota'] ?>">

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php" class="back">Kembali</a>

</form>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
