-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: goguide
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `area`
--

DROP TABLE IF EXISTS `area`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `area` (
  `id_area` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_area` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kabupaten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_area`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `area`
--

LOCK TABLES `area` WRITE;
/*!40000 ALTER TABLE `area` DISABLE KEYS */;
INSERT INTO `area` VALUES (8,'Kintamani','Bangli',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(9,'Ubud','Gianyar',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(10,'Tampaksiring','Gianyar',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(11,'Tanah Lot','Tabanan',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(12,'Bedugul','Tabanan',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(13,'Canggu','Badung',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(14,'Kuta','Badung',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(15,'Uluwatu','Badung',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(16,'Nusa Penida','Klungkung',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(17,'Sanur','Denpasar',NULL,NULL,NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18');
/*!40000 ALTER TABLE `area` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bahan_bakar`
--

DROP TABLE IF EXISTS `bahan_bakar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bahan_bakar` (
  `id_bahan_bakar` int unsigned NOT NULL AUTO_INCREMENT,
  `id_booking` int unsigned NOT NULL,
  `jenis_bahan_bakar` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_liter` decimal(6,2) NOT NULL,
  `harga_per_liter` int unsigned NOT NULL,
  `total_biaya` int unsigned NOT NULL,
  `tanggal_isi` date NOT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_bahan_bakar`),
  KEY `bahan_bakar_id_booking_foreign` (`id_booking`),
  CONSTRAINT `bahan_bakar_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bahan_bakar`
--

LOCK TABLES `bahan_bakar` WRITE;
/*!40000 ALTER TABLE `bahan_bakar` DISABLE KEYS */;
/*!40000 ALTER TABLE `bahan_bakar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bahasa`
--

DROP TABLE IF EXISTS `bahasa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bahasa` (
  `id_bahasa` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_bahasa` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_bahasa`),
  UNIQUE KEY `bahasa_nama_bahasa_unique` (`nama_bahasa`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bahasa`
--

LOCK TABLES `bahasa` WRITE;
/*!40000 ALTER TABLE `bahasa` DISABLE KEYS */;
INSERT INTO `bahasa` VALUES (1,'Indonesia','2026-10-27 17:49:54','2026-10-27 17:49:54'),(2,'Inggris','2026-10-27 17:49:54','2026-10-27 17:49:54'),(3,'Jepang','2026-10-27 17:49:54','2026-10-27 17:49:54'),(4,'Mandarin','2026-10-27 17:49:54','2026-10-27 17:49:54'),(5,'Korea','2026-10-27 17:49:54','2026-10-27 17:49:54'),(6,'Prancis','2026-10-27 17:49:54','2026-10-27 17:49:54');
/*!40000 ALTER TABLE `bahasa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking` (
  `id_booking` int unsigned NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_wisatawan` int unsigned NOT NULL,
  `id_paket` int unsigned NOT NULL,
  `id_guide` int unsigned NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_mulai` time DEFAULT '08:00:00',
  `jumlah_peserta` int unsigned NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `harga_satuan` int unsigned NOT NULL,
  `total_bayar` int unsigned NOT NULL,
  `fee_guide` int unsigned NOT NULL DEFAULT '0',
  `kode_va` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metode_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_transaksi_gateway` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `batas_bayar` datetime DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `nominal_dibayar` int unsigned DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `alasan_batal` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dikonfirmasi_oleh` int unsigned DEFAULT NULL,
  `tanggal_konfirmasi` datetime DEFAULT NULL,
  `status_bayar_guide` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `tanggal_bayar_guide` datetime DEFAULT NULL,
  `bukti_bayar_guide` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_booking`),
  UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  KEY `booking_id_paket_foreign` (`id_paket`),
  KEY `booking_dikonfirmasi_oleh_foreign` (`dikonfirmasi_oleh`),
  KEY `booking_id_guide_tanggal_booking_index` (`id_guide`,`tanggal_booking`),
  KEY `booking_id_customer_foreign` (`id_wisatawan`),
  CONSTRAINT `booking_dikonfirmasi_oleh_foreign` FOREIGN KEY (`dikonfirmasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`),
  CONSTRAINT `booking_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`),
  CONSTRAINT `booking_id_wisatawan_foreign` FOREIGN KEY (`id_wisatawan`) REFERENCES `wisatawan` (`id_wisatawan`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES (12,'GGG-KBQETX6G',4,16,1,'2026-12-18 04:23:13','2026-12-20','08:00:00',1,NULL,550000,550000,385000,NULL,'QRIS',NULL,'2026-12-19 04:23:13','2026-12-18 04:24:55',40000,'dibatalkan','kaga pas kurang banyak',NULL,NULL,'belum',NULL,NULL,'2026-12-17 20:23:13','2026-12-17 20:25:52'),(13,'GGG-TGE1NBRI',4,15,1,'2026-12-18 04:27:19','2026-12-20','08:00:00',1,NULL,350000,350000,245000,NULL,'QRIS',NULL,'2026-12-19 04:27:19','2026-12-18 04:27:37',350000,'sudah_bayar',NULL,NULL,NULL,'belum',NULL,NULL,'2026-12-17 20:27:19','2026-12-17 20:27:37'),(14,'GGG-FCTL6ZEW',4,15,2,'2026-12-18 04:28:12','2026-12-20','08:00:00',1,NULL,350000,350000,245000,NULL,'QRIS',NULL,'2026-12-19 04:28:12','2026-12-18 05:21:56',9999,'sudah_bayar',NULL,NULL,NULL,'belum',NULL,NULL,'2026-12-17 20:28:12','2026-12-17 21:21:56'),(15,'GGG-IWCFHOFJ',4,15,1,'2026-12-18 05:33:23','2026-12-19','08:00:00',1,NULL,350000,350000,245000,NULL,NULL,NULL,'2026-12-19 05:33:23',NULL,NULL,'belum_bayar',NULL,NULL,NULL,'belum',NULL,NULL,'2026-12-17 21:33:23','2026-12-17 21:33:23');
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('goguide-cache-5c785c036466adea360111aa28563bfd556b5fba','i:1;',1797567134),('goguide-cache-5c785c036466adea360111aa28563bfd556b5fba:timer','i:1797567134;',1797567134),('goguide-cache-shcoles8@gmail.com|127.0.0.1','i:1;',1797314254),('goguide-cache-shcoles8@gmail.com|127.0.0.1:timer','i:1797314254;',1797314254);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_bahasa_guide`
--

DROP TABLE IF EXISTS `detail_bahasa_guide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_bahasa_guide` (
  `id_detail_bahasa` int unsigned NOT NULL AUTO_INCREMENT,
  `id_guide` int unsigned NOT NULL,
  `id_bahasa` int unsigned NOT NULL,
  `tingkat_kemampuan` enum('Dasar','Menengah','Mahir','Fasih') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menengah',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail_bahasa`),
  UNIQUE KEY `detail_bahasa_guide_id_guide_id_bahasa_unique` (`id_guide`,`id_bahasa`),
  KEY `detail_bahasa_guide_id_bahasa_foreign` (`id_bahasa`),
  CONSTRAINT `detail_bahasa_guide_id_bahasa_foreign` FOREIGN KEY (`id_bahasa`) REFERENCES `bahasa` (`id_bahasa`) ON DELETE CASCADE,
  CONSTRAINT `detail_bahasa_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_bahasa_guide`
--

LOCK TABLES `detail_bahasa_guide` WRITE;
/*!40000 ALTER TABLE `detail_bahasa_guide` DISABLE KEYS */;
INSERT INTO `detail_bahasa_guide` VALUES (1,1,1,'Fasih',NULL,NULL),(2,1,2,'Mahir',NULL,NULL),(3,2,1,'Fasih',NULL,NULL),(4,2,2,'Menengah',NULL,NULL),(5,2,3,'Dasar',NULL,NULL),(6,4,2,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(7,4,3,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(8,4,5,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(9,5,2,'Menengah','2026-12-10 18:31:20','2026-12-10 18:31:20'),(10,5,3,'Menengah','2026-12-10 18:31:20','2026-12-10 18:31:20'),(11,6,1,'Fasih','2026-12-17 20:02:14','2026-12-17 20:02:14'),(12,6,2,'Menengah','2026-12-17 20:02:14','2026-12-17 20:02:14'),(13,6,6,'Menengah','2026-12-17 20:02:14','2026-12-17 20:02:14');
/*!40000 ALTER TABLE `detail_bahasa_guide` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_paket_wisata`
--

DROP TABLE IF EXISTS `detail_paket_wisata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_paket_wisata` (
  `id_detail_paket` int unsigned NOT NULL AUTO_INCREMENT,
  `id_paket` int unsigned NOT NULL,
  `id_objek` int unsigned NOT NULL,
  `urutan` tinyint unsigned NOT NULL DEFAULT '1',
  `durasi_kunjungan` smallint unsigned DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_detail_paket`),
  UNIQUE KEY `detail_paket_wisata_id_paket_id_objek_unique` (`id_paket`,`id_objek`),
  KEY `detail_paket_wisata_id_objek_foreign` (`id_objek`),
  CONSTRAINT `detail_paket_wisata_id_objek_foreign` FOREIGN KEY (`id_objek`) REFERENCES `objek_wisata` (`id_objek`),
  CONSTRAINT `detail_paket_wisata_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_paket_wisata`
--

LOCK TABLES `detail_paket_wisata` WRITE;
/*!40000 ALTER TABLE `detail_paket_wisata` DISABLE KEYS */;
INSERT INTO `detail_paket_wisata` VALUES (24,9,12,1,180,'Mendaki ke puncak dan menikmati matahari terbit',NULL,NULL),(25,9,13,2,60,'Turun melewati sisi danau dan menikmati pemandangan kaldera',NULL,NULL),(26,10,14,1,90,'Turun ke kolam dan menikmati air terjun',NULL,NULL),(27,10,15,2,90,'Berjalan di teras sawah dan spot foto',NULL,NULL),(44,16,24,1,90,NULL,'2026-12-15 03:11:49','2026-12-15 03:11:49'),(45,16,23,2,120,NULL,'2026-12-15 03:11:49','2026-12-15 03:11:49'),(46,15,21,1,90,NULL,'2026-12-15 03:16:37','2026-12-15 03:16:37'),(47,15,23,2,120,NULL,'2026-12-15 03:16:37','2026-12-15 03:16:37'),(52,14,20,1,90,NULL,'2026-12-15 03:22:59','2026-12-15 03:22:59'),(53,14,22,2,120,NULL,'2026-12-15 03:22:59','2026-12-15 03:22:59'),(56,13,18,1,90,NULL,'2026-12-15 03:30:26','2026-12-15 03:30:26'),(57,13,19,2,60,NULL,'2026-12-15 03:30:26','2026-12-15 03:30:26'),(58,12,25,1,60,NULL,'2026-12-15 03:39:04','2026-12-15 03:39:04'),(59,12,17,2,120,NULL,'2026-12-15 03:39:04','2026-12-15 03:39:04'),(62,11,16,1,90,NULL,'2026-12-15 03:43:34','2026-12-15 03:43:34'),(63,11,15,2,90,NULL,'2026-12-15 03:43:34','2026-12-15 03:43:34');
/*!40000 ALTER TABLE `detail_paket_wisata` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `guide`
--

DROP TABLE IF EXISTS `guide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guide` (
  `id_guide` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned DEFAULT NULL,
  `nama_guide` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_wa` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio_singkat` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio_lengkap_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sertifikat_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pengalaman` text COLLATE utf8mb4_unicode_ci,
  `tentang_saya` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `status_verifikasi` enum('Menunggu','Terverifikasi','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `alasan_penolakan` text COLLATE utf8mb4_unicode_ci,
  `disetujui_oleh` int unsigned DEFAULT NULL,
  `tanggal_persetujuan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jam_layanan_mulai` time NOT NULL DEFAULT '08:00:00',
  `jam_layanan_selesai` time NOT NULL DEFAULT '17:00:00',
  `jadwal_otomatis` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_guide`),
  UNIQUE KEY `guide_email_unique` (`email`),
  UNIQUE KEY `guide_id_user_unique` (`id_user`),
  KEY `guide_disetujui_oleh_foreign` (`disetujui_oleh`),
  CONSTRAINT `guide_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `guide_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guide`
--

LOCK TABLES `guide` WRITE;
/*!40000 ALTER TABLE `guide` DISABLE KEYS */;
INSERT INTO `guide` VALUES (1,1,'Ayu Lestari','guide1@goguide.test',NULL,NULL,NULL,'Guide lokal berpengalaman di Bali.',NULL,NULL,'Guide wisata alam dan budaya sejak 2019.','josjis bosq',NULL,0.00,'Terverifikasi','Aktif',NULL,NULL,'2026-10-27 23:05:11','2026-10-24 03:27:34','2026-12-10 18:54:16','08:00:00','20:00:00',1),(2,2,'Made Wirawan','guide2@goguide.test',NULL,NULL,NULL,'Guide lokal berpengalaman di Bali.',NULL,NULL,'Pemandu pendakian dan pura sejak 2017.',NULL,NULL,0.00,'Terverifikasi','Aktif',NULL,NULL,'2026-10-27 23:05:11','2026-10-24 03:27:34','2026-10-27 23:05:11','08:00:00','17:00:00',0),(3,NULL,'Komang Dewi (calon guide)','calon.guide@goguide.test','081234567890',NULL,NULL,'Pemandu budaya dan pura di Bali.',NULL,NULL,NULL,NULL,NULL,0.00,'Menunggu','Aktif',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34','08:00:00','17:00:00',0),(4,NULL,'bagas ardiansyah','bagas@gmail.com','08573625763',NULL,'Jalan Kakak Tua D2 No.9 Purigading Jimbaran','yap','guide-bio/Bb1bejN5gNPgARGODkg8ZKkphvPJspsbLNVTCFsh.pdf',NULL,'7 tahun. hai [Bersertifikat]',NULL,'images/guide/bagas-ardiansyah-1795318587.jpeg',0.00,'Terverifikasi','Aktif','maaf gak lulus yah',3,'2026-11-21 19:37:43','2026-11-21 19:36:27','2026-11-21 19:37:43','08:00:00','17:00:00',0),(5,11,'bagas','goguidee@gmail.com','08573625763',NULL,'Jalan Kakak Tua D2 No.9 Purigading Jimbaran','hai','guide-bio/TnifrZcfWrh0xtPriW1ZwVj0fI0wOsaYoOMFAHWJ.pdf','guide-sertifikat/JnvUvdvkFAkumuKvnB0cGB3rJJdBb1iKUol3rQuO.pdf','5 tahun. okoko','woi','images/guide/wawan-1796956280.jpeg',0.00,'Terverifikasi','Aktif',NULL,NULL,'2026-12-13 01:37:22','2026-12-10 18:31:20','2026-12-13 02:45:57','08:00:00','22:00:00',1),(6,12,'Ammarduk','ammarhaq31@gmail.com','082110123863',NULL,'jalan goagong','aku adalah tour guide terbanyak pengalamannya yaitu 100 thun','guide-bio/gRJHb03S62TL6akuOXYVzEwRfUoxX35x0KhNxy9C.pdf','guide-sertifikat/DWGKWgpccq8V27AnYbec4llZh1zHBHOyIyIVOz0Z.pdf','10 tahun. pernah lompat dari tangga dengan selamat',NULL,'images/guide/ammarduk-1797566534.jpg',0.00,'Terverifikasi','Aktif',NULL,3,'2026-12-17 20:03:29','2026-12-17 20:02:14','2026-12-17 20:20:28','08:00:00','17:00:00',1);
/*!40000 ALTER TABLE `guide` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jadwal_guide`
--

DROP TABLE IF EXISTS `jadwal_guide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal_guide` (
  `id_jadwal` int unsigned NOT NULL AUTO_INCREMENT,
  `id_guide` int unsigned NOT NULL,
  `tanggal_aktif` date NOT NULL,
  `jam_mulai` time NOT NULL DEFAULT '08:00:00',
  `jam_selesai` time NOT NULL DEFAULT '17:00:00',
  `status` enum('Tersedia','Tidak Tersedia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_jadwal`),
  UNIQUE KEY `jadwal_guide_id_guide_tanggal_aktif_unique` (`id_guide`,`tanggal_aktif`),
  CONSTRAINT `jadwal_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=242 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_guide`
--

LOCK TABLES `jadwal_guide` WRITE;
/*!40000 ALTER TABLE `jadwal_guide` DISABLE KEYS */;
INSERT INTO `jadwal_guide` VALUES (1,1,'2026-10-25','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(2,1,'2026-10-26','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(3,1,'2026-10-27','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(4,1,'2026-10-29','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(5,1,'2026-10-30','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(6,1,'2026-10-31','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(7,1,'2026-11-02','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(8,1,'2026-11-03','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(9,1,'2026-11-04','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(10,1,'2026-11-06','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(11,1,'2026-11-07','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(12,1,'2026-11-08','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(13,1,'2026-11-10','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(14,1,'2026-11-11','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(15,1,'2026-11-12','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(16,2,'2026-10-25','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(17,2,'2026-10-26','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(18,2,'2026-10-27','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(19,2,'2026-10-29','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(20,2,'2026-10-30','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(21,2,'2026-10-31','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(22,2,'2026-11-02','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(23,2,'2026-11-03','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(24,2,'2026-11-04','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(25,2,'2026-11-06','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(26,2,'2026-11-07','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(27,2,'2026-11-08','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(28,2,'2026-11-10','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(29,2,'2026-11-11','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(30,2,'2026-11-12','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(31,1,'2026-11-14','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(32,1,'2026-11-15','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(33,1,'2026-11-16','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(34,2,'2026-11-14','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(35,2,'2026-11-15','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(36,2,'2026-11-16','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(37,1,'2026-11-27','08:00:00','18:00:00','Tersedia','ooo','2026-11-25 22:54:25','2026-11-25 22:54:25'),(38,1,'2026-11-28','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(39,1,'2026-11-29','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(40,1,'2026-11-30','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(41,1,'2026-12-01','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(42,1,'2026-12-02','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(43,1,'2026-12-03','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(44,1,'2026-12-04','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(45,1,'2026-12-05','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(46,1,'2026-12-06','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(47,1,'2026-12-07','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(48,1,'2026-12-08','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(49,1,'2026-12-09','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(51,1,'2026-12-11','08:00:00','22:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-09 21:24:57'),(53,1,'2026-12-13','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(54,1,'2026-12-14','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(55,1,'2026-12-15','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(56,1,'2026-12-16','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(57,1,'2026-12-17','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(58,1,'2026-12-18','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(59,1,'2026-12-19','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(60,1,'2026-12-20','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(61,1,'2026-12-21','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(62,1,'2026-12-22','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(63,1,'2026-12-23','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(64,1,'2026-12-24','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(66,1,'2026-12-26','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(67,1,'2026-12-27','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(68,1,'2026-12-28','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(69,1,'2026-12-29','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(70,1,'2026-12-30','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(71,1,'2026-12-31','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(72,1,'2026-12-25','08:00:00','20:00:00','Tersedia',NULL,'2026-12-09 21:24:41','2026-12-10 09:05:14'),(73,1,'2026-12-12','08:00:00','20:00:00','Tersedia',NULL,'2026-12-09 23:47:52','2026-12-09 23:48:26'),(74,1,'2027-01-01','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(75,1,'2027-01-02','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(76,1,'2027-01-03','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(77,1,'2027-01-04','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(78,1,'2027-01-05','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(79,1,'2027-01-06','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(80,1,'2027-01-07','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(81,1,'2027-01-08','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(82,1,'2027-01-09','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(83,1,'2027-01-10','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(84,1,'2027-01-11','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(85,1,'2027-01-12','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(86,1,'2027-01-13','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(87,1,'2027-01-14','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(88,1,'2027-01-15','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(89,1,'2027-01-16','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(90,1,'2027-01-17','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(91,1,'2027-01-18','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(92,1,'2027-01-19','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(93,1,'2027-01-20','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(94,1,'2027-01-21','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(95,1,'2027-01-22','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(96,1,'2027-01-23','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(97,1,'2027-01-24','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(98,1,'2027-01-25','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(99,1,'2027-01-26','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(100,1,'2027-01-27','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(101,1,'2027-01-28','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(102,1,'2027-01-29','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(103,1,'2027-01-30','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(104,1,'2027-01-31','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(105,5,'2026-12-14','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(106,5,'2026-12-15','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(107,5,'2026-12-16','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(108,5,'2026-12-17','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(109,5,'2026-12-18','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(110,5,'2026-12-19','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(111,5,'2026-12-20','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(112,5,'2026-12-21','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(113,5,'2026-12-22','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(114,5,'2026-12-23','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(115,5,'2026-12-24','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(116,5,'2026-12-25','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(117,5,'2026-12-26','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(118,5,'2026-12-27','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(119,5,'2026-12-28','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(120,5,'2026-12-29','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(121,5,'2026-12-30','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(122,5,'2026-12-31','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(123,2,'2026-12-16','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(124,2,'2026-12-17','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(125,2,'2026-12-18','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(126,2,'2026-12-19','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(127,2,'2026-12-20','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(128,2,'2026-12-21','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(129,2,'2026-12-22','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(130,2,'2026-12-23','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(131,2,'2026-12-24','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(132,2,'2026-12-25','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(133,2,'2026-12-26','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(134,2,'2026-12-27','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(135,2,'2026-12-28','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(136,2,'2026-12-29','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(137,2,'2026-12-30','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(138,2,'2026-12-31','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(139,2,'2027-01-01','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(140,2,'2027-01-02','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(141,2,'2027-01-03','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(142,2,'2027-01-04','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(143,2,'2027-01-05','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(144,2,'2027-01-06','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(145,2,'2027-01-07','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(146,2,'2027-01-08','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(147,2,'2027-01-09','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(148,2,'2027-01-10','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(149,2,'2027-01-11','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(150,2,'2027-01-12','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(151,2,'2027-01-13','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(152,2,'2027-01-14','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(153,2,'2027-01-15','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(154,2,'2027-01-16','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(155,2,'2027-01-17','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(156,2,'2027-01-18','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(157,2,'2027-01-19','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(158,2,'2027-01-20','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(159,2,'2027-01-21','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(160,2,'2027-01-22','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(161,2,'2027-01-23','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(162,2,'2027-01-24','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(163,2,'2027-01-25','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(164,2,'2027-01-26','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(165,2,'2027-01-27','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(166,2,'2027-01-28','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(167,2,'2027-01-29','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(168,2,'2027-01-30','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(169,2,'2027-01-31','08:00:00','17:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(170,5,'2027-01-01','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(171,5,'2027-01-02','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(172,5,'2027-01-03','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(173,5,'2027-01-04','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(174,5,'2027-01-05','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(175,5,'2027-01-06','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(176,5,'2027-01-07','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(177,5,'2027-01-08','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(178,5,'2027-01-09','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(179,5,'2027-01-10','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(180,5,'2027-01-11','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(181,5,'2027-01-12','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(182,5,'2027-01-13','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(183,5,'2027-01-14','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(184,5,'2027-01-15','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(185,5,'2027-01-16','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(186,5,'2027-01-17','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(187,5,'2027-01-18','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(188,5,'2027-01-19','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(189,5,'2027-01-20','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(190,5,'2027-01-21','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(191,5,'2027-01-22','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(192,5,'2027-01-23','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(193,5,'2027-01-24','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(194,5,'2027-01-25','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(195,5,'2027-01-26','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(196,5,'2027-01-27','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(197,5,'2027-01-28','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(198,5,'2027-01-29','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(199,5,'2027-01-30','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(200,5,'2027-01-31','08:00:00','22:00:00','Tersedia',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(201,6,'2026-12-19','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(202,6,'2026-12-20','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(203,6,'2026-12-21','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(204,6,'2026-12-22','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(205,6,'2026-12-23','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(206,6,'2026-12-24','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(207,6,'2026-12-25','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(208,6,'2026-12-26','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(209,6,'2026-12-27','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(210,6,'2026-12-28','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(211,6,'2026-12-29','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(212,6,'2026-12-30','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(213,6,'2026-12-31','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:19:37','2026-12-17 20:19:37'),(214,6,'2027-02-01','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(215,6,'2027-02-02','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(216,6,'2027-02-03','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(217,6,'2027-02-04','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(218,6,'2027-02-05','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(219,6,'2027-02-06','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(220,6,'2027-02-07','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(221,6,'2027-02-08','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(222,6,'2027-02-09','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(223,6,'2027-02-10','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(224,6,'2027-02-11','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(225,6,'2027-02-12','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(226,6,'2027-02-13','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(227,6,'2027-02-14','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(228,6,'2027-02-15','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(229,6,'2027-02-16','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(230,6,'2027-02-17','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(231,6,'2027-02-18','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(232,6,'2027-02-19','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(233,6,'2027-02-20','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(234,6,'2027-02-21','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(235,6,'2027-02-22','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(236,6,'2027-02-23','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(237,6,'2027-02-24','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(238,6,'2027-02-25','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(239,6,'2027-02-26','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(240,6,'2027-02-27','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48'),(241,6,'2027-02-28','08:00:00','17:00:00','Tersedia',NULL,'2026-12-17 20:20:48','2026-12-17 20:20:48');
/*!40000 ALTER TABLE `jadwal_guide` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_wisata`
--

DROP TABLE IF EXISTS `kategori_wisata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_wisata` (
  `id_kategori` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `kategori_wisata_nama_kategori_unique` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_wisata`
--

LOCK TABLES `kategori_wisata` WRITE;
/*!40000 ALTER TABLE `kategori_wisata` DISABLE KEYS */;
INSERT INTO `kategori_wisata` VALUES (7,'Gunung','Wisata pendakian dan pemandangan pegunungan','2026-12-15 02:53:18','2026-12-15 02:53:18'),(8,'Danau','Wisata danau dan sekitarnya','2026-12-15 02:53:18','2026-12-15 02:53:18'),(9,'Pantai','Wisata pantai dan tebing pesisir','2026-12-15 02:53:18','2026-12-15 02:53:18'),(10,'Air Terjun','Wisata air terjun','2026-12-15 02:53:18','2026-12-15 02:53:18'),(11,'Budaya','Wisata budaya, pura, dan sejarah','2026-12-15 02:53:18','2026-12-15 02:53:18'),(12,'Persawahan','Wisata persawahan dan terasering','2026-12-15 02:53:18','2026-12-15 02:53:18');
/*!40000 ALTER TABLE `kategori_wisata` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_14_130203_create_regions_table',1),(5,'2026_10_14_130204_create_guides_table',1),(6,'2026_10_14_130204_create_tours_table',1),(7,'2026_10_14_130209_add_role_to_users_table',1),(8,'2026_10_18_060640_create_bookings_table',1),(9,'2026_10_18_063916_create_payments_table',1),(10,'2026_10_18_130701_add_phone_and_photo_to_users_table',1),(11,'2026_10_19_000001_create_tour_images_table',1),(12,'2026_10_19_000002_add_profile_fields_to_guides_table',1),(13,'2026_10_24_120000_rancang_ulang_skema_goguide',1),(14,'2026_10_27_100000_selaraskan_skema_dengan_proposal',2),(15,'2026_10_27_110000_tambah_metode_pembayaran_booking',3),(16,'2026_11_17_095945_create_ulasans_table',4),(17,'2026_11_17_110000_rename_customer_to_wisatawan',5),(18,'2026_11_26_100000_tambah_tentang_saya_ke_guide',6),(19,'2026_11_22_120000_tambah_sertifikat_file_ke_guide',7),(20,'2026_12_10_120000_create_paket_foto_table',8),(21,'2026_12_10_130000_tambah_nominal_dibayar_ke_booking',9),(22,'2026_12_10_150000_tambah_jam_layanan_ke_guide',10),(23,'2026_12_10_160000_tambah_jadwal_otomatis_ke_guide',11),(24,'2026_12_11_100000_tambah_rating_paket_ke_ulasan',12),(25,'2026_12_13_100000_tambah_bukti_bayar_guide_ke_booking',13);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id_notifikasi` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `id_booking` int unsigned DEFAULT NULL,
  `jenis` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_notifikasi`),
  KEY `notifikasi_id_user_foreign` (`id_user`),
  KEY `notifikasi_id_booking_foreign` (`id_booking`),
  CONSTRAINT `notifikasi_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE,
  CONSTRAINT `notifikasi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,3,NULL,'guide_daftar','Pendaftaran guide baru','bagas ardiansyah (bagas@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.',1,'2026-11-21 19:36:27','2026-11-26 18:11:16'),(45,3,NULL,'guide_daftar','Pendaftaran guide baru','wawan (goguidee@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.',1,'2026-12-10 18:31:20','2026-12-13 02:47:11'),(53,3,NULL,'guide_daftar','Pendaftaran guide baru','Ammarduk (ammarhaq31@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.',1,'2026-12-17 20:02:14','2026-12-17 20:02:46'),(54,8,12,'booking_baru','Booking dibuat','Booking GGG-KBQETX6G dibuat. Bayar Rp550.000 lewat QRIS sebelum 19 Dec 2026 04:23.',0,'2026-12-17 20:23:13','2026-12-17 20:23:13'),(55,3,12,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-KBQETX6G (Bedugul dan Tanah Lot), menunggu pembayaran.',0,'2026-12-17 20:23:13','2026-12-17 20:23:13'),(56,8,12,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp40.000 untuk GGG-KBQETX6G tercatat. Menunggu verifikasi admin. Nominal berbeda dari tagihan Rp550.000, admin akan memeriksanya.',0,'2026-12-17 20:24:55','2026-12-17 20:24:55'),(57,3,12,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-KBQETX6G: wisatawan melaporkan membayar Rp40.000 (tagihan Rp550.000). Silakan verifikasi. Nominal TIDAK sama dengan tagihan.',1,'2026-12-17 20:24:55','2026-12-17 20:25:39'),(58,8,12,'dibatalkan','Booking dibatalkan','Booking GGG-KBQETX6G dibatalkan oleh admin. Alasan: kaga pas kurang banyak. Kamu dapat menjadwalkan ulang atau mendapat pengembalian dana penuh (diproses manual oleh admin).',0,'2026-12-17 20:25:52','2026-12-17 20:25:52'),(59,1,12,'dibatalkan','Booking dibatalkan admin','Booking GGG-KBQETX6G pada 20 Dec 2026 dibatalkan. Alasan: kaga pas kurang banyak',0,'2026-12-17 20:25:52','2026-12-17 20:25:52'),(60,8,13,'booking_baru','Booking dibuat','Booking GGG-TGE1NBRI dibuat. Bayar Rp350.000 lewat QRIS sebelum 19 Dec 2026 04:27.',0,'2026-12-17 20:27:19','2026-12-17 20:27:19'),(61,3,13,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-TGE1NBRI (Tanah Lot dan Canggu Sunset), menunggu pembayaran.',0,'2026-12-17 20:27:19','2026-12-17 20:27:19'),(62,8,13,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp350.000 untuk GGG-TGE1NBRI tercatat. Menunggu verifikasi admin.',0,'2026-12-17 20:27:37','2026-12-17 20:27:37'),(63,3,13,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-TGE1NBRI: wisatawan melaporkan membayar Rp350.000 (tagihan Rp350.000). Silakan verifikasi.',0,'2026-12-17 20:27:37','2026-12-17 20:27:37'),(64,8,14,'booking_baru','Booking dibuat','Booking GGG-FCTL6ZEW dibuat. Bayar Rp350.000 lewat QRIS sebelum 19 Dec 2026 04:28.',0,'2026-12-17 20:28:12','2026-12-17 20:28:12'),(65,3,14,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-FCTL6ZEW (Tanah Lot dan Canggu Sunset), menunggu pembayaran.',0,'2026-12-17 20:28:12','2026-12-17 20:28:12'),(66,8,14,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp9.999 untuk GGG-FCTL6ZEW tercatat. Menunggu verifikasi admin. Nominal berbeda dari tagihan Rp350.000, admin akan memeriksanya.',0,'2026-12-17 21:21:56','2026-12-17 21:21:56'),(67,3,14,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-FCTL6ZEW: wisatawan melaporkan membayar Rp9.999 (tagihan Rp350.000). Silakan verifikasi. Nominal TIDAK sama dengan tagihan.',0,'2026-12-17 21:21:56','2026-12-17 21:21:56'),(68,8,15,'booking_baru','Booking dibuat','Booking GGG-IWCFHOFJ dibuat. Bayar Rp350.000 lewat QRIS sebelum 19 Dec 2026 05:33.',0,'2026-12-17 21:33:23','2026-12-17 21:33:23'),(69,3,15,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-IWCFHOFJ (Tanah Lot dan Canggu Sunset), menunggu pembayaran.',0,'2026-12-17 21:33:23','2026-12-17 21:33:23');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `objek_wisata`
--

DROP TABLE IF EXISTS `objek_wisata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `objek_wisata` (
  `id_objek` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_objek` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kategori` int unsigned NOT NULL,
  `id_area` int unsigned NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga_tiket` decimal(12,2) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_objek`),
  KEY `objek_wisata_id_kategori_foreign` (`id_kategori`),
  KEY `objek_wisata_id_area_foreign` (`id_area`),
  CONSTRAINT `objek_wisata_id_area_foreign` FOREIGN KEY (`id_area`) REFERENCES `area` (`id_area`),
  CONSTRAINT `objek_wisata_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_wisata` (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `objek_wisata`
--

LOCK TABLES `objek_wisata` WRITE;
/*!40000 ALTER TABLE `objek_wisata` DISABLE KEYS */;
INSERT INTO `objek_wisata` VALUES (12,'Gunung Batur',7,8,'Gunung berapi aktif setinggi sekitar 1.717 mdpl di tepi kaldera Batur. Pendakian ke puncak ditempuh sekitar 2 jam dan terkenal sebagai tempat melihat matahari terbit dengan latar Gunung Agung, Gunung Abang, dan Danau Batur.','Kintamani, Kabupaten Bangli',NULL,NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(13,'Danau Batur',8,8,'Danau kaldera terbesar di Bali yang terletak di kaki Gunung Batur. Di sekitarnya terdapat desa-desa tradisional dan pemandian air panas Toya Bungkah.','Kintamani, Kabupaten Bangli',NULL,NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(14,'Air Terjun Tegenungan',10,9,'Air terjun setinggi sekitar 15 meter yang jatuh ke kolam berwarna hijau kebiruan dan dikelilingi tebing serta pepohonan. Lokasinya dekat dari pusat Ubud dan dicapai dengan menuruni tangga dari area parkir.','Desa Kemenuh, Kecamatan Sukawati, Kabupaten Gianyar','images/tours/tegenungan.jpg',20000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(15,'Tegalalang Rice Terrace',12,9,'Sawah berundak khas Ubud yang dialiri sistem irigasi subak. Pagi hari paling nyaman untuk berjalan di antara teras sawah dan menikmati pemandangan lembahnya.','Desa Tegallalang, Kecamatan Tegallalang, Kabupaten Gianyar',NULL,25000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(16,'Pura Tirta Empul',11,10,'Pura air suci yang dibangun sekitar abad ke-10. Umat Hindu melakukan melukat (pembersihan diri) di kolam-kolam pancurannya yang bersumber dari mata air alami.','Desa Manukaya, Kecamatan Tampaksiring, Kabupaten Gianyar','images/tours/ubud-temple.png',50000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(17,'Pura Luhur Uluwatu',11,15,'Pura laut yang berdiri di tepi tebing karang setinggi sekitar 70 meter di atas Samudra Hindia. Sore hari ada pertunjukan Tari Kecak dengan latar matahari terbenam. Waspadai monyet yang suka merebut barang.','Desa Pecatu, Kecamatan Kuta Selatan, Kabupaten Badung','images/tours/uluwatu.jpg',50000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(18,'Pantai Kelingking',9,16,'Tebing yang bentuknya menyerupai kepala dinosaurus, menghadap pantai berpasir putih dan laut biru. Jalur turun ke pantai curam dan berisiko, jadi banyak pengunjung memilih menikmati pemandangannya dari atas.','Desa Bunga Mekar, Kecamatan Nusa Penida, Kabupaten Klungkung','images/tours/nusa-penida.jpg',10000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(19,'Broken Beach',9,16,'Lengkungan batu karang alami yang berlubang di tengahnya sehingga air laut masuk ke dalam kolam melingkar. Angel\'s Billabong, kolam alami yang ombaknya bisa berbahaya, berada tidak jauh dari sini.','Nusa Penida, Kabupaten Klungkung',NULL,NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(20,'Pantai Sanur',9,17,'Pantai berombak tenang dengan jalur pejalan kaki di sepanjang pesisir. Cocok untuk melihat matahari terbit, bersepeda santai, dan menyewa perahu jukung.','Sanur, Kota Denpasar','images/tours/sanur.jpg',NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(21,'Pantai Batu Bolong',9,13,'Pantai di Canggu yang namanya berasal dari batu karang berlubang di dekat pura kecil di tepinya. Ramai peselancar pemula dan terkenal dengan pemandangan matahari terbenam.','Canggu, Kecamatan Kuta Utara, Kabupaten Badung','images/tours/canggu.jpg',NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(22,'Pantai Kuta',9,14,'Pantai berpasir luas yang menjadi ikon wisata Bali dan tempat belajar berselancar. Tidak ada tiket masuk, dan sore hari ramai untuk menikmati matahari terbenam.','Kuta, Kecamatan Kuta, Kabupaten Badung','images/tours/kuta.jpg',NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(23,'Pura Tanah Lot',11,11,'Pura laut yang berdiri di atas batu karang di tepi pantai, dikaitkan dengan Dang Hyang Nirartha pada abad ke-16. Saat air pasang jalan ke batu ditutup, dan area dalam pura hanya untuk umat yang sembahyang.','Desa Beraban, Kecamatan Kediri, Kabupaten Tabanan',NULL,40000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(24,'Pura Ulun Danu Beratan',11,12,'Kompleks pura di tepi Danau Beratan yang dipersembahkan kepada dewi air. Udara pegunungan Bedugul sejuk, dan bangunan meru bertingkatnya tampak seperti mengapung saat danau berkabut.','Desa Candikuning, Kecamatan Baturiti, Kabupaten Tabanan',NULL,50000.00,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(25,'Pantai Pandawa',9,15,'Pantai berpasir putih yang diapit tebing kapur dengan patung-patung tokoh Pandawa di dindingnya. Lautnya relatif tenang dan cocok untuk bersantai sebelum ke Uluwatu.','Desa Kutuh, Kecamatan Kuta Selatan, Kabupaten Badung',NULL,NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18');
/*!40000 ALTER TABLE `objek_wisata` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paket_foto`
--

DROP TABLE IF EXISTS `paket_foto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paket_foto` (
  `id_foto` int unsigned NOT NULL AUTO_INCREMENT,
  `id_paket` int unsigned NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` tinyint unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_foto`),
  KEY `paket_foto_id_paket_index` (`id_paket`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_foto`
--

LOCK TABLES `paket_foto` WRITE;
/*!40000 ALTER TABLE `paket_foto` DISABLE KEYS */;
INSERT INTO `paket_foto` VALUES (1,16,'images/paket/bedugul-dan-tanah-lot-galeri-1797332378-0.jpg',1,'2026-12-15 02:59:38','2026-12-15 02:59:38'),(2,16,'images/paket/bedugul-dan-tanah-lot-galeri-1797332378-1.jpg',2,'2026-12-15 02:59:38','2026-12-15 02:59:38'),(3,16,'images/paket/bedugul-dan-tanah-lot-galeri-1797332378-2.jpg',3,'2026-12-15 02:59:38','2026-12-15 02:59:38'),(4,16,'images/paket/bedugul-dan-tanah-lot-galeri-1797332378-3.jpg',4,'2026-12-15 02:59:38','2026-12-15 02:59:38'),(5,16,'images/paket/bedugul-dan-tanah-lot-galeri-1797332378-4.jpg',5,'2026-12-15 02:59:38','2026-12-15 02:59:38'),(6,15,'images/paket/tanah-lot-dan-canggu-sunset-galeri-1797333397-0.jpg',1,'2026-12-15 03:16:37','2026-12-15 03:16:37'),(7,15,'images/paket/tanah-lot-dan-canggu-sunset-galeri-1797333397-1.jpg',2,'2026-12-15 03:16:37','2026-12-15 03:16:37'),(8,14,'images/paket/sanur-dan-pantai-kuta-galeri-1797333685-0.jpg',1,'2026-12-15 03:21:25','2026-12-15 03:21:25'),(10,14,'images/paket/sanur-dan-pantai-kuta-galeri-1797333779-0.jpg',2,'2026-12-15 03:22:59','2026-12-15 03:22:59'),(11,13,'images/paket/nusa-penida-day-trip-galeri-1797334139-0.jpg',1,'2026-12-15 03:28:59','2026-12-15 03:28:59'),(12,13,'images/paket/nusa-penida-day-trip-galeri-1797334226-0.webp',2,'2026-12-15 03:30:26','2026-12-15 03:30:26'),(13,12,'images/paket/uluwatu-pura-dan-sunset-galeri-1797334744-0.jpg',1,'2026-12-15 03:39:04','2026-12-15 03:39:04'),(14,12,'images/paket/uluwatu-pura-dan-sunset-galeri-1797334744-1.jpg',2,'2026-12-15 03:39:05','2026-12-15 03:39:05'),(15,11,'images/paket/tirta-empul-dan-tegalalang-galeri-1797334832-0.jpg',1,'2026-12-15 03:40:32','2026-12-15 03:40:32'),(16,11,'images/paket/tirta-empul-dan-tegalalang-galeri-1797335014-0.jpg',2,'2026-12-15 03:43:34','2026-12-15 03:43:34');
/*!40000 ALTER TABLE `paket_foto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paket_wisata`
--

DROP TABLE IF EXISTS `paket_wisata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paket_wisata` (
  `id_paket` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_paket` int unsigned NOT NULL,
  `persen_fee_guide` tinyint unsigned NOT NULL DEFAULT '0',
  `durasi` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `fasilitas` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_paket`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_wisata`
--

LOCK TABLES `paket_wisata` WRITE;
/*!40000 ALTER TABLE `paket_wisata` DISABLE KEYS */;
INSERT INTO `paket_wisata` VALUES (9,'Sunrise Trekking Gunung Batur',450000,70,'7 jam','Berangkat dini hari menuju kaki Gunung Batur, mendaki sekitar 2 jam ke puncak untuk melihat matahari terbit, lalu turun sambil menikmati pemandangan Danau Batur dan Gunung Abang.','Guide lokal berlisensi\nSenter kepala\nAir mineral\nSarapan di puncak',NULL,'Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(10,'Ubud Air Terjun dan Sawah Berundak',350000,70,'6 jam','Perjalanan santai di sekitar Ubud: berfoto di Air Terjun Tegenungan lalu berjalan di antara teras sawah Tegalalang yang dialiri sistem subak.','Guide lokal berlisensi\nAir mineral\nDokumentasi foto di spot utama','images/tours/tegenungan.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 02:53:18'),(11,'Tirta Empul dan Tegalalang',380000,70,'6 jam','Mengenal tradisi melukat dan sejarah Pura Tirta Empul bersama guide, dilanjutkan menikmati sawah berundak Tegalalang.','Guide lokal berlisensi\r\nAir mineral\r\nPenjelasan sejarah dan adat','images/paket/tirta-empul-dan-tegalalang-1797335014.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:43:34'),(12,'Uluwatu Pura dan Sunset',400000,70,'6 jam','Bersantai di Pantai Pandawa, lalu menjelajahi Pura Luhur Uluwatu di tepi tebing dan menyaksikan Tari Kecak saat matahari terbenam.','Guide lokal berlisensi\r\nAir mineral\r\nPenjelasan sejarah pura','images/tours/uluwatu.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:39:04'),(13,'Nusa Penida Day Trip',650000,70,'10 jam','Satu hari di Nusa Penida bersama guide lokal: panorama tebing Kelingking dan lengkungan batu Broken Beach.','Guide lokal berlisensi\r\nAir mineral\r\nDokumentasi foto di spot utama','images/tours/nusa-penida.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:28:59'),(14,'Sanur dan Pantai Kuta',300000,70,'5 jam','Mulai dari suasana tenang Pantai Sanur, lalu menuju Pantai Kuta yang ramai untuk menikmati sore hingga matahari terbenam.','Guide lokal berlisensi\r\nAir mineral','images/tours/sanur.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:21:25'),(15,'Tanah Lot dan Canggu Sunset',350000,70,'5 jam','Dari suasana pantai Canggu di Batu Bolong menuju Pura Tanah Lot untuk melihat pura di atas karang saat sore.','Guide lokal berlisensi\r\nAir mineral\r\nPenjelasan sejarah pura','images/paket/tanah-lot-dan-canggu-sunset-1797333397.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:16:37'),(16,'Bedugul dan Tanah Lot',550000,70,'9 jam','Perjalanan dari dataran tinggi ke pantai: Pura Ulun Danu Beratan di tepi danau yang sejuk, lalu Pura Tanah Lot menjelang matahari terbenam.','Guide lokal berlisensi\r\nAir mineral\r\nPenjelasan sejarah dan adat','images/paket/bedugul-dan-tanah-lot-1797333109.jpg','Aktif','2026-12-15 02:53:18','2026-12-15 03:11:49');
/*!40000 ALTER TABLE `paket_wisata` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('DkevksitS7kXlQ93Lob7NfGxvN2R6TMsXo1jlW8T',8,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQktxYUdoWFZpd1c4R2l6UU5JRWx1TjVKRkZFaUZsUzNFVjBDVnZFRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndWlkZXMvNSI7czo1OiJyb3V0ZSI7czoxMToiZ3VpZGVzLnNob3ciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo4O3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI3M2I2YmIxMTBiNmU1YjVhNDMyMzI3MTY5MGFhYmM1OWVmNWRkMjMwZjQ0MWM5NjBjNTI1MGVkMDg0ZmNhZWE0Ijt9',1797577553),('lF1UjI3xSIwqGFh9Dnbw7ExaN6JaMRk55gU1oiK9',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOEJ3dk51QTh2RFJmYkNaNlB0cFpLaXdwV25NQm1GVnREeFoyOVJNNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797565951);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_guide`
--

DROP TABLE IF EXISTS `tour_guide`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tour_guide` (
  `id_tourguide` int unsigned NOT NULL AUTO_INCREMENT,
  `id_guide` int unsigned NOT NULL,
  `id_paket` int unsigned NOT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_tourguide`),
  UNIQUE KEY `tour_guide_id_guide_id_paket_unique` (`id_guide`,`id_paket`),
  KEY `tour_guide_id_paket_foreign` (`id_paket`),
  CONSTRAINT `tour_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE,
  CONSTRAINT `tour_guide_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_guide`
--

LOCK TABLES `tour_guide` WRITE;
/*!40000 ALTER TABLE `tour_guide` DISABLE KEYS */;
INSERT INTO `tour_guide` VALUES (19,1,9,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(20,1,10,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(21,1,11,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(22,1,12,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(23,1,13,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(24,1,14,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(25,1,15,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(26,1,16,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(27,2,9,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(28,2,10,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(29,2,11,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(30,2,12,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(31,2,13,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(32,2,14,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(33,2,15,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(34,2,16,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(35,5,9,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(36,5,10,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(37,5,11,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(38,5,12,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(39,5,13,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(40,5,14,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(41,5,15,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(42,5,16,'Aktif',NULL,'2026-12-15 02:53:18','2026-12-15 02:53:18'),(43,6,13,'Aktif',NULL,'2026-12-17 20:18:55','2026-12-17 20:18:55'),(44,6,14,'Aktif',NULL,'2026-12-17 20:18:55','2026-12-17 20:18:55'),(45,6,16,'Aktif',NULL,'2026-12-17 20:18:55','2026-12-17 20:18:55'),(46,6,9,'Aktif',NULL,'2026-12-17 20:19:11','2026-12-17 20:19:11'),(47,6,10,'Aktif',NULL,'2026-12-17 20:19:11','2026-12-17 20:19:11'),(48,6,11,'Aktif',NULL,'2026-12-17 20:19:11','2026-12-17 20:19:11'),(49,6,12,'Aktif',NULL,'2026-12-17 20:19:11','2026-12-17 20:19:11'),(50,6,15,'Aktif',NULL,'2026-12-17 20:19:11','2026-12-17 20:19:11');
/*!40000 ALTER TABLE `tour_guide` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasan`
--

DROP TABLE IF EXISTS `ulasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasan` (
  `id_ulasan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_booking` int unsigned NOT NULL,
  `id_wisatawan` int unsigned NOT NULL,
  `id_guide` int unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `rating_paket` tinyint unsigned DEFAULT NULL,
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_ulasan`),
  UNIQUE KEY `ulasan_id_booking_unique` (`id_booking`),
  KEY `ulasan_id_guide_foreign` (`id_guide`),
  KEY `ulasan_id_wisatawan_foreign` (`id_wisatawan`),
  CONSTRAINT `ulasan_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`),
  CONSTRAINT `ulasan_id_wisatawan_foreign` FOREIGN KEY (`id_wisatawan`) REFERENCES `wisatawan` (`id_wisatawan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan`
--

LOCK TABLES `ulasan` WRITE;
/*!40000 ALTER TABLE `ulasan` DISABLE KEYS */;
/*!40000 ALTER TABLE `ulasan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'wisatawan',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wajib_ganti_password` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ayu Lestari','ayu@goguide.com',NULL,'images/avatars/1-avmmTrmSfn.jpg','guide',NULL,'$2y$12$ywQ2gSEKUoKx9iZwnammfe8ifyYp/jZrvHYoOyFwipcUwZ1rXoTli',NULL,'2026-10-24 03:27:34','2026-12-13 00:12:27','ayu.lestari',0),(2,'Made Wirawan','guide2@goguide.test',NULL,NULL,'guide',NULL,'$2y$12$.RuUUd3hqj3L0lshJstFc.lJHGP0MCE2SGeLZNzHxbCmm83sO78JO',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34','made.wirawan',0),(3,'Admin','renzou@gmail.com',NULL,NULL,'admin',NULL,'$2y$12$5pM2ZIVdUeFeB3YvzcwLtO6KNxcVR6Nf/e5kV74R47IHmdLhelvLi',NULL,'2026-10-24 03:28:25','2026-10-24 03:28:25',NULL,0),(4,'rara','cicak@gmail.com','0858476358',NULL,'wisatawan',NULL,'$2y$12$7yHj1CcX4FNtJySg/X1exOheC8.53NsLo/J4UatcIXC2DwRBoHLRG',NULL,'2026-10-26 04:52:27','2026-12-03 19:47:36',NULL,0),(7,'rizu','rizu@gmail.com',NULL,NULL,'wisatawan',NULL,'$2y$12$O.jvnQZSHJonew53J.5ikuzbVPFLJ.FW1naozQ1hopDF/doczTR6m',NULL,'2026-10-27 17:59:56','2026-10-27 17:59:56',NULL,0),(8,'bagas ardiansayah','luckybagas0407@gmail.com','0858476358',NULL,'wisatawan',NULL,'$2y$12$JiofVjJc7GMr2THhk8kk3.EN0ff29k1L2XE3CaZMC.7fYL3dKL.pK',NULL,'2026-10-27 22:34:41','2026-11-25 22:55:37',NULL,0),(10,'evanz','madesudiari133@gmail.com',NULL,NULL,'wisatawan',NULL,'$2y$12$LtFCVAT0uZzYRotslXGDm.BwNqFfAkfb9VfDTAmzR/6UXgYwsAnua',NULL,'2026-11-25 19:48:33','2026-11-25 19:50:38',NULL,0),(11,'bagas','goguidee@gmail.com','08573625763','images/guide/wawan-1796956280.jpeg','guide',NULL,'$2y$12$BuLXTYOB9Apf1QzUnQ.roeMQhYEcj6vA9.4NTvh2WDlfvv0p8HPGe',NULL,'2026-12-13 01:24:27','2026-12-13 01:39:10','bagas',0),(12,'Ammarduk','ammarhaq31@gmail.com','082110123863','images/guide/ammarduk-1797566534.jpg','guide',NULL,'$2y$12$7w2RhM/oF2pz1eVFbe2gu.u/yEQkdQ0pI2LWBc01dbsiWuoHz8fiS',NULL,'2026-12-17 20:03:29','2026-12-17 20:09:39','ammarduk',0);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wisatawan`
--

DROP TABLE IF EXISTS `wisatawan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wisatawan` (
  `id_wisatawan` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `nama_wisatawan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_daftar` datetime NOT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_wisatawan`),
  UNIQUE KEY `customer_id_user_unique` (`id_user`),
  UNIQUE KEY `customer_email_unique` (`email`),
  CONSTRAINT `customer_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wisatawan`
--

LOCK TABLES `wisatawan` WRITE;
/*!40000 ALTER TABLE `wisatawan` DISABLE KEYS */;
INSERT INTO `wisatawan` VALUES (1,4,'rara','cicak@gmail.com','0858476358','2026-10-26 12:52:27','Aktif','2026-10-28 01:49:47','2026-12-03 19:47:36'),(4,8,'bagas ardiansayah','luckybagas0407@gmail.com','0858476358','2026-11-26 06:55:11','Aktif','2026-11-25 22:55:11','2026-11-25 22:55:37'),(5,3,'Admin','renzou@gmail.com',NULL,'2026-11-26 06:56:57','Aktif','2026-11-25 22:56:57','2026-11-25 22:56:57');
/*!40000 ALTER TABLE `wisatawan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-18 15:13:49
