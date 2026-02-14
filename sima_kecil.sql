-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 24, 2026 at 03:41 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sima_kecil`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` bigint UNSIGNED NOT NULL,
  `nama_barang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merk_tipe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `nama_barang`, `tag_number`, `merk_tipe`, `serial_number`, `warna`, `ukuran`, `created_at`, `updated_at`) VALUES
(1, 'Timbangan Digital', 'BRG001', 'Ohaus Scout', 'SN12345', 'Putih', '20x30 cm', '2025-09-29 18:55:46', '2025-09-29 18:55:46'),
(2, 'Sound Level Meter', '-', 'BENETECH, GM 1356', 'LB:2873571', '-', '-', '2025-09-29 19:01:40', '2025-09-29 19:01:40'),
(3, 'Sounding Tape', 'BJM0159-20012', 'Richter', '-', '-', '-', '2025-09-29 23:47:29', '2025-09-29 23:47:29'),
(4, 'Thermocouple Type T', '-', 'PTF', 'T1', '-', '-', '2025-09-30 18:08:22', '2025-09-30 19:03:47'),
(6, 'Infrared Thermometer', 'BJM0436-20003', 'CASIO / HS-70W', 'AL.85819', '-', '-', '2025-10-14 16:53:01', '2025-10-14 16:53:01'),
(10, 'Test Sieve', '-', 'Endecotts', '20/7142143', 'Perak', '0,5 mm', '2025-11-04 23:07:05', '2025-11-04 23:07:05');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `attempts` tinyint UNSIGNED NOT NULL,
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
-- Table structure for table `lembaga_kalibrasi`
--

CREATE TABLE `lembaga_kalibrasi` (
  `lembaga_id` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lembaga` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lembaga_kalibrasi`
--

INSERT INTO `lembaga_kalibrasi` (`lembaga_id`, `nama_lembaga`, `alamat`, `no_hp`, `email`, `status`, `created_at`, `updated_at`) VALUES
('BPSMB', 'BPSMB Prov Kalimantan Selatan', 'HR6J+GW7, JL. Pangeran Batur, North Loktabat, Banjarbaru Utara, Banjarbaru City, South Kalimantan 70714', '05114772237', 'mc.kalsel@gmail.com', 'Aktif', '2025-11-04 21:48:20', '2025-11-04 21:48:20'),
('CALT', 'PT. Caltesys Indonesia', 'Jl. Raya Jemursari No.103 C, Jemur Wonosari, Kec. Wonocolo, Surabaya, Jawa Timur 60237', '0318417979', 'info@caltesys.com', 'Aktif', '2025-11-04 21:43:34', '2025-11-04 21:43:34'),
('ENVT', 'PT. Envirotama Solusindo', 'Jl. Raya Jatiwangi, Cikedokan, Kec. Cikarang Bar., Kabupaten Bekasi, Jawa Barat 17530', '085176747674', 'sales2@eslab.co.id', 'Aktif', '2025-11-04 21:45:05', '2025-11-04 21:45:05'),
('LK01', 'Lab Kalibrasi Banjarmasin', 'Jl. Veteran No.1090', '08123456789', 'lab.bjm@sima.com', 'Aktif', '2025-09-29 18:55:46', '2025-09-30 22:34:40'),
('SBLC', 'SBU Lab Cibitung', 'Jalan Arteri Tol Cibitung No.1, Sukadanau, Cibitung, Gandasari, Kec. Cikarang Bar., Kab. Bekasi, Jawa Barat 17530', '08217983666', 'customer.service@sucofindo.co.id', 'Aktif', '2025-11-04 21:57:57', '2025-11-04 21:57:57');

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_09_15_091938_create_barangs_table', 1),
(4, '2025_09_15_091938_create_unit_kerja_pemiliks_table', 1),
(5, '2025_09_15_091938_create_users_table', 1),
(6, '2025_09_15_091939_create_lembaga_kalibrasis_table', 1),
(7, '2025_09_15_091939_create_mon_peralatans_table', 1),
(8, '2025_09_23_025112_add_email_to_users_table', 1),
(9, '2025_09_29_093522_rename_barang_id_to_id_barang_in_mon_peralatan', 1);

-- --------------------------------------------------------

--
-- Table structure for table `mon_peralatan`
--

CREATE TABLE `mon_peralatan` (
  `id_mon` bigint UNSIGNED NOT NULL,
  `barang_id` bigint UNSIGNED DEFAULT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Terpakai','Tidak Terpakai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_sertifikat_kalibrasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interval_kalibrasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_kalibrasi` date DEFAULT NULL,
  `tanggal_berakhir_kalibrasi` date DEFAULT NULL,
  `jenis_kalibrasi` enum('Internal','Eksternal') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `range_kapasitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `faktor_koreksi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signifikan` enum('Ya','Tidak') COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_id` char(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lembaga_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mon_peralatan`
--

INSERT INTO `mon_peralatan` (`id_mon`, `barang_id`, `kondisi`, `status`, `no_sertifikat_kalibrasi`, `interval_kalibrasi`, `tanggal_kalibrasi`, `tanggal_berakhir_kalibrasi`, `jenis_kalibrasi`, `range_kapasitas`, `faktor_koreksi`, `signifikan`, `unit_id`, `lembaga_id`, `created_at`, `updated_at`) VALUES
(10, 1, 'Baik', 'Terpakai', 'B09241392', '1 Tahun', '2025-04-23', '2026-04-22', 'Eksternal', '30 ~ 350 C', '0,1 C', 'Ya', 'KLN', 'CALT', '2025-10-14 18:22:04', '2025-11-04 22:00:38'),
(14, 4, 'Rusak Berat', 'Tidak Terpakai', 'QY3RRUV', '1 Tahun', '2025-03-09', '2025-03-10', 'Eksternal', '30 ~ 350 C', '0,1 C', 'Tidak', 'KLN', 'BPSMB', '2025-10-27 17:42:53', '2025-11-04 23:11:50'),
(15, 10, 'Rusak Ringan', 'Terpakai', 'B10241714', '1 Tahun', '2025-11-29', '2026-11-28', 'Eksternal', 'W=850 mm, d=0,5 mm', '-', 'Ya', 'PUT', 'ENVT', '2025-11-04 23:09:19', '2025-11-04 23:10:48'),
(16, 6, 'Baik', 'Terpakai', 'B10241714', '1 Tahun', '2025-11-29', '2026-11-28', 'Eksternal', 'W=850 mm, d=0,5 mm', '-', 'Ya', 'AMP', 'ENVT', '2026-01-06 16:59:32', '2026-01-06 16:59:32');

-- --------------------------------------------------------

--
-- Table structure for table `unit_kerja_pemilik`
--

CREATE TABLE `unit_kerja_pemilik` (
  `unit_id` char(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unit_kerja_pemilik`
--

INSERT INTO `unit_kerja_pemilik` (`unit_id`, `nama_unit`, `alamat`, `penanggung_jawab`, `no_hp`, `email`, `status`, `created_at`, `updated_at`) VALUES
('AMP', 'Unit Pelayanan Ampah', 'W532+HJ3, Tamiang Layang, Kec. Dusun Tim., Kabupaten Barito Timur, Kalimantan Tengah 73671', 'Mursidi', '082254274453', 'mursidi@sucofindo.co.id', 'Aktif', '2025-11-04 19:32:18', '2025-11-04 19:32:18'),
('BJM', 'Cabang Utama Banjarmasin', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Wiroso Dadi', '05113272083', 'wiroso.dadi@sucofindo.co.id', 'Aktif', '2025-11-05 06:58:33', '2025-11-05 06:58:33'),
('BTK', 'Bidang BITU Kelanis', 'PV3C+GJQ, Rangga Ilung, Kec. Jenamas, Kabupaten Barito Selatan, Kalimantan Tengah 73763', 'Muhammad Hidayat', '-', 'muhammad.hidayat@sucofindo.co.id', 'Aktif', '2025-11-04 22:06:49', '2025-11-04 22:06:49'),
('BTU', 'Bidang Inspeksi Teknik Umum', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'M. Thamleo Jamil', '-', 'thamleo.jamil@sucofindo.co.id', 'Aktif', '2025-11-04 21:37:59', '2025-11-04 21:37:59'),
('DBS', 'Bidang Dukungan Bisnis', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Muhamad Aripin', '-', 'muhamad.aripin@sucofindo.co.id', 'Aktif', '2025-11-04 19:54:21', '2025-11-04 19:54:21'),
('KLN', 'Unit Pelayanan Kelanis', 'PV3C+GJQ, Rangga Ilung, Kec. Jenamas, Kabupaten Barito Selatan, Kalimantan Tengah 73763', 'Pidekso Kusumadatu', '-', 'pidekso.kusumadatu@sucofindo.co.id', 'Aktif', '2025-11-04 19:34:50', '2025-11-04 19:34:50'),
('LBB', 'Lab Batubara Cabang Banjarmasin', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Noorpita Kifliah', '-', 'noorpita.kipliah@sucofindo.co.id', 'Aktif', '2025-11-04 22:11:29', '2025-11-04 22:11:29'),
('MRB', 'Bidang Inspeksi Mineral Batu Bara', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Sony Hadi Ismanto Siagian', '-', 'sony.hadi@sucofindo.co.id', 'Aktif', '2025-11-04 19:51:43', '2025-11-04 19:51:43'),
('MRN', 'Marine Cabang Banjarmasin', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Sony Hadi Ismanto Siagian', '-', 'sony.hadi@sucofindo.co.id', 'Aktif', '2025-11-04 22:04:04', '2025-11-04 22:04:04'),
('PDO', 'Bidang Penjulan dan Operasi', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Muhammad Hidayat', '-', 'muhammad.hidayat@sucofindo.co.id', 'Aktif', '2025-11-04 21:38:53', '2025-11-04 21:38:53'),
('PGJ', 'Bidang Inspeksi Pengujian', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Dewi Mindasari', '-', 'dewi.mindasari@sucofindo.co.id', 'Aktif', '2025-11-04 21:36:53', '2025-11-04 21:36:53'),
('PRP', 'Preparasi Cabang Banjarmason', 'Jl. A.Yani Km 18.2 No 238, Kayu Bawang, Kec. Landasan Ulin, Kabupaten Banjar, Kalimantan Selatan 70722', 'Bambang Suntiabudi', '-', 'bambang.suntiabudi@sucofindo.co.id', 'Aktif', '2025-11-04 22:08:37', '2025-11-04 22:08:37'),
('PUT', 'Unit Pelayanan Sungai Putting', 'Jl. H. M. Yunus RT.04 Desa Bantuil, Kec. Cerbon Kab. Barito Kuala Prov. Kalimantan Selatan', 'Rizky Rahmatullah', '-', 'rizky.rahmatullah@sucofindo.co.id', 'Aktif', '2025-11-04 19:43:17', '2025-11-04 19:43:17'),
('SMP', 'Unit Pelayanan Sampit', 'FX74+HW7, Sawahan, Kec. Mentawa Baru Ketapang, Kabupaten Kotawaringin Timur, Kalimantan Tengah 74312', 'Fajar Hariadi', '-', 'fajar.hariadi@sucofindo.co.id', 'Aktif', '2025-11-04 19:48:24', '2025-11-04 19:48:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('super_admin','unit_viewer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_id` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `unit_id`, `status`, `created_at`, `updated_at`, `email`) VALUES
(5, 'admin', '$2y$12$3sUlZWh3ziCdR9TqOt0sj.7IXFzv0xpGTsTI9qVZE5JxlhFF50V/y', 'super_admin', 'BJM', 'Aktif', '2025-11-05 07:00:19', '2025-11-05 07:00:19', 'wiroso.dadi@sucofindo.co.id'),
(6, 'adminbjm', '$2y$12$EcKwUEI31JljNyZ42VVz8ObePIBS6TxmcqnGkSw9icTrI7hcXlLXe', 'super_admin', 'BJM', 'Aktif', '2025-11-04 23:03:31', '2025-11-04 23:03:31', 'admin.bjm@sucofindo.co.id');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `lembaga_kalibrasi`
--
ALTER TABLE `lembaga_kalibrasi`
  ADD PRIMARY KEY (`lembaga_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mon_peralatan`
--
ALTER TABLE `mon_peralatan`
  ADD PRIMARY KEY (`id_mon`),
  ADD KEY `mon_peralatan_barang_id_foreign` (`barang_id`),
  ADD KEY `mon_peralatan_unit_id_foreign` (`unit_id`),
  ADD KEY `mon_peralatan_lembaga_id_foreign` (`lembaga_id`);

--
-- Indexes for table `unit_kerja_pemilik`
--
ALTER TABLE `unit_kerja_pemilik`
  ADD PRIMARY KEY (`unit_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_unit_id_foreign` (`unit_id`);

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mon_peralatan`
--
ALTER TABLE `mon_peralatan`
  MODIFY `id_mon` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mon_peralatan`
--
ALTER TABLE `mon_peralatan`
  ADD CONSTRAINT `mon_peralatan_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id_barang`) ON DELETE SET NULL,
  ADD CONSTRAINT `mon_peralatan_lembaga_id_foreign` FOREIGN KEY (`lembaga_id`) REFERENCES `lembaga_kalibrasi` (`lembaga_id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `mon_peralatan_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `unit_kerja_pemilik` (`unit_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `unit_kerja_pemilik` (`unit_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
