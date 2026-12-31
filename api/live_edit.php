<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/audit.php';

function json_out(int $code, array $payload): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['id_pengguna'])) {
    json_out(401, ['ok' => false, 'message' => 'Sesi berakhir. Silakan login kembali.']);
}

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['admin', 'ticket_manager'], true)) {
    json_out(403, ['ok' => false, 'message' => 'Akses ditolak. Fitur ini khusus Admin dan Ticket Manager.']);
}

$userId = (int)$_SESSION['id_pengguna'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $entity = $_GET['entity'] ?? 'event';
    if ($entity === 'event') {
        $rows = [];
        $res = mysqli_query($conn, "
            SELECT e.id_event, e.nama_event, e.tanggal_event, COUNT(t.id_tiket) AS total_tiket
            FROM `event` e
            LEFT JOIN tiket t ON e.id_event = t.id_event
            GROUP BY e.id_event, e.nama_event, e.tanggal_event
            ORDER BY e.id_event DESC
        ");
        while ($r = mysqli_fetch_assoc($res)) {
            $r['id_event'] = (int)$r['id_event'];
            $r['total_tiket'] = (int)$r['total_tiket'];
            $rows[] = $r;
        }
        json_out(200, ['ok' => true, 'data' => $rows]);
    } elseif ($entity === 'tiket') {
        $rows = [];
        $res = mysqli_query($conn, "
            SELECT t.id_tiket, t.id_event, e.nama_event, t.nama_tiket, t.harga, t.kuota
            FROM tiket t
            JOIN `event` e ON t.id_event = e.id_event
            ORDER BY t.id_tiket DESC
        ");
        while ($r = mysqli_fetch_assoc($res)) {
            $r['id_tiket'] = (int)$r['id_tiket'];
            $r['id_event'] = (int)$r['id_event'];
            $r['harga'] = (float)$r['harga'];
            $r['kuota'] = (int)$r['kuota'];
            $rows[] = $r;
        }
        json_out(200, ['ok' => true, 'data' => $rows]);
    } else {
        json_out(400, ['ok' => false, 'message' => 'Entity tidak valid.']);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(405, ['ok' => false, 'message' => 'Method tidak diizinkan.']);
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['csrf'] ?? null);
if (!verify_csrf($csrfHeader)) {
    json_out(403, ['ok' => false, 'message' => 'Token CSRF tidak valid. Muat ulang halaman.']);
}

$action = $input['action'] ?? '';

try {
    if ($action === 'create_event') {
        $nama = trim((string)($input['nama_event'] ?? ''));
        $tgl = trim((string)($input['tanggal_event'] ?? ''));
        if ($nama === '' || strlen($nama) > 150) {
            json_out(422, ['ok' => false, 'message' => 'Nama event wajib diisi (maks 150 karakter).']);
        }
        $dt = DateTime::createFromFormat('Y-m-d', $tgl);
        if (!$dt || $dt->format('Y-m-d') !== $tgl) {
            json_out(422, ['ok' => false, 'message' => 'Format tanggal event harus YYYY-MM-DD.']);
        }
        $stmt = $conn->prepare('INSERT INTO `event` (nama_event, tanggal_event) VALUES (?, ?)');
        $stmt->bind_param('ss', $nama, $tgl);
        $stmt->execute();
        $newId = (int)$conn->insert_id;
        $stmt->close();
        catat_log_akses($conn, $userId, 'LIVE_CREATE_EVENT', "Event #$newId: $nama");
        json_out(201, ['ok' => true, 'message' => 'Event baru berhasil ditambahkan.', 'id_event' => $newId]);
    }

    if ($action === 'update_event') {
        $id = (int)($input['id_event'] ?? 0);
        $nama = trim((string)($input['nama_event'] ?? ''));
        $tgl = trim((string)($input['tanggal_event'] ?? ''));
        if ($id <= 0 || $nama === '' || strlen($nama) > 150) {
            json_out(422, ['ok' => false, 'message' => 'ID atau nama event tidak valid.']);
        }
        $dt = DateTime::createFromFormat('Y-m-d', $tgl);
        if (!$dt || $dt->format('Y-m-d') !== $tgl) {
            json_out(422, ['ok' => false, 'message' => 'Format tanggal event harus YYYY-MM-DD.']);
        }
        $stmt = $conn->prepare('UPDATE `event` SET nama_event = ?, tanggal_event = ? WHERE id_event = ?');
        $stmt->bind_param('ssi', $nama, $tgl, $id);
        $stmt->execute();
        $stmt->close();
        catat_log_akses($conn, $userId, 'LIVE_UPDATE_EVENT', "Event #$id: $nama");
        json_out(200, ['ok' => true, 'message' => 'Perubahan event berhasil disimpan.']);
    }

    if ($action === 'delete_event') {
        if ($role !== 'admin') {
            json_out(403, ['ok' => false, 'message' => 'Hanya Admin yang boleh menghapus event.']);
        }
        $id = (int)($input['id_event'] ?? 0);
        if ($id <= 0) {
            json_out(422, ['ok' => false, 'message' => 'ID event tidak valid.']);
        }
        $stmt = $conn->prepare('DELETE FROM `event` WHERE id_event = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        catat_log_akses($conn, $userId, 'LIVE_DELETE_EVENT', "Event #$id");
        json_out(200, ['ok' => true, 'message' => 'Event berhasil dihapus.']);
    }

    if ($action === 'create_tiket') {
        $id_event = (int)($input['id_event'] ?? 0);
        $nama = trim((string)($input['nama_tiket'] ?? ''));
        $harga = $input['harga'] ?? null;
        $kuota = $input['kuota'] ?? null;
        if ($id_event <= 0 || $nama === '' || strlen($nama) > 80) {
            json_out(422, ['ok' => false, 'message' => 'Event dan nama tiket wajib diisi (maks 80 karakter).']);
        }
        if (!is_numeric($harga) || (float)$harga < 0) {
            json_out(422, ['ok' => false, 'message' => 'Harga tiket harus berupa angka >= 0.']);
        }
        if (!is_numeric($kuota) || (int)$kuota < 0 || (string)(int)$kuota !== (string)trim((string)$kuota)) {
            json_out(422, ['ok' => false, 'message' => 'Kuota tiket harus berupa bilangan bulat >= 0.']);
        }
        $hVal = (float)$harga;
        $kVal = (int)$kuota;
        $stmt = $conn->prepare('INSERT INTO tiket (id_event, nama_tiket, harga, kuota) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('isdi', $id_event, $nama, $hVal, $kVal);
        $stmt->execute();
        $newId = (int)$conn->insert_id;
        $stmt->close();
        catat_log_histori_tiket($conn, 'INSERT', $newId, null, format_tiket_snapshot($id_event, $nama, $hVal, $kVal));
        catat_log_akses($conn, $userId, 'LIVE_CREATE_TIKET', "Tiket #$newId (Event #$id_event): $nama");
        json_out(201, ['ok' => true, 'message' => 'Tiket baru berhasil ditambahkan.', 'id_tiket' => $newId]);
    }

    if ($action === 'update_tiket') {
        $id = (int)($input['id_tiket'] ?? 0);
        $nama = trim((string)($input['nama_tiket'] ?? ''));
        $harga = $input['harga'] ?? null;
        $kuota = $input['kuota'] ?? null;
        if ($id <= 0 || $nama === '' || strlen($nama) > 80) {
            json_out(422, ['ok' => false, 'message' => 'ID atau nama tiket tidak valid.']);
        }
        if (!is_numeric($harga) || (float)$harga < 0) {
            json_out(422, ['ok' => false, 'message' => 'Harga tiket harus >= 0.']);
        }
        if (!is_numeric($kuota) || (int)$kuota < 0) {
            json_out(422, ['ok' => false, 'message' => 'Kuota tiket harus bilangan bulat >= 0.']);
        }
        $hVal = (float)$harga;
        $kVal = (int)$kuota;
        $oldStmt = $conn->prepare('SELECT id_event, nama_tiket, harga, kuota FROM tiket WHERE id_tiket = ? LIMIT 1');
        $oldStmt->bind_param('i', $id);
        $oldStmt->execute();
        $oldRow = $oldStmt->get_result()->fetch_assoc();
        $oldStmt->close();

        $stmt = $conn->prepare('UPDATE tiket SET nama_tiket = ?, harga = ?, kuota = ? WHERE id_tiket = ?');
        $stmt->bind_param('sdii', $nama, $hVal, $kVal, $id);
        $stmt->execute();
        $stmt->close();
        if ($oldRow) {
            $oldSnap = format_tiket_snapshot((int)$oldRow['id_event'], (string)$oldRow['nama_tiket'], $oldRow['harga'], (int)$oldRow['kuota']);
            $newSnap = format_tiket_snapshot((int)$oldRow['id_event'], $nama, $hVal, $kVal);
            catat_log_histori_tiket($conn, 'UPDATE', $id, $oldSnap, $newSnap);
        }
        catat_log_akses($conn, $userId, 'LIVE_UPDATE_TIKET', "Tiket #$id: $nama | Rp$hVal | Q=$kVal");
        json_out(200, ['ok' => true, 'message' => 'Perubahan tiket berhasil disimpan (tercatat di log_histori).']);
    }

    if ($action === 'delete_tiket') {
        if ($role !== 'admin') {
            json_out(403, ['ok' => false, 'message' => 'Hanya Admin yang boleh menghapus tiket.']);
        }
        $id = (int)($input['id_tiket'] ?? 0);
        if ($id <= 0) {
            json_out(422, ['ok' => false, 'message' => 'ID tiket tidak valid.']);
        }
        $oldStmt = $conn->prepare('SELECT id_event, nama_tiket, harga, kuota FROM tiket WHERE id_tiket = ? LIMIT 1');
        $oldStmt->bind_param('i', $id);
        $oldStmt->execute();
        $oldRow = $oldStmt->get_result()->fetch_assoc();
        $oldStmt->close();

        $stmt = $conn->prepare('DELETE FROM tiket WHERE id_tiket = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        if ($oldRow) {
            $oldSnap = format_tiket_snapshot((int)$oldRow['id_event'], (string)$oldRow['nama_tiket'], $oldRow['harga'], (int)$oldRow['kuota']);
            catat_log_histori_tiket($conn, 'DELETE', $id, $oldSnap, null);
        }
        catat_log_akses($conn, $userId, 'LIVE_DELETE_TIKET', "Tiket #$id");
        json_out(200, ['ok' => true, 'message' => 'Tiket berhasil dihapus (tercatat di log_histori).']);
    }

    json_out(400, ['ok' => false, 'message' => 'Aksi tidak dikenali.']);
} catch (mysqli_sql_exception $e) {
    if ((int)$e->getCode() === 1451) {
        json_out(409, ['ok' => false, 'message' => 'Data tidak dapat dihapus karena masih berelasi dengan transaksi/tiket.']);
    }
    json_out(500, ['ok' => false, 'message' => 'Kesalahan database: ' . $e->getMessage()]);
}
