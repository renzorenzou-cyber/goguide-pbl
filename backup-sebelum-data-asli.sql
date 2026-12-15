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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `area`
--

LOCK TABLES `area` WRITE;
/*!40000 ALTER TABLE `area` DISABLE KEYS */;
INSERT INTO `area` VALUES (1,'Kintamani','Bangli',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(2,'Ubud','Gianyar',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(3,'Canggu','Badung',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(4,'Uluwatu','Badung',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(5,'Nusa Penida','Klungkung',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(6,'Sanur','Denpasar',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(7,'lovina','buleleng',NULL,NULL,NULL,'2026-11-17 18:27:07','2026-11-17 18:27:07');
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
INSERT INTO `bahan_bakar` VALUES (1,1,'Pertalite',5.00,10000,50000,'2026-10-25','Antar jemput hotel - Kintamani','2026-10-27 17:56:00','2026-10-27 17:56:00'),(2,2,'Pertalite',4.50,10000,45000,'2026-10-26',NULL,'2026-10-27 17:56:00','2026-10-27 17:56:00'),(3,5,'Pertamax',8.00,12500,100000,'2026-10-21','Antar ke pelabuhan Sanur','2026-10-27 17:56:00','2026-10-27 17:56:00'),(4,6,'Pertalite',20.00,15000,300000,'2026-11-27','ba','2026-11-26 17:55:36','2026-11-26 17:55:36');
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES (1,'GGG-DEMO0001',2,2,1,'2026-10-20 01:56:00','2026-10-25','08:00:00',2,'Mohon dijemput di hotel.',350000,700000,490000,'8808123400001',NULL,'SIM-GGG-DEMO0001','2026-10-29 01:56:00','2026-10-22 01:56:00',NULL,'selesai',NULL,3,'2026-10-23 01:56:00','belum',NULL,NULL,'2026-10-27 17:56:00','2026-12-10 18:13:16'),(2,'GGG-DEMO0002',2,5,1,'2026-10-21 01:56:00','2026-10-26','08:00:00',3,NULL,300000,900000,630000,'8808123400002',NULL,'SIM-GGG-DEMO0002','2026-10-29 01:56:00','2026-10-23 01:56:00',NULL,'selesai',NULL,3,'2026-12-11 03:17:23','belum',NULL,NULL,'2026-10-27 17:56:00','2026-12-10 19:17:37'),(3,'GGG-DEMO0003',3,1,2,'2026-10-22 01:56:00','2026-10-25','08:00:00',4,NULL,450000,1800000,1260000,'8808123400003',NULL,'SIM-GGG-DEMO0003','2026-10-29 01:56:00',NULL,NULL,'dibatalkan','Batas waktu pembayaran terlewati',NULL,NULL,'belum',NULL,NULL,'2026-10-27 17:56:00','2026-11-25 22:55:11'),(4,'GGG-DEMO0004',3,3,2,'2026-10-23 01:56:00','2026-10-27','08:00:00',2,NULL,400000,800000,560000,'8808123400004',NULL,'SIM-GGG-DEMO0004','2026-10-29 01:56:00',NULL,NULL,'dibatalkan','Batas waktu pembayaran terlewati',NULL,NULL,'belum',NULL,NULL,'2026-10-27 17:56:00','2026-10-27 17:56:00'),(5,'GGG-DEMO0005',2,4,1,'2026-10-24 01:56:00','2026-10-21','08:00:00',2,NULL,650000,1300000,910000,'8808123400005',NULL,'SIM-GGG-DEMO0005','2026-10-29 01:56:00','2026-10-26 01:56:00',NULL,'selesai',NULL,3,'2026-10-27 01:56:00','sudah','2026-11-27 01:52:37',NULL,'2026-10-27 17:56:00','2026-11-26 17:52:37'),(6,'GGG-6G76C1RA',4,8,1,'2026-11-26 06:55:37','2026-11-27','08:00:00',1,'www',1000000,1000000,700000,'8808123400006','Virtual Account (simulasi)','SIM-GGG-6G76C1RA','2026-11-27 06:55:37','2026-11-26 06:55:47',NULL,'selesai',NULL,3,'2026-11-26 06:56:32','sudah','2026-12-10 15:19:01',NULL,'2026-11-25 22:55:37','2026-12-10 07:19:01'),(7,'GGG-SUTT4DVJ',4,7,1,'2026-11-27 02:16:23','2026-11-28','08:00:00',1,'aaaa',1111,1111,777,'8808123400007','Virtual Account (simulasi)','SIM-GGG-SUTT4DVJ','2026-11-28 02:16:23','2026-11-27 02:16:46',NULL,'selesai',NULL,3,'2026-12-04 03:49:32','sudah','2026-12-10 15:17:27',NULL,'2026-11-26 18:16:23','2026-12-10 07:17:27'),(8,'GGG-WMMZQORS',1,6,1,'2026-12-04 03:47:36','2026-12-05','08:00:00',1,'dadad',200000,200000,140000,'8808123400008','Virtual Account (simulasi)','SIM-GGG-WMMZQORS','2026-12-05 03:47:36','2026-12-04 03:47:43',NULL,'selesai',NULL,3,'2026-12-04 03:49:12','belum',NULL,NULL,'2026-12-03 19:47:36','2026-12-10 18:13:13'),(9,'GGG-SR9DNXSW',4,6,1,'2026-12-10 04:36:39','2026-12-11','08:00:00',1,'wwd',200000,200000,140000,NULL,'QRIS',NULL,'2026-12-11 04:36:39','2026-12-10 05:15:34',200000,'selesai',NULL,3,'2026-12-10 05:16:17','belum',NULL,NULL,'2026-12-09 20:36:39','2026-12-10 18:13:07'),(10,'GGG-VCX372FQ',4,7,1,'2026-12-10 11:57:15','2026-12-12','08:00:00',1,NULL,1111,1111,777,NULL,NULL,NULL,'2026-12-11 11:57:15',NULL,NULL,'dibatalkan','Batas waktu pembayaran terlewati',NULL,NULL,'belum',NULL,NULL,'2026-12-10 03:57:15','2026-12-13 07:47:29'),(11,'GGG-SNSQXODA',4,8,1,'2026-12-15 05:41:00','2026-12-17','08:00:00',1,NULL,1000000,1000000,700000,NULL,NULL,NULL,'2026-12-16 05:41:00',NULL,NULL,'belum_bayar',NULL,NULL,NULL,'belum',NULL,NULL,'2026-12-14 21:41:00','2026-12-14 21:41:00');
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
INSERT INTO `cache` VALUES ('goguide-cache-shcoles8@gmail.com|127.0.0.1','i:1;',1797314254),('goguide-cache-shcoles8@gmail.com|127.0.0.1:timer','i:1797314254;',1797314254);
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_bahasa_guide`
--

LOCK TABLES `detail_bahasa_guide` WRITE;
/*!40000 ALTER TABLE `detail_bahasa_guide` DISABLE KEYS */;
INSERT INTO `detail_bahasa_guide` VALUES (1,1,1,'Fasih',NULL,NULL),(2,1,2,'Mahir',NULL,NULL),(3,2,1,'Fasih',NULL,NULL),(4,2,2,'Menengah',NULL,NULL),(5,2,3,'Dasar',NULL,NULL),(6,4,2,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(7,4,3,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(8,4,5,'Menengah','2026-11-21 19:36:27','2026-11-21 19:36:27'),(9,5,2,'Menengah','2026-12-10 18:31:20','2026-12-10 18:31:20'),(10,5,3,'Menengah','2026-12-10 18:31:20','2026-12-10 18:31:20');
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_paket_wisata`
--

LOCK TABLES `detail_paket_wisata` WRITE;
/*!40000 ALTER TABLE `detail_paket_wisata` DISABLE KEYS */;
INSERT INTO `detail_paket_wisata` VALUES (1,1,1,1,NULL,NULL,NULL,NULL),(2,1,2,2,NULL,NULL,NULL,NULL),(3,2,3,1,NULL,NULL,NULL,NULL),(4,2,4,2,NULL,NULL,NULL,NULL),(5,3,5,1,NULL,NULL,NULL,NULL),(6,4,6,1,NULL,NULL,NULL,NULL),(7,5,7,1,NULL,NULL,NULL,NULL),(8,5,8,2,NULL,NULL,NULL,NULL),(9,6,5,7,60,NULL,'2026-11-17 05:03:00','2026-11-17 05:03:00'),(10,6,4,8,60,NULL,'2026-11-17 05:03:00','2026-11-17 05:03:00'),(12,7,9,4,60,NULL,'2026-11-17 18:39:58','2026-11-17 18:39:58'),(13,7,6,6,60,NULL,'2026-11-17 18:39:58','2026-11-17 18:39:58'),(22,8,10,1,60,NULL,'2026-12-13 06:53:37','2026-12-13 06:53:37'),(23,8,11,4,60,NULL,'2026-12-13 06:53:37','2026-12-13 06:53:37');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guide`
--

LOCK TABLES `guide` WRITE;
/*!40000 ALTER TABLE `guide` DISABLE KEYS */;
INSERT INTO `guide` VALUES (1,1,'Ayu Lestari','guide1@goguide.test',NULL,NULL,NULL,'Guide lokal berpengalaman di Bali.',NULL,NULL,'Guide wisata alam dan budaya sejak 2019.','josjis bosq',NULL,3.67,'Terverifikasi','Aktif',NULL,NULL,'2026-10-27 23:05:11','2026-10-24 03:27:34','2026-12-10 18:54:16','08:00:00','20:00:00',1),(2,2,'Made Wirawan','guide2@goguide.test',NULL,NULL,NULL,'Guide lokal berpengalaman di Bali.',NULL,NULL,'Pemandu pendakian dan pura sejak 2017.',NULL,NULL,0.00,'Terverifikasi','Aktif',NULL,NULL,'2026-10-27 23:05:11','2026-10-24 03:27:34','2026-10-27 23:05:11','08:00:00','17:00:00',0),(3,NULL,'Komang Dewi (calon guide)','calon.guide@goguide.test','081234567890',NULL,NULL,'Pemandu budaya dan pura di Bali.',NULL,NULL,NULL,NULL,NULL,0.00,'Menunggu','Aktif',NULL,NULL,NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34','08:00:00','17:00:00',0),(4,NULL,'bagas ardiansyah','bagas@gmail.com','08573625763',NULL,'Jalan Kakak Tua D2 No.9 Purigading Jimbaran','yap','guide-bio/Bb1bejN5gNPgARGODkg8ZKkphvPJspsbLNVTCFsh.pdf',NULL,'7 tahun. hai [Bersertifikat]',NULL,'images/guide/bagas-ardiansyah-1795318587.jpeg',0.00,'Ditolak','Aktif','maaf gak lulus yah',3,'2026-11-21 19:37:43','2026-11-21 19:36:27','2026-11-21 19:37:43','08:00:00','17:00:00',0),(5,11,'bagas','goguidee@gmail.com','08573625763',NULL,'Jalan Kakak Tua D2 No.9 Purigading Jimbaran','hai','guide-bio/TnifrZcfWrh0xtPriW1ZwVj0fI0wOsaYoOMFAHWJ.pdf','guide-sertifikat/JnvUvdvkFAkumuKvnB0cGB3rJJdBb1iKUol3rQuO.pdf','5 tahun. okoko','woi','images/guide/wawan-1796956280.jpeg',0.00,'Terverifikasi','Aktif',NULL,NULL,'2026-12-13 01:37:22','2026-12-10 18:31:20','2026-12-13 02:45:57','08:00:00','22:00:00',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal_guide`
--

LOCK TABLES `jadwal_guide` WRITE;
/*!40000 ALTER TABLE `jadwal_guide` DISABLE KEYS */;
INSERT INTO `jadwal_guide` VALUES (1,1,'2026-10-25','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(2,1,'2026-10-26','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(3,1,'2026-10-27','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(4,1,'2026-10-29','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(5,1,'2026-10-30','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(6,1,'2026-10-31','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(7,1,'2026-11-02','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(8,1,'2026-11-03','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(9,1,'2026-11-04','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(10,1,'2026-11-06','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(11,1,'2026-11-07','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(12,1,'2026-11-08','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(13,1,'2026-11-10','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(14,1,'2026-11-11','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(15,1,'2026-11-12','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(16,2,'2026-10-25','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(17,2,'2026-10-26','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(18,2,'2026-10-27','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(19,2,'2026-10-29','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(20,2,'2026-10-30','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(21,2,'2026-10-31','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(22,2,'2026-11-02','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(23,2,'2026-11-03','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(24,2,'2026-11-04','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(25,2,'2026-11-06','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(26,2,'2026-11-07','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(27,2,'2026-11-08','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(28,2,'2026-11-10','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(29,2,'2026-11-11','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(30,2,'2026-11-12','08:00:00','17:00:00','Tersedia',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(31,1,'2026-11-14','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(32,1,'2026-11-15','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(33,1,'2026-11-16','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(34,2,'2026-11-14','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(35,2,'2026-11-15','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(36,2,'2026-11-16','08:00:00','17:00:00','Tersedia',NULL,'2026-10-27 17:49:55','2026-10-27 17:49:55'),(37,1,'2026-11-27','08:00:00','18:00:00','Tersedia','ooo','2026-11-25 22:54:25','2026-11-25 22:54:25'),(38,1,'2026-11-28','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(39,1,'2026-11-29','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(40,1,'2026-11-30','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(41,1,'2026-12-01','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(42,1,'2026-12-02','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(43,1,'2026-12-03','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(44,1,'2026-12-04','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(45,1,'2026-12-05','08:00:00','21:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 18:15:40'),(46,1,'2026-12-06','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(47,1,'2026-12-07','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(48,1,'2026-12-08','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(49,1,'2026-12-09','08:00:00','17:00:00','Tersedia',NULL,'2026-11-25 22:54:25','2026-11-26 17:09:38'),(51,1,'2026-12-11','08:00:00','22:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-09 21:24:57'),(53,1,'2026-12-13','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(54,1,'2026-12-14','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(55,1,'2026-12-15','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(56,1,'2026-12-16','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(57,1,'2026-12-17','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(58,1,'2026-12-18','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(59,1,'2026-12-19','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(60,1,'2026-12-20','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(61,1,'2026-12-21','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(62,1,'2026-12-22','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(63,1,'2026-12-23','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(64,1,'2026-12-24','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(66,1,'2026-12-26','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(67,1,'2026-12-27','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(68,1,'2026-12-28','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(69,1,'2026-12-29','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(70,1,'2026-12-30','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(71,1,'2026-12-31','08:00:00','20:00:00','Tersedia',NULL,'2026-11-26 17:09:38','2026-12-10 09:05:14'),(72,1,'2026-12-25','08:00:00','20:00:00','Tersedia',NULL,'2026-12-09 21:24:41','2026-12-10 09:05:14'),(73,1,'2026-12-12','08:00:00','20:00:00','Tersedia',NULL,'2026-12-09 23:47:52','2026-12-09 23:48:26'),(74,1,'2027-01-01','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(75,1,'2027-01-02','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(76,1,'2027-01-03','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(77,1,'2027-01-04','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(78,1,'2027-01-05','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(79,1,'2027-01-06','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(80,1,'2027-01-07','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(81,1,'2027-01-08','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(82,1,'2027-01-09','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(83,1,'2027-01-10','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(84,1,'2027-01-11','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(85,1,'2027-01-12','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(86,1,'2027-01-13','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(87,1,'2027-01-14','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(88,1,'2027-01-15','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(89,1,'2027-01-16','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(90,1,'2027-01-17','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(91,1,'2027-01-18','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(92,1,'2027-01-19','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(93,1,'2027-01-20','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(94,1,'2027-01-21','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(95,1,'2027-01-22','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(96,1,'2027-01-23','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(97,1,'2027-01-24','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(98,1,'2027-01-25','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(99,1,'2027-01-26','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(100,1,'2027-01-27','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(101,1,'2027-01-28','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(102,1,'2027-01-29','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(103,1,'2027-01-30','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(104,1,'2027-01-31','08:00:00','20:00:00','Tersedia',NULL,'2026-12-10 05:30:42','2026-12-10 09:05:14'),(105,5,'2026-12-14','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(106,5,'2026-12-15','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(107,5,'2026-12-16','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(108,5,'2026-12-17','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(109,5,'2026-12-18','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(110,5,'2026-12-19','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(111,5,'2026-12-20','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(112,5,'2026-12-21','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(113,5,'2026-12-22','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(114,5,'2026-12-23','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(115,5,'2026-12-24','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(116,5,'2026-12-25','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(117,5,'2026-12-26','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(118,5,'2026-12-27','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(119,5,'2026-12-28','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(120,5,'2026-12-29','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(121,5,'2026-12-30','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57'),(122,5,'2026-12-31','08:00:00','22:00:00','Tersedia',NULL,'2026-12-13 01:27:15','2026-12-13 02:45:57');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_wisata`
--

LOCK TABLES `kategori_wisata` WRITE;
/*!40000 ALTER TABLE `kategori_wisata` DISABLE KEYS */;
INSERT INTO `kategori_wisata` VALUES (1,'Gunung',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(2,'Danau',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(3,'Pantai',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(4,'Air Terjun',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(5,'Budaya',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34'),(6,'Persawahan',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34');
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
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,3,NULL,'guide_daftar','Pendaftaran guide baru','bagas ardiansyah (bagas@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.',1,'2026-11-21 19:36:27','2026-11-26 18:11:16'),(2,5,5,'selesai','Tour selesai','Tour GGG-DEMO0005 telah selesai. Terima kasih sudah memakai Go Guide.',0,'2026-11-25 22:51:11','2026-11-25 22:51:11'),(3,1,5,'selesai','Tour selesai','Tour GGG-DEMO0005 ditandai selesai oleh admin.',1,'2026-11-25 22:51:11','2026-11-25 22:58:53'),(4,8,6,'booking_baru','Booking dibuat','Booking GGG-6G76C1RA dibuat. Bayar Rp1.000.000 ke kode VA 8808123400006 sebelum 27 Nov 2026 06:55.',0,'2026-11-25 22:55:37','2026-11-25 22:55:37'),(5,3,6,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-6G76C1RA (air dan gunung paket jos jis), menunggu pembayaran.',1,'2026-11-25 22:55:37','2026-11-26 18:11:16'),(6,8,6,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp1.000.000 untuk GGG-6G76C1RA tercatat. Menunggu verifikasi admin.',0,'2026-11-25 22:55:47','2026-11-25 22:55:47'),(7,3,6,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-6G76C1RA sudah dibayar (Rp1.000.000). Silakan verifikasi.',1,'2026-11-25 22:55:47','2026-11-26 18:11:16'),(8,8,6,'dikonfirmasi','Booking dikonfirmasi','Booking GGG-6G76C1RA dikonfirmasi. Guide: Ayu Lestari (). Tour 27 Nov 2026 pukul 08:00.',0,'2026-11-25 22:56:32','2026-11-25 22:56:32'),(9,1,6,'dikonfirmasi','Tugas tour baru','air dan gunung paket jos jis pada 27 Nov 2026 pukul 08:00, 1 peserta (bagas ardiansayah).',1,'2026-11-25 22:56:32','2026-11-25 22:58:53'),(10,1,5,'fee_dibayar','Fee tour dibayarkan','Fee Rp910.000 untuk booking GGG-DEMO0005 sudah dibayarkan admin.',0,'2026-11-26 17:52:37','2026-11-26 17:52:37'),(11,8,7,'booking_baru','Booking dibuat','Booking GGG-SUTT4DVJ dibuat. Bayar Rp1.111 ke kode VA 8808123400007 sebelum 28 Nov 2026 02:16.',0,'2026-11-26 18:16:23','2026-11-26 18:16:23'),(12,3,7,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-SUTT4DVJ (tes1), menunggu pembayaran.',0,'2026-11-26 18:16:23','2026-11-26 18:16:23'),(13,8,7,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp1.111 untuk GGG-SUTT4DVJ tercatat. Menunggu verifikasi admin.',0,'2026-11-26 18:16:46','2026-11-26 18:16:46'),(14,3,7,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-SUTT4DVJ sudah dibayar (Rp1.111). Silakan verifikasi.',0,'2026-11-26 18:16:46','2026-11-26 18:16:46'),(15,8,6,'selesai','Tour selesai','Tour GGG-6G76C1RA telah selesai. Terima kasih sudah memakai Go Guide.',1,'2026-12-03 19:20:27','2026-12-03 19:20:46'),(16,1,6,'selesai','Tour selesai','Tour GGG-6G76C1RA ditandai selesai oleh admin.',0,'2026-12-03 19:20:27','2026-12-03 19:20:27'),(17,1,6,'ulasan_baru','Ulasan baru','bagas memberi 4 bintang untuk tour air dan gunung paket jos jis (GGG-6G76C1RA).',1,'2026-12-03 19:21:47','2026-12-03 19:22:43'),(18,4,8,'booking_baru','Booking dibuat','Booking GGG-WMMZQORS dibuat. Bayar Rp200.000 ke kode VA 8808123400008 sebelum 05 Dec 2026 03:47.',0,'2026-12-03 19:47:36','2026-12-03 19:47:36'),(19,3,8,'booking_baru','Booking baru belum dibayar','rara membuat booking GGG-WMMZQORS (tes), menunggu pembayaran.',0,'2026-12-03 19:47:36','2026-12-03 19:47:36'),(20,4,8,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp200.000 untuk GGG-WMMZQORS tercatat. Menunggu verifikasi admin.',0,'2026-12-03 19:47:43','2026-12-03 19:47:43'),(21,3,8,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-WMMZQORS sudah dibayar (Rp200.000). Silakan verifikasi.',1,'2026-12-03 19:47:43','2026-12-06 18:39:18'),(22,4,8,'dikonfirmasi','Booking dikonfirmasi','Booking GGG-WMMZQORS dikonfirmasi. Guide: Ayu Lestari (). Tour 05 Dec 2026 pukul 08:00.',1,'2026-12-03 19:49:12','2026-12-03 19:51:41'),(23,1,8,'dikonfirmasi','Tugas tour baru','tes pada 05 Dec 2026 pukul 08:00, 1 peserta (rara).',0,'2026-12-03 19:49:12','2026-12-03 19:49:12'),(24,8,7,'dikonfirmasi','Booking dikonfirmasi','Booking GGG-SUTT4DVJ dikonfirmasi. Guide: Ayu Lestari (). Tour 28 Nov 2026 pukul 08:00.',0,'2026-12-03 19:49:32','2026-12-03 19:49:32'),(25,1,7,'dikonfirmasi','Tugas tour baru','tes1 pada 28 Nov 2026 pukul 08:00, 1 peserta (bagas ardiansayah).',0,'2026-12-03 19:49:32','2026-12-03 19:49:32'),(26,8,7,'selesai','Tour selesai','Tour GGG-SUTT4DVJ telah selesai. Terima kasih sudah memakai Go Guide.',1,'2026-12-03 19:50:00','2026-12-03 19:52:56'),(27,1,7,'selesai','Tour selesai','Tour GGG-SUTT4DVJ ditandai selesai oleh admin.',1,'2026-12-03 19:50:00','2026-12-03 19:50:52'),(28,1,7,'ulasan_baru','Ulasan baru','bagas memberi 5 bintang untuk tour tes1 (GGG-SUTT4DVJ).',0,'2026-12-03 19:53:05','2026-12-03 19:53:05'),(29,8,9,'booking_baru','Booking dibuat','Booking GGG-SR9DNXSW dibuat. Bayar Rp200.000 lewat QRIS sebelum 11 Dec 2026 04:36.',0,'2026-12-09 20:36:39','2026-12-09 20:36:39'),(30,3,9,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-SR9DNXSW (tes), menunggu pembayaran.',0,'2026-12-09 20:36:39','2026-12-09 20:36:39'),(31,8,9,'pembayaran_diterima','Pembayaran tercatat','Pembayaran Rp200.000 untuk GGG-SR9DNXSW tercatat. Menunggu verifikasi admin.',0,'2026-12-09 21:15:34','2026-12-09 21:15:34'),(32,3,9,'pembayaran_diterima','Pembayaran perlu diverifikasi','Booking GGG-SR9DNXSW: wisatawan melaporkan membayar Rp200.000 (tagihan Rp200.000). Silakan verifikasi.',0,'2026-12-09 21:15:34','2026-12-09 21:15:34'),(33,8,9,'dikonfirmasi','Booking dikonfirmasi','Booking GGG-SR9DNXSW dikonfirmasi. Guide: Ayu Lestari (). Tour 11 Dec 2026 pukul 08:00.',0,'2026-12-09 21:16:17','2026-12-09 21:16:17'),(34,1,9,'dikonfirmasi','Tugas tour baru','tes pada 11 Dec 2026 pukul 08:00, 1 peserta (bagas ardiansayah).',0,'2026-12-09 21:16:17','2026-12-09 21:16:17'),(35,8,10,'booking_baru','Booking dibuat','Booking GGG-VCX372FQ dibuat. Bayar Rp1.111 lewat QRIS sebelum 11 Dec 2026 11:57.',0,'2026-12-10 03:57:15','2026-12-10 03:57:15'),(36,3,10,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-VCX372FQ (tes1), menunggu pembayaran.',0,'2026-12-10 03:57:15','2026-12-10 03:57:15'),(37,1,7,'fee_dibayar','Fee tour dibayarkan','Fee Rp777 untuk booking GGG-SUTT4DVJ sudah dibayarkan admin.',0,'2026-12-10 07:17:27','2026-12-10 07:17:27'),(38,1,6,'fee_dibayar','Fee tour dibayarkan','Fee Rp700.000 untuk booking GGG-6G76C1RA sudah dibayarkan admin.',0,'2026-12-10 07:19:01','2026-12-10 07:19:01'),(39,8,9,'selesai','Tour selesai','Tour GGG-SR9DNXSW telah selesai. Terima kasih sudah memakai Go Guide.',1,'2026-12-10 18:13:07','2026-12-10 19:18:01'),(40,1,9,'selesai','Tour selesai','Tour GGG-SR9DNXSW ditandai selesai oleh admin.',0,'2026-12-10 18:13:07','2026-12-10 18:13:07'),(41,4,8,'selesai','Tour selesai','Tour GGG-WMMZQORS telah selesai. Terima kasih sudah memakai Go Guide.',0,'2026-12-10 18:13:13','2026-12-10 18:13:13'),(42,1,8,'selesai','Tour selesai','Tour GGG-WMMZQORS ditandai selesai oleh admin.',0,'2026-12-10 18:13:13','2026-12-10 18:13:13'),(43,5,1,'selesai','Tour selesai','Tour GGG-DEMO0001 telah selesai. Terima kasih sudah memakai Go Guide.',0,'2026-12-10 18:13:16','2026-12-10 18:13:16'),(44,1,1,'selesai','Tour selesai','Tour GGG-DEMO0001 ditandai selesai oleh admin.',0,'2026-12-10 18:13:16','2026-12-10 18:13:16'),(45,3,NULL,'guide_daftar','Pendaftaran guide baru','wawan (goguidee@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.',1,'2026-12-10 18:31:20','2026-12-13 02:47:11'),(46,1,9,'ulasan_baru','Ulasan baru','bagas memberi 2 bintang untuk tour tes (GGG-SR9DNXSW).',0,'2026-12-10 18:54:16','2026-12-10 18:54:16'),(47,5,2,'dikonfirmasi','Booking dikonfirmasi','Booking GGG-DEMO0002 dikonfirmasi. Guide: Ayu Lestari (). Tour 26 Oct 2026 pukul 08:00.',0,'2026-12-10 19:17:23','2026-12-10 19:17:23'),(48,1,2,'dikonfirmasi','Tugas tour baru','Sanur dan Canggu Pantai pada 26 Oct 2026 pukul 08:00, 3 peserta (Budi Santoso).',0,'2026-12-10 19:17:23','2026-12-10 19:17:23'),(49,5,2,'selesai','Tour selesai','Tour GGG-DEMO0002 telah selesai. Terima kasih sudah memakai Go Guide.',0,'2026-12-10 19:17:37','2026-12-10 19:17:37'),(50,1,2,'selesai','Tour selesai','Tour GGG-DEMO0002 ditandai selesai oleh admin.',1,'2026-12-10 19:17:37','2026-12-10 19:26:14'),(51,8,11,'booking_baru','Booking dibuat','Booking GGG-SNSQXODA dibuat. Bayar Rp1.000.000 lewat QRIS sebelum 16 Dec 2026 05:41.',0,'2026-12-14 21:41:00','2026-12-14 21:41:00'),(52,3,11,'booking_baru','Booking baru belum dibayar','bagas ardiansayah membuat booking GGG-SNSQXODA (air dan gunung paket jos jis), menunggu pembayaran.',0,'2026-12-14 21:41:00','2026-12-14 21:41:00');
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `objek_wisata`
--

LOCK TABLES `objek_wisata` WRITE;
/*!40000 ALTER TABLE `objek_wisata` DISABLE KEYS */;
INSERT INTO `objek_wisata` VALUES (1,'Gunung Batur',1,1,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(2,'Danau Batur',2,1,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(3,'Air Terjun Tegenungan',4,2,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(4,'Tegalalang Rice Terrace',6,2,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(5,'Pura Uluwatu',5,4,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(6,'Pantai Kelingking',3,5,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(7,'Pantai Sanur',3,6,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(8,'Pantai Batu Bolong',3,3,NULL,NULL,NULL,NULL,'Aktif','2026-10-24 03:27:34','2026-10-24 03:27:34'),(9,'lovina beach',3,7,'tes','yes','images/objek/lovina-beach-1794969148.jpg',200000.00,'Aktif','2026-11-17 18:32:28','2026-11-17 18:37:05'),(10,'air terjun',4,1,'seger cuy','yap','images/objek/air-terjun-1794975938.jpg',43000.00,'Aktif','2026-11-17 20:25:38','2026-11-17 20:25:38'),(11,'gunung agung',1,4,'dingin hihih','yap','images/objek/gunung-agung-1794976031.png',202000.00,'Aktif','2026-11-17 20:27:11','2026-11-17 20:27:11');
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_foto`
--

LOCK TABLES `paket_foto` WRITE;
/*!40000 ALTER TABLE `paket_foto` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket_wisata`
--

LOCK TABLES `paket_wisata` WRITE;
/*!40000 ALTER TABLE `paket_wisata` DISABLE KEYS */;
INSERT INTO `paket_wisata` VALUES (1,'Sunrise Trekking Gunung Batur',450000,70,'8 jam','Paket Sunrise Trekking Gunung Batur bersama guide lokal.','Guide lokal, senter, air mineral, sarapan',NULL,'Aktif','2026-10-24 03:27:34','2026-10-27 17:49:54'),(2,'Ubud Alam dan Air Terjun',350000,70,'6 jam','Paket Ubud Alam dan Air Terjun bersama guide lokal.','Guide lokal, air mineral',NULL,'Aktif','2026-10-24 03:27:34','2026-10-27 17:49:54'),(3,'Uluwatu Pura dan Pantai',400000,70,'5 jam','Paket Uluwatu Pura dan Pantai bersama guide lokal.','Guide lokal, air mineral',NULL,'Aktif','2026-10-24 03:27:34','2026-11-17 04:35:35'),(4,'Nusa Penida Day Trip',650000,70,'10 jam','Paket Nusa Penida Day Trip bersama guide lokal.','Guide lokal, air mineral',NULL,'Aktif','2026-10-24 03:27:34','2026-11-17 04:53:07'),(5,'Sanur dan Canggu Pantai',300000,70,'5 jam','Paket Sanur dan Canggu Pantai bersama guide lokal.','Guide lokal, air mineral',NULL,'Aktif','2026-10-24 03:27:34','2026-10-27 17:49:54'),(6,'tes',200000,70,'8','tes','hey','images/paket/tes-1794920519.jpg','Aktif','2026-11-17 05:01:59','2026-11-17 05:01:59'),(7,'tes1',1111,70,'11','11','1111','images/paket/tes1-1794969598.jpg','Aktif','2026-11-17 18:37:31','2026-11-17 18:39:58'),(8,'air dan gunung paket jos jis',1000000,70,'10 jam','hai','antar jemput, gc','images/paket/air-dan-gunung-paket-jos-jis-1794976120.jpeg','Aktif','2026-11-17 20:28:40','2026-12-13 06:53:37');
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
INSERT INTO `sessions` VALUES ('8ACdNCmpIHWBjBzLiqJbNoL854awLo6odHtaKzfe',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjR2dktWenZ2SkpyR3B0eHVHVVFya1ZoUzd0eTdJSXQwWEJJN3JsQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797331738),('pn66MeYpiPvdQRwqvw2bI3JgzEPP12jhfdFYRJi3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYklGTEdBRW9KaDdGVk9pUDMyZXlLanZ0bENLSmFRZllBZFhpc1pXRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797313124),('qNsE1UkXixxQkYjMzvrMSvU1liOMh3boNCJLc7CY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTWhoWmVYSDFMWlR5ZTU2c1d3aGJNeHpuQVRHbWpjbVB4NFBZWXdTRCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6ODE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ib29raW5nL2NyZWF0ZT9ndWlkZT01JnBha2V0PTgmcGVzZXJ0YT0xJnRhbmdnYWw9MjAyNi0xMi0xNyI7fX0=',1797314195);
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_guide`
--

LOCK TABLES `tour_guide` WRITE;
/*!40000 ALTER TABLE `tour_guide` DISABLE KEYS */;
INSERT INTO `tour_guide` VALUES (1,1,2,'Aktif',NULL,NULL,NULL),(2,1,5,'Aktif',NULL,NULL,NULL),(3,1,4,'Aktif',NULL,NULL,NULL),(4,2,1,'Aktif',NULL,NULL,NULL),(5,2,3,'Aktif',NULL,NULL,NULL),(6,1,1,'Aktif',NULL,'2026-11-25 22:53:52','2026-11-25 22:53:52'),(7,1,3,'Aktif',NULL,'2026-11-25 22:53:52','2026-11-25 22:53:52'),(8,1,6,'Aktif',NULL,'2026-11-25 22:53:52','2026-11-25 22:53:52'),(9,1,7,'Aktif',NULL,'2026-11-25 22:53:52','2026-11-25 22:53:52'),(10,1,8,'Aktif',NULL,'2026-11-25 22:53:52','2026-11-25 22:53:52'),(11,5,1,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17'),(12,5,2,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 02:12:01'),(13,5,3,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17'),(14,5,4,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17'),(15,5,5,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 02:10:41'),(16,5,6,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17'),(17,5,7,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17'),(18,5,8,'Aktif',NULL,'2026-12-13 01:26:36','2026-12-13 06:42:17');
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
INSERT INTO `ulasan` VALUES (1,6,4,1,4,4,'oioioioioi','2026-12-03 19:21:47','2026-12-03 19:21:47'),(2,7,4,1,5,5,'oke sih','2026-12-03 19:53:05','2026-12-03 19:53:05'),(3,9,4,1,2,2,'yap','2026-12-10 18:54:16','2026-12-10 18:54:16');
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ayu Lestari','ayu@goguide.com',NULL,'images/avatars/1-avmmTrmSfn.jpg','guide',NULL,'$2y$12$ywQ2gSEKUoKx9iZwnammfe8ifyYp/jZrvHYoOyFwipcUwZ1rXoTli',NULL,'2026-10-24 03:27:34','2026-12-13 00:12:27','ayu.lestari',0),(2,'Made Wirawan','guide2@goguide.test',NULL,NULL,'guide',NULL,'$2y$12$.RuUUd3hqj3L0lshJstFc.lJHGP0MCE2SGeLZNzHxbCmm83sO78JO',NULL,'2026-10-24 03:27:34','2026-10-24 03:27:34','made.wirawan',0),(3,'Admin','renzou@gmail.com',NULL,NULL,'admin',NULL,'$2y$12$5pM2ZIVdUeFeB3YvzcwLtO6KNxcVR6Nf/e5kV74R47IHmdLhelvLi',NULL,'2026-10-24 03:28:25','2026-10-24 03:28:25',NULL,0),(4,'rara','cicak@gmail.com','0858476358',NULL,'wisatawan',NULL,'$2y$12$7yHj1CcX4FNtJySg/X1exOheC8.53NsLo/J4UatcIXC2DwRBoHLRG',NULL,'2026-10-26 04:52:27','2026-12-03 19:47:36',NULL,0),(5,'Budi Santoso','customer1@goguide.test','081234567801',NULL,'wisatawan',NULL,'$2y$12$wwYDkUKRMC12elNqSzKxWu05TYC5eWKmaAToiFhuRtt9btk3Jw3pS',NULL,'2026-10-27 17:49:57','2026-10-27 17:49:57',NULL,0),(6,'Sari Wulandari','customer2@goguide.test','081234567802',NULL,'wisatawan',NULL,'$2y$12$Cai8iWdZ5uac7zUfmZHNyuvEOy56DU75bGRie.72720h6Hup72jEG',NULL,'2026-10-27 17:49:57','2026-10-27 17:49:57',NULL,0),(7,'rizu','rizu@gmail.com',NULL,NULL,'wisatawan',NULL,'$2y$12$O.jvnQZSHJonew53J.5ikuzbVPFLJ.FW1naozQ1hopDF/doczTR6m',NULL,'2026-10-27 17:59:56','2026-10-27 17:59:56',NULL,0),(8,'bagas ardiansayah','luckybagas0407@gmail.com','0858476358',NULL,'wisatawan',NULL,'$2y$12$JiofVjJc7GMr2THhk8kk3.EN0ff29k1L2XE3CaZMC.7fYL3dKL.pK',NULL,'2026-10-27 22:34:41','2026-11-25 22:55:37',NULL,0),(10,'evanz','madesudiari133@gmail.com',NULL,NULL,'wisatawan',NULL,'$2y$12$LtFCVAT0uZzYRotslXGDm.BwNqFfAkfb9VfDTAmzR/6UXgYwsAnua',NULL,'2026-11-25 19:48:33','2026-11-25 19:50:38',NULL,0),(11,'bagas','goguidee@gmail.com','08573625763','images/guide/wawan-1796956280.jpeg','guide',NULL,'$2y$12$BuLXTYOB9Apf1QzUnQ.roeMQhYEcj6vA9.4NTvh2WDlfvv0p8HPGe',NULL,'2026-12-13 01:24:27','2026-12-13 01:39:10','bagas',0);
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
INSERT INTO `wisatawan` VALUES (1,4,'rara','cicak@gmail.com','0858476358','2026-10-26 12:52:27','Aktif','2026-10-28 01:49:47','2026-12-03 19:47:36'),(2,5,'Budi Santoso','customer1@goguide.test','081234567801','2026-10-28 01:54:32','Aktif','2026-10-27 17:54:32','2026-10-27 17:54:32'),(3,6,'Sari Wulandari','customer2@goguide.test','081234567802','2026-10-28 01:54:32','Aktif','2026-10-27 17:54:32','2026-10-27 17:54:32'),(4,8,'bagas ardiansayah','luckybagas0407@gmail.com','0858476358','2026-11-26 06:55:11','Aktif','2026-11-25 22:55:11','2026-11-25 22:55:37'),(5,3,'Admin','renzou@gmail.com',NULL,'2026-11-26 06:56:57','Aktif','2026-11-25 22:56:57','2026-11-25 22:56:57');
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

-- Dump completed on 2026-12-15 18:52:30
