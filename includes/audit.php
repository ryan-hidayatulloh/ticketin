<?php
/**
 * Mencatat aktivitas pengguna ke tabel log_akses secara aman.
 */
function catat_log_akses(mysqli $conn, ?int $id_pengguna, string $aktivitas, string $keterangan = ''): void {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
        $akt = substr($aktivitas, 0, 50);
        $ket = $keterangan !== '' ? substr($keterangan, 0, 150) : null;
        $stmt = $conn->prepare('INSERT INTO log_akses (id_pengguna, aktivitas, keterangan, ip_address) VALUES (?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('isss', $id_pengguna, $akt, $ket, $ip);
            $stmt->execute();
            $stmt->close();
        }
    } catch (Throwable $e) {
        // Jangan menghentikan alur utama jika tabel log_akses belum tersedia
    }
}

/**
 * Mengecek apakah trigger pada tabel tiket aktif di database saat ini.
 * Pada Byethost (tanpa hak CREATE TRIGGER), hasilnya false sehingga PHP mencatat log_histori.
 */
function tiket_trigger_aktif(mysqli $conn): bool {
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    try {
        $res = mysqli_query($conn, "
            SELECT COUNT(*) FROM information_schema.TRIGGERS
            WHERE TRIGGER_SCHEMA = DATABASE()
              AND EVENT_OBJECT_TABLE = 'tiket'
              AND TRIGGER_NAME IN ('trg_tiket_insert', 'trg_tiket_update', 'trg_tiket_delete')
        ");
        $cnt = $res ? (int)mysqli_fetch_row($res)[0] : 0;
        $cached = ($cnt >= 3);
    } catch (Throwable $e) {
        $cached = false;
    }
    return $cached;
}

/**
 * Format composite snapshot baris tiket sesuai format trigger.
 */
function format_tiket_snapshot(int $id_event, string $nama_tiket, $harga, int $kuota): string {
    $h = number_format((float)$harga, 2, '.', '');
    return $id_event . '|' . $nama_tiket . '|' . $h . '|' . $kuota;
}

/**
 * Mencatat log_histori untuk tabel tiket ketika database tidak memiliki TRIGGER (mis. Byethost).
 */
function catat_log_histori_tiket(mysqli $conn, string $aksi, int $id_tiket, ?string $data_lama, ?string $data_baru): void {
    if (tiket_trigger_aktif($conn)) {
        return;
    }
    try {
        $tabel = 'tiket';
        $stmt = $conn->prepare('INSERT INTO log_histori (tabel, aksi, id_data, data_lama, data_baru) VALUES (?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('ssiss', $tabel, $aksi, $id_tiket, $data_lama, $data_baru);
            $stmt->execute();
            $stmt->close();
        }
    } catch (Throwable $e) {
        // Jangan menghentikan alur utama
    }
}
?>
