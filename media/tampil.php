<?php
ob_start();
require __DIR__ . '/../koneksi.php';
ob_end_clean();   // buang spasi/baris kosong dari koneksi.php agar file tidak rusak

$id = (int)($_GET['event'] ?? 0);
if ($id <= 0) {
    http_response_code(404);
    exit;
}

$stmt = $conn->prepare('SELECT id_media, mime_type, LENGTH(data_media) AS ukuran FROM media_event WHERE id_event = ? ORDER BY id_media DESC LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$m = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$m || (int)$m['ukuran'] <= 0) {
    http_response_code(404);
    exit;
}

$total = (int)$m['ukuran'];
$awal = 0;
$akhir = $total - 1;

// dukungan Range supaya video/audio bisa digeser (seek)
if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'] ?? '', $r)) {
    $awal = (int)$r[1];
    if ($r[2] !== '') {
        $akhir = min((int)$r[2], $akhir);
    }
    if ($awal > $akhir || $awal >= $total) {
        http_response_code(416);
        header("Content-Range: bytes */$total");
        exit;
    }
    http_response_code(206);
    header("Content-Range: bytes $awal-$akhir/$total");
}

header('Content-Type: ' . $m['mime_type']);
header('Accept-Ranges: bytes');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . ($akhir - $awal + 1));

// dibaca per potongan 512 KB agar aman di shared hosting
$stmt = $conn->prepare('SELECT SUBSTRING(data_media, ?, ?) AS potong FROM media_event WHERE id_media = ?');
for ($pos = $awal; $pos <= $akhir; $pos += 524288) {
    $mulai = $pos + 1;
    $panjang = min(524288, $akhir - $pos + 1);
    $stmt->bind_param('iii', $mulai, $panjang, $m['id_media']);
    $stmt->execute();
    echo $stmt->get_result()->fetch_assoc()['potong'];
}
$stmt->close();
