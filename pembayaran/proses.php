
<?php
session_start();
include '../koneksi.php';
require_once '../includes/security.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

require_csrf_form();

$id_pemesanan = (int) ($_POST['id_pemesanan'] ?? 0);
$kode_booking = $_POST['kode_booking'] ?? '';
$metode = $_POST['metode'] ?? '';

$metode_valid = ['Transfer Bank', 'E-Wallet', 'QRIS'];

if ($id_pemesanan <= 0 || !in_array($metode, $metode_valid, true)) {
    die("Data pembayaran tidak valid.");
}

mysqli_begin_transaction($conn);

try {
    // Pastikan pemesanan sesuai dengan kode booking
$sql = "
    SELECT id_pemesanan
    FROM pemesanan
    WHERE id_pemesanan = ?
    AND kode_booking = ?
";

if ($_SESSION['role'] !== 'admin') {
    $sql .= " AND id_pengguna = ?";
}

$sql .= " FOR UPDATE";

$stmt = mysqli_prepare($conn, $sql);

if ($_SESSION['role'] === 'admin') {
    mysqli_stmt_bind_param(
        $stmt,
        "is",
        $id_pemesanan,
        $kode_booking
    );
} else {
    mysqli_stmt_bind_param(
        $stmt,
        "isi",
        $id_pemesanan,
        $kode_booking,
        $_SESSION['id_pengguna']
    );
}

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pemesanan = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$pemesanan) {
        throw new Exception("Pemesanan tidak ditemukan.");
    }

    // Periksa apakah pembayaran sudah tercatat
    $stmt = mysqli_prepare($conn, "
        SELECT id_pembayaran, status
        FROM pembayaran
        WHERE id_pemesanan = ?
        FOR UPDATE
    ");

    mysqli_stmt_bind_param($stmt, "i", $id_pemesanan);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $pembayaran = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($pembayaran && $pembayaran['status'] === 'Berhasil') {
        throw new Exception("Pembayaran sudah berhasil dicatat sebelumnya.");
    }

    if ($pembayaran) {
        // Perbarui pembayaran yang sudah ada
        $stmt = mysqli_prepare($conn, "
            UPDATE pembayaran
            SET metode = ?, status = 'Berhasil', tanggal_bayar = NOW()
            WHERE id_pemesanan = ?
        ");

        mysqli_stmt_bind_param($stmt, "si", $metode, $id_pemesanan);
    } else {
        // Simpan pembayaran baru
        $stmt = mysqli_prepare($conn, "
            INSERT INTO pembayaran
            (id_pemesanan, metode, status, tanggal_bayar)
            VALUES (?, ?, 'Berhasil', NOW())
        ");

        mysqli_stmt_bind_param($stmt, "is", $id_pemesanan, $metode);
    }

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan pembayaran.");
    }

    mysqli_stmt_close($stmt);

require_once '../includes/audit.php';
    mysqli_commit($conn);

    catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'BAYAR_TIKET', 'Kode: ' . $kode_booking . ' (' . $metode . ')');

    header("Location: index.php?kode=" . urlencode($kode_booking));
    exit;

} catch (Throwable $e) {
    mysqli_rollback($conn);
    die("Pembayaran gagal diproses: " . htmlspecialchars($e->getMessage()));
}
?>
