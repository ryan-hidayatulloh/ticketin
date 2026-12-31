
<?php
session_start();
include '../koneksi.php';

// Wajib login untuk melihat riwayat
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}


if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'ticket_manager') {

    // Admin dan Ticket Manager dapat melihat semua data pemesanan
    $sql = "
        SELECT
            pemesanan.id_pemesanan,
            pemesanan.kode_booking,
            pemesanan.tanggal_pesan,
            pemesanan.jumlah,
            pemesanan.total_bayar,
            pengguna.nama,
            `event`.nama_event,
            tiket.nama_tiket,
            pembayaran.metode,
            pembayaran.status,
            pembayaran.tanggal_bayar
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
    ";

    $query = mysqli_query($conn, $sql);

} else {

    // User hanya dapat melihat transaksi miliknya
    $sql = "
        SELECT
            pemesanan.id_pemesanan,
            pemesanan.kode_booking,
            pemesanan.tanggal_pesan,
            pemesanan.jumlah,
            pemesanan.total_bayar,
            pengguna.nama,
            `event`.nama_event,
            tiket.nama_tiket,
            pembayaran.metode,
            pembayaran.status,
            pembayaran.tanggal_bayar
        FROM pemesanan
        JOIN pengguna
            ON pemesanan.id_pengguna = pengguna.id_pengguna
        JOIN tiket
            ON pemesanan.id_tiket = tiket.id_tiket
        JOIN `event`
            ON tiket.id_event = `event`.id_event
        LEFT JOIN pembayaran
            ON pemesanan.id_pemesanan = pembayaran.id_pemesanan
        WHERE pemesanan.id_pengguna = ?
        ORDER BY pemesanan.id_pemesanan DESC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $_SESSION['id_pengguna']
    );

    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Pemesanan - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 35px 20px;
    font-family: Arial, sans-serif;
    background: #0b1020;
    color: white;
}

.container {
    max-width: 1200px;
    margin: auto;
}

h1 {
    color: #b9a5ff;
}

.subtitle {
    color: #aab2cc;
    margin-bottom: 25px;
}

.table-wrapper {
    overflow-x: auto;
    background: #171d35;
    border: 1px solid #343b5c;
    border-radius: 12px;
}

table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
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

tr:hover {
    background: #202744;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.berhasil {
    background: #244b48;
    color: #70e6bd;
}

.pending {
    background: #55452a;
    color: #ffd782;
}

.btn {
    display: inline-block;
    margin-top: 25px;
    padding: 13px 20px;
    border-radius: 8px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.empty {
    padding: 25px;
    text-align: center;
    color: #aab2cc;
}

.btn-bayar {
    display: inline-block;
    padding: 9px 14px;
    background: linear-gradient(135deg, #8058ee, #3988ed);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    white-space: nowrap;
}

.btn-bayar:hover {
    opacity: 0.85;
}

.selesai {
    color: #65e6bd;
    font-weight: 600;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="container">

    <h1>Riwayat Pemesanan</h1>
    <p class="subtitle">
        Daftar seluruh transaksi pemesanan tiket TICKETIN.
    </p>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Booking</th>
                    <th>Nama Pengguna</th>
                    <th>Event</th>
                    <th>Jenis Tiket</th>
                    <th>Jumlah</th>
                    <th>Total Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($data['kode_booking']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_event']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_tiket']) ?>
                            </td>

                            <td><?= $data['jumlah'] ?></td>

                            <td>
                                Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['metode'] ?? '-') ?>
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

                            <td>
                                <?= date('d-m-Y', strtotime($data['tanggal_pesan'])) ?>
                            </td>

                            <td>
    <?php if (($data['status'] ?? 'Belum Dibayar') !== 'Berhasil') : ?>
        <?php if ($_SESSION['role'] === 'ticket_manager') : ?>
            <span style="color:#ffd782;font-weight:600;">Menunggu</span>
        <?php else : ?>
            <a href="../pembayaran/index.php?kode=<?= urlencode($data['kode_booking']) ?>"
               class="btn-bayar">
                Bayar Sekarang
            </a>
        <?php endif; ?>
    <?php else : ?>
        <span class="selesai">Lunas</span>
    <?php endif; ?>
</td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="empty">
                            Belum ada transaksi pemesanan.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <?php
        $backUrl = ($_SESSION['role'] === 'admin')
            ? '../admin/index.php'
            : (($_SESSION['role'] === 'ticket_manager') ? '../ticket_manager/index.php' : '../index.php');
        $backText = ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'ticket_manager')
            ? '← Kembali ke Dashboard'
            : '← Kembali ke Beranda';
    ?>
    <a href="<?= $backUrl ?>" class="btn"><?= $backText ?></a>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
