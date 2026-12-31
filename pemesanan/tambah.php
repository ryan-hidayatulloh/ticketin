
<?php
session_start();
include '../koneksi.php';
require_once '../includes/security.php';

// Pengguna wajib login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

$pesan_error = "";

// Ambil data pengguna
$query_pengguna = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY nama ASC");

// Ambil data tiket beserta nama event
$query_tiket = mysqli_query($conn, "
    SELECT tiket.id_tiket, tiket.nama_tiket, tiket.harga,
           tiket.kuota, `event`.nama_event
    FROM tiket
    JOIN `event` ON tiket.id_event = `event`.id_event
    ORDER BY `event`.nama_event ASC
");

if (isset($_POST['simpan'])) {
    require_csrf_form();
// Admin boleh memilih pengguna, user menggunakan akun sendiri
if ($_SESSION['role'] === 'admin') {
    $id_pengguna = (int) ($_POST['id_pengguna'] ?? 0);
} else {
    $id_pengguna = (int) $_SESSION['id_pengguna'];
}    $id_tiket = (int) $_POST['id_tiket'];
    $jumlah = (int) $_POST['jumlah'];

    if ($id_pengguna <= 0 || $id_tiket <= 0 || $jumlah <= 0) {
        $pesan_error = "Data pemesanan tidak valid.";
    } else {
        mysqli_begin_transaction($conn);

        try {
            // Periksa tiket dan kunci data selama transaksi
            $stmt = mysqli_prepare($conn, "
                SELECT id_event, nama_tiket, harga, kuota
                FROM tiket
                WHERE id_tiket = ?
                FOR UPDATE
            ");
            mysqli_stmt_bind_param($stmt, "i", $id_tiket);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $tiket = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);

            if (!$tiket) {
                throw new Exception("Tiket tidak ditemukan.");
            }

            if ($jumlah > (int) $tiket['kuota']) {
                throw new Exception("Kuota tiket tidak mencukupi.");
            }

            // Hitung total pembayaran
            $total_bayar = (int) $tiket['harga'] * $jumlah;

            // Buat kode booking otomatis
            $kode_booking = "TKT" . date("ymd") . strtoupper(bin2hex(random_bytes(3)));

            // Simpan pemesanan
            $stmt = mysqli_prepare($conn, "
                INSERT INTO pemesanan
                (id_pengguna, id_tiket, tanggal_pesan, jumlah, kode_booking, total_bayar)
                VALUES (?, ?, NOW(), ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "iiisi",
                $id_pengguna,
                $id_tiket,
                $jumlah,
                $kode_booking,
                $total_bayar
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Gagal menyimpan pemesanan.");
            }

            mysqli_stmt_close($stmt);

            // Kurangi kuota tiket
            $stmt = mysqli_prepare($conn, "
                UPDATE tiket
                SET kuota = kuota - ?
                WHERE id_tiket = ? AND kuota >= ?
            ");

            mysqli_stmt_bind_param($stmt, "iii", $jumlah, $id_tiket, $jumlah);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception("Gagal memperbarui kuota tiket.");
            }

            mysqli_stmt_close($stmt);

require_once '../includes/audit.php';
            $oldSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], (int)$tiket['kuota']);
            $newSnap = format_tiket_snapshot((int)$tiket['id_event'], (string)$tiket['nama_tiket'], $tiket['harga'], (int)$tiket['kuota'] - $jumlah);
            catat_log_histori_tiket($conn, 'UPDATE', $id_tiket, $oldSnap, $newSnap);
            mysqli_commit($conn);

            catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'BUAT_PEMESANAN', 'Kode: ' . $kode_booking);

            header("Location: berhasil.php?kode=" . urlencode($kode_booking));
            exit;

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesan_error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemesanan - TICKETIN</title>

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
            max-width: 600px;
            margin: auto;
            padding: 30px;
            background: #171d35;
            border: 1px solid #343b5c;
            border-radius: 16px;
        }

        h2 {
            color: #b9a5ff;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 18px 0 8px;
        }

        select, input {
            width: 100%;
            padding: 13px;
            border: 1px solid #424b70;
            border-radius: 8px;
            background: #0e1429;
            color: white;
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

        .error {
            padding: 12px;
            background: #572c3c;
            border-radius: 8px;
            color: #ffd7df;
        }

        .back {
            display: inline-block;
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
    <h2>Form Pemesanan Tiket</h2>
    <p>Silakan isi data pemesanan tiket event.</p>

    <?php if ($pesan_error != ""): ?>
        <p class="error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <?= csrf_field() ?>

<?php if ($_SESSION['role'] === 'admin'): ?>

    <label>Nama Pengguna</label>
    <select name="id_pengguna" required>
        <option value="">-- Pilih Pengguna --</option>

        <?php
        mysqli_data_seek($query_pengguna, 0);
        while ($pengguna = mysqli_fetch_assoc($query_pengguna)):
        ?>
            <option value="<?= $pengguna['id_pengguna'] ?>">
                <?= htmlspecialchars($pengguna['nama']) ?>
            </option>
        <?php endwhile; ?>

    </select>

<?php else: ?>

    <label>Nama Pengguna</label>
    <input
        type="text"
        value="<?= htmlspecialchars($_SESSION['nama']) ?>"
        readonly
    >

<?php endif; ?>

        <label>Pilih Tiket</label>
        <select name="id_tiket" required>
            <option value="">-- Pilih Tiket --</option>

            <?php while ($tiket = mysqli_fetch_assoc($query_tiket)): ?>
                <option value="<?= $tiket['id_tiket'] ?>"
                    <?= $tiket['kuota'] <= 0 ? 'disabled' : '' ?>>
                    <?= htmlspecialchars($tiket['nama_event']) ?>
                    -
                    <?= htmlspecialchars($tiket['nama_tiket']) ?>
                    (Rp <?= number_format($tiket['harga'], 0, ',', '.') ?>)
                    - Sisa <?= $tiket['kuota'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Jumlah Tiket</label>
        <input
            type="number"
            name="jumlah"
            min="1"
            placeholder="Masukkan jumlah tiket"
            required
        >

        <button type="submit" name="simpan">
            Buat Pemesanan
        </button>

    </form>

    <a class="back" href="../index.php">← Kembali ke Beranda</a>
</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
