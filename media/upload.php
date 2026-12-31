<?php
require __DIR__ . '/../admin/cek_admin.php';   // hanya admin
require __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/audit.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));

$pesan = '';
$tipe_pesan = '';
$maks = 2 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $pesan = 'Token tidak valid, muat ulang halaman.';
        $tipe_pesan = 'error';
    } elseif (isset($_POST['hapus_id'])) {
        $hapus_id = (int)$_POST['hapus_id'];
        $del = $conn->prepare('DELETE FROM media_event WHERE id_media = ?');
        $del->bind_param('i', $hapus_id);
        if ($del->execute()) {
            catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'HAPUS_MEDIA', 'ID Media: ' . $hapus_id);
            $pesan = 'Media berhasil dihapus.';
            $tipe_pesan = 'success';
        } else {
            $pesan = 'Gagal menghapus media.';
            $tipe_pesan = 'error';
        }
        $del->close();
    } else {
        $f = $_FILES['media'] ?? null;
        $id = (int)($_POST['id_event'] ?? 0);
        if ($id <= 0) {
            $pesan = 'Pilih event terlebih dahulu.';
            $tipe_pesan = 'error';
        } elseif (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] <= 0 || $f['size'] > $maks || empty($f['tmp_name'])) {
            $pesan = 'Upload gagal. Ukuran file maksimal 2 MB.';
            $tipe_pesan = 'error';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if ($mime === 'audio/mp3') {
                $mime = 'audio/mpeg';
            }
            if (!in_array($mime, ['video/mp4', 'audio/mpeg'], true)) {
                $pesan = 'Hanya file MP4 atau MP3 yang diperbolehkan.';
                $tipe_pesan = 'error';
            } else {
                $data = null;
                try {
                    $stmt = $conn->prepare('INSERT INTO media_event (id_event, mime_type, data_media) VALUES (?, ?, ?)');
                    $stmt->bind_param('isb', $id, $mime, $data);
                    $fp = fopen($f['tmp_name'], 'rb');
                    while (!feof($fp)) {
                        $stmt->send_long_data(2, fread($fp, 512 * 1024));
                    }
                    fclose($fp);
                    $ok = $stmt->execute();
                    if ($ok) {
                        catat_log_akses($conn, (int)$_SESSION['id_pengguna'], 'UPLOAD_MEDIA', 'Event ID: ' . $id . ' (' . $mime . ')');
                    }
                    $pesan = $ok ? 'Media tersimpan ke database (BLOB).' : 'Gagal menyimpan: ' . $stmt->error;
                    $tipe_pesan = $ok ? 'success' : 'error';
                    $stmt->close();
                } catch (mysqli_sql_exception $e) {
                    $pesan = 'Gagal menyimpan. Cek max_allowed_packet MySQL dan pilihan event.';
                    $tipe_pesan = 'error';
                }
            }
        }
    }
}

$events = $conn->query('SELECT id_event, nama_event FROM `event` ORDER BY tanggal_event');
$mediaList = $conn->query('
    SELECT m.id_media, m.id_event, m.mime_type, LENGTH(m.data_media) AS ukuran, e.nama_event
    FROM media_event m
    JOIN `event` e ON m.id_event = e.id_event
    ORDER BY m.id_media DESC
');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Upload Media Event - TICKETIN</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap');
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 40px 20px;
    background: #080B16;
    color: #F8F9FF;
    font-family: 'DM Sans', Arial, sans-serif;
}
.wrap {
    max-width: 720px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.card {
    background: #111729;
    border: 1px solid #343B5C;
    border-radius: 18px;
    padding: 30px;
}
h1, h2 {
    font-family: 'Outfit', sans-serif;
    margin: 0 0 8px;
    color: #F8F9FF;
}
.subtitle {
    color: #969DB4;
    font-size: 14px;
    margin: 0 0 20px;
}
label {
    display: block;
    font-size: 13px;
    color: #C4B5FD;
    margin: 14px 0 6px;
    font-weight: 600;
}
select, input[type="file"] {
    width: 100%;
    padding: 12px 14px;
    border-radius: 11px;
    border: 1px solid #343B5C;
    background: #171F35;
    color: #F8F9FF;
    font-size: 14px;
}
button.btn-primary {
    width: 100%;
    min-height: 46px;
    margin-top: 18px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(90deg, #6D4FE0, #3B6FE0);
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
}
.alert {
    padding: 12px 14px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 14px;
}
.alert.success { background: #244B48; color: #70E6BD; }
.alert.error { background: #572C3C; color: #FF8FA8; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #343B5C; font-size: 13px; }
th { color: #A78BFA; }
.btn-del {
    padding: 7px 12px;
    border-radius: 8px;
    border: 0;
    background: #572C3C;
    color: #FF8FA8;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
}
.back { color: #C4B5FD; text-decoration: none; font-size: 14px; display: inline-block; }
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>
<body>
<div class="wrap">
    <div class="card">
        <h2>Upload Media Event (BLOB)</h2>
        <p class="subtitle">Unggah video MP4 atau audio MP3 (maksimal 2 MB) untuk ditampilkan pada Detail Event.</p>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= $tipe_pesan === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <label for="id_event">Pilih Event</label>
            <select id="id_event" name="id_event" required>
                <option value="">-- Pilih Event --</option>
                <?php while ($e = $events->fetch_assoc()): ?>
                    <option value="<?= (int)$e['id_event'] ?>"><?= htmlspecialchars($e['nama_event']) ?></option>
                <?php endwhile; ?>
            </select>

            <label for="media">File Multimedia (MP4 / MP3, maks 2 MB)</label>
            <input id="media" type="file" name="media" accept="video/mp4,audio/mpeg" required>

            <button type="submit" class="btn-primary">Simpan ke Database (BLOB)</button>
        </form>
    </div>

    <div class="card">
        <h2 style="font-size:18px;">Daftar Media Tersimpan</h2>
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Tipe</th>
                    <th>Ukuran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$mediaList || $mediaList->num_rows === 0): ?>
                    <tr><td colspan="4" style="color:#969DB4;text-align:center;">Belum ada media diunggah.</td></tr>
                <?php else: ?>
                    <?php while ($m = $mediaList->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['nama_event']) ?></td>
                            <td><?= htmlspecialchars($m['mime_type']) ?></td>
                            <td><?= number_format((int)$m['ukuran'] / 1024, 1) ?> KB</td>
                            <td>
                                <form method="post" style="margin:0;" onsubmit="return confirm('Hapus media ini?')">
                                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="hapus_id" value="<?= (int)$m['id_media'] ?>">
                                    <button type="submit" class="btn-del">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a class="back" href="../admin/index.php">← Kembali ke Dashboard Admin</a>
</div>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
