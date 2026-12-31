<?php
require_once '../ticket_manager/cek_ticket_manager.php';
require_once '../includes/audit.php';
include '../koneksi.php';

$events = mysqli_query($conn, "SELECT * FROM `event` ORDER BY nama_event ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_event = filter_input(INPUT_POST, 'id_event', FILTER_VALIDATE_INT);
    $nama = trim($_POST['nama_tiket'] ?? '');
    $harga = $_POST['harga'] ?? '';
    $kuota = filter_input(INPUT_POST, 'kuota', FILTER_VALIDATE_INT);

    if (!$id_event || $nama === '' || !is_numeric($harga)
        || (float)$harga < 0 || $kuota === false || $kuota === null || $kuota < 0) {

        $error = "Periksa kembali seluruh data yang dimasukkan.";

    } else {

        $check = mysqli_prepare($conn, "SELECT id_event FROM `event` WHERE id_event = ?");
        mysqli_stmt_bind_param($check, "i", $id_event);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            $error = "Event yang dipilih tidak ditemukan.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO tiket (id_event, nama_tiket, harga, kuota)
                 VALUES (?, ?, ?, ?)"
            );

            $harga = (float)$harga;
            mysqli_stmt_bind_param($stmt, "isdi", $id_event, $nama, $harga, $kuota);

            if (mysqli_stmt_execute($stmt)) {
                $newTiketId = (int)mysqli_insert_id($conn);
                catat_log_histori_tiket($conn, 'INSERT', $newTiketId, null, format_tiket_snapshot($id_event, $nama, $harga, $kuota));
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);
                header("Location: index.php");
                exit;
            }

            $error = "Gagal menyimpan tiket.";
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
<title>Tambah Tiket | TICKETIN</title>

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
    outline: none;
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

.empty {
    color: #ff9ca9;
    margin-bottom: 20px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="form-box">

<h1>Tambah Tiket</h1>
<p>Masukkan jenis tiket untuk event yang tersedia.</p>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (mysqli_num_rows($events) > 0): ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Pilih Event</label>
    <select name="id_event" required>
        <option value="">-- Pilih Event --</option>

        <?php while ($event = mysqli_fetch_assoc($events)): ?>
            <option value="<?= (int)$event['id_event'] ?>"
                <?= (isset($_POST['id_event']) && $_POST['id_event'] == $event['id_event']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($event['nama_event'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Nama Tiket</label>
    <input type="text" name="nama_tiket"
           placeholder="Contoh: VIP / Regular"
           maxlength="80" required
           value="<?= htmlspecialchars($_POST['nama_tiket'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label>Harga Tiket (Rp)</label>
    <input type="number" name="harga"
           min="0" step="0.01" required
           placeholder="Contoh: 100000">

    <label>Kuota Tiket</label>
    <input type="number" name="kuota"
           min="0" required
           placeholder="Contoh: 100">

    <button type="submit">Simpan Tiket</button>
    <a href="index.php" class="back">Kembali</a>

</form>

<?php else: ?>

    <div class="empty">
        Belum ada event. Tambahkan event terlebih dahulu.
    </div>

    <a href="../event/tambah.php" class="back">Tambah Event</a>
    <a href="index.php" class="back">Kembali</a>

<?php endif; ?>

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

        $error = "Periksa kembali seluruh data yang dimasukkan.";

    } else {

        $check = mysqli_prepare($conn, "SELECT id_event FROM `event` WHERE id_event = ?");
        mysqli_stmt_bind_param($check, "i", $id_event);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) === 0) {
            $error = "Event yang dipilih tidak ditemukan.";
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO tiket (id_event, nama_tiket, harga, kuota)
                 VALUES (?, ?, ?, ?)"
            );

            $harga = (float)$harga;
            mysqli_stmt_bind_param($stmt, "isdi", $id_event, $nama, $harga, $kuota);

            if (mysqli_stmt_execute($stmt)) {
                $newTiketId = (int)mysqli_insert_id($conn);
                catat_log_histori_tiket($conn, 'INSERT', $newTiketId, null, format_tiket_snapshot($id_event, $nama, $harga, $kuota));
                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);
                header("Location: index.php");
                exit;
            }

            $error = "Gagal menyimpan tiket.";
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
<title>Tambah Tiket | TICKETIN</title>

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
    outline: none;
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

.empty {
    color: #ff9ca9;
    margin-bottom: 20px;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="form-box">

<h1>Tambah Tiket</h1>
<p>Masukkan jenis tiket untuk event yang tersedia.</p>

<?php if ($error): ?>
    <div class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<?php if (mysqli_num_rows($events) > 0): ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Pilih Event</label>
    <select name="id_event" required>
        <option value="">-- Pilih Event --</option>

        <?php while ($event = mysqli_fetch_assoc($events)): ?>
            <option value="<?= (int)$event['id_event'] ?>"
                <?= (isset($_POST['id_event']) && $_POST['id_event'] == $event['id_event']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($event['nama_event'], ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Nama Tiket</label>
    <input type="text" name="nama_tiket"
           placeholder="Contoh: VIP / Regular"
           maxlength="80" required
           value="<?= htmlspecialchars($_POST['nama_tiket'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label>Harga Tiket (Rp)</label>
    <input type="number" name="harga"
           min="0" step="0.01" required
           placeholder="Contoh: 100000">

    <label>Kuota Tiket</label>
    <input type="number" name="kuota"
           min="0" required
           placeholder="Contoh: 100">

    <button type="submit">Simpan Tiket</button>
    <a href="index.php" class="back">Kembali</a>

</form>

<?php else: ?>

    <div class="empty">
        Belum ada event. Tambahkan event terlebih dahulu.
    </div>

    <a href="../event/tambah.php" class="back">Tambah Event</a>
    <a href="index.php" class="back">Kembali</a>

<?php endif; ?>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
