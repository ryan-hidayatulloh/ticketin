<?php
require_once 'cek_ticket_manager.php';
include '../koneksi.php';

// Data Chart.js operasional langsung dari query SELECT JOIN (kompatibel tanpa VIEW di Byethost)
$tmLabels = [];
$tmSold = [];
$tmQuota = [];
$tmTx = [];
$vr = mysqli_query($conn, "
    SELECT
        e.nama_event,
        COUNT(CASE WHEN pb.status = 'Berhasil' THEN 1 END) AS jml_transaksi,
        COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' THEN p.jumlah ELSE 0 END), 0) AS tiket_terjual,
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
        $tmLabels[] = $row['nama_event'];
        $tmSold[] = (int)$row['tiket_terjual'];
        $tmQuota[] = (int)$row['sisa_kuota'];
        $tmTx[] = (int)$row['jml_transaksi'];
    }
}

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Statistik operasional event & tiket
$total_event = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM `event`")
)['total'];

$total_tiket = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM tiket")
)['total'];

$total_kuota = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(kuota), 0) AS total FROM tiket")
)['total'];

$kuota_menipis = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM tiket WHERE kuota <= 10")
)['total'];

$total_pemesanan = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemesanan")
)['total'];

$total_tiket_dipesan = (int) mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM pemesanan")
)['total'];

