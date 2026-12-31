
<?php
require_once 'cek_admin.php';
include '../koneksi.php';

// Data Chart.js langsung dari query SELECT JOIN (kompatibel tanpa VIEW di Byethost)
$chartEventLabels = [];
$chartPendapatan = [];
$chartTransaksi = [];
$chartTerjual = [];
$chartKuota = [];
$payQris = 0;
$payEwallet = 0;
$payTransfer = 0;

$vr = mysqli_query($conn, "
    SELECT
        e.nama_event,
        COUNT(CASE WHEN pb.status = 'Berhasil' THEN 1 END) AS jml_transaksi,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' THEN p.jumlah ELSE 0 END), 0) AS tiket_terjual,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' THEN p.total_bayar ELSE 0 END), 0) AS pendapatan,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'QRIS' THEN p.total_bayar ELSE 0 END), 0) AS qris,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'E-Wallet' THEN p.total_bayar ELSE 0 END), 0) AS ewallet,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'Transfer Bank' THEN p.total_bayar ELSE 0 END), 0) AS transfer,
        COALESCE((SELECT SUM(tk.kuota) FROM tiket tk WHERE tk.id_event = e.id_event), 0) AS sisa_kuota
    FROM `event` e
    LEFT JOIN tiket t ON e.id_event = t.id_event
    LEFT JOIN pemesanan p ON t.id_tiket = p.id_tiket
    LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
    GROUP BY e.id_event, e.nama_event, e.tanggal_event
    ORDER BY e.tanggal_event ASC
");
if ($vr) {
    while ($row = mysqli_fetch_assoc($vr)) {
        $chartEventLabels[] = $row['nama_event'];
        $chartPendapatan[] = (float)$row['pendapatan'];
        $chartTransaksi[] = (int)$row['jml_transaksi'];
        $chartTerjual[] = (int)$row['tiket_terjual'];
        $chartKuota[] = (int)$row['sisa_kuota'];
        $payQris += (float)$row['qris'];
        $payEwallet += (float)$row['ewallet'];
        $payTransfer += (float)$row['transfer'];
    }
}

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

            <a href="../media/upload.php">
                <b>Media Event (BLOB)</b>
                <p>Upload video MP4 &amp; audio MP3 event.</p>
            </a>

            <a href="live_edit.php">
                <b>Live Editing Tabel</b>
                <p>Edit Event &amp; Tiket langsung tanpa reload.</p>
            </a>

            <a href="master_detail.php">
                <b>Master-Detail Event</b>
                <p>Kelola Event &amp; Tiket terkait secara terpadu.</p>
            </a>

        </div>

    </div>

    <!-- Export & Statistik Chart.js -->
    <div class="menu">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
            <h2 style="margin:0;">Statistik &amp; Export Laporan</h2>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="../export/export.php?type=transaksi&amp;format=csv" class="home" style="margin:0;padding:10px 14px;font-size:12px;">Export Transaksi CSV</a>
                <a href="../export/export.php?type=transaksi&amp;format=pdf" target="_blank" class="home" style="margin:0;padding:10px 14px;font-size:12px;">Export Transaksi PDF</a>
                <a href="../export/export.php?type=event&amp;format=csv" class="home" style="margin:0;padding:10px 14px;font-size:12px;">Export Event CSV</a>
                <a href="../export/export.php?type=event&amp;format=pdf" target="_blank" class="home" style="margin:0;padding:10px 14px;font-size:12px;">Export Event PDF</a>
            </div>
        </div>
        <div class="cards">
            <div class="card">
                <p>Pendapatan &amp; Transaksi per Event</p>
                <canvas id="admChartRev" height="190"></canvas>
            </div>
            <div class="card">
                <p>Tiket Terjual vs Sisa Kuota</p>
                <canvas id="admChartQuota" height="190"></canvas>
            </div>
            <div class="card">
                <p>Proporsi Metode Pembayaran</p>
                <canvas id="admChartPay" height="190"></canvas>
            </div>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    if (typeof Chart === 'undefined') return;
    const labels = <?= json_encode($chartEventLabels, JSON_UNESCAPED_UNICODE) ?>;
    const revData = <?= json_encode($chartPendapatan) ?>;
    const txData = <?= json_encode($chartTransaksi) ?>;
    const soldData = <?= json_encode($chartTerjual) ?>;
    const quotaData = <?= json_encode($chartKuota) ?>;
    const payData = [<?= $payQris ?>, <?= $payEwallet ?>, <?= $payTransfer ?>];

    Chart.defaults.color = '#969DB4';
    Chart.defaults.borderColor = 'rgba(52, 59, 92, 0.5)';

    new Chart(document.getElementById('admChartRev'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Pendapatan (Rp)', data: revData, backgroundColor: '#A78BFA', borderRadius: 6, yAxisID: 'y' },
                { label: 'Transaksi', data: txData, type: 'line', borderColor: '#70E6BD', backgroundColor: '#70E6BD', tension: 0.3, yAxisID: 'y1' }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, position: 'left' },
                y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
            }
        }
    });

    new Chart(document.getElementById('admChartQuota'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Terjual', data: soldData, backgroundColor: '#648CFF', borderRadius: 6 },
                { label: 'Sisa Kuota', data: quotaData, backgroundColor: '#70E6BD', borderRadius: 6 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('admChartPay'), {
        type: 'doughnut',
        data: {
            labels: ['QRIS', 'E-Wallet', 'Transfer Bank'],
            datasets: [{
                data: payData,
                backgroundColor: ['#A78BFA', '#648CFF', '#70E6BD'],
                borderColor: '#111729',
                borderWidth: 2
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
})();
</script>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
