-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ticketin
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `event`
--

DROP TABLE IF EXISTS `event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `event` (
  `id_event` int(11) NOT NULL AUTO_INCREMENT,
  `nama_event` varchar(150) NOT NULL,
  `tanggal_event` date NOT NULL,
  PRIMARY KEY (`id_event`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event`
--

LOCK TABLES `event` WRITE;
/*!40000 ALTER TABLE `event` DISABLE KEYS */;
INSERT INTO `event` VALUES (1,'Konser Musik 2026','2026-12-20'),(2,'Seminar Teknologi','2026-12-25'),(3,'Festival Multimedia','2027-01-10'),(4,'SPARK','2026-11-22'),(9,'GRAB IT FAST!','2027-01-30');
/*!40000 ALTER TABLE `event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_akses`
--

DROP TABLE IF EXISTS `log_akses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_akses` (
  `id_akses` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) DEFAULT NULL,
  `aktivitas` varchar(50) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_akses`),
  KEY `idx_akses_pengguna` (`id_pengguna`),
  KEY `idx_akses_waktu` (`waktu`),
  CONSTRAINT `fk_log_akses_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_akses`
--

LOCK TABLES `log_akses` WRITE;
/*!40000 ALTER TABLE `log_akses` DISABLE KEYS */;
INSERT INTO `log_akses` VALUES (1,6,'LOGIN_BERHASIL','Role: ticket_manager','127.0.0.1','2026-12-31 17:38:18'),(2,6,'LOGOUT','Role: ticket_manager','127.0.0.1','2026-12-31 17:38:18'),(3,NULL,'REGISTER','Email: ujit3@ticketin.com','127.0.0.1','2026-12-31 17:42:10'),(4,NULL,'LOGIN_BERHASIL','Role: user','127.0.0.1','2026-12-31 17:42:10'),(5,6,'LOGIN_BERHASIL','Role: ticket_manager','127.0.0.1','2026-12-31 17:42:11'),(6,NULL,'LOGIN_BERHASIL','Role: admin','127.0.0.1','2026-12-31 17:42:12'),(7,6,'LOGIN_BERHASIL','Role: ticket_manager','127.0.0.1','2026-12-31 17:42:39'),(12,NULL,'LOGIN_BERHASIL','Role: admin','127.0.0.1','2026-12-31 17:42:39');
/*!40000 ALTER TABLE `log_akses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_histori`
--

DROP TABLE IF EXISTS `log_histori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_histori` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `tabel` varchar(30) NOT NULL,
  `aksi` varchar(10) NOT NULL,
  `id_data` int(11) NOT NULL,
  `data_lama` text DEFAULT NULL,
  `data_baru` text DEFAULT NULL,
  `waktu` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`),
  KEY `idx_log_tabel_aksi` (`tabel`,`aksi`),
  KEY `idx_log_waktu` (`waktu`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_histori`
--

LOCK TABLES `log_histori` WRITE;
/*!40000 ALTER TABLE `log_histori` DISABLE KEYS */;
/*!40000 ALTER TABLE `log_histori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_event`
--

DROP TABLE IF EXISTS `media_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `media_event` (
  `id_media` int(11) NOT NULL AUTO_INCREMENT,
  `id_event` int(11) NOT NULL,
  `mime_type` varchar(50) NOT NULL,
  `data_media` longblob NOT NULL,
  PRIMARY KEY (`id_media`),
  KEY `id_event` (`id_event`),
  CONSTRAINT `media_event_ibfk_1` FOREIGN KEY (`id_event`) REFERENCES `event` (`id_event`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_event`
--

LOCK TABLES `media_event` WRITE;
/*!40000 ALTER TABLE `media_event` DISABLE KEYS */;
/*!40000 ALTER TABLE `media_event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pemesanan` int(11) NOT NULL,
  `metode` varchar(40) NOT NULL,
  `status` varchar(20) NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `id_pemesanan` (`id_pemesanan`),
  CONSTRAINT `fk_pembayaran_pemesanan` FOREIGN KEY (`id_pemesanan`) REFERENCES `pemesanan` (`id_pemesanan`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,'Transfer Bank','Berhasil','2026-11-12 13:51:52'),(2,2,'E-Wallet','Pending',NULL),(3,3,'QRIS','Berhasil','2026-11-12 13:51:52'),(4,4,'QRIS','Berhasil','2026-11-12 20:10:22'),(5,5,'E-Wallet','Berhasil','2026-11-12 23:15:51'),(6,6,'QRIS','Berhasil','2026-11-13 03:59:56'),(7,7,'Transfer Bank','Berhasil','2026-11-13 04:14:56'),(8,8,'QRIS','Berhasil','2026-11-13 04:41:59'),(9,9,'E-Wallet','Berhasil','2026-11-13 04:50:35'),(10,10,'QRIS','Berhasil','2026-11-18 21:46:32'),(11,11,'QRIS','Berhasil','2026-12-15 10:18:11'),(12,12,'QRIS','Berhasil','2026-12-17 17:55:52');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemesanan`
--

DROP TABLE IF EXISTS `pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pemesanan` (
  `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) NOT NULL,
  `id_tiket` int(11) NOT NULL,
  `tanggal_pesan` datetime NOT NULL DEFAULT current_timestamp(),
  `jumlah` int(11) NOT NULL,
  `kode_booking` varchar(30) NOT NULL,
  `total_bayar` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_pemesanan`),
  UNIQUE KEY `kode_booking` (`kode_booking`),
  KEY `fk_pemesanan_pengguna` (`id_pengguna`),
  KEY `fk_pemesanan_tiket` (`id_tiket`),
  CONSTRAINT `fk_pemesanan_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pemesanan_tiket` FOREIGN KEY (`id_tiket`) REFERENCES `tiket` (`id_tiket`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemesanan`
--

LOCK TABLES `pemesanan` WRITE;
/*!40000 ALTER TABLE `pemesanan` DISABLE KEYS */;
INSERT INTO `pemesanan` VALUES (1,1,1,'2026-11-12 13:51:46',2,'TKT001',200000.00),(2,2,2,'2026-11-12 13:51:46',1,'TKT002',250000.00),(3,3,3,'2026-11-12 13:51:46',2,'TKT003',150000.00),(4,1,2,'2026-11-12 20:01:57',1,'TKT2611129316AA',250000.00),(5,2,2,'2026-11-12 23:15:39',2,'TKT261112130A2C',500000.00),(6,5,2,'2026-11-13 03:59:49',2,'TKT2611123769EC',500000.00),(7,1,4,'2026-11-13 04:04:09',2,'TKT26111228700E',300000.00),(8,1,3,'2026-11-13 04:25:27',5,'TKT26111285E4D3',375000.00),(9,5,4,'2026-11-13 04:50:22',1,'TKT2611124DC436',150000.00),(10,1,5,'2026-11-18 21:46:25',5,'TKT261118796582',1500000.00),(11,5,6,'2026-12-15 10:17:59',20,'TKT261215CFF253',2200000.00),(12,2,4,'2026-12-17 17:55:36',1,'TKT2612177FA751',150000.00);
/*!40000 ALTER TABLE `pemesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin','ticket_manager') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id_pengguna`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'Gabriella Athalia','gabriella@gmail.com','$2y$10$qYhtQTNsr1O/1.cI2cTW6utHMWPTUvDMZiOn8mS4s1TYJnXRjWv4O','admin'),(2,'Muhammad Ryan','ryan@gmail.com',NULL,'user'),(3,'Wirdas Hafizh','wirdas@gmail.com',NULL,'user'),(5,'Rajuy','rajuy@gmail.com','$2y$10$JYka1NNvNK.gVsakK1fhZ.uvYrwDzNuyiD35pPx7aEM7z4x3L2Oku','user'),(6,'Ticket Manager','manager@ticketin.com','$2y$10$GcUyHol9KC8lqoaS9.YYyu7RCrn17gbveLPEzPmWrvaOpHqVqt.Ji','ticket_manager');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `remember_tokens`
--

DROP TABLE IF EXISTS `remember_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `remember_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pengguna` int(11) NOT NULL,
  `selector` varchar(32) NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_remember_selector` (`selector`),
  KEY `idx_remember_user` (`id_pengguna`),
  CONSTRAINT `fk_remember_pengguna` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `remember_tokens`
--

LOCK TABLES `remember_tokens` WRITE;
/*!40000 ALTER TABLE `remember_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `remember_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tiket`
--

DROP TABLE IF EXISTS `tiket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tiket` (
  `id_tiket` int(11) NOT NULL AUTO_INCREMENT,
  `id_event` int(11) NOT NULL,
  `nama_tiket` varchar(80) NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `kuota` int(11) NOT NULL,
  PRIMARY KEY (`id_tiket`),
  KEY `fk_tiket_event` (`id_event`),
  CONSTRAINT `fk_tiket_event` FOREIGN KEY (`id_event`) REFERENCES `event` (`id_event`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tiket`
--

LOCK TABLES `tiket` WRITE;
/*!40000 ALTER TABLE `tiket` DISABLE KEYS */;
INSERT INTO `tiket` VALUES (1,1,'Regular',100000.00,100),(2,1,'VIP',250000.00,60),(3,2,'Early Bird',75000.00,95),(4,3,'Presale',150000.00,196),(5,4,'Kategori A',300000.00,40),(6,9,'Presale 1',110000.00,980);
/*!40000 ALTER TABLE `tiket` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `trg_tiket_insert`
AFTER INSERT ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'INSERT',
  NEW.id_tiket,
  NULL,
  CONCAT_WS('|', NEW.id_event, NEW.nama_tiket, NEW.harga, NEW.kuota)
) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `trg_tiket_update`
AFTER UPDATE ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'UPDATE',
  NEW.id_tiket,
  CONCAT_WS('|', OLD.id_event, OLD.nama_tiket, OLD.harga, OLD.kuota),
  CONCAT_WS('|', NEW.id_event, NEW.nama_tiket, NEW.harga, NEW.kuota)
) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 */ /*!50003 TRIGGER `trg_tiket_delete`
AFTER DELETE ON `tiket`
FOR EACH ROW
INSERT INTO `log_histori` (`tabel`, `aksi`, `id_data`, `data_lama`, `data_baru`)
VALUES (
  'tiket',
  'DELETE',
  OLD.id_tiket,
  CONCAT_WS('|', OLD.id_event, OLD.nama_tiket, OLD.harga, OLD.kuota),
  NULL
) */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Temporary table structure for view `v_report_event`
--

