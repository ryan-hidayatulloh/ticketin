-- ============================================================================
-- TICKETIN — Migration Tahap 2 (Basis Data)
-- Kompatibel dengan MySQL 5.7+ / 8.0+ & MariaDB 10.x (XAMPP & Byethost)
-- Aman dijalankan berulang tanpa menghapus atau mereset data lama.
-- ============================================================================

-- 1. TABEL AUDIT TRAIL: log_histori
CREATE TABLE IF NOT EXISTS `log_histori` (
  `id_log` INT(11) NOT NULL AUTO_INCREMENT,
  `tabel` VARCHAR(30) NOT NULL,
  `aksi` VARCHAR(10) NOT NULL,
  `id_data` INT(11) NOT NULL,
  `data_lama` TEXT DEFAULT NULL,
  `data_baru` TEXT DEFAULT NULL,
  `waktu` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `idx_log_tabel_aksi` (`tabel`, `aksi`),
  KEY `idx_log_waktu` (`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. TABEL AUDIT TRAIL: log_akses
CREATE TABLE IF NOT EXISTS `log_akses` (
  `id_akses` INT(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` INT(11) DEFAULT NULL,
  `aktivitas` VARCHAR(50) NOT NULL,
  `keterangan` VARCHAR(150) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `waktu` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_akses`),
  KEY `idx_akses_pengguna` (`id_pengguna`),
  KEY `idx_akses_waktu` (`waktu`),
  CONSTRAINT `fk_log_akses_pengguna`
    FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. VIRTUAL VIEW: v_report_transaksi
-- Catatan: pembayaran.id_pemesanan bersifat UNIQUE, sehingga LEFT JOIN tidak menggandakan baris transaksi.
CREATE OR REPLACE VIEW `v_report_transaksi` AS
SELECT
  p.id_pemesanan,
  p.kode_booking,
  p.tanggal_pesan,
  u.id_pengguna,
  u.nama AS nama_pengguna,
  u.email,
  e.id_event,
  e.nama_event,
  e.tanggal_event,
  t.id_tiket,
  t.nama_tiket,
  t.harga,
  p.jumlah,
  p.total_bayar,
  COALESCE(pb.metode, '-') AS metode,
  COALESCE(pb.status, 'Belum Dibayar') AS status,
  pb.tanggal_bayar
FROM `pemesanan` p
JOIN `pengguna` u ON p.id_pengguna = u.id_pengguna
JOIN `tiket` t ON p.id_tiket = t.id_tiket
JOIN `event` e ON t.id_event = e.id_event
LEFT JOIN `pembayaran` pb ON p.id_pemesanan = pb.id_pemesanan;

-- 4. VIRTUAL VIEW: v_report_event
-- Ringkasan per event berdasarkan transaksi yang sudah Berhasil (tanpa duplikasi JOIN).
CREATE OR REPLACE VIEW `v_report_event` AS
SELECT
  e.id_event,
  e.nama_event,
  e.tanggal_event,
  COUNT(CASE WHEN vt.status = 'Berhasil' THEN 1 END) AS jml_transaksi,
  COALESCE(SUM(CASE WHEN vt.status = 'Berhasil' THEN vt.jumlah ELSE 0 END), 0) AS tiket_terjual,
  COALESCE(SUM(CASE WHEN vt.status = 'Berhasil' THEN vt.total_bayar ELSE 0 END), 0) AS pendapatan,
  COALESCE(AVG(CASE WHEN vt.status = 'Berhasil' THEN vt.total_bayar END), 0) AS rata_rata,
  COALESCE(SUM(CASE WHEN vt.status = 'Berhasil' AND vt.metode = 'QRIS' THEN vt.total_bayar ELSE 0 END), 0) AS qris,
  COALESCE(SUM(CASE WHEN vt.status = 'Berhasil' AND vt.metode = 'E-Wallet' THEN vt.total_bayar ELSE 0 END), 0) AS ewallet,
  COALESCE(SUM(CASE WHEN vt.status = 'Berhasil' AND vt.metode = 'Transfer Bank' THEN vt.total_bayar ELSE 0 END), 0) AS transfer
FROM `event` e
LEFT JOIN `v_report_transaksi` vt ON e.id_event = vt.id_event
GROUP BY e.id_event, e.nama_event, e.tanggal_event;

-- 5. DATABASE TRIGGERS PADA TABEL tiket
DROP TRIGGER IF EXISTS `trg_tiket_insert`;
DROP TRIGGER IF EXISTS `trg_tiket_update`;
DROP TRIGGER IF EXISTS `trg_tiket_delete`;

CREATE TRIGGER `trg_tiket_insert`
AFTER INSERT ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'INSERT',
  NEW.id_tiket,
  NULL,
  CONCAT_WS('|', NEW.id_event, NEW.nama_tiket, NEW.harga, NEW.kuota)
);

CREATE TRIGGER `trg_tiket_update`
AFTER UPDATE ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'UPDATE',
  NEW.id_tiket,
  CONCAT_WS('|', OLD.id_event, OLD.nama_tiket, OLD.harga, OLD.kuota),
  CONCAT_WS('|', NEW.id_event, NEW.nama_tiket, NEW.harga, NEW.kuota)
);

CREATE TRIGGER `trg_tiket_delete`
AFTER DELETE ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'DELETE',
  OLD.id_tiket,
  CONCAT_WS('|', OLD.id_event, OLD.nama_tiket, OLD.harga, OLD.kuota),
  NULL
);
