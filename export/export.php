<?php
require_once __DIR__ . '/../ticket_manager/cek_ticket_manager.php';
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/audit.php';

$type = $_GET['type'] ?? 'transaksi';
$format = $_GET['format'] ?? 'csv';

if (!in_array($type, ['transaksi', 'event'], true) || !in_array($format, ['csv', 'pdf'], true)) {
    http_response_code(400);
    die('Parameter export tidak valid.');
}

catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'EXPORT_DATA', strtoupper($type . '_' . $format));

if ($type === 'transaksi') {
    $res = mysqli_query($conn, "
        SELECT
            p.kode_booking,
            p.tanggal_pesan,
            u.nama AS nama_pengguna,
            u.email,
            e.nama_event,
            t.nama_tiket,
            p.jumlah,
            p.total_bayar,
            COALESCE(pb.metode, '-') AS metode,
            COALESCE(pb.status, 'Belum Dibayar') AS status
        FROM pemesanan p
        JOIN pengguna u ON p.id_pengguna = u.id_pengguna
        JOIN tiket t ON p.id_tiket = t.id_tiket
        JOIN `event` e ON t.id_event = e.id_event
        LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
        ORDER BY p.id_pemesanan DESC
    ");
    $headers = ['Kode Booking', 'Tanggal Pesan', 'Nama Pengguna', 'Email', 'Event', 'Jenis Tiket', 'Jumlah', 'Total Bayar', 'Metode', 'Status'];
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = [
            $r['kode_booking'],
            $r['tanggal_pesan'],
            $r['nama_pengguna'],
            $r['email'],
            $r['nama_event'],
            $r['nama_tiket'],
            (int)$r['jumlah'],
            (float)$r['total_bayar'],
            $r['metode'],
            $r['status'],
        ];
    }
    $title = 'Laporan Transaksi Pemesanan TICKETIN';
    $filename = 'ticketin_transaksi_' . date('Ymd_His') . '.csv';
} else {
    $res = mysqli_query($conn, "
        SELECT
            e.nama_event,
            e.tanggal_event,
            COUNT(CASE WHEN pb.status = 'Berhasil' THEN 1 END) AS jml_transaksi,
            COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' THEN p.jumlah ELSE 0 END), 0) AS tiket_terjual,
            COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' THEN p.total_bayar ELSE 0 END), 0) AS pendapatan,
            COALESCE(AVG(CASE WHEN pb.status = 'Berhasil' THEN p.total_bayar END), 0) AS rata_rata,
            COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'QRIS' THEN p.total_bayar ELSE 0 END), 0) AS qris,
            COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'E-Wallet' THEN p.total_bayar ELSE 0 END), 0) AS ewallet,
            COALESCE(SUM(CASE WHEN pb.status = 'Berhasil' AND pb.metode = 'Transfer Bank' THEN p.total_bayar ELSE 0 END), 0) AS transfer
        FROM `event` e
        LEFT JOIN tiket t ON e.id_event = t.id_event
        LEFT JOIN pemesanan p ON t.id_tiket = p.id_tiket
        LEFT JOIN pembayaran pb ON p.id_pemesanan = pb.id_pemesanan
        GROUP BY e.id_event, e.nama_event, e.tanggal_event
        ORDER BY e.tanggal_event ASC
    ");
    $headers = ['Nama Event', 'Tanggal Event', 'Jml Transaksi', 'Tiket Terjual', 'Total Pendapatan', 'Rata-rata', 'QRIS', 'E-Wallet', 'Transfer Bank'];
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = [
            $r['nama_event'],
            $r['tanggal_event'],
            (int)$r['jml_transaksi'],
            (int)$r['tiket_terjual'],
            (float)$r['pendapatan'],
            round((float)$r['rata_rata'], 2),
            (float)$r['qris'],
            (float)$r['ewallet'],
            (float)$r['transfer'],
        ];
    }
    $title = 'Laporan Performa Event TICKETIN';
    $filename = 'ticketin_event_' . date('Ymd_His') . '.csv';
}

if ($format === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    // UTF-8 BOM agar Excel membaca karakter dengan rapi
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $headers);
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

// Format PDF (Print-ready HTML untuk Save as PDF tanpa dependensi eksternal)
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title) ?></title>
<style>
body { font-family: Arial, sans-serif; color: #111827; margin: 28px; }
.head { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #4F46E5; padding-bottom: 12px; margin-bottom: 20px; }
h1 { margin: 0 0 4px; font-size: 20px; color: #1E1B4B; }
.meta { font-size: 12px; color: #6B7280; }
table { width: 100%; border-collapse: collapse; font-size: 12px; }
th, td { border: 1px solid #CBD5E1; padding: 8px 10px; text-align: left; }
th { background: #EEF2FF; color: #1E1B4B; }
tr:nth-child(even) td { background: #F8FAFC; }
.actions { margin-bottom: 16px; }
.btn { padding: 9px 14px; border-radius: 7px; border: 0; background: #4F46E5; color: #fff; cursor: pointer; font-weight: bold; text-decoration: none; font-size: 13px; }
@media print { .actions { display: none; } body { margin: 12px; } }
</style>
</head>
<body>
<div class="actions">
    <button class="btn" onclick="window.print()">Simpan sebagai PDF / Cetak</button>
    <a class="btn" style="background:#334155;" href="javascript:history.back()">← Kembali</a>
</div>
<div class="head">
    <div>
        <h1><?= htmlspecialchars($title) ?></h1>
        <div class="meta">Dicetak oleh: <?= htmlspecialchars($_SESSION['nama'] ?? 'Petugas') ?> (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</div>
    </div>
    <div class="meta">Tanggal cetak: <?= date('d-m-Y H:i') ?></div>
</div>
<table>
    <thead>
        <tr>
            <?php foreach ($headers as $h): ?>
                <th><?= htmlspecialchars($h) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="<?= count($headers) ?>" style="text-align:center;">Tidak ada data.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): ?>
                        <td><?= htmlspecialchars((string)$cell) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
