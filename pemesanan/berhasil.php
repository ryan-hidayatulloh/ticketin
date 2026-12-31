

<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../login.php");
    exit;
}

$kode = $_GET['kode'] ?? '';

if ($kode === '') {
    die("Kode booking tidak ditemukan.");
}

if ($_SESSION['role'] === 'admin') {
    $sql = "
        SELECT
            pemesanan.kode_booking,
            pemesanan.tanggal_pesan,
            pemesanan.jumlah,
            pemesanan.total_bayar,
            pengguna.nama,
            pengguna.email,
            tiket.nama_tiket,
            tiket.harga,
            `event`.nama_event,
            `event`.tanggal_event
        FROM pemesanan
        JOIN pengguna ON pemesanan.id_pengguna = pengguna.id_pengguna
        JOIN tiket ON pemesanan.id_tiket = tiket.id_tiket
        JOIN `event` ON tiket.id_event = `event`.id_event
        WHERE pemesanan.kode_booking = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $kode);

} else {
    $sql = "
        SELECT
            pemesanan.kode_booking,
            pemesanan.tanggal_pesan,
            pemesanan.jumlah,
            pemesanan.total_bayar,
            pengguna.nama,
            pengguna.email,
            tiket.nama_tiket,
            tiket.harga,
            `event`.nama_event,
            `event`.tanggal_event
        FROM pemesanan
        JOIN pengguna ON pemesanan.id_pengguna = pengguna.id_pengguna
        JOIN tiket ON pemesanan.id_tiket = tiket.id_tiket
        JOIN `event` ON tiket.id_event = `event`.id_event
        WHERE pemesanan.kode_booking = ?
        AND pemesanan.id_pengguna = ?
    ";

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
    die("Bukti pemesanan tidak ditemukan atau kamu tidak memiliki akses.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - TICKETIN</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            background: #0b1020;
            color: white;
        }

        .card {
            width: 100%;
            max-width: 550px;
            padding: 35px;
            border-radius: 18px;
            background: #171d35;
            border: 1px solid #343b5c;
            text-align: center;
        }

        .icon {
            width: 75px;
            height: 75px;
            margin: auto;
            border-radius: 50%;
            background: #244b48;
            color: #70e6bd;
            font-size: 40px;
            line-height: 75px;
        }

        h1 {
            color: #70e6bd;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #aab2cc;
            margin-bottom: 25px;
        }

        .booking {
            padding: 20px;
            margin: 20px 0;
            border: 1px dashed #9277f5;
            border-radius: 12px;
            background: #10172d;
        }

        .booking small {
            color: #aab2cc;
        }

        .booking h2 {
            color: #b9a5ff;
            letter-spacing: 2px;
            overflow-wrap: anywhere;
        }

        .detail {
            text-align: left;
            margin-top: 25px;
        }

        .detail p {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px 0;
            margin: 0;
            border-bottom: 1px solid #343b5c;
        }

        .detail span:first-child {
            color: #aab2cc;
        }

        .detail span:last-child {
            text-align: right;
        }

        .total {
            color: #b9a5ff;
            font-weight: bold;
        }

        a {
            display: block;
            margin-top: 25px;
            padding: 14px;
            border-radius: 8px;
            background: linear-gradient(90deg, #7657e8, #3989e8);
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        @media print {
            body {
                background: white;
                color: black;
            }

            .card {
                background: white;
                color: black;
                border: 1px solid #ccc;
            }

            a {
                display: none;
            }
        }
    </style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="card">

    <div class="icon">✓</div>

    <h1>Pemesanan Berhasil!</h1>
    <p class="subtitle">
        Terima kasih telah melakukan pemesanan melalui TICKETIN.
    </p>

    <div class="booking">
        <small>KODE BOOKING KAMU</small>
        <h2><?= htmlspecialchars($data['kode_booking']) ?></h2>
    </div>

    <div class="detail">

        <p>
            <span>Nama Pengguna</span>
            <span><?= htmlspecialchars($data['nama']) ?></span>
        </p>

        <p>
            <span>Email</span>
            <span><?= htmlspecialchars($data['email']) ?></span>
        </p>

        <p>
            <span>Nama Event</span>
            <span><?= htmlspecialchars($data['nama_event']) ?></span>
        </p>

        <p>
            <span>Tanggal Event</span>
            <span><?= date('d-m-Y', strtotime($data['tanggal_event'])) ?></span>
        </p>

        <p>
            <span>Jenis Tiket</span>
            <span><?= htmlspecialchars($data['nama_tiket']) ?></span>
        </p>

        <p>
            <span>Harga Tiket</span>
            <span>Rp <?= number_format($data['harga'], 0, ',', '.') ?></span>
        </p>

        <p>
            <span>Jumlah Tiket</span>
            <span><?= $data['jumlah'] ?></span>
        </p>

        <p class="total">
            <span>Total Pembayaran</span>
            <span>Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?></span>
        </p>

    </div>

    <a href="javascript:window.print()">Cetak Bukti Pemesanan</a>
    <a href="../pembayaran/index.php?kode=<?= urlencode($data['kode_booking']) ?>">
    Lanjutkan Pembayaran
</a>

    <a href="../index.php">Kembali ke Beranda</a>

</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