DROP TABLE IF EXISTS `v_report_event`;
/*!50001 DROP VIEW IF EXISTS `v_report_event`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `v_report_event` AS SELECT
 1 AS `id_event`,
  1 AS `nama_event`,
  1 AS `tanggal_event`,
  1 AS `jml_transaksi`,
  1 AS `tiket_terjual`,
  1 AS `pendapatan`,
  1 AS `rata_rata`,
  1 AS `qris`,
  1 AS `ewallet`,
  1 AS `transfer` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `v_report_transaksi`
--

DROP TABLE IF EXISTS `v_report_transaksi`;
/*!50001 DROP VIEW IF EXISTS `v_report_transaksi`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `v_report_transaksi` AS SELECT
 1 AS `id_pemesanan`,
  1 AS `kode_booking`,
  1 AS `tanggal_pesan`,
  1 AS `id_pengguna`,
  1 AS `nama_pengguna`,
  1 AS `email`,
  1 AS `id_event`,
  1 AS `nama_event`,
  1 AS `tanggal_event`,
  1 AS `id_tiket`,
  1 AS `nama_tiket`,
  1 AS `harga`,
  1 AS `jumlah`,
  1 AS `total_bayar`,
  1 AS `metode`,
  1 AS `status`,
  1 AS `tanggal_bayar` */;
