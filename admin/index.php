
<?php
require_once 'cek_admin.php';
include '../koneksi.php';

// Menghitung jumlah event
$total_event = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM `event`")
)['total'];

// Menghitung jumlah tiket
$total_tiket = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM tiket")
)['total'];

// Menghitung jumlah pengguna
$total_pengguna = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pengguna")
)['total'];

// Menghitung jumlah pemesanan
$total_pemesanan = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemesanan")
)['total'];

// Menghitung pembayaran berhasil
$total_berhasil = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM pembayaran
        WHERE status = 'Berhasil'
    ")
)['total'];

// Menghitung total pendapatan dari pembayaran berhasil
$total_pendapatan = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COALESCE(SUM(pemesanan.total_bayar), 0) AS total
        FROM pemesanan
        JOIN pembayaran
        ON pemesanan.id_pemesanan = pembayaran.id_pemesanan
        WHERE pembayaran.status = 'Berhasil'
    ")
)['total'];

// Mengambil lima transaksi terbaru
$transaksi = mysqli_query($conn, "
    SELECT
        pemesanan.kode_booking,
        pengguna.nama,
        `event`.nama_event,
        pemesanan.total_bayar,
        pembayaran.status
    FROM pemesanan
    JOIN pengguna
        ON pemesanan.id_pengguna = pengguna.id_pengguna
    JOIN tiket
        ON pemesanan.id_tiket = tiket.id_tiket
    JOIN `event`
        ON tiket.id_event = `event`.id_event
    LEFT JOIN pembayaran
        ON pemesanan.id_pemesanan = pembayaran.id_pemesanan
    ORDER BY pemesanan.id_pemesanan DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 35px;
    font-family: Arial, sans-serif;
    background: #0b1020;
    color: white;
}

.container {
    max-width: 1250px;
    margin: auto;
}

h1 {
    color: #b9a5ff;
    margin-bottom: 8px;
}

.subtitle {
    color: #aab2cc;
    margin-bottom: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.card {
    padding: 25px;
    border-radius: 14px;
    background: #171d35;
    border: 1px solid #343b5c;
}

.card p {
    color: #aab2cc;
    margin: 0 0 12px;
}

.card h2 {
    margin: 0;
    font-size: 30px;
    color: #b9a5ff;
}

.menu {
    margin: 35px 0;
}

.menu h2, .transactions h2 {
    color: #b9a5ff;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.menu a {
    display: block;
    padding: 20px;
    border-radius: 12px;
    background: #171d35;
    border: 1px solid #343b5c;
    color: white;
    text-decoration: none;
    transition: 0.2s;
}

.menu a:hover {
    background: #252d4c;
    border-color: #9277f5;
}

.table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #343b5c;
}

table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    background: #171d35;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #343b5c;
}

th {
    background: #222a49;
    color: #c7b8ff;
}

.status {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.berhasil {
    background: #244b48;
    color: #70e6bd;
}

.pending {
    background: #55452a;
    color: #ffd782;
}

.home {
    display: inline-block;
    margin-top: 30px;
    padding: 13px 20px;
    border-radius: 8px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    text-decoration: none;
}

@media (max-width: 800px) {
    body {
        padding: 20px;
    }

    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .menu-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="container">

    <h1>Dashboard Admin</h1>
    <p class="subtitle">
        Selamat datang di halaman pengelolaan TICKETIN.
        Berikut ringkasan sistem ticketing kamu.
    </p>

    <!-- Ringkasan Data -->
    <div class="cards">

        <div class="card">
            <p>Total Event</p>
            <h2><?= $total_event ?></h2>
        </div>

        <div class="card">
            <p>Total Jenis Tiket</p>
            <h2><?= $total_tiket ?></h2>
        </div>

        <div class="card">
            <p>Total Pengguna</p>
            <h2><?= $total_pengguna ?></h2>
        </div>

        <div class="card">
            <p>Total Pemesanan</p>
            <h2><?= $total_pemesanan ?></h2>
        </div>

        <div class="card">
            <p>Pembayaran Berhasil</p>
            <h2><?= $total_berhasil ?></h2>
        </div>

        <div class="card">
            <p>Total Pendapatan</p>
            <h2 style="font-size: 23px;">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
            </h2>
        </div>

    </div>

    <!-- Menu Admin -->
    <div class="menu">

        <h2>Menu Pengelolaan</h2>

        <div class="menu-grid">

            <a href="../event/index.php">
                <b>Kelola Event</b>
                <p>Tambah, edit, dan hapus event.</p>
            </a>

            <a href="../tiket/index.php">
                <b>Kelola Tiket</b>
                <p>Atur jenis tiket, harga, dan kuota.</p>
            </a>

            <a href="../pengguna/index.php">
                <b>Kelola Pengguna</b>
                <p>Kelola data pengguna.</p>
            </a>

            <a href="../pemesanan/riwayat.php">
                <b>Riwayat Transaksi</b>
                <p>Lihat seluruh pemesanan dan pembayaran.</p>
            </a>

        </div>

    </div>

    <!-- Transaksi Terbaru -->
    <div class="transactions">

        <h2>Transaksi Terbaru</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama Pengguna</th>
                        <th>Event</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($transaksi) > 0): ?>

                        <?php while ($data = mysqli_fetch_assoc($transaksi)): ?>

                            <tr>
                                <td><?= htmlspecialchars($data['kode_booking']) ?></td>
                                <td><?= htmlspecialchars($data['nama']) ?></td>
                                <td><?= htmlspecialchars($data['nama_event']) ?></td>

                                <td>
                                    Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?php if ($data['status'] === 'Berhasil'): ?>
                                        <span class="status berhasil">Berhasil</span>
                                    <?php else: ?>
                                        <span class="status pending">
                                            <?= htmlspecialchars($data['status'] ?? 'Belum Dibayar') ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">Belum ada transaksi.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

    </div>

    <a href="../index.php" class="home">← Kembali ke Beranda</a>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
