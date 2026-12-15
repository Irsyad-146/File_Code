-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 02:54 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_pemweb_gudangxyz`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` bigint UNSIGNED NOT NULL,
  `id_sub_kategori` bigint UNSIGNED NOT NULL,
  `id_kategori` bigint UNSIGNED NOT NULL,
  `id_supplier` bigint UNSIGNED NOT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan_barang` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `jumlah_stok` int NOT NULL DEFAULT '0',
  `tanggal_expired` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `id_sub_kategori`, `id_kategori`, `id_supplier`, `nama_barang`, `satuan_barang`, `harga`, `jumlah_stok`, `tanggal_expired`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 'Chitato Sapi Panggang 68g', 'dus', 144000.00, 240, '2027-05-12', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(2, 2, 1, 3, 'Indomie Goreng Original 85g', 'dus', 116000.00, 320, '2027-08-18', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(3, 3, 1, 3, 'Minyak Goreng Bimoli Pouch 2L', 'dus', 210000.00, 220, '2027-11-18', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(4, 2, 1, 3, 'Pop Mie Rasa Ayam Bawang 75g', 'dus', 124000.00, 190, '2027-06-30', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(5, 1, 1, 4, 'Garuda Kacang Panggang 140g', 'dus', 118000.00, 180, '2027-04-03', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(6, 1, 1, 5, 'Roma Biskuit Kelapa 300g', 'karton', 132000.00, 95, '2027-03-21', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(7, 1, 1, 6, 'Tango Wafer Cokelat 110g', 'karton', 108000.00, 18, '2027-01-14', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(8, 4, 2, 7, 'Teh Botol Sosro Kotak 250ml', 'dus', 82000.00, 275, '2027-07-10', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(9, 5, 2, 8, 'Kapal Api Special Mix 24g', 'karton', 165000.00, 145, '2027-10-05', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(10, 6, 2, 9, 'Marjan Boudoin Cocopandan 460ml', 'karton', 240000.00, 130, '2027-09-09', '2026-12-15 07:54:41', '2026-12-15 07:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori_barang`
--