SET character_set_client = @saved_cs_client;

--
-- Dumping routines for database 'ticketin'
--

--
-- Final view structure for view `v_report_event`
--

/*!50001 DROP VIEW IF EXISTS `v_report_event`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `v_report_event` AS select `e`.`id_event` AS `id_event`,`e`.`nama_event` AS `nama_event`,`e`.`tanggal_event` AS `tanggal_event`,count(case when `vt`.`status` = 'Berhasil' then 1 end) AS `jml_transaksi`,coalesce(sum(case when `vt`.`status` = 'Berhasil' then `vt`.`jumlah` else 0 end),0) AS `tiket_terjual`,coalesce(sum(case when `vt`.`status` = 'Berhasil' then `vt`.`total_bayar` else 0 end),0) AS `pendapatan`,coalesce(avg(case when `vt`.`status` = 'Berhasil' then `vt`.`total_bayar` end),0) AS `rata_rata`,coalesce(sum(case when `vt`.`status` = 'Berhasil' and `vt`.`metode` = 'QRIS' then `vt`.`total_bayar` else 0 end),0) AS `qris`,coalesce(sum(case when `vt`.`status` = 'Berhasil' and `vt`.`metode` = 'E-Wallet' then `vt`.`total_bayar` else 0 end),0) AS `ewallet`,coalesce(sum(case when `vt`.`status` = 'Berhasil' and `vt`.`metode` = 'Transfer Bank' then `vt`.`total_bayar` else 0 end),0) AS `transfer` from (`event` `e` left join `v_report_transaksi` `vt` on(`e`.`id_event` = `vt`.`id_event`)) group by `e`.`id_event`,`e`.`nama_event`,`e`.`tanggal_event` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_report_transaksi`
--

/*!50001 DROP VIEW IF EXISTS `v_report_transaksi`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `v_report_transaksi` AS select `p`.`id_pemesanan` AS `id_pemesanan`,`p`.`kode_booking` AS `kode_booking`,`p`.`tanggal_pesan` AS `tanggal_pesan`,`u`.`id_pengguna` AS `id_pengguna`,`u`.`nama` AS `nama_pengguna`,`u`.`email` AS `email`,`e`.`id_event` AS `id_event`,`e`.`nama_event` AS `nama_event`,`e`.`tanggal_event` AS `tanggal_event`,`t`.`id_tiket` AS `id_tiket`,`t`.`nama_tiket` AS `nama_tiket`,`t`.`harga` AS `harga`,`p`.`jumlah` AS `jumlah`,`p`.`total_bayar` AS `total_bayar`,coalesce(`pb`.`metode`,'-') AS `metode`,coalesce(`pb`.`status`,'Belum Dibayar') AS `status`,`pb`.`tanggal_bayar` AS `tanggal_bayar` from ((((`pemesanan` `p` join `pengguna` `u` on(`p`.`id_pengguna` = `u`.`id_pengguna`)) join `tiket` `t` on(`p`.`id_tiket` = `t`.`id_tiket`)) join `event` `e` on(`t`.`id_event` = `e`.`id_event`)) left join `pembayaran` `pb` on(`p`.`id_pemesanan` = `pb`.`id_pemesanan`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-31 17:47:57
