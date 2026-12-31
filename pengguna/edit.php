<?php
require_once '../admin/cek_admin.php';
include '../koneksi.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("ID pengguna tidak valid.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM pengguna WHERE id_pengguna = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    die("Pengguna tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Nama dan email harus diisi dengan benar.";
    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE pengguna SET nama = ?, email = ?
             WHERE id_pengguna = ?"
        );

        mysqli_stmt_bind_param($update, "ssi", $nama, $email, $id);

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            header("Location: index.php");
            exit;
        } else {
            $error = mysqli_stmt_errno($update) === 1062
                ? "Email sudah digunakan pengguna lain."
                : "Gagal memperbarui pengguna.";
        }

        mysqli_stmt_close($update);
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pengguna | TICKETIN</title>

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

input {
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

<h1>Edit Pengguna</h1>
<p>Perbarui informasi pengguna TICKETIN.</p>

<?php if ($error): ?>
    <div class="error"><?= h($error) ?></div>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Nama Lengkap</label>
    <input type="text" name="nama"
           maxlength="100" required
           value="<?= h($user['nama']) ?>">

    <label>Email</label>
    <input type="email" name="email"
           maxlength="100" required
           value="<?= h($user['email']) ?>">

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

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Nama dan email harus diisi dengan benar.";
    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE pengguna SET nama = ?, email = ?
             WHERE id_pengguna = ?"
        );

        mysqli_stmt_bind_param($update, "ssi", $nama, $email, $id);

        if (mysqli_stmt_execute($update)) {
            mysqli_stmt_close($update);
            header("Location: index.php");
            exit;
        } else {
            $error = mysqli_stmt_errno($update) === 1062
                ? "Email sudah digunakan pengguna lain."
                : "Gagal memperbarui pengguna.";
        }

        mysqli_stmt_close($update);
    }
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pengguna | TICKETIN</title>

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

input {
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

<h1>Edit Pengguna</h1>
<p>Perbarui informasi pengguna TICKETIN.</p>

<?php if ($error): ?>
    <div class="error"><?= h($error) ?></div>
<?php endif; ?>

<form method="POST">
    <?= csrf_field() ?>

    <label>Nama Lengkap</label>
    <input type="text" name="nama"
           maxlength="100" required
           value="<?= h($user['nama']) ?>">

    <label>Email</label>
    <input type="email" name="email"
           maxlength="100" required
           value="<?= h($user['email']) ?>">

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php" class="back">Kembali</a>

</form>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