CREATE TABLE `kategori_barang` (
  `id_kategori` bigint UNSIGNED NOT NULL,
  `jenis_kategori` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_barang`
--

INSERT INTO `kategori_barang` (`id_kategori`, `jenis_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Makanan', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(2, 'Minuman', '2026-12-15 07:54:41', '2026-12-15 07:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_13_144536_create_kategori_barang_table', 1),
(5, '2026_12_13_144553_create_sub_kategori_barang_table', 1),
(6, '2026_12_13_144604_create_barang_table', 1),
(7, '2026_12_13_144616_create_transaksi_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_kategori_barang`
--

CREATE TABLE `sub_kategori_barang` (
  `id_sub_kategori` bigint UNSIGNED NOT NULL,
  `id_kategori` bigint UNSIGNED NOT NULL,
  `nama_sub_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_kategori_barang`
--

INSERT INTO `sub_kategori_barang` (`id_sub_kategori`, `id_kategori`, `nama_sub_kategori`, `created_at`, `updated_at`) VALUES
(1, 1, 'Snack', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(2, 1, 'Makanan Instan', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(3, 1, 'Bahan Pokok', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(4, 2, 'Minuman Kemasan Siap Minum (Ready-to-go)', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(5, 2, 'Minuman Serbuk', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(6, 2, 'Minuman Konsentrat / Sirup', '2026-12-15 07:54:41', '2026-12-15 07:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` bigint UNSIGNED NOT NULL,
  `id_barang` bigint UNSIGNED NOT NULL,
  `id_partner` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED DEFAULT NULL,
  `tipe_transaksi` enum('masuk','keluar','tarik') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_transaksi` int NOT NULL,
  `tanggal_expired` date DEFAULT NULL,
  `status` enum('menunggu','diverifikasi','dikirim','diterima','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `tanggal_transaksi` date NOT NULL,
  `tanggal_admin_verifikasi` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_barang`, `id_partner`, `id_user`, `tipe_transaksi`, `jumlah_transaksi`, `tanggal_expired`, `status`, `tanggal_transaksi`, `tanggal_admin_verifikasi`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'masuk', 160, '2027-05-12', 'diverifikasi', '2026-06-04', '2026-06-04', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(2, 2, 3, 1, 'masuk', 140, '2027-08-18', 'diverifikasi', '2026-06-11', '2026-06-11', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(3, 8, 7, 1, 'masuk', 140, '2027-07-10', 'diverifikasi', '2026-06-18', '2026-06-18', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(4, 1, 10, 1, 'keluar', 140, '2027-05-12', 'diterima', '2026-06-08', '2026-06-08', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(5, 2, 11, 1, 'keluar', 120, '2027-08-18', 'diterima', '2026-06-15', '2026-06-15', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(6, 8, 10, 1, 'keluar', 160, '2027-07-10', 'diterima', '2026-06-22', '2026-06-22', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(7, 2, 3, 1, 'masuk', 170, '2027-08-18', 'diverifikasi', '2026-07-03', '2026-07-03', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(8, 3, 3, 1, 'masuk', 150, '2027-11-18', 'diverifikasi', '2026-07-12', '2026-07-12', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(9, 9, 8, 1, 'masuk', 150, '2027-10-05', 'diverifikasi', '2026-07-20', '2026-07-20', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(10, 2, 10, 1, 'keluar', 155, '2027-08-18', 'diterima', '2026-07-07', '2026-07-07', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(11, 3, 11, 1, 'keluar', 130, '2027-11-18', 'diterima', '2026-07-16', '2026-07-16', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(12, 9, 10, 1, 'keluar', 170, '2027-10-05', 'diterima', '2026-07-24', '2026-07-24', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(13, 4, 3, 1, 'masuk', 160, '2027-06-30', 'diverifikasi', '2026-08-05', '2026-08-05', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(14, 5, 4, 1, 'masuk', 150, '2027-04-03', 'diverifikasi', '2026-08-14', '2026-08-14', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(15, 10, 9, 1, 'masuk', 140, '2027-09-09', 'diverifikasi', '2026-08-21', '2026-08-21', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(16, 4, 10, 1, 'keluar', 150, '2027-06-30', 'diterima', '2026-08-09', '2026-08-09', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(17, 5, 11, 1, 'keluar', 120, '2027-04-03', 'diterima', '2026-08-18', '2026-08-18', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(18, 10, 10, 1, 'keluar', 160, '2027-09-09', 'diterima', '2026-08-25', '2026-08-25', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(19, 1, 3, 1, 'masuk', 180, '2027-05-12', 'diverifikasi', '2026-09-04', '2026-09-04', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(20, 6, 5, 1, 'masuk', 160, '2027-03-21', 'diverifikasi', '2026-09-12', '2026-09-12', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(21, 8, 7, 1, 'masuk', 160, '2027-07-10', 'diverifikasi', '2026-09-19', '2026-09-19', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(22, 1, 10, 1, 'keluar', 160, '2027-05-12', 'diterima', '2026-09-08', '2026-09-08', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(23, 6, 11, 1, 'keluar', 140, '2027-03-21', 'diterima', '2026-09-16', '2026-09-16', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(24, 8, 10, 1, 'keluar', 180, '2027-07-10', 'diterima', '2026-09-24', '2026-09-24', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(25, 2, 3, 1, 'masuk', 170, '2027-08-18', 'diverifikasi', '2026-10-03', '2026-10-03', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(26, 3, 3, 1, 'masuk', 160, '2027-11-18', 'diverifikasi', '2026-10-13', '2026-10-13', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(27, 9, 8, 1, 'masuk', 160, '2027-10-05', 'diverifikasi', '2026-10-21', '2026-10-21', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(28, 2, 10, 1, 'keluar', 165, '2027-08-18', 'diterima', '2026-10-07', '2026-10-07', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(29, 3, 11, 1, 'keluar', 125, '2027-11-18', 'diterima', '2026-10-17', '2026-10-17', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(30, 9, 10, 1, 'keluar', 175, '2027-10-05', 'diterima', '2026-10-26', '2026-10-26', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(31, 2, 3, 1, 'masuk', 200, '2027-08-18', 'diverifikasi', '2026-11-04', '2026-11-04', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(32, 4, 3, 1, 'masuk', 160, '2027-06-30', 'diverifikasi', '2026-11-12', '2026-11-12', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(33, 10, 9, 1, 'masuk', 160, '2027-09-09', 'diverifikasi', '2026-11-19', '2026-11-19', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(34, 2, 10, 1, 'keluar', 170, '2027-08-18', 'diterima', '2026-11-07', '2026-11-07', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(35, 5, 11, 1, 'keluar', 140, '2027-04-03', 'diterima', '2026-11-16', '2026-11-16', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(36, 8, 11, 1, 'keluar', 150, '2027-07-10', 'diterima', '2026-11-22', '2026-11-22', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(37, 7, 10, 1, 'keluar', 30, '2027-01-14', 'ditolak', '2026-11-25', '2026-11-25', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(38, 9, 10, 1, 'keluar', 40, '2027-10-05', 'diterima', '2026-11-29', '2026-11-29', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(39, 2, 3, 1, 'masuk', 60, '2027-08-18', 'diverifikasi', '2026-12-02', '2026-12-02', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(40, 9, 11, 1, 'keluar', 40, '2027-10-05', 'diterima', '2026-12-03', '2026-12-03', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(41, 8, 10, 1, 'keluar', 80, '2027-07-10', 'dikirim', '2026-12-03', '2026-12-03', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(42, 10, 10, 1, 'keluar', 50, '2027-09-09', 'diverifikasi', '2026-12-04', '2026-12-04', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(43, 5, 4, 1, 'masuk', 100, '2027-04-03', 'diverifikasi', '2026-12-05', '2026-12-05', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(44, 6, 10, NULL, 'keluar', 150, '2027-03-21', 'menunggu', '2026-12-05', NULL, '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(45, 7, 6, NULL, 'tarik', 10, NULL, 'menunggu', '2026-12-06', NULL, '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(46, 1, 3, NULL, 'masuk', 120, '2027-05-12', 'menunggu', '2026-12-06', NULL, '2026-12-15 07:54:41', '2026-12-15 07:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_akses` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peran_user` enum('admin','manajer','supplier','distributor') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_perusahaan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `username`, `password`, `kode_akses`, `peran_user`, `nama_perusahaan`, `created_at`, `updated_at`) VALUES
(1, 'Andika Alif Rachmanto', 'dikaAlif@gmail.com', 'andika_admin', '$2y$12$Lc4d68wbHPDHszbGIlLr6eiwNx7nDzPiqXYumSx57TcyVMRC6GnEW', 'ADM-XYZ-2026', 'admin', 'Gudang XYZ', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(2, 'Sastia Rahmadani Azzahra', 'rarawr@gmail.com', 'manajerara091', '$2y$12$JHDRRm2mSZhBbG.lq7ByEut0YWScCCXnhUnKVaACzs5t6NelJXL4i', 'MJR-XYZ-2026', 'manajer', 'Gudang XYZ', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(3, 'Muhammad Irsyad Athala Pasya', 'irsyadpasya@gmail.com', 'AdminIrsyad091', '$2y$12$D1dVX4DNUtgDgGrlSmlozu3TmExfTI05kTmoNHGuu71BKPRurpEyq', 'ADM-XYZ-2026', 'admin', 'Gudang XYZ', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(4, 'Admin PT Indofood', 'indofoodcbpsuksesmakmur@yahoo.com', 'indofoodmaster1', '$2y$12$EpSqO0RuhCYKkLyX2Dp1guHXwLFJm8aIpUt6.74yC0gcrFZ6k9xW2', 'SUP-INDF-2026', 'supplier', 'PT Indofood CBP Sukses Makmur Tbk', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(5, 'Admin PT Garudafood', 'garudafood@supplier.com', 'garudafood1', '$2y$12$z428RhpdZRJ208EOTZzMxuC65sFnkCBfGnA5NA6sbS1r/Vd9hlY82', 'SUP-GRDF-2026', 'supplier', 'PT Garudafood Putra Putri Jaya Tbk', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(6, 'Admin PT Mayora Indah', 'mayora@supplier.com', 'mayoraindah1', '$2y$12$g3noCv4nz2/Zw3lERCTN..qd0OQWxjh4.t/4oJC.fPO4tkzFRvUIi', 'SUP-MYOR-2026', 'supplier', 'PT Mayora Indah Tbk', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(7, 'Admin PT Ultra Prima Abadi', 'ultraprima@supplier.com', 'ultraprima1', '$2y$12$BIOzt9KELgCIDnbkPSKewuIyEbCWmyCrnPrYll5ayYTQ/UxdSl/Xm', 'SUP-ULTR-2026', 'supplier', 'PT Ultra Prima Abadi', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(8, 'Admin PT Sinar Sosro', 'sinarsosro@supplier.com', 'sinarsosro1', '$2y$12$fsQ.VtIKWmWqnDXCiR5ZsOC6rRJYfCYl.cGDzWKJGRm23xc3FxoAK', 'SUP-SOSR-2026', 'supplier', 'PT Sinar Sosro', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(9, 'Admin PT Santos Jaya Abadi', 'santosjaya@supplier.com', 'santosjaya1', '$2y$12$CGn/UfGkKGLYXksueYqiSuTdO0Ti06eZlhMaNhH6MYgjvNHswp5rW', 'SUP-SNTS-2026', 'supplier', 'PT Santos Jaya Abadi', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(10, 'Admin PT Lasallefood', 'lasallefood@supplier.com', 'lasallefood1', '$2y$12$qc6hnkj0IOb4GjZmlpuM4.p5opAZzw2KkI6jVzLZFGnwE5bgubr9G', 'SUP-LSFD-2026', 'supplier', 'PT Lasallefood Indonesia', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(11, 'Admin PT Enseval', 'ensevalputeramegatrading@gmail.com', 'ensevalmaster01', '$2y$12$vZLdSRgZAKQuuGjDF24oGO3T7czs6WAtuo/.4tJeMa6AL/2ebNqH.', 'DST-ENSV-2026', 'distributor', 'PT Enseval Putera Megatrading Tbk', '2026-12-15 07:54:41', '2026-12-15 07:54:41'),
(12, 'Admin PT Tigaraksa', 'tigaraksa@distributor.com', 'tigaraksa01', '$2y$12$7Oa9q1tUwcxLlMyW92nliui71qh6OV3QqsEn5PMo.OyKaRypA2Jkq', 'DST-TGRS-2026', 'distributor', 'PT Tigaraksa Satria Tbk', '2026-12-15 07:54:41', '2026-12-15 07:54:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `barang_id_sub_kategori_foreign` (`id_sub_kategori`),
  ADD KEY `barang_id_kategori_foreign` (`id_kategori`),
  ADD KEY `barang_id_supplier_foreign` (`id_supplier`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_barang`
--
ALTER TABLE `kategori_barang`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_kategori_barang`
--
ALTER TABLE `sub_kategori_barang`
  ADD PRIMARY KEY (`id_sub_kategori`),
  ADD KEY `sub_kategori_barang_id_kategori_foreign` (`id_kategori`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `transaksi_id_barang_foreign` (`id_barang`),
  ADD KEY `transaksi_id_partner_foreign` (`id_partner`),
  ADD KEY `transaksi_id_user_foreign` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_barang`
--
ALTER TABLE `kategori_barang`
  MODIFY `id_kategori` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sub_kategori_barang`
--
ALTER TABLE `sub_kategori_barang`
  MODIFY `id_sub_kategori` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_id_sub_kategori_foreign` FOREIGN KEY (`id_sub_kategori`) REFERENCES `sub_kategori_barang` (`id_sub_kategori`) ON DELETE CASCADE,
  ADD CONSTRAINT `barang_id_supplier_foreign` FOREIGN KEY (`id_supplier`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `sub_kategori_barang`
--
ALTER TABLE `sub_kategori_barang`
  ADD CONSTRAINT `sub_kategori_barang_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_barang` (`id_kategori`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_id_barang_foreign` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_id_partner_foreign` FOREIGN KEY (`id_partner`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
