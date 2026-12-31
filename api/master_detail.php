<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../koneksi.php';

function md_json(int $code, array $payload): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['id_pengguna'])) {
    md_json(401, ['ok' => false, 'message' => 'Sesi berakhir. Silakan login kembali.']);
}

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['admin', 'ticket_manager'], true)) {
    md_json(403, ['ok' => false, 'message' => 'Akses ditolak. Fitur ini khusus Admin dan Ticket Manager.']);
}

$id_event = (int)($_GET['id_event'] ?? 0);

if ($id_event <= 0) {
    $events = [];
    $res = mysqli_query($conn, "
        SELECT e.id_event, e.nama_event, e.tanggal_event,
               COUNT(t.id_tiket) AS total_jenis,
               COALESCE(SUM(t.kuota), 0) AS total_kuota
        FROM `event` e
        LEFT JOIN tiket t ON e.id_event = t.id_event
        GROUP BY e.id_event, e.nama_event, e.tanggal_event
        ORDER BY e.tanggal_event ASC, e.id_event DESC
    ");
    while ($r = mysqli_fetch_assoc($res)) {
        $r['id_event'] = (int)$r['id_event'];
        $r['total_jenis'] = (int)$r['total_jenis'];
        $r['total_kuota'] = (int)$r['total_kuota'];
        $events[] = $r;
    }
    md_json(200, ['ok' => true, 'events' => $events]);
}

$stmt = $conn->prepare('SELECT id_event, nama_event, tanggal_event FROM `event` WHERE id_event = ? LIMIT 1');
$stmt->bind_param('i', $id_event);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    md_json(404, ['ok' => false, 'message' => 'Event tidak ditemukan.']);
}

$stmt = $conn->prepare('SELECT id_tiket, id_event, nama_tiket, harga, kuota FROM tiket WHERE id_event = ? ORDER BY id_tiket ASC');
$stmt->bind_param('i', $id_event);
$stmt->execute();
$res = $stmt->get_result();
$tickets = [];
while ($t = $res->fetch_assoc()) {
    $t['id_tiket'] = (int)$t['id_tiket'];
    $t['id_event'] = (int)$t['id_event'];
    $t['harga'] = (float)$t['harga'];
    $t['kuota'] = (int)$t['kuota'];
    $tickets[] = $t;
}
$stmt->close();

md_json(200, [
    'ok' => true,
    'event' => $event,
    'tickets' => $tickets,
    'can_delete' => ($role === 'admin'),
]);
