
<?php
session_start();
include '../koneksi.php';
require_once '../includes/security.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

$kode = $_GET['kode'] ?? '';


$sql = "
    SELECT
        pemesanan.id_pemesanan,
        pemesanan.kode_booking,
        pemesanan.total_bayar,
        pengguna.nama,
        tiket.nama_tiket,
        `event`.nama_event,
        pembayaran.status,
        pembayaran.metode
    FROM pemesanan
    JOIN pengguna
        ON pemesanan.id_pengguna = pengguna.id_pengguna
    JOIN tiket
        ON pemesanan.id_tiket = tiket.id_tiket
    JOIN `event`
        ON tiket.id_event = `event`.id_event
    LEFT JOIN pembayaran
        ON pemesanan.id_pemesanan = pembayaran.id_pemesanan
    WHERE pemesanan.kode_booking = ?
";

if ($_SESSION['role'] === 'admin') {

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $kode);

} else {

    $sql .= " AND pemesanan.id_pengguna = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $kode,
        $_SESSION['id_pengguna']
    );
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    http_response_code(404);
    die("Data pembayaran tidak ditemukan atau kamu tidak memiliki akses.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 40px 20px;
    font-family: Arial, sans-serif;
    background: #0b1020;
    color: white;
}

.container {
    max-width: 550px;
    margin: auto;
    padding: 30px;
    border-radius: 16px;
    background: #171d35;
    border: 1px solid #343b5c;
}

h2 {
    color: #b9a5ff;
}

.info {
    padding: 15px;
    margin: 20px 0;
    background: #10172d;
    border-radius: 10px;
}

.info p {
    margin: 10px 0;
}

label {
    display: block;
    margin: 18px 0 8px;
}

select {
    width: 100%;
    padding: 13px;
    border-radius: 8px;
    background: #0e1429;
    color: white;
    border: 1px solid #424b70;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.back {
    display: block;
    margin-top: 20px;
    color: #b9a5ff;
    text-decoration: none;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="container">

<h2>Pembayaran Tiket</h2>
<p>Silakan pilih metode pembayaran kamu.</p>

<div class="info">
    <p><b>Kode Booking:</b> <?= htmlspecialchars($data['kode_booking']) ?></p>
    <p><b>Nama:</b> <?= htmlspecialchars($data['nama']) ?></p>
    <p><b>Event:</b> <?= htmlspecialchars($data['nama_event']) ?></p>
    <p><b>Jenis Tiket:</b> <?= htmlspecialchars($data['nama_tiket']) ?></p>
    <p><b>Total:</b> Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?></p>
    <p><b>Status:</b> <?= htmlspecialchars($data['status'] ?? 'Belum Dibayar') ?></p>
</div>

<?php if ($data['status'] === 'Berhasil'): ?>

    <p>Pembayaran sudah berhasil dicatat.</p>

<?php else: ?>

<form action="proses.php" method="POST">
    <?= csrf_field() ?>

    <input type="hidden" name="id_pemesanan"
           value="<?= $data['id_pemesanan'] ?>">

    <input type="hidden" name="kode_booking"
           value="<?= htmlspecialchars($data['kode_booking']) ?>">

    <label>Metode Pembayaran</label>

    <select name="metode" required>
        <option value="">-- Pilih Metode --</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="E-Wallet">E-Wallet</option>
        <option value="QRIS">QRIS</option>
    </select>

    <button type="submit">Konfirmasi Pembayaran</button>

</form>

<?php endif; ?>

<a class="back" href="../index.php">← Kembali ke Beranda</a>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
