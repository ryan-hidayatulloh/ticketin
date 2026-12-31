
<?php
include 'koneksi.php';
require_once 'includes/security.php';
require_once 'includes/audit.php';

session_start();

$pesan_error = '';

if (isset($_POST['daftar'])) {
    require_csrf_form();
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama === '' || $email === '' || $password === '') {
        $pesan_error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan_error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $pesan_error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan_error = "Konfirmasi password tidak cocok.";
    } else {
        // Periksa apakah email sudah digunakan
        $stmt = mysqli_prepare($conn, "
            SELECT id_pengguna FROM pengguna WHERE email = ?
        ");

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan_error = "Email sudah terdaftar. Gunakan email lain.";
        } else {
            // Hash password sebelum disimpan
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt_insert = mysqli_prepare($conn, "
                INSERT INTO pengguna (nama, email, password, role)
                VALUES (?, ?, ?, 'user')
            ");

            mysqli_stmt_bind_param(
                $stmt_insert,
                "sss",
                $nama,
                $email,
                $password_hash
            );

            if (mysqli_stmt_execute($stmt_insert)) {
                $newUserId = (int)mysqli_insert_id($conn);
                catat_log_akses($conn, $newUserId, 'REGISTER', 'Email: ' . $email);
                mysqli_stmt_close($stmt_insert);
                mysqli_stmt_close($stmt);

                header("Location: login.php?daftar=berhasil");
                exit;
            } else {
                $pesan_error = "Registrasi gagal. Silakan coba lagi.";
            }

            mysqli_stmt_close($stmt_insert);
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
<title>Daftar Akun - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
    font-family: Arial, sans-serif;
    background: #080b16;
    color: white;
}

.container {
    width: 100%;
    max-width: 450px;
    padding: 35px;
    background: #171729;
    border: 1px solid #343b5c;
    border-radius: 18px;
    box-shadow: 0 15px 45px rgba(0,0,0,0.3);
}

.logo {
    text-align: center;
    font-size: 27px;
    font-weight: bold;
    margin-bottom: 25px;
}

.logo span {
    color: #a78bfa;
}

h2 {
    text-align: center;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #969db4;
    font-size: 14px;
    margin-bottom: 25px;
}

label {
    display: block;
    margin: 16px 0 8px;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 13px;
    border-radius: 9px;
    border: 1px solid #424b70;
    background: #0e1429;
    color: white;
    outline: none;
}

input:focus {
    border-color: #a78bfa;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}

.error {
    padding: 12px;
    border-radius: 8px;
    background: #572c3c;
    color: #ffd7df;
    font-size: 14px;
}

.footer {
    text-align: center;
    color: #969db4;
    font-size: 14px;
    margin-top: 22px;
}

a {
    color: #b9a5ff;
    text-decoration: none;
}
</style>
<link rel="stylesheet" href="assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="assets/css/lily-bg.css">
</head>

<body>

<div class="container">

    <div class="logo">TICKET<span>IN.</span></div>

    <h2>Buat Akun Baru</h2>

    <p class="subtitle">
        Daftar sekarang dan temukan pengalaman event terbaikmu.
    </p>

    <?php if ($pesan_error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($pesan_error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

        <label>Nama Lengkap</label>
        <input
            type="text"
            name="nama"
            placeholder="Masukkan nama lengkap"
            value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            placeholder="contoh@email.com"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Minimal 8 karakter"
            minlength="8"
            required
        >

        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="konfirmasi"
            placeholder="Ulangi password"
            required
        >

        <button type="submit" name="daftar">
            Daftar Sekarang
        </button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="login.php">Login di sini</a>
    </div>

    <div class="footer">
        <a href="index.php">← Kembali ke Beranda</a>
    </div>

</div>

<script src="assets/js/page-transition.js" defer></script>
<script src="assets/js/lily-bg.js" defer></script>
</body>
</html>
