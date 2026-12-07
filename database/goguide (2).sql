-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Nov 2026 pada 07.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `goguide`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `area`
--

CREATE TABLE `area` (
  `id_area` int(5) UNSIGNED NOT NULL,
  `nama_area` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `area`
--

INSERT INTO `area` (`id_area`, `nama_area`, `kabupaten`, `alamat`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'Kintamani', 'Bangli', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(2, 'Ubud', 'Gianyar', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(3, 'Canggu', 'Badung', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(4, 'Uluwatu', 'Badung', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(5, 'Nusa Penida', 'Klungkung', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(6, 'Sanur', 'Denpasar', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(7, 'lovina', 'buleleng', NULL, NULL, NULL, '2026-11-17 18:27:07', '2026-11-17 18:27:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahan_bakar`
--

CREATE TABLE `bahan_bakar` (
  `id_bahan_bakar` int(5) UNSIGNED NOT NULL,
  `id_booking` int(5) UNSIGNED NOT NULL,
  `jenis_bahan_bakar` varchar(50) NOT NULL,
  `jumlah_liter` decimal(6,2) NOT NULL,
  `harga_per_liter` int(10) UNSIGNED NOT NULL,
  `total_biaya` int(10) UNSIGNED NOT NULL,
  `tanggal_isi` date NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bahan_bakar`
--

INSERT INTO `bahan_bakar` (`id_bahan_bakar`, `id_booking`, `jenis_bahan_bakar`, `jumlah_liter`, `harga_per_liter`, `total_biaya`, `tanggal_isi`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pertalite', 5.00, 10000, 50000, '2026-10-25', 'Antar jemput hotel - Kintamani', '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(2, 2, 'Pertalite', 4.50, 10000, 45000, '2026-10-26', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(3, 5, 'Pertamax', 8.00, 12500, 100000, '2026-10-21', 'Antar ke pelabuhan Sanur', '2026-10-27 17:56:00', '2026-10-27 17:56:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahasa`
--

CREATE TABLE `bahasa` (
  `id_bahasa` int(5) UNSIGNED NOT NULL,
  `nama_bahasa` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bahasa`
--

INSERT INTO `bahasa` (`id_bahasa`, `nama_bahasa`, `created_at`, `updated_at`) VALUES
(1, 'Indonesia', '2026-10-27 17:49:54', '2026-10-27 17:49:54'),
(2, 'Inggris', '2026-10-27 17:49:54', '2026-10-27 17:49:54'),
(3, 'Jepang', '2026-10-27 17:49:54', '2026-10-27 17:49:54'),
(4, 'Mandarin', '2026-10-27 17:49:54', '2026-10-27 17:49:54'),
(5, 'Korea', '2026-10-27 17:49:54', '2026-10-27 17:49:54'),
(6, 'Prancis', '2026-10-27 17:49:54', '2026-10-27 17:49:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(5) UNSIGNED NOT NULL,
  `kode_booking` varchar(20) NOT NULL,
  `id_wisatawan` int(5) UNSIGNED NOT NULL,
  `id_paket` int(5) UNSIGNED NOT NULL,
  `id_guide` int(5) UNSIGNED NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_mulai` time DEFAULT '08:00:00',
  `jumlah_peserta` int(10) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `harga_satuan` int(10) UNSIGNED NOT NULL,
  `total_bayar` int(10) UNSIGNED NOT NULL,
  `fee_guide` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `kode_va` varchar(30) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `id_transaksi_gateway` varchar(100) DEFAULT NULL,
  `batas_bayar` datetime DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'belum_bayar',
  `alasan_batal` varchar(255) DEFAULT NULL,
  `dikonfirmasi_oleh` int(5) UNSIGNED DEFAULT NULL,
  `tanggal_konfirmasi` datetime DEFAULT NULL,
  `status_bayar_guide` varchar(20) NOT NULL DEFAULT 'belum',
  `tanggal_bayar_guide` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `kode_booking`, `id_wisatawan`, `id_paket`, `id_guide`, `tanggal_transaksi`, `tanggal_booking`, `jam_mulai`, `jumlah_peserta`, `catatan`, `harga_satuan`, `total_bayar`, `fee_guide`, `kode_va`, `metode_pembayaran`, `id_transaksi_gateway`, `batas_bayar`, `tanggal_bayar`, `status`, `alasan_batal`, `dikonfirmasi_oleh`, `tanggal_konfirmasi`, `status_bayar_guide`, `tanggal_bayar_guide`, `created_at`, `updated_at`) VALUES
(1, 'GGG-DEMO0001', 2, 2, 1, '2026-10-20 01:56:00', '2026-10-25', '08:00:00', 2, 'Mohon dijemput di hotel.', 350000, 700000, 490000, '8808123400001', NULL, 'SIM-GGG-DEMO0001', '2026-10-29 01:56:00', '2026-10-22 01:56:00', 'dikonfirmasi', NULL, 3, '2026-10-23 01:56:00', 'belum', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(2, 'GGG-DEMO0002', 2, 5, 1, '2026-10-21 01:56:00', '2026-10-26', '08:00:00', 3, NULL, 300000, 900000, 630000, '8808123400002', NULL, 'SIM-GGG-DEMO0002', '2026-10-29 01:56:00', '2026-10-23 01:56:00', 'sudah_bayar', NULL, NULL, NULL, 'belum', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(3, 'GGG-DEMO0003', 3, 1, 2, '2026-10-22 01:56:00', '2026-10-25', '08:00:00', 4, NULL, 450000, 1800000, 1260000, '8808123400003', NULL, 'SIM-GGG-DEMO0003', '2026-10-29 01:56:00', NULL, 'belum_bayar', NULL, NULL, NULL, 'belum', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(4, 'GGG-DEMO0004', 3, 3, 2, '2026-10-23 01:56:00', '2026-10-27', '08:00:00', 2, NULL, 400000, 800000, 560000, '8808123400004', NULL, 'SIM-GGG-DEMO0004', '2026-10-29 01:56:00', NULL, 'dibatalkan', 'Batas waktu pembayaran terlewati', NULL, NULL, 'belum', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00'),
(5, 'GGG-DEMO0005', 2, 4, 1, '2026-10-24 01:56:00', '2026-10-21', '08:00:00', 2, NULL, 650000, 1300000, 910000, '8808123400005', NULL, 'SIM-GGG-DEMO0005', '2026-10-29 01:56:00', '2026-10-26 01:56:00', 'dikonfirmasi', NULL, 3, '2026-10-27 01:56:00', 'belum', NULL, '2026-10-27 17:56:00', '2026-10-27 17:56:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('goguide-cache-424f74a6a7ed4d4ed4761507ebcd209a6ef0937b', 'i:2;', 1795663481),
('goguide-cache-424f74a6a7ed4d4ed4761507ebcd209a6ef0937b:timer', 'i:1795663481;', 1795663481),
('goguide-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1795665425),
('goguide-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1795665425;', 1795665425);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_bahasa_guide`
--

CREATE TABLE `detail_bahasa_guide` (
  `id_detail_bahasa` int(5) UNSIGNED NOT NULL,
  `id_guide` int(5) UNSIGNED NOT NULL,
  `id_bahasa` int(5) UNSIGNED NOT NULL,
  `tingkat_kemampuan` enum('Dasar','Menengah','Mahir','Fasih') NOT NULL DEFAULT 'Menengah',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_bahasa_guide`
--

INSERT INTO `detail_bahasa_guide` (`id_detail_bahasa`, `id_guide`, `id_bahasa`, `tingkat_kemampuan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Fasih', NULL, NULL),
(2, 1, 2, 'Mahir', NULL, NULL),
(3, 2, 1, 'Fasih', NULL, NULL),
(4, 2, 2, 'Menengah', NULL, NULL),
(5, 2, 3, 'Dasar', NULL, NULL),
(6, 4, 2, 'Menengah', '2026-11-21 19:36:27', '2026-11-21 19:36:27'),
(7, 4, 3, 'Menengah', '2026-11-21 19:36:27', '2026-11-21 19:36:27'),
(8, 4, 5, 'Menengah', '2026-11-21 19:36:27', '2026-11-21 19:36:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_paket_wisata`
--

CREATE TABLE `detail_paket_wisata` (
  `id_detail_paket` int(5) UNSIGNED NOT NULL,
  `id_paket` int(5) UNSIGNED NOT NULL,
  `id_objek` int(5) UNSIGNED NOT NULL,
  `urutan` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `durasi_kunjungan` smallint(5) UNSIGNED DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_paket_wisata`
--

INSERT INTO `detail_paket_wisata` (`id_detail_paket`, `id_paket`, `id_objek`, `urutan`, `durasi_kunjungan`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, NULL, NULL, NULL, NULL),
(2, 1, 2, 2, NULL, NULL, NULL, NULL),
(3, 2, 3, 1, NULL, NULL, NULL, NULL),
(4, 2, 4, 2, NULL, NULL, NULL, NULL),
(5, 3, 5, 1, NULL, NULL, NULL, NULL),
(6, 4, 6, 1, NULL, NULL, NULL, NULL),
(7, 5, 7, 1, NULL, NULL, NULL, NULL),
(8, 5, 8, 2, NULL, NULL, NULL, NULL),
(9, 6, 5, 7, 60, NULL, '2026-11-17 05:03:00', '2026-11-17 05:03:00'),
(10, 6, 4, 8, 60, NULL, '2026-11-17 05:03:00', '2026-11-17 05:03:00'),
(12, 7, 9, 4, 60, NULL, '2026-11-17 18:39:58', '2026-11-17 18:39:58'),
(13, 7, 6, 6, 60, NULL, '2026-11-17 18:39:58', '2026-11-17 18:39:58'),
(14, 8, 10, 1, 60, NULL, '2026-11-17 20:28:40', '2026-11-17 20:28:40'),
(15, 8, 11, 4, 60, NULL, '2026-11-17 20:28:40', '2026-11-17 20:28:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` int(5) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guide`
--

CREATE TABLE `guide` (
  `id_guide` int(5) UNSIGNED NOT NULL,
  `id_user` int(5) UNSIGNED DEFAULT NULL,
  `nama_guide` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `bio_singkat` varchar(500) DEFAULT NULL,
  `bio_lengkap_file` varchar(255) DEFAULT NULL,
  `pengalaman` text DEFAULT NULL,
  `tentang_saya` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `status_verifikasi` enum('Menunggu','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu',
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `alasan_penolakan` text DEFAULT NULL,
  `disetujui_oleh` int(5) UNSIGNED DEFAULT NULL,
  `tanggal_persetujuan` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `guide`
--

INSERT INTO `guide` (`id_guide`, `id_user`, `nama_guide`, `email`, `no_wa`, `no_telepon`, `alamat`, `bio_singkat`, `bio_lengkap_file`, `pengalaman`, `tentang_saya`, `foto`, `rating`, `status_verifikasi`, `status`, `alasan_penolakan`, `disetujui_oleh`, `tanggal_persetujuan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ayu Lestari', 'guide1@goguide.test', NULL, NULL, NULL, 'Guide lokal berpengalaman di Bali.', NULL, 'Guide wisata alam dan budaya sejak 2019.', 'josjis bosq', NULL, 0.00, 'Terverifikasi', 'Aktif', NULL, NULL, '2026-10-27 23:05:11', '2026-10-24 03:27:34', '2026-11-25 20:26:44'),
(2, 2, 'Made Wirawan', 'guide2@goguide.test', NULL, NULL, NULL, 'Guide lokal berpengalaman di Bali.', NULL, 'Pemandu pendakian dan pura sejak 2017.', NULL, NULL, 0.00, 'Terverifikasi', 'Aktif', NULL, NULL, '2026-10-27 23:05:11', '2026-10-24 03:27:34', '2026-10-27 23:05:11'),
(3, NULL, 'Komang Dewi (calon guide)', 'calon.guide@goguide.test', '081234567890', NULL, NULL, 'Pemandu budaya dan pura di Bali.', NULL, NULL, NULL, NULL, 0.00, 'Menunggu', 'Aktif', NULL, NULL, NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(4, NULL, 'bagas ardiansyah', 'bagas@gmail.com', '08573625763', NULL, 'Jalan Kakak Tua D2 No.9 Purigading Jimbaran', 'yap', 'guide-bio/Bb1bejN5gNPgARGODkg8ZKkphvPJspsbLNVTCFsh.pdf', '7 tahun. hai [Bersertifikat]', NULL, 'images/guide/bagas-ardiansyah-1795318587.jpeg', 0.00, 'Ditolak', 'Aktif', 'maaf gak lulus yah', 3, '2026-11-21 19:37:43', '2026-11-21 19:36:27', '2026-11-21 19:37:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_guide`
--

CREATE TABLE `jadwal_guide` (
  `id_jadwal` int(5) UNSIGNED NOT NULL,
  `id_guide` int(5) UNSIGNED NOT NULL,
  `tanggal_aktif` date NOT NULL,
  `jam_mulai` time NOT NULL DEFAULT '08:00:00',
  `jam_selesai` time NOT NULL DEFAULT '17:00:00',
  `status` enum('Tersedia','Tidak Tersedia') NOT NULL DEFAULT 'Tersedia',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwal_guide`
--

INSERT INTO `jadwal_guide` (`id_jadwal`, `id_guide`, `tanggal_aktif`, `jam_mulai`, `jam_selesai`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-10-25', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(2, 1, '2026-10-26', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(3, 1, '2026-10-27', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(4, 1, '2026-10-29', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(5, 1, '2026-10-30', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(6, 1, '2026-10-31', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(7, 1, '2026-11-02', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(8, 1, '2026-11-03', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(9, 1, '2026-11-04', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(10, 1, '2026-11-06', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(11, 1, '2026-11-07', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(12, 1, '2026-11-08', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(13, 1, '2026-11-10', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(14, 1, '2026-11-11', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(15, 1, '2026-11-12', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(16, 2, '2026-10-25', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(17, 2, '2026-10-26', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(18, 2, '2026-10-27', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(19, 2, '2026-10-29', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(20, 2, '2026-10-30', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(21, 2, '2026-10-31', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(22, 2, '2026-11-02', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(23, 2, '2026-11-03', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(24, 2, '2026-11-04', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(25, 2, '2026-11-06', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(26, 2, '2026-11-07', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(27, 2, '2026-11-08', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(28, 2, '2026-11-10', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(29, 2, '2026-11-11', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(30, 2, '2026-11-12', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(31, 1, '2026-11-14', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55'),
(32, 1, '2026-11-15', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55'),
(33, 1, '2026-11-16', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55'),
(34, 2, '2026-11-14', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55'),
(35, 2, '2026-11-15', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55'),
(36, 2, '2026-11-16', '08:00:00', '17:00:00', 'Tersedia', NULL, '2026-10-27 17:49:55', '2026-10-27 17:49:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` int(5) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_wisata`
--

CREATE TABLE `kategori_wisata` (
  `id_kategori` int(5) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_wisata`
--

INSERT INTO `kategori_wisata` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Gunung', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(2, 'Danau', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(3, 'Pantai', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(4, 'Air Terjun', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(5, 'Budaya', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(6, 'Persawahan', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_14_130203_create_regions_table', 1),
(5, '2026_10_14_130204_create_guides_table', 1),
(6, '2026_10_14_130204_create_tours_table', 1),
(7, '2026_10_14_130209_add_role_to_users_table', 1),
(8, '2026_10_18_060640_create_bookings_table', 1),
(9, '2026_10_18_063916_create_payments_table', 1),
(10, '2026_10_18_130701_add_phone_and_photo_to_users_table', 1),
(11, '2026_10_19_000001_create_tour_images_table', 1),
(12, '2026_10_19_000002_add_profile_fields_to_guides_table', 1),
(13, '2026_10_24_120000_rancang_ulang_skema_goguide', 1),
(14, '2026_10_27_100000_selaraskan_skema_dengan_proposal', 2),
(15, '2026_10_27_110000_tambah_metode_pembayaran_booking', 3),
(16, '2026_11_17_095945_create_ulasans_table', 4),
(17, '2026_11_17_110000_rename_customer_to_wisatawan', 5),
(18, '2026_11_26_100000_tambah_tentang_saya_ke_guide', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(5) UNSIGNED NOT NULL,
  `id_user` int(5) UNSIGNED NOT NULL,
  `id_booking` int(5) UNSIGNED DEFAULT NULL,
  `jenis` varchar(30) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `id_user`, `id_booking`, `jenis`, `judul`, `isi`, `dibaca`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 'guide_daftar', 'Pendaftaran guide baru', 'bagas ardiansyah (bagas@gmail.com) mendaftar sebagai guide dan menunggu verifikasi.', 0, '2026-11-21 19:36:27', '2026-11-21 19:36:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `objek_wisata`
--

CREATE TABLE `objek_wisata` (
  `id_objek` int(5) UNSIGNED NOT NULL,
  `nama_objek` varchar(255) NOT NULL,
  `id_kategori` int(5) UNSIGNED NOT NULL,
  `id_area` int(5) UNSIGNED NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `harga_tiket` decimal(12,2) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `objek_wisata`
--

INSERT INTO `objek_wisata` (`id_objek`, `nama_objek`, `id_kategori`, `id_area`, `deskripsi`, `alamat`, `foto`, `harga_tiket`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Gunung Batur', 1, 1, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(2, 'Danau Batur', 2, 1, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(3, 'Air Terjun Tegenungan', 4, 2, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(4, 'Tegalalang Rice Terrace', 6, 2, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(5, 'Pura Uluwatu', 5, 4, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(6, 'Pantai Kelingking', 3, 5, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(7, 'Pantai Sanur', 3, 6, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(8, 'Pantai Batu Bolong', 3, 3, NULL, NULL, NULL, NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-24 03:27:34'),
(9, 'lovina beach', 3, 7, 'tes', 'yes', 'images/objek/lovina-beach-1794969148.jpg', 200000.00, 'Aktif', '2026-11-17 18:32:28', '2026-11-17 18:37:05'),
(10, 'air terjun', 4, 1, 'seger cuy', 'yap', 'images/objek/air-terjun-1794975938.jpg', 43000.00, 'Aktif', '2026-11-17 20:25:38', '2026-11-17 20:25:38'),
(11, 'gunung agung', 1, 4, 'dingin hihih', 'yap', 'images/objek/gunung-agung-1794976031.png', 202000.00, 'Aktif', '2026-11-17 20:27:11', '2026-11-17 20:27:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_wisata`
--

CREATE TABLE `paket_wisata` (
  `id_paket` int(5) UNSIGNED NOT NULL,
  `nama_paket` varchar(255) NOT NULL,
  `harga_paket` int(10) UNSIGNED NOT NULL,
  `persen_fee_guide` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `durasi` varchar(50) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `paket_wisata`
--

INSERT INTO `paket_wisata` (`id_paket`, `nama_paket`, `harga_paket`, `persen_fee_guide`, `durasi`, `deskripsi`, `fasilitas`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sunrise Trekking Gunung Batur', 450000, 70, '8 jam', 'Paket Sunrise Trekking Gunung Batur bersama guide lokal.', 'Guide lokal, senter, air mineral, sarapan', NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-27 17:49:54'),
(2, 'Ubud Alam dan Air Terjun', 350000, 70, '6 jam', 'Paket Ubud Alam dan Air Terjun bersama guide lokal.', 'Guide lokal, air mineral', NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-27 17:49:54'),
(3, 'Uluwatu Pura dan Pantai', 400000, 70, '5 jam', 'Paket Uluwatu Pura dan Pantai bersama guide lokal.', 'Guide lokal, air mineral', NULL, 'Aktif', '2026-10-24 03:27:34', '2026-11-17 04:35:35'),
(4, 'Nusa Penida Day Trip', 650000, 70, '10 jam', 'Paket Nusa Penida Day Trip bersama guide lokal.', 'Guide lokal, air mineral', NULL, 'Aktif', '2026-10-24 03:27:34', '2026-11-17 04:53:07'),
(5, 'Sanur dan Canggu Pantai', 300000, 70, '5 jam', 'Paket Sanur dan Canggu Pantai bersama guide lokal.', 'Guide lokal, air mineral', NULL, 'Aktif', '2026-10-24 03:27:34', '2026-10-27 17:49:54'),
(6, 'tes', 200000, 70, '8', 'tes', 'hey', 'images/paket/tes-1794920519.jpg', 'Aktif', '2026-11-17 05:01:59', '2026-11-17 05:01:59'),
(7, 'tes1', 1111, 70, '11', '11', '1111', 'images/paket/tes1-1794969598.jpg', 'Aktif', '2026-11-17 18:37:31', '2026-11-17 18:39:58'),
(8, 'air dan gunung paket jos jis', 1000000, 70, '10 jam', 'hai', 'oke sih', 'images/paket/air-dan-gunung-paket-jos-jis-1794976120.jpeg', 'Aktif', '2026-11-17 20:28:40', '2026-11-17 20:28:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` int(5) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('6XMqQ2ul80x4TBUDT19hC2vxDnajS5PvWz0VhNEb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib2lFcDF5YTBwMDJZa2tpNWFDVURRZDJORkdDeTFZRGF3ZWFmalh4RyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndWlkZXMvMSI7czo1OiJyb3V0ZSI7czoxMToiZ3VpZGVzLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795674520),
('amomgl6zpn2KjDuALQatCrcuUwv7pjLU8JTezULx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYnBhRkx4NGRuM0JXbXh5S05qUjc5bzRDenh6eGlWcmdjMk9zR3J0dCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795674467),
('rGyw4KXE5gjVQcPcVKC4fnflFAn0yNpzsS44xWy6', 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidjR6d3Q1WFRrV3RBUkpyRzF5eW50Y2tHajBEb1NzeTBpZ0tXcnZrbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndWlkZXMvMiI7czo1OiJyb3V0ZSI7czoxMToiZ3VpZGVzLnNob3ciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMDtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiNTdlNDRhM2U1OTU5ZDY2YmU1Y2U2NDEzNGY0NjI4YzZiY2FlNDY4Y2Q5NTliMzI0NjkwODZmYTMyNzI1ZTc0ZiI7fQ==', 1795672583);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tour_guide`
--

CREATE TABLE `tour_guide` (
  `id_tourguide` int(5) UNSIGNED NOT NULL,
  `id_guide` int(5) UNSIGNED NOT NULL,
  `id_paket` int(5) UNSIGNED NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tour_guide`
--

INSERT INTO `tour_guide` (`id_tourguide`, `id_guide`, `id_paket`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Aktif', NULL, NULL, NULL),
(2, 1, 5, 'Aktif', NULL, NULL, NULL),
(3, 1, 4, 'Aktif', NULL, NULL, NULL),
(4, 2, 1, 'Aktif', NULL, NULL, NULL),
(5, 2, 3, 'Aktif', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(5) UNSIGNED NOT NULL,
  `id_booking` int(5) UNSIGNED NOT NULL,
  `id_wisatawan` int(5) UNSIGNED NOT NULL,
  `id_guide` int(5) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(5) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'wisatawan',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `wajib_ganti_password` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `photo`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `username`, `wajib_ganti_password`) VALUES
(1, 'Ayu Lestari', 'ayu@goguide.com', NULL, 'images/avatars/1-5TE7ZeORNU.png', 'guide', NULL, '$2y$12$ywQ2gSEKUoKx9iZwnammfe8ifyYp/jZrvHYoOyFwipcUwZ1rXoTli', NULL, '2026-10-24 03:27:34', '2026-11-25 19:46:16', 'ayu.lestari', 0),
(2, 'Made Wirawan', 'guide2@goguide.test', NULL, NULL, 'guide', NULL, '$2y$12$.RuUUd3hqj3L0lshJstFc.lJHGP0MCE2SGeLZNzHxbCmm83sO78JO', NULL, '2026-10-24 03:27:34', '2026-10-24 03:27:34', 'made.wirawan', 0),
(3, 'Admin', 'renzou@gmail.com', NULL, NULL, 'admin', NULL, '$2y$12$5pM2ZIVdUeFeB3YvzcwLtO6KNxcVR6Nf/e5kV74R47IHmdLhelvLi', NULL, '2026-10-24 03:28:25', '2026-10-24 03:28:25', NULL, 0),
(4, 'rara', 'cicak@gmail.com', NULL, NULL, 'wisatawan', NULL, '$2y$12$7yHj1CcX4FNtJySg/X1exOheC8.53NsLo/J4UatcIXC2DwRBoHLRG', NULL, '2026-10-26 04:52:27', '2026-10-26 04:52:27', NULL, 0),
(5, 'Budi Santoso', 'customer1@goguide.test', '081234567801', NULL, 'wisatawan', NULL, '$2y$12$wwYDkUKRMC12elNqSzKxWu05TYC5eWKmaAToiFhuRtt9btk3Jw3pS', NULL, '2026-10-27 17:49:57', '2026-10-27 17:49:57', NULL, 0),
(6, 'Sari Wulandari', 'customer2@goguide.test', '081234567802', NULL, 'wisatawan', NULL, '$2y$12$Cai8iWdZ5uac7zUfmZHNyuvEOy56DU75bGRie.72720h6Hup72jEG', NULL, '2026-10-27 17:49:57', '2026-10-27 17:49:57', NULL, 0),
(7, 'rizu', 'rizu@gmail.com', NULL, NULL, 'wisatawan', NULL, '$2y$12$O.jvnQZSHJonew53J.5ikuzbVPFLJ.FW1naozQ1hopDF/doczTR6m', NULL, '2026-10-27 17:59:56', '2026-10-27 17:59:56', NULL, 0),
(8, 'bagas ardiansayah', 'luckybagas0407@gmail.com', NULL, NULL, 'wisatawan', NULL, '$2y$12$JiofVjJc7GMr2THhk8kk3.EN0ff29k1L2XE3CaZMC.7fYL3dKL.pK', NULL, '2026-10-27 22:34:41', '2026-11-25 19:37:23', NULL, 0),
(10, 'evanz', 'madesudiari133@gmail.com', NULL, NULL, 'wisatawan', NULL, '$2y$12$LtFCVAT0uZzYRotslXGDm.BwNqFfAkfb9VfDTAmzR/6UXgYwsAnua', NULL, '2026-11-25 19:48:33', '2026-11-25 19:50:38', NULL, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `wisatawan`
--

CREATE TABLE `wisatawan` (
  `id_wisatawan` int(5) UNSIGNED NOT NULL,
  `id_user` int(5) UNSIGNED NOT NULL,
  `nama_wisatawan` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `tanggal_daftar` datetime NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `wisatawan`
--

INSERT INTO `wisatawan` (`id_wisatawan`, `id_user`, `nama_wisatawan`, `email`, `telepon`, `tanggal_daftar`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'rara', 'cicak@gmail.com', NULL, '2026-10-26 12:52:27', 'Aktif', '2026-10-28 01:49:47', '2026-10-28 01:49:47'),
(2, 5, 'Budi Santoso', 'customer1@goguide.test', '081234567801', '2026-10-28 01:54:32', 'Aktif', '2026-10-27 17:54:32', '2026-10-27 17:54:32'),
(3, 6, 'Sari Wulandari', 'customer2@goguide.test', '081234567802', '2026-10-28 01:54:32', 'Aktif', '2026-10-27 17:54:32', '2026-10-27 17:54:32');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`id_area`);

--
-- Indeks untuk tabel `bahan_bakar`
--
ALTER TABLE `bahan_bakar`
  ADD PRIMARY KEY (`id_bahan_bakar`),
  ADD KEY `bahan_bakar_id_booking_foreign` (`id_booking`);

--
-- Indeks untuk tabel `bahasa`
--
ALTER TABLE `bahasa`
  ADD PRIMARY KEY (`id_bahasa`),
  ADD UNIQUE KEY `bahasa_nama_bahasa_unique` (`nama_bahasa`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  ADD KEY `booking_id_paket_foreign` (`id_paket`),
  ADD KEY `booking_dikonfirmasi_oleh_foreign` (`dikonfirmasi_oleh`),
  ADD KEY `booking_id_guide_tanggal_booking_index` (`id_guide`,`tanggal_booking`),
  ADD KEY `booking_id_customer_foreign` (`id_wisatawan`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `detail_bahasa_guide`
--
ALTER TABLE `detail_bahasa_guide`
  ADD PRIMARY KEY (`id_detail_bahasa`),
  ADD UNIQUE KEY `detail_bahasa_guide_id_guide_id_bahasa_unique` (`id_guide`,`id_bahasa`),
  ADD KEY `detail_bahasa_guide_id_bahasa_foreign` (`id_bahasa`);

--
-- Indeks untuk tabel `detail_paket_wisata`
--
ALTER TABLE `detail_paket_wisata`
  ADD PRIMARY KEY (`id_detail_paket`),
  ADD UNIQUE KEY `detail_paket_wisata_id_paket_id_objek_unique` (`id_paket`,`id_objek`),
  ADD KEY `detail_paket_wisata_id_objek_foreign` (`id_objek`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `guide`
--
ALTER TABLE `guide`
  ADD PRIMARY KEY (`id_guide`),
  ADD UNIQUE KEY `guide_email_unique` (`email`),
  ADD UNIQUE KEY `guide_id_user_unique` (`id_user`),
  ADD KEY `guide_disetujui_oleh_foreign` (`disetujui_oleh`);

--
-- Indeks untuk tabel `jadwal_guide`
--
ALTER TABLE `jadwal_guide`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD UNIQUE KEY `jadwal_guide_id_guide_tanggal_aktif_unique` (`id_guide`,`tanggal_aktif`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori_wisata`
--
ALTER TABLE `kategori_wisata`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `kategori_wisata_nama_kategori_unique` (`nama_kategori`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `notifikasi_id_user_foreign` (`id_user`),
  ADD KEY `notifikasi_id_booking_foreign` (`id_booking`);

--
-- Indeks untuk tabel `objek_wisata`
--
ALTER TABLE `objek_wisata`
  ADD PRIMARY KEY (`id_objek`),
  ADD KEY `objek_wisata_id_kategori_foreign` (`id_kategori`),
  ADD KEY `objek_wisata_id_area_foreign` (`id_area`);

--
-- Indeks untuk tabel `paket_wisata`
--
ALTER TABLE `paket_wisata`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tour_guide`
--
ALTER TABLE `tour_guide`
  ADD PRIMARY KEY (`id_tourguide`),
  ADD UNIQUE KEY `tour_guide_id_guide_id_paket_unique` (`id_guide`,`id_paket`),
  ADD KEY `tour_guide_id_paket_foreign` (`id_paket`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD UNIQUE KEY `ulasan_id_booking_unique` (`id_booking`),
  ADD KEY `ulasan_id_guide_foreign` (`id_guide`),
  ADD KEY `ulasan_id_wisatawan_foreign` (`id_wisatawan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indeks untuk tabel `wisatawan`
--
ALTER TABLE `wisatawan`
  ADD PRIMARY KEY (`id_wisatawan`),
  ADD UNIQUE KEY `customer_id_user_unique` (`id_user`),
  ADD UNIQUE KEY `customer_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `area`
--
ALTER TABLE `area`
  MODIFY `id_area` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `bahan_bakar`
--
ALTER TABLE `bahan_bakar`
  MODIFY `id_bahan_bakar` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `bahasa`
--
ALTER TABLE `bahasa`
  MODIFY `id_bahasa` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `detail_bahasa_guide`
--
ALTER TABLE `detail_bahasa_guide`
  MODIFY `id_detail_bahasa` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `detail_paket_wisata`
--
ALTER TABLE `detail_paket_wisata`
  MODIFY `id_detail_paket` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `guide`
--
ALTER TABLE `guide`
  MODIFY `id_guide` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jadwal_guide`
--
ALTER TABLE `jadwal_guide`
  MODIFY `id_jadwal` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_wisata`
--
ALTER TABLE `kategori_wisata`
  MODIFY `id_kategori` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `objek_wisata`
--
ALTER TABLE `objek_wisata`
  MODIFY `id_objek` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `paket_wisata`
--
ALTER TABLE `paket_wisata`
  MODIFY `id_paket` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tour_guide`
--
ALTER TABLE `tour_guide`
  MODIFY `id_tourguide` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `wisatawan`
--
ALTER TABLE `wisatawan`
  MODIFY `id_wisatawan` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bahan_bakar`
--
ALTER TABLE `bahan_bakar`
  ADD CONSTRAINT `bahan_bakar_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_dikonfirmasi_oleh_foreign` FOREIGN KEY (`dikonfirmasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `booking_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`),
  ADD CONSTRAINT `booking_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`),
  ADD CONSTRAINT `booking_id_wisatawan_foreign` FOREIGN KEY (`id_wisatawan`) REFERENCES `wisatawan` (`id_wisatawan`);

--
-- Ketidakleluasaan untuk tabel `detail_bahasa_guide`
--
ALTER TABLE `detail_bahasa_guide`
  ADD CONSTRAINT `detail_bahasa_guide_id_bahasa_foreign` FOREIGN KEY (`id_bahasa`) REFERENCES `bahasa` (`id_bahasa`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_bahasa_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_paket_wisata`
--
ALTER TABLE `detail_paket_wisata`
  ADD CONSTRAINT `detail_paket_wisata_id_objek_foreign` FOREIGN KEY (`id_objek`) REFERENCES `objek_wisata` (`id_objek`),
  ADD CONSTRAINT `detail_paket_wisata_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `guide`
--
ALTER TABLE `guide`
  ADD CONSTRAINT `guide_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `guide_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `jadwal_guide`
--
ALTER TABLE `jadwal_guide`
  ADD CONSTRAINT `jadwal_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifikasi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `objek_wisata`
--
ALTER TABLE `objek_wisata`
  ADD CONSTRAINT `objek_wisata_id_area_foreign` FOREIGN KEY (`id_area`) REFERENCES `area` (`id_area`),
  ADD CONSTRAINT `objek_wisata_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_wisata` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `tour_guide`
--
ALTER TABLE `tour_guide`
  ADD CONSTRAINT `tour_guide_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`) ON DELETE CASCADE,
  ADD CONSTRAINT `tour_guide_id_paket_foreign` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id_paket`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_id_booking_foreign` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasan_id_guide_foreign` FOREIGN KEY (`id_guide`) REFERENCES `guide` (`id_guide`),
  ADD CONSTRAINT `ulasan_id_wisatawan_foreign` FOREIGN KEY (`id_wisatawan`) REFERENCES `wisatawan` (`id_wisatawan`);

--
-- Ketidakleluasaan untuk tabel `wisatawan`
--
ALTER TABLE `wisatawan`
  ADD CONSTRAINT `customer_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