// Monitoring ketersediaan tiket
$tiket_list = mysqli_query($conn, "
    SELECT t.id_tiket, t.nama_tiket, t.harga, t.kuota, e.nama_event, e.tanggal_event
    FROM tiket t
    JOIN `event` e ON t.id_event = e.id_event
    ORDER BY t.kuota ASC, e.tanggal_event ASC
    LIMIT 8
");

// Monitoring 5 pemesanan terbaru (read-only)
$pemesanan_list = mysqli_query($conn, "
    SELECT
        p.kode_booking,
        p.jumlah,
        p.total_bayar,
        p.tanggal_pesan,
        u.nama AS nama_pemesan,
        e.nama_event,
        t.nama_tiket,
        pb.status AS status_bayar
    FROM pemesanan p
    JOIN pengguna u ON p.id_pengguna = u.id_pengguna
    JOIN tiket t ON p.id_tiket = t.id_tiket
    JOIN `event` e ON t.id_event = e.id_event
    LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
    ORDER BY p.id_pemesanan DESC
    LIMIT 5
");

$nama_petugas = $_SESSION['nama'] ?? 'Ticket Manager';
$role_label = is_admin() ? 'ADMIN (PREVIEW)' : 'TICKET MANAGER';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Ticket Manager - TICKETIN</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0b1020;
    color: white;
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 260px;
    flex-shrink: 0;
    background: #171d35;
    border-right: 1px solid #343b5c;
    padding: 28px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.logo {
    font-size: 26px;
    font-weight: bold;
    letter-spacing: 2px;
    margin-bottom: 12px;
}

.logo span {
    color: #a78bfa;
}

.role-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: rgba(167, 139, 250, 0.16);
    border: 1px solid rgba(167, 139, 250, 0.45);
    color: #c4b5fd;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 24px;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.nav-menu a {
    display: block;
    padding: 12px 15px;
    border-radius: 10px;
    color: #c1c6d8;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
    border: 1px solid transparent;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #171f35;
    border-color: #343b5c;
    color: #ffffff;
}

.nav-menu a.active {
    border-color: #a78bfa;
    color: #b9a5ff;
    font-weight: bold;
}

.sidebar-footer {
    border-top: 1px solid #343b5c;
    padding-top: 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.user-info {
    font-size: 13px;
    color: #aab2cc;
}

.user-info strong {
    display: block;
    color: #ffffff;
    margin-top: 3px;
}

.logout-btn {
    display: block;
    text-align: center;
    padding: 11px;
    border-radius: 9px;
    background: #572c3c;
    color: #ffd7df;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.main {
    flex: 1;
    padding: 35px;
    overflow-x: hidden;
}

.container {
    max-width: 1150px;
    margin: auto;
}

h1 {
    color: #b9a5ff;
    margin: 0 0 8px;
}

.subtitle {
    color: #aab2cc;
    margin-bottom: 28px;
    font-size: 14px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 32px;
}

.card {
    padding: 22px;
    border-radius: 14px;
    background: #171d35;
    border: 1px solid #343b5c;
}

.card p {
    color: #aab2cc;
    margin: 0 0 10px;
    font-size: 13px;
}

.card h2 {
    margin: 0;
    font-size: 28px;
    color: #b9a5ff;
}

.section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 28px 0 14px;
}

.section-head h2 {
    color: #b9a5ff;
    margin: 0;
    font-size: 20px;
}

.btn {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 8px;
    background: linear-gradient(90deg, #7657e8, #3989e8);
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.btn-small {
    padding: 7px 12px;
    font-size: 12px;
    border-radius: 7px;
}

.btn-outline {
    background: #222a49;
    border: 1px solid #343b5c;
}

.table-wrapper {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid #343b5c;
    background: #171d35;
}

table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

th, td {
    padding: 14px 15px;
    text-align: left;
    border-bottom: 1px solid #343b5c;
    font-size: 13px;
}

th {
    background: #222a49;
    color: #c7b8ff;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.ok { background: #244b48; color: #70e6bd; }
.low { background: #55452a; color: #ffd782; }
.empty-q { background: #572c3c; color: #ffd7df; }

@media (max-width: 900px) {
    body { flex-direction: column; }
    .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #343b5c; }
    .cards { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 520px) {
    .main { padding: 20px; }
    .cards { grid-template-columns: 1fr; }
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>
<body>

<aside class="sidebar">
    <div>
        <div class="logo">TICKET<span>IN.</span></div>
        <div class="role-badge"><?= h($role_label) ?></div>

        <nav class="nav-menu">
            <a href="index.php" class="active">Dashboard Operasional</a>
            <a href="../event/index.php">Kelola Event</a>
            <a href="../tiket/index.php">Kelola Tiket & Kuota</a>
            <a href="../admin/live_edit.php">Live Editing Tabel</a>
            <a href="../admin/master_detail.php">Master-Detail Event</a>
            <a href="../pemesanan/riwayat.php">Data Pemesanan</a>
            <a href="../index.php">Lihat Beranda Web</a>
            <?php if (is_admin()): ?>
                <a href="../admin/index.php">← Kembali ke Admin</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            Masuk sebagai:
            <strong><?= h($nama_petugas) ?></strong>
        </div>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
</aside>

<main class="main">
    <div class="container">
        <h1>Dashboard Ticket Manager</h1>
        <p class="subtitle">Pusat operasional pengelolaan event, harga, kuota tiket, dan pemantauan pemesanan TICKETIN.</p>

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
                <p>Total Sisa Kuota Tiket</p>
                <h2><?= $total_kuota ?></h2>
            </div>
            <div class="card">
                <p>Tiket Kuota Menipis (&le;10)</p>
                <h2><?= $kuota_menipis ?></h2>
            </div>
            <div class="card">
                <p>Total Transaksi Pemesanan</p>
                <h2><?= $total_pemesanan ?></h2>
            </div>
            <div class="card">
                <p>Total Tiket Dipesan</p>
                <h2><?= $total_tiket_dipesan ?></h2>
            </div>
        </div>

        <div class="section-head">
            <h2>Statistik Operasional &amp; Export Event</h2>
            <div>
                <a href="../export/export.php?type=event&amp;format=csv" class="btn btn-small btn-outline">Export Event CSV</a>
                <a href="../export/export.php?type=event&amp;format=pdf" target="_blank" class="btn btn-small btn-outline">Export Event PDF</a>
            </div>
        </div>

        <div class="cards" style="grid-template-columns:repeat(2,1fr);margin-bottom:28px;">
            <div class="card">
                <p>Tiket Terjual vs Sisa Kuota per Event</p>
                <canvas id="tmChartQuota" height="150"></canvas>
            </div>
            <div class="card">
                <p>Jumlah Transaksi Berhasil per Event</p>
                <canvas id="tmChartTx" height="150"></canvas>
            </div>
        </div>

        <div class="section-head">
            <h2>Pemantauan Ketersediaan Tiket</h2>
            <div>
                <a href="../event/tambah.php" class="btn btn-small btn-outline">+ Tambah Event</a>
                <a href="../tiket/tambah.php" class="btn btn-small">+ Tambah Tiket</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Jenis Tiket</th>
                        <th>Harga</th>
                        <th>Sisa Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($tiket_list) === 0): ?>
                        <tr><td colspan="6" style="text-align:center;color:#aab2cc;">Belum ada data tiket.</td></tr>
                    <?php else: ?>
                        <?php while ($tk = mysqli_fetch_assoc($tiket_list)): ?>
                            <?php
                                $q = (int)$tk['kuota'];
                                if ($q <= 0) {
                                    $stClass = 'empty-q';
                                    $stText = 'Habis';
                                } elseif ($q <= 10) {
                                    $stClass = 'low';
                                    $stText = 'Menipis';
                                } else {
                                    $stClass = 'ok';
                                    $stText = 'Tersedia';
                                }
                            ?>
                            <tr>
                                <td><?= h($tk['nama_event']) ?></td>
                                <td><?= h($tk['nama_tiket']) ?></td>
                                <td>Rp <?= number_format((float)$tk['harga'], 0, ',', '.') ?></td>
                                <td><?= $q ?></td>
                                <td><span class="status <?= $stClass ?>"><?= $stText ?></span></td>
                                <td>
                                    <a href="../tiket/tambah_kuota.php?id=<?= (int)$tk['id_tiket'] ?>" class="btn btn-small">+ Kuota</a>
                                    <a href="../tiket/edit.php?id=<?= (int)$tk['id_tiket'] ?>" class="btn btn-small btn-outline">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="section-head">
            <h2>Data Pemesanan Terbaru</h2>
            <a href="../pemesanan/riwayat.php" class="btn btn-small btn-outline">Lihat Semua Pemesanan ↗</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pemesan</th>
                        <th>Event &amp; Tiket</th>
                        <th>Jumlah</th>
                        <th>Total Bayar</th>
                        <th>Status Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($pemesanan_list) === 0): ?>
                        <tr><td colspan="6" style="text-align:center;color:#aab2cc;">Belum ada data pemesanan.</td></tr>
                    <?php else: ?>
                        <?php while ($pm = mysqli_fetch_assoc($pemesanan_list)): ?>
                            <?php $st = $pm['status_bayar'] ?? 'Belum Dibayar'; ?>
                            <tr>
                                <td><?= h($pm['kode_booking']) ?></td>
                                <td><?= h($pm['nama_pemesan']) ?></td>
                                <td><?= h($pm['nama_event']) ?> (<?= h($pm['nama_tiket']) ?>)</td>
                                <td><?= (int)$pm['jumlah'] ?></td>
                                <td>Rp <?= number_format((float)$pm['total_bayar'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="status <?= $st === 'Berhasil' ? 'ok' : 'low' ?>">
                                        <?= h($st) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    if (typeof Chart === 'undefined') return;
    const labels = <?= json_encode($tmLabels, JSON_UNESCAPED_UNICODE) ?>;
    Chart.defaults.color = '#AAB2CC';
    Chart.defaults.borderColor = 'rgba(52, 59, 92, 0.5)';

    new Chart(document.getElementById('tmChartQuota'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Terjual', data: <?= json_encode($tmSold) ?>, backgroundColor: '#A78BFA', borderRadius: 6 },
                { label: 'Sisa Kuota', data: <?= json_encode($tmQuota) ?>, backgroundColor: '#70E6BD', borderRadius: 6 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('tmChartTx'), {
        type: 'line',
        data: {
            labels,
            datasets: [
                { label: 'Transaksi Berhasil', data: <?= json_encode($tmTx) ?>, borderColor: '#648CFF', backgroundColor: 'rgba(100,140,255,0.2)', fill: true, tension: 0.3 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
})();
</script>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
