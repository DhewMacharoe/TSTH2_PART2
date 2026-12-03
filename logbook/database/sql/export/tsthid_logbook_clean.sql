-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 03 Des 2026 pada 21.58
-- Versi server: 10.11.20-MariaDB-cll-lve
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `tsthid_logbook`
--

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
('logbook-karyawan-cache-kadivadministrasi@gmail.com|127.0.0.1', 'i:1;', 1795947886),
('logbook-karyawan-cache-kadivadministrasi@gmail.com|127.0.0.1:timer', 'i:1795947886;', 1795947886),
('logbook-karyawan-cache-pimpinan_ai_emp_v5_43_ee226814978c2bb43ab0de433b9ba10f', 'a:6:{s:8:\"employee\";a:4:{s:2:\"id\";i:43;s:4:\"name\";s:26:\"Abdon Marusaha Lumban Gaol\";s:5:\"email\";s:15:\"abdon@gmail.com\";s:8:\"division\";s:10:\"Hilirisasi\";}s:8:\"progress\";a:8:{s:8:\"has_data\";b:0;s:6:\"actual\";i:0;s:6:\"target\";d:0;s:3:\"gap\";d:0;s:8:\"gap_text\";s:18:\"Data belum lengkap\";s:6:\"status\";s:14:\"Belum Ada Task\";s:10:\"task_count\";i:0;s:13:\"progress_text\";s:77:\"Data progres atau target belum lengkap (Belum ada pekerjaan yang ditugaskan).\";}s:5:\"tasks\";a:0:{}s:6:\"report\";a:5:{s:4:\"nama\";s:26:\"Abdon Marusaha Lumban Gaol\";s:6:\"divisi\";s:10:\"Hilirisasi\";s:11:\"sub_targets\";a:1:{i:0;s:21:\"Belum ada sub target.\";}s:8:\"kegiatan\";a:3:{i:0;s:14:\"pengawasan HOK\";i:1;s:17:\"perbaikan traktor\";i:2;s:18:\"buat bedengan cabe\";}s:7:\"kendala\";a:1:{i:0;s:18:\"Tidak ada kendala.\";}}s:7:\"summary\";s:206:\"nama : Abdon Marusaha Lumban Gaol\ndivisi : Hilirisasi\nsub target : - Belum ada sub target.\nkegiatan yg dilakukan : \n- pengawasan HOK\n- perbaikan traktor\n- buat bedengan cabe\n\nkendala : \n- Tidak ada kendala.\";s:6:\"source\";a:3:{s:11:\"total_tasks\";i:0;s:14:\"total_logbooks\";i:20;s:6:\"period\";s:25:\"01 Nov 2026 - 30 Nov 2026\";}}', 1796024760),
('logbook-karyawan-cache-samuelsinambela0910@gmail.com|36.93.131.74', 'i:1;', 1796290227),
('logbook-karyawan-cache-samuelsinambela0910@gmail.com|36.93.131.74:timer', 'i:1796290227;', 1796290227);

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
-- Struktur dari tabel `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logbook_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'General Affair', '2026-09-18 03:36:50', '2026-09-18 03:36:50'),
(2, 'Riset dan Inovasi TSTH2', '2026-09-18 03:36:50', '2026-09-18 03:36:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `divisions`
--

INSERT INTO `divisions` (`id`, `department_id`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'Operasional', '2026-09-18 03:36:50', '2026-09-18 03:36:50'),
(2, 1, 'Administrasi', '2026-09-18 03:36:51', '2026-09-18 03:36:51'),
(3, 2, 'GH/SH', '2026-09-18 03:36:51', '2026-09-18 03:36:51'),
(4, 2, 'Genomic', '2026-09-18 03:36:51', '2026-09-18 03:36:51'),
(5, 2, 'Hilirisasi', '2026-09-18 03:36:51', '2026-09-18 03:36:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
-- Struktur dari tabel `logbooks`
--

CREATE TABLE `logbooks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `task_id` bigint(20) UNSIGNED DEFAULT NULL,
  `logbook_type` varchar(255) NOT NULL DEFAULT 'assigned',
  `date` datetime NOT NULL,
  `activity` text NOT NULL,
  `ai_summary` text DEFAULT NULL,
  `obstacle` text DEFAULT NULL,
  `documentation` text DEFAULT NULL,
  `documentation_image` varchar(255) DEFAULT NULL,
  `documentation_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documentation_images`)),
  `documentation_link` varchar(2048) DEFAULT NULL,
  `documentation_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documentation_links`)),
  `next_plan` text DEFAULT NULL,
  `status` enum('pending','revision','approved','reviewed') NOT NULL DEFAULT 'pending',
  `progress` tinyint(3) UNSIGNED DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `logbooks`
--

INSERT INTO `logbooks` (`id`, `user_id`, `task_id`, `logbook_type`, `date`, `activity`, `ai_summary`, `obstacle`, `documentation`, `documentation_image`, `documentation_images`, `documentation_link`, `documentation_links`, `next_plan`, `status`, `progress`, `reviewed_by`, `reviewed_at`, `review_note`, `created_at`, `updated_at`) VALUES
(177, 60, 69, 'assigned', '2026-09-01 09:55:00', 'Mengidentifikasi kebutuhan alat dan bahan operasional.', NULL, 'Data kebutuhan belum lengkap', NULL, NULL, NULL, NULL, NULL, 'Mengumpulkan data dari bagian terkait.', 'approved', 10, 57, '2026-10-20 20:07:13', NULL, '2026-10-20 19:56:10', '2026-10-20 20:07:13'),
(178, 60, 69, 'assigned', '2026-09-03 09:56:00', 'Mendata fasilitas dan peralatan yang tersedia.', NULL, 'Beberapa data inventaris belum diperbarui.', NULL, NULL, NULL, NULL, NULL, 'Memeriksa ulang data inventaris.', 'approved', 30, 57, '2026-10-20 20:07:21', NULL, '2026-10-20 19:56:53', '2026-10-20 20:07:21'),
(180, 60, 69, 'assigned', '2026-09-05 09:57:00', 'Membandingkan kebutuhan dengan ketersediaan alat.', NULL, 'Ada informasi ketersediaan yang belum terkonfirmasi.', NULL, NULL, NULL, NULL, NULL, 'Mengonfirmasi kondisi alat kepada petugas.', 'approved', 60, 57, '2026-10-20 20:07:29', NULL, '2026-10-20 19:57:48', '2026-10-20 20:07:29'),
(181, 60, 69, 'assigned', '2026-09-07 09:57:00', 'Menyelesaikan rekapitulasi kebutuhan operasional.', NULL, 'Tidak ada kendala berarti.', NULL, NULL, NULL, NULL, NULL, 'Menyerahkan rekap kepada Kepala Divisi.', 'pending', 100, NULL, NULL, NULL, '2026-10-20 19:58:33', '2026-10-20 19:58:33'),
(182, 58, 70, 'assigned', '2026-09-08 09:58:00', 'Memeriksa kondisi fasilitas dan peralatan.', NULL, 'Beberapa fasilitas perlu diperiksa lebih lanjut.', NULL, NULL, NULL, NULL, NULL, 'Membuat daftar fasilitas yang perlu ditindaklanjuti.', 'approved', 10, 57, '2026-10-20 20:07:39', NULL, '2026-10-20 19:59:31', '2026-10-20 20:07:39'),
(183, 58, 70, 'assigned', '2026-09-10 09:59:00', 'Menyiapkan peralatan sesuai kebutuhan kegiatan.', NULL, 'Penempatan beberapa peralatan belum sesuai.', NULL, NULL, NULL, NULL, NULL, 'Menata ulang peralatan.', 'approved', 35, 57, '2026-10-20 20:10:46', NULL, '2026-10-20 20:00:05', '2026-10-20 20:10:46'),
(184, 58, 70, 'assigned', '2026-09-12 10:00:00', 'Memeriksa kesiapan fasilitas dan kelengkapan alat.', NULL, 'Ada peralatan yang belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Berkoordinasi untuk memenuhi kebutuhan.', 'approved', 70, 57, '2026-10-20 20:07:47', NULL, '2026-10-20 20:00:45', '2026-10-20 20:07:47'),
(185, 58, 70, 'assigned', '2026-09-14 10:00:00', 'Menyelesaikan pemeriksaan kesiapan operasional.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Melaporkan hasil persiapan kepada Kepala Divisi.', 'pending', 100, NULL, NULL, NULL, '2026-10-20 20:01:11', '2026-10-20 20:01:11'),
(186, 59, 71, 'assigned', '2026-09-15 10:01:00', 'Memeriksa rencana pelaksanaan dan indikator kegiatan.', NULL, 'Informasi jadwal belum lengkap.', NULL, NULL, NULL, NULL, NULL, 'Mengonfirmasi jadwal pelaksanaan.', 'approved', 10, 57, '2026-10-20 20:08:04', NULL, '2026-10-20 20:02:16', '2026-10-20 20:08:04'),
(187, 59, 71, 'assigned', '2026-09-17 10:02:00', 'Mencatat perkembangan kegiatan operasional.', NULL, 'Beberapa informasi pelaksanaan belum diterima.', NULL, NULL, NULL, NULL, NULL, 'Meminta pembaruan dari petugas terkait.', 'approved', 35, 57, '2026-10-20 20:08:11', NULL, '2026-10-20 20:02:48', '2026-10-20 20:08:11'),
(188, 59, 71, 'assigned', '2026-09-19 10:02:00', 'Mendokumentasikan hasil pemantauan dan kendala.', NULL, 'Dokumentasi dari beberapa kegiatan belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi dokumentasi.', 'approved', 70, 57, '2026-10-20 20:08:18', NULL, '2026-10-20 20:03:18', '2026-10-20 20:08:18'),
(189, 59, 71, 'assigned', '2026-09-21 10:03:00', 'Menyelesaikan rekapitulasi hasil monitoring.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan hasil monitoring kepada Kepala Divisi.', 'pending', 100, NULL, NULL, NULL, '2026-10-20 20:03:38', '2026-10-20 20:03:38'),
(190, 60, 72, 'assigned', '2026-09-22 10:04:00', 'Mengumpulkan data hasil pelaksanaan operasional.', NULL, 'Data dari beberapa kegiatan belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Meminta data yang belum terkumpul.', 'approved', 10, 57, '2026-10-20 20:08:28', NULL, '2026-10-20 20:04:31', '2026-10-20 20:08:28'),
(191, 60, 72, 'assigned', '2026-09-24 10:04:00', 'Mengelompokkan data berdasarkan jenis kegiatan.', NULL, 'Format data belum seragam.', NULL, NULL, NULL, NULL, NULL, 'Menyeragamkan format rekapitulasi.', 'approved', 30, 57, '2026-10-20 20:08:37', NULL, '2026-10-20 20:05:11', '2026-10-20 20:08:37'),
(192, 60, 72, 'assigned', '2026-09-26 10:05:00', 'Menyusun bagian awal laporan operasional.', NULL, 'Beberapa informasi masih perlu diverifikasi.', NULL, NULL, NULL, NULL, NULL, 'Memeriksa kembali data pendukung.', 'approved', 55, 57, '2026-10-20 20:08:43', NULL, '2026-10-20 20:05:47', '2026-10-20 20:08:43'),
(193, 60, 72, 'assigned', '2026-09-28 10:05:00', 'Memeriksa dan memperbaiki isi laporan.', NULL, 'Terdapat beberapa bagian yang perlu dilengkapi.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi bagian laporan yang kurang.', 'approved', 80, 57, '2026-10-20 20:08:49', NULL, '2026-10-20 20:06:21', '2026-10-20 20:08:49'),
(194, 60, 72, 'assigned', '2026-09-30 10:06:00', 'Menyelesaikan laporan operasional dan menyerahkannya.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menindaklanjuti masukan jika ada.', 'approved', 100, 57, '2026-10-20 20:08:57', NULL, '2026-10-20 20:06:47', '2026-10-20 20:08:57'),
(204, 52, 76, 'assigned', '2026-09-01 10:28:00', 'Mengumpulkan daftar sampel dan informasi identitas yang tersedia.', NULL, 'Beberapa informasi sampel belum lengkap.', NULL, NULL, NULL, NULL, NULL, 'Beberapa informasi sampel belum lengkap.', 'approved', 10, 46, '2026-10-20 20:38:35', NULL, '2026-10-20 20:29:00', '2026-10-20 20:38:35'),
(205, 52, 76, 'assigned', '2026-09-03 10:29:00', 'Mengelompokkan sampel berdasarkan data identitasnya.', NULL, 'Terdapat data yang perlu diperiksa ulang.', NULL, NULL, NULL, NULL, NULL, 'Memverifikasi data sampel', 'approved', 35, 46, '2026-10-20 20:38:42', NULL, '2026-10-20 20:29:33', '2026-10-20 20:38:42'),
(206, 52, 76, 'assigned', '2026-09-05 10:29:00', 'Memeriksa kelengkapan catatan dan dokumentasi sampel.', NULL, 'Beberapa dokumentasi belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi dokumentasi pendukung.', 'approved', 70, 46, '2026-10-20 20:38:49', NULL, '2026-10-20 20:30:10', '2026-10-20 20:38:49'),
(207, 52, 76, 'assigned', '2026-09-07 10:30:00', 'Menyelesaikan rekapitulasi data sampel.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan rekap kepada Kepala Divisi.', 'approved', 100, 46, '2026-10-20 20:38:56', NULL, '2026-10-20 20:31:13', '2026-10-20 20:38:56'),
(208, 52, 78, 'assigned', '2026-09-15 10:31:00', 'Mengumpulkan data hasil kegiatan yang tersedia.', NULL, 'Data dari beberapa sumber belum diterima.', NULL, NULL, NULL, NULL, NULL, 'Mengumpulkan data yang masih kurang.', 'approved', 10, 46, '2026-10-20 20:39:33', NULL, '2026-10-20 20:32:04', '2026-10-20 20:39:33'),
(209, 52, 78, 'assigned', '2026-09-17 10:32:00', 'Mengelompokkan data berdasarkan kategori dan identitas.', NULL, 'Format data belum seragam.', NULL, NULL, NULL, NULL, NULL, 'Menyesuaikan format data.', 'approved', 35, 46, '2026-10-20 20:39:40', NULL, '2026-10-20 20:32:33', '2026-10-20 20:39:40'),
(210, 52, 78, 'assigned', '2026-09-19 10:32:00', 'Memeriksa kelengkapan dan konsistensi data.', NULL, 'Beberapa data memerlukan konfirmasi.', NULL, NULL, NULL, NULL, NULL, 'Melakukan verifikasi data', 'approved', 70, 46, '2026-10-25 18:54:17', NULL, '2026-10-20 20:33:04', '2026-10-25 18:54:17'),
(211, 52, 78, 'assigned', '2026-09-21 10:33:00', 'Menyelesaikan rekapitulasi data kegiatan genomic.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan rekapitulasi untuk ditinjau.', 'pending', 100, NULL, NULL, NULL, '2026-10-20 20:33:34', '2026-10-20 20:33:34'),
(212, 50, 77, 'assigned', '2026-09-08 10:33:00', 'Memeriksa daftar data dan peralatan yang dibutuhkan.', NULL, 'Daftar kebutuhan belum lengkap.', NULL, NULL, NULL, NULL, NULL, 'Meminta informasi tambahan.', 'approved', 10, 46, '2026-10-20 20:39:06', NULL, '2026-10-20 20:34:30', '2026-10-20 20:39:06'),
(213, 50, 77, 'assigned', '2026-09-10 10:34:00', 'Memeriksa kelengkapan data dan dokumentasi pendukung.', NULL, 'Beberapa berkas belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi berkas yang diperlukan.', 'approved', 35, 46, '2026-10-20 20:39:13', NULL, '2026-10-20 20:34:57', '2026-10-20 20:39:13'),
(214, 50, 77, 'assigned', '2026-09-12 10:35:00', 'Memeriksa kesiapan peralatan sesuai daftar kebutuhan.', NULL, 'Beberapa kondisi peralatan perlu dikonfirmasi.', NULL, NULL, NULL, NULL, NULL, 'Melakukan pemeriksaan lanjutan.', 'approved', 70, 46, '2026-10-20 20:39:24', NULL, '2026-10-20 20:35:21', '2026-10-20 20:39:24'),
(215, 50, 77, 'assigned', '2026-09-14 10:35:00', 'Menyelesaikan pemeriksaan kesiapan data dan peralatan.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan hasil pemeriksaan kepada Kepala Divisi.', 'approved', 100, 46, '2026-10-25 18:53:53', NULL, '2026-10-20 20:35:41', '2026-10-25 18:53:53'),
(216, 50, 79, 'assigned', '2026-09-22 10:35:00', 'Mengumpulkan rekapitulasi data dan dokumentasi kegiatan.', NULL, 'Sebagian dokumentasi belum terkumpul.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi dokumentasi.', 'approved', 10, 46, '2026-10-20 20:39:49', NULL, '2026-10-20 20:36:14', '2026-10-20 20:39:49'),
(217, 50, 79, 'assigned', '2026-09-24 10:36:00', 'Menyusun struktur dan bagian awal laporan genomic.', NULL, 'Beberapa informasi perlu diperiksa.', NULL, NULL, NULL, NULL, NULL, 'Memverifikasi informasi pendukung.', 'approved', 30, 46, '2026-10-20 20:39:55', NULL, '2026-10-20 20:36:38', '2026-10-20 20:39:55'),
(218, 50, 79, 'assigned', '2026-09-26 10:36:00', 'Memasukkan data hasil kegiatan ke dalam laporan.', NULL, 'Ada data yang perlu dikonfirmasi kembali.', NULL, NULL, NULL, NULL, NULL, 'Memeriksa ulang data terkait.', 'approved', 50, 46, '2026-10-20 20:40:00', NULL, '2026-10-20 20:37:06', '2026-10-20 20:40:00'),
(219, 50, 79, 'assigned', '2026-09-28 10:37:00', 'Memeriksa kelengkapan laporan dan dokumentasi.', NULL, 'Masih ada bagian yang perlu dilengkapi.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi bagian laporan yang kurang.', 'approved', 80, 46, '2026-10-20 20:40:42', NULL, '2026-10-20 20:37:37', '2026-10-20 20:40:42'),
(220, 50, 79, 'assigned', '2026-09-30 10:37:00', 'Menyelesaikan laporan dan menyerahkannya kepada Kepala Divisi.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menindaklanjuti masukan hasil peninjauan.', 'approved', 100, 46, '2026-11-08 18:58:02', NULL, '2026-10-20 20:37:58', '2026-11-08 18:58:02'),
(221, 53, 80, 'assigned', '2026-09-01 09:10:00', 'Memeriksa kebersihan dan kondisi umum area GH/SH.', NULL, 'Beberapa area belum diperiksa.', NULL, NULL, NULL, NULL, NULL, 'Melanjutkan pemeriksaan seluruh area.', 'approved', 10, 45, '2026-10-21 01:34:40', NULL, '2026-10-21 01:11:22', '2026-10-21 01:34:40'),
(222, 53, 80, 'assigned', '2026-09-03 09:11:00', 'Informasi kondisi beberapa fasilitas belum tercatat.', NULL, 'Informasi kondisi beberapa fasilitas belum tercatat.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi catatan pemeriksaan.', 'approved', 35, 45, '2026-10-21 01:34:46', NULL, '2026-10-21 01:12:11', '2026-10-21 01:34:46'),
(223, 53, 80, 'assigned', '2026-09-05 09:12:00', 'Mendata fasilitas yang membutuhkan perawatan.', NULL, 'Prioritas perawatan belum ditentukan.', NULL, NULL, NULL, NULL, NULL, 'Mengonfirmasi prioritas dengan Kepala Divisi.', 'approved', 70, 45, '2026-10-21 01:34:52', NULL, '2026-10-21 01:12:46', '2026-10-21 01:34:52'),
(224, 53, 80, 'assigned', '2026-09-07 09:12:00', 'Menyelesaikan daftar hasil pemeriksaan GH/SH.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan daftar pemeriksaan.', 'approved', 100, 45, '2026-10-21 01:36:40', NULL, '2026-10-21 01:13:14', '2026-10-21 01:36:40'),
(225, 56, 83, 'assigned', '2026-09-22 09:13:00', 'Mengumpulkan catatan pemeriksaan dan pemeliharaan.', NULL, 'Catatan dari beberapa kegiatan belum terkumpul', NULL, NULL, NULL, NULL, NULL, 'Meminta catatan yang belum tersedia.', 'approved', 10, 45, '2026-10-21 01:35:42', NULL, '2026-10-21 01:14:36', '2026-10-21 01:35:42'),
(226, 56, 83, 'assigned', '2026-09-24 09:14:00', 'Mengelompokkan data kondisi fasilitas dan tanaman.', NULL, 'Format pencatatan berbeda-beda.', NULL, NULL, NULL, NULL, NULL, 'Menyeragamkan format data.', 'approved', 30, 45, '2026-10-21 01:35:48', NULL, '2026-10-21 01:15:12', '2026-10-21 01:35:48'),
(227, 56, 83, 'assigned', '2026-09-26 10:15:00', 'Menyusun draf laporan pemeliharaan GH/SH.', NULL, 'Data pendukung masih perlu diperiksa.', NULL, NULL, NULL, NULL, NULL, 'Memverifikasi data.', 'approved', 55, 45, '2026-10-21 01:35:54', NULL, '2026-10-21 01:15:49', '2026-10-21 01:35:54'),
(228, 56, 83, 'assigned', '2026-09-28 09:15:00', 'Melengkapi laporan dan dokumentasi pendukung.', NULL, 'Beberapa dokumentasi belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi dokumentasi.', 'approved', 80, 45, '2026-10-21 01:36:02', NULL, '2026-10-21 01:25:05', '2026-10-21 01:36:02'),
(229, 56, 83, 'assigned', '2026-09-03 10:25:00', 'Menyelesaikan laporan dan menyerahkannya kepada Kepala Divisi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menindaklanjuti rekomendasi perawatan berikutnya.', 'pending', 100, NULL, NULL, NULL, '2026-10-21 01:25:27', '2026-11-11 19:13:57'),
(230, 55, 82, 'assigned', '2026-09-15 10:25:00', 'Mengamati kondisi tanaman dan mencatat kondisi awal.', NULL, 'Catatan kondisi awal belum lengkap.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi data pemantauan.', 'approved', 10, 45, '2026-10-21 01:35:23', NULL, '2026-10-21 01:26:40', '2026-10-21 01:35:23'),
(231, 55, 82, 'assigned', '2026-09-17 10:26:00', 'Mencatat perkembangan tanaman pada area pemantauan.', NULL, 'Beberapa catatan perlu dikonfirmasi.', NULL, NULL, NULL, NULL, NULL, 'Melakukan pemeriksaan ulang.', 'approved', 35, 45, '2026-10-21 01:35:31', NULL, '2026-10-21 01:27:37', '2026-10-21 01:35:31'),
(232, 55, 82, 'assigned', '2026-09-19 09:27:00', 'Membandingkan catatan perkembangan tanaman.', NULL, 'Dokumentasi pada beberapa area belum tersedia.', NULL, NULL, NULL, NULL, NULL, 'Melengkapi dokumentasi.', 'approved', 70, 45, '2026-10-21 01:35:37', NULL, '2026-10-21 01:28:08', '2026-10-21 01:35:37'),
(233, 55, 82, 'assigned', '2026-09-21 09:28:00', 'Menyelesaikan rekapitulasi hasil monitoring tanaman.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyerahkan hasil monitoring.', 'approved', 100, 45, '2026-10-21 01:36:46', NULL, '2026-10-21 01:31:16', '2026-10-21 01:36:46'),
(234, 44, 81, 'assigned', '2026-09-08 10:31:00', 'Memeriksa kebutuhan pemeliharaan tanaman dan fasilitas.', NULL, 'Beberapa kebutuhan pemeliharaan belum teridentifikasi.', NULL, NULL, NULL, NULL, NULL, 'Melakukan pemeriksaan lanjutan.', 'approved', 10, 45, '2026-10-21 01:35:00', NULL, '2026-10-21 01:32:15', '2026-10-21 01:35:00'),
(235, 44, 81, 'assigned', '2026-09-10 10:32:00', 'Melaksanakan pemeliharaan rutin sesuai kebutuhan.', NULL, 'Sebagian kegiatan membutuhkan waktu tambahan.', NULL, NULL, NULL, NULL, NULL, 'Melanjutkan pemeliharaan.', 'approved', 35, 45, '2026-10-21 01:35:07', NULL, '2026-10-21 01:32:43', '2026-10-21 01:35:07'),
(236, 44, 81, 'assigned', '2026-09-12 10:32:00', 'Memeriksa kembali kondisi fasilitas dan tanaman.', NULL, 'Ada bagian yang perlu diperiksa ulang.', NULL, NULL, NULL, NULL, NULL, 'Melakukan perawatan lanjutan.', 'approved', 70, 45, '2026-10-21 01:35:14', NULL, '2026-10-21 01:33:17', '2026-10-21 01:35:14'),
(237, 44, 81, 'assigned', '2026-09-14 10:33:00', 'Menyelesaikan kegiatan pemeliharaan yang direncanakan.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Menyusun catatan hasil pemeliharaan.', 'pending', 100, NULL, NULL, NULL, '2026-10-21 01:33:51', '2026-10-21 01:33:51'),
(238, 43, NULL, 'independent', '2026-09-01 19:10:00', 'bajak lahan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:40:38', NULL, '2026-10-27 21:19:29', '2026-10-27 21:40:38'),
(239, 43, NULL, 'independent', '2026-09-02 06:59:00', 'bajak lahan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:40:44', NULL, '2026-10-27 21:20:20', '2026-10-27 21:40:44'),
(240, 43, NULL, 'independent', '2026-09-04 16:31:00', 'perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:40:50', NULL, '2026-10-27 21:29:35', '2026-10-27 21:40:50'),
(241, 43, NULL, 'independent', '2026-09-07 08:34:00', 'rotary lahan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:40:56', NULL, '2026-10-27 21:30:12', '2026-10-27 21:40:56'),
(242, 43, NULL, 'independent', '2026-09-14 10:14:00', 'Bajak Lahan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:04', NULL, '2026-10-27 21:31:10', '2026-10-27 21:41:04'),
(243, 43, NULL, 'independent', '2026-09-15 10:14:00', 'rotary lahan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:09', NULL, '2026-10-27 21:31:44', '2026-10-27 21:41:09'),
(244, 43, NULL, 'independent', '2026-09-17 13:30:00', 'perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:20', NULL, '2026-10-27 21:32:24', '2026-10-27 21:41:20'),
(245, 43, NULL, 'independent', '2026-09-17 10:09:00', 'buat bedengan lahan cabe', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:14', NULL, '2026-10-27 21:33:11', '2026-10-27 21:41:14'),
(246, 43, NULL, 'independent', '2026-09-18 09:20:00', 'buat bedengan lahan cabe', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:26', NULL, '2026-10-27 21:33:53', '2026-10-27 21:41:26'),
(247, 43, NULL, 'independent', '2026-09-21 14:36:00', 'Perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:32', NULL, '2026-10-27 21:34:39', '2026-10-27 21:41:32'),
(248, 43, NULL, 'independent', '2026-09-21 15:34:00', 'perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:39', NULL, '2026-10-27 21:35:08', '2026-10-27 21:41:39'),
(249, 43, NULL, 'independent', '2026-09-23 10:35:00', 'perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:45', NULL, '2026-10-27 21:35:57', '2026-10-27 21:41:45'),
(250, 43, NULL, 'independent', '2026-09-28 15:36:00', 'pengawasan HOK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:50', NULL, '2026-10-27 21:36:37', '2026-10-27 21:41:50'),
(251, 43, NULL, 'independent', '2026-09-30 10:36:00', 'buat bedengan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:41:55', NULL, '2026-10-27 21:37:12', '2026-10-27 21:41:55'),
(252, 43, NULL, 'independent', '2026-10-01 14:37:00', 'buat bedengan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:00', NULL, '2026-10-27 21:37:36', '2026-10-27 21:42:00'),
(253, 43, NULL, 'independent', '2026-10-02 10:37:00', 'buat bedengan cabe', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:05', NULL, '2026-10-27 21:38:13', '2026-10-27 21:42:05'),
(254, 43, NULL, 'independent', '2026-10-05 09:38:00', 'perbaikan traktor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:09', NULL, '2026-10-27 21:38:40', '2026-10-27 21:42:09'),
(255, 43, NULL, 'independent', '2026-10-07 14:38:00', 'pengawasan HOK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:14', NULL, '2026-10-27 21:39:11', '2026-10-27 21:42:14'),
(256, 43, NULL, 'independent', '2026-10-08 18:39:00', 'pengawasan HOK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:19', NULL, '2026-10-27 21:39:44', '2026-10-27 21:42:19'),
(257, 43, NULL, 'independent', '2026-10-09 10:39:00', 'pengawasan HOK', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 49, '2026-10-27 21:42:24', NULL, '2026-10-27 21:40:24', '2026-10-27 21:42:24'),
(264, 53, NULL, 'independent', '2026-09-01 09:41:00', 'Pemiliharaan perbayakan bawang Putih \r\nPerawatan tanaman perbanyakan bawang putih melalui penyiraman dan penyemprotan dengan bahan (Dethine 2grm/l, antracol 1ml/l, KNO3 Merah 1grm/l, perekat 2ml/l) pertumbuhan tanaman merata dan bagus', NULL, NULL, NULL, 'logbook-documentation/Oxm7jSMJxie5GLSYRHKzHi62wubc0RBLmb9iInXY.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:05', NULL, '2026-11-08 19:11:13', '2026-11-08 19:57:05'),
(265, 53, NULL, 'independent', '2026-09-14 14:50:00', 'Sortir bebit bawang merah\r\nMelakukan penyortiran bibit bawang merah bima berebes untuk produksi TSS. Total siung 500 siung', NULL, NULL, NULL, 'logbook-documentation/kaM5nOLYc5CiyGDjqy0pRuVqcvRP34CEpNHlFdyH.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:22', NULL, '2026-11-08 19:12:19', '2026-11-08 19:58:22'),
(266, 53, NULL, 'independent', '2026-09-14 14:53:00', 'Pendampingan balai sertivikasi benih\r\nMelengkapi administrasi permohonan pemurnian benih dan mendampingi BPSB pemeriksaan vegetatif bawang putih sangga sembalun dan tawang mangu', NULL, NULL, NULL, 'logbook-documentation/KFCLdMmq5rDTrlBA2A09Yu7q0dgcSmnjavL3r6og.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:29', NULL, '2026-11-08 19:13:42', '2026-11-08 19:58:29'),
(267, 53, NULL, 'independent', '2026-09-15 14:55:00', 'LPJ Kegiatan bawang merah\r\nRekapitulasi penggunaan HOK  kegiatan bawang merah periode Mei - Agustus', NULL, NULL, NULL, 'logbook-documentation/7hjCBl22wK3mfR0Ap4jDL93mH1UyZBzkGjnsqI9r.png', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:36', NULL, '2026-11-08 19:14:37', '2026-11-08 19:58:36'),
(268, 53, NULL, 'independent', '2026-09-11 15:09:00', 'Persiapan Media tanam TSS\r\nMemberikan arahan pekerjaan dan mengawasi pekerjaan persiapan media tanam TSS, total polibag yang di isi media tanam sebanyak 500 polibag', NULL, NULL, NULL, 'logbook-documentation/CGifmMJltuYnzUcrDRXI1XRfn0f4mP4tXt8i0XcX.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:12', NULL, '2026-11-08 19:16:10', '2026-11-08 19:58:12'),
(269, 53, NULL, 'independent', '2026-09-11 09:16:00', 'Perawatan Bawang putih\r\nMemberikan arahan pekerjaan  HOK dan melakukan pengawasan perawatan  keanekaragaman bawang putih  melalui penyemprotan dethine 2grm/l air, curakron 2ml/ l air, KNO3 mERAH 2GRM/ l air dan pemupukan susulan 2 dengan dosis urea 0,5 kg dan NPK 0,6 kg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:05', NULL, '2026-11-08 19:17:17', '2026-11-08 19:58:05'),
(270, 53, NULL, 'independent', '2026-09-10 15:15:00', 'Pembuatan tanda/ lebel blok lahan bawang putih\r\npembuatan penanda atau pelebelan blok lahan bawang putih', NULL, NULL, NULL, 'logbook-documentation/66VAynbAsPsQxuZsSzQXqBA3CfJkJmGWoPjlwNSl.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:58', NULL, '2026-11-08 19:18:13', '2026-11-08 19:57:58'),
(271, 53, NULL, 'independent', '2026-09-09 15:31:00', 'Persiapan media tanam TSS \r\nMemberikan arahan pekerjaan HOK dan melakukan pengawasan  pekerjaan pencampuran media tan sekam 300 kg, humus 650 kg dan kohe ayam 900 kg di aduk secara merata dan disiram laruta EM4 sebagai dekomposer', NULL, NULL, NULL, 'logbook-documentation/iquDGiL9kL0vfJjSK3JJpuMgHfdUzRgEwgpGcuov.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:49', NULL, '2026-11-08 19:19:06', '2026-11-08 19:57:49'),
(272, 53, NULL, 'independent', '2026-09-08 15:50:00', 'Pembersihan lahan TSS\r\nMemberikan arahan pekerjaan HOK dan pengawasan pekerjaan pembersihan lahan TSS bawang merah', NULL, NULL, NULL, 'logbook-documentation/96ZPNOvSeHaSIyaGBzu60exB6nhmUQCjzaWXFqDC.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:31', NULL, '2026-11-08 19:20:32', '2026-11-08 19:57:31'),
(273, 53, NULL, 'independent', '2026-09-08 15:51:00', 'Penjemputan pupuk kandang\r\nPenjemputan pupuk kandang ke roberkat sebanyak 60 karung', NULL, NULL, NULL, 'logbook-documentation/Z1a4PGpQVBOlKojcK4o1QWmmmyd9GHyfYaA2egsa.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:41', NULL, '2026-11-08 19:26:32', '2026-11-08 19:57:41'),
(274, 53, NULL, 'independent', '2026-09-07 15:53:00', 'Pengendalian hama penyakit bawang putih\r\nPengendalian hama penyakit bawang putih dengan bahan dethine 2 grm/ l air, curakron 2ml/ l air, perekat 2ml/l air', NULL, NULL, NULL, 'logbook-documentation/6tRN9Rn0d5NZWVBkgXlCS7XgifYwLOeSRmSPLPCt.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:23', NULL, '2026-11-08 19:27:25', '2026-11-08 19:57:23'),
(275, 53, NULL, 'independent', '2026-09-04 16:14:00', 'monitoring bawang putih\r\nmonitoring kanekaraman  bawang putih , berdasarkan pengamatan varietas kating tersaring penyakit fusarium, tanaman menguning dan layu dan pangkal batang busuk', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:57:14', NULL, '2026-11-08 19:29:13', '2026-11-08 19:57:14'),
(276, 53, NULL, 'independent', '2026-09-16 09:32:00', 'Penanaman bawang merah TSS\r\nPenanaman bawang merah bima brebes untuk tujuan produksi TSS sebanyak 450 lobang tanam dengan 1 sing/ polibag sebelum penanaman dilakukan perendaman BAP sebanyak 5ml/l air selama 1 jam kemudian ditiriskan setelah itu dilakukan perlakuan fungisida dengan menaburkan fungisida ke benih ke mudian di campur dan dibiarkan selama 3 jam sebelum penanaman', NULL, NULL, NULL, 'logbook-documentation/YAIonm16TjzlDH5t1axxAia2UlDnWccEt9fG71dV.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:45', NULL, '2026-11-08 19:30:32', '2026-11-08 19:58:45'),
(277, 53, NULL, 'independent', '2026-09-16 09:39:00', 'Pemeliharaan koleksi bawang putih\r\nPemeliharaan koleksi bawang putih (Lumbu hijau, lumbu kuning, Tawang mangu, Sangga sembalun dan kating) melalui pembersihan gulma dan penambahan pupuk organi ke setiap lobang tanam untuk membantu ketersedian hara organik bagi tanaman', NULL, NULL, NULL, 'logbook-documentation/R9usuFCXmLYyIWQGdfm63zrm9PiIeghdNYGaKNty.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:58:52', NULL, '2026-11-08 19:31:49', '2026-11-08 19:58:52'),
(278, 53, NULL, 'independent', '2026-09-30 14:17:00', 'Penanaman Kolokesi bawang merah\r\n\"1. Koleksi yang diperbanyak sebanyak 15 Varietas diantaranya : Violetta 3,Kramat 1,Pancasona, Kramat 2,Mentes, Trisula,SS. Sakato, Kuning-bi,Violetta 2, Sebrani, Katumi, Lokal Bakkara, Bima Brebes, Maja, Batu Ijo\r\n2. Setiap varietas ditanam 3 ulangan dan populasi  tanam per  varietas per ulangan disesuaikan dengan jumlah bibit  setiap Varietas\"', NULL, NULL, NULL, 'logbook-documentation/bTt2TaZVmgd1AcKQn8lZizkD1vsavpZPHc1BoLxb.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:38', NULL, '2026-11-08 19:32:52', '2026-11-08 19:56:38'),
(279, 53, NULL, 'independent', '2026-09-29 14:18:00', 'Penanaman koleksi bawang merah\r\n\"1. Koleksi yang diperbanyak sebanyak 15 Varietas diantaranya : Violetta 3,Kramat 1,Pancasona, Kramat 2,Mentes, Trisula,SS. Sakato, Kuning-bi,Violetta 2, Sebrani, Katumi, Lokal Bakkara, Bima Brebes, Maja, Batu Ijo\r\n2. Setiap varietas ditanam 3 ulangan dan populasi  tanam per  varietas per ulangan disesuaikan dengan jumlah bibit  setiap Varietas \r\n\"', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:47', NULL, '2026-11-08 19:33:36', '2026-11-08 19:56:47'),
(280, 53, NULL, 'independent', '2026-09-28 14:23:00', 'penyortiran benih bawang putih \r\nPenyortiran benih bawang putih varietas sangga sembalun, lumbu hijau dan lumbu putih', NULL, NULL, NULL, 'logbook-documentation/5yDvQYOXeDnSsycSqmzBTnD1n1cHAJ3Ovk75NY9a.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:59:00', NULL, '2026-11-08 19:36:28', '2026-11-08 19:59:00'),
(281, 53, NULL, 'independent', '2026-10-01 11:08:00', 'Pengajuan Bulanan\r\nmembuat pengajuan bulanan kegiatan bawang merah dan bawang putih', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1q214fztY1Lyq2qN6Hskar12P7KB7Mly5/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:29', NULL, '2026-11-08 19:38:10', '2026-11-08 19:56:29'),
(282, 53, NULL, 'independent', '2026-10-02 11:10:00', 'Pengajuan upah HOK\r\nPengajuan upah HOK Kegiatan bawang periode  28 september - 02  oktober 2026', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1bW8OO1EvSwWZVn9w2u2CQ0VyUtBKajJ1/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:22', NULL, '2026-11-08 19:39:52', '2026-11-08 19:56:22'),
(283, 53, NULL, 'independent', '2026-10-05 11:17:00', 'Monitoring pertumbuhan bawang  putih\r\n Monitoring pertumbuhan bawang merah varietas lumbu kuning, lumbu hijau, tawang mangu, sangga sembalun. saat ini tanaman 55 HST  dan serangan hama penyakit masih terkendali', NULL, NULL, NULL, 'logbook-documentation/MjuoRDjwg4Y1GzksieEusLs23Ryn9wTLvoP02o9J.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:12', NULL, '2026-11-08 19:40:53', '2026-11-08 19:56:12'),
(284, 53, NULL, 'independent', '2026-10-13 09:41:00', 'Monitoring Pertumbuhan Bawang Merah untuk Produksi TSS dan Lebah Penyerbuk\r\nPertumbuhan tanaman bawang merah perlu dipantau dan tanaman sudah memerlukan penyiangan untuk mengendalikan gulma. Sementara itu, lebah penyerbuk terpantau aktif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:13', NULL, '2026-11-08 19:42:24', '2026-11-08 19:55:13'),
(285, 53, NULL, 'independent', '2026-10-06 11:32:00', 'Mengerjakan LPJ Bawang merah\r\nMenyusun dan melengkapi Laporan Pertanggungjawaban (LPJ)  periode September kegiatan bawang merah, meliputi rekapitulasi pelaksanaan kegiatan, penggunaan anggaran, serta kelengkapan dokumen pendukung.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1OQFFbOazHXolfxL0GQAmpyW4HJ69Js52/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:56:02', NULL, '2026-11-08 19:43:27', '2026-11-08 19:56:02'),
(286, 53, NULL, 'independent', '2026-10-07 10:43:00', 'Perawatan perbanyakan bawang putih\r\nMemberikan arahan pekerjaan HOK dan pengawasan kegiatan perawatan bawang putih meliputi penyiangan gulma dan pengendalian hama penyakit menggunakan fungisida dethine 2grm/l, antracol 1,5ml/l, curakron 1 ml/l disemprotkan secara merata pada tanaman', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:54', NULL, '2026-11-08 19:44:29', '2026-11-08 19:55:54'),
(287, 53, NULL, 'independent', '2026-10-08 13:55:00', 'Perawatan perbanyakan bawang putih \r\nPerawatan tanaman perbanyakan bawang putih melalui penyiraman dan penyemprotan dengan bahan (Dethine 2grm/l, antracol 1ml/l,, perekat 2ml/l, tronton 2ml/l)', NULL, NULL, NULL, 'logbook-documentation/0CTc4PhiBAdN9vCHxcQ2OyLfT055l8wuCOXMj3Is.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:38', NULL, '2026-11-08 19:45:33', '2026-11-08 19:55:38'),
(288, 53, NULL, 'independent', '2026-10-07 14:03:00', 'Perawatan bawang merah TSS\r\n\r\n\"Perawatan bawang merah TSS melalui :\r\n1.  pemupukan susulan menggunakan urea 0,5 KG, NPK, 1 Kg, TSP O,5 kg  dengan sisitim tugal ke 400 polibag tanaman,\r\n2. Penyemprotan fungisida menggunakan fungisida dethine 2grm/l, curacron 1ml/l, perekat 2ml/l filia 2ml/l\r\n3. Pemasangan Naungan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:46', NULL, '2026-11-08 19:46:51', '2026-11-08 19:55:46'),
(289, 53, NULL, 'independent', '2026-10-09 14:10:00', 'pengajuan upah HOK\r\nMenyusun dan mengajukan pembayaran upah HOK (Hari Orang Kerja) berdasarkan rekapitulasi kehadiran dan pelaksanaan pekerjaan tenaga kerja sesuai dengan kegiatan yang telah dilakukan.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/19csjhY4CkkBB3vES1iTejvUmZynEUWgR/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:29', NULL, '2026-11-08 19:48:54', '2026-11-08 19:55:29'),
(290, 53, NULL, 'independent', '2026-10-12 14:32:00', 'Monitoring bawang TSS\r\nMelakukan monitoring pertumbuhan tanaman bawang merah dan bawang putih, meliputi pengamatan kondisi tanaman, pemantauan pertumbuhan, pemeriksaan gulma, serta identifikasi gejala serangan hama dan penyakit sebagai dasar penentuan tindakan pemeliharaan selanjutnya. Berdasarkan pengamatan akan dilakukan pemupukan susulan 2 pda bawang putih dan penyemprotan hama penyakit pada bawang merah daan bawang putih', NULL, NULL, NULL, 'logbook-documentation/mUnr7PkCLVzFPXusU0CnbCku7z6NwGSENzLLzrtV.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:22', NULL, '2026-11-08 19:49:56', '2026-11-08 19:55:22'),
(291, 53, NULL, 'independent', '2026-10-13 16:29:00', 'perawatan bawang merah\r\nMengarahkan dan mengawasi pekerjaan HOK Perawatan bawang merah pengendalian hama penyakit menggunakan fungisida dethine 4grm/l, filia 2ml/l curakron 2ml/ l perekat 2ml /l', NULL, NULL, NULL, 'logbook-documentation/r9mlSkYwzXewUGpmEEX0iGsKePHInj5Juw3oJSCg.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:54:45', NULL, '2026-11-08 19:52:22', '2026-11-08 19:54:45'),
(292, 53, NULL, 'independent', '2026-10-13 09:52:00', 'Pemasangan mulsa bawang merah\r\nPemasangan mulsa bawang merah didalam naungan untuk menekan pertumbuhan gulma', NULL, NULL, NULL, 'logbook-documentation/FlH9eIzhtzroIHzL2A5FyVz435ilvRMs7jNwrgNK.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 19:55:04', NULL, '2026-11-08 19:53:15', '2026-11-08 19:55:04'),
(293, 55, NULL, 'independent', '2026-09-01 13:24:00', 'perawatan tanaman\r\nmenjajir tanaman  cabai agar kokoh dantidak rebah', NULL, NULL, NULL, 'logbook-documentation/LwEymzQ9diKmnyZ0yFGRqMAtjsT396KEkgvS0uN3.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:58:42', NULL, '2026-11-08 20:09:10', '2026-11-08 21:58:42'),
(294, 55, NULL, 'independent', '2026-09-01 13:25:00', 'mengisi data pengamatan\r\nmengisi data karakterisasi tanaman cabai', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1kKmuJAKaPXnQyR7AjoNSMtley73Oleix/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:58:53', NULL, '2026-11-08 20:10:09', '2026-11-08 21:58:53'),
(295, 55, NULL, 'independent', '2026-09-02 13:32:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/nR0xW0RZtFJdnRKqyaanoJO6SkfjWuv8GQcCuhoQ.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:59:27', NULL, '2026-11-08 20:12:25', '2026-11-08 21:59:27'),
(296, 55, NULL, 'independent', '2026-09-02 13:12:00', 'penyiraman\r\nPenyiraman tanaman cabai dilakukan guna untuk  mempertahankan kelembapan media tanam, sehingga mendukung proses pertumbuhan tanaman secara optimal.', NULL, NULL, NULL, 'logbook-documentation/vnab4GOQ01Vg2O0Q8qywTCsIfXz4sq0v0uCrSyyi.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:59:14', NULL, '2026-11-08 20:13:30', '2026-11-08 21:59:14'),
(297, 55, NULL, 'independent', '2026-09-02 13:54:00', 'pemupukan 17 TPR-001 s/d TPR-003\r\nMelakukan pemupukan ke 17 tanaman cabai 119 hst menggunakan , Biofospat, MKP, KCl, KNO₃putih, Subur, dan Cantik sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/45fqWEDP9l4x2pLL05amuZPGX7045ju3fB05p18p.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:59:39', NULL, '2026-11-08 20:15:00', '2026-11-08 21:59:39'),
(298, 55, NULL, 'independent', '2026-09-02 13:56:00', 'pemupukan 13 T P-09 dan TP-010\r\nMelakukan pemupukan ke 13 tanaman cabai 91 hst menggunakan NPK 16-16-16, Biofospat, MKP, KNO₃ Putih,KCL,Cantik,Subur  sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/REWfsxLZ8bBTvhohRGKeACDMmcN5mxn183jOO0In.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:59:54', NULL, '2026-11-08 20:15:48', '2026-11-08 21:59:54'),
(299, 55, NULL, 'independent', '2026-09-02 13:58:00', 'pengamatan\r\nPengamatan tanaman dilakukan untuk mengidentifikasi dan mengevaluasi karakteristik setiap tanaman cabai, sehingga dapat diketahui perbedaan karakter dan potensi masing-masing tanaman.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:00:19', NULL, '2026-11-08 20:16:39', '2026-11-08 22:00:19'),
(300, 55, NULL, 'independent', '2026-09-03 14:02:00', 'pemupukan 14 TP 04-08\r\nMelakukan pemupukan  Ke 14 tanaman cabai 98  hst menggunakan pupuk NPK 16-16-16, Biofospat, MKP, KCl, KNO₃ Putih, Subur sesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan perkembangan generatif tanaman.', NULL, NULL, NULL, 'logbook-documentation/H10FuNf79CuqdtELONpb0T2exVhh0RvWE38Zkb9a.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:00:31', NULL, '2026-11-08 20:17:40', '2026-11-08 22:00:31'),
(301, 55, NULL, 'independent', '2026-09-03 14:05:00', 'pemupukan 10 TP-11-19 \r\nMelakukan pemupukan Ke 10 tanaman cabai 70 hst menggunakan pupuk NPK 16-16-16, Biofospat, KNO₃ Merah,MKP,KCL,Subursesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan vegetatif tanaman.', NULL, NULL, NULL, 'logbook-documentation/NWe4666Yocvytge8kL24ga3l5jAB3avsAakFIiAl.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:00:41', NULL, '2026-11-08 20:19:02', '2026-11-08 22:00:41'),
(302, 55, NULL, 'independent', '2026-09-03 14:15:00', 'penyemprotan\r\nMelakukan penyemprotan insektisida dan fungisida pada tanaman cabai sebagai upaya pencegahan dan pengendalian hama serta penyakit untuk menjaga kesehatan dan pertumbuhan tanaman.', NULL, NULL, NULL, 'logbook-documentation/BRTZbhFUo4zszOhvPr46zQ9fd5fETuOJt8adakhq.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:00:51', NULL, '2026-11-08 20:19:57', '2026-11-08 22:00:51'),
(303, 55, NULL, 'independent', '2026-09-03 14:17:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/avTCCewgy4Pxe20ktZuodEsLM0g7LoHA7xwPW16m.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:01:00', NULL, '2026-11-08 20:20:50', '2026-11-08 22:01:00'),
(304, 55, NULL, 'independent', '2026-09-04 10:20:00', 'pengamatan\r\nPengamatan tanaman dilakukan untuk mengidentifikasi dan mengevaluasi karakteristik setiap tanaman cabai, sehingga dapat diketahui perbedaan karakter dan potensi masing-masing tanaman.', NULL, NULL, NULL, 'logbook-documentation/UtxoKaI3SY0aswJSRkZPhSrDveOpGfIOYxEMVFBh.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:01:36', NULL, '2026-11-08 20:21:25', '2026-11-08 22:01:36'),
(305, 55, NULL, 'independent', '2026-09-03 14:18:00', 'pengamatan\r\nPengamatan tanaman dilakukan untuk mengidentifikasi dan mengevaluasi karakteristik setiap tanaman cabai, sehingga dapat diketahui perbedaan karakter dan potensi masing-masing tanaman.', NULL, NULL, NULL, 'logbook-documentation/reJHQf2c2RPOGa502R86mEFVX4WC360JDKXdbHUG.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:01:21', NULL, '2026-11-08 20:22:53', '2026-11-08 22:01:21'),
(306, 55, NULL, 'independent', '2026-09-04 14:25:00', 'penyiraman\r\nPenyiraman tanaman cabai dilakukan guna untuk  mempertahankan kelembapan media tanam, sehingga mendukung proses pertumbuhan tanaman secara optimal.', NULL, NULL, NULL, 'logbook-documentation/awcR2TIaD2MHgipq96kpESG6YhFjRpFHUTKN1wjv.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:17', NULL, '2026-11-08 20:23:51', '2026-11-08 22:02:17'),
(307, 55, NULL, 'independent', '2026-09-04 14:27:00', 'Panen ke 3\r\nPanen 3 cabai TPR', NULL, NULL, NULL, 'logbook-documentation/xq1WHBkH2szyoHZrAHLfPCpmBz9tN7GD6BNsCi98.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:27', NULL, '2026-11-08 20:24:45', '2026-11-08 22:02:27'),
(308, 55, NULL, 'independent', '2026-09-04 10:24:00', 'Pengamatan\r\npengamatan buah cabai per pokok jumlah dan berat nya', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1DcFAJm6F8_fPscRX7S1-qX-H4-3_7plx/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:01', NULL, '2026-11-08 20:25:44', '2026-11-08 22:02:01'),
(309, 55, NULL, 'independent', '2026-09-04 14:30:00', 'pengajuan upah\r\nPengajuan upah hok ke bagian keuangan dan melakukan pengupahan ke hok', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1DcFAJm6F8_fPscRX7S1-qX-H4-3_7plx/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:38', NULL, '2026-11-08 20:28:05', '2026-11-08 22:02:38'),
(310, 55, NULL, 'independent', '2026-09-07 14:34:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/SrnUWBusgN6goPCnlUzcvvFJ1e8ZVcygt8SkPIIJ.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:48', NULL, '2026-11-08 20:35:20', '2026-11-08 22:02:48'),
(311, 55, NULL, 'independent', '2026-09-07 14:35:00', 'kebersihan SH 3\r\nPembersihan lantai SH 3 dilakukan untuk mencegah pertumbuhan lumut, mengurangi risiko serangan hama tanah, serta menjaga kebersihan dan keindahan lingkungan.', NULL, NULL, NULL, 'logbook-documentation/Hb6EGXgvsjO7dSg1VxI6j9PTwAiOf40GllIfWOQi.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:02:56', NULL, '2026-11-08 20:36:35', '2026-11-08 22:02:56'),
(312, 55, NULL, 'independent', '2026-09-08 14:36:00', 'Persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/HhQoXVUAE26TwcXbnESilL1QHAkW6MbE80lTfPdT.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:03:06', NULL, '2026-11-08 20:37:34', '2026-11-08 22:03:06'),
(313, 55, NULL, 'independent', '2026-09-08 14:38:00', 'pengamatan\r\npengamatan buah cabai per pokok jumlah dan berat nya', NULL, NULL, NULL, 'logbook-documentation/XD9uPu4T82QZ0LIUOKxx88IDZ06qcMnUANbuVo9l.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:03:17', NULL, '2026-11-08 20:39:19', '2026-11-08 22:03:17'),
(314, 55, NULL, 'independent', '2026-09-08 14:43:00', 'pengamatan\r\nPengamatan tanaman dilakukan untuk mengidentifikasi dan mengevaluasi karakteristik setiap tanaman cabai, sehingga dapat diketahui perbedaan karakter dan potensi masing-masing tanaman.', NULL, NULL, NULL, 'logbook-documentation/VzgnwEJUdNKzM1RlmrSrwRzi9hgRkAIrjIyBXnXx.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:03:29', NULL, '2026-11-08 20:40:30', '2026-11-08 22:03:29'),
(315, 55, NULL, 'independent', '2026-09-10 14:52:00', 'penyemprotan\r\nMelakukan penyemprotan insektisida dan fungisida pada tanaman cabai sebagai upaya pencegahan dan pengendalian hama serta penyakit untuk menjaga kesehatan dan pertumbuhan tanaman.', NULL, NULL, NULL, 'logbook-documentation/b5nEHaz4k9TxkNhtffiQyNxkOHqgjRjew4F0SdCC.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:03:49', NULL, '2026-11-08 20:41:19', '2026-11-08 22:03:49'),
(316, 55, NULL, 'independent', '2026-09-10 14:53:00', 'penyiraman\r\nPenyiraman tanaman cabai dilakukan guna untuk  mempertahankan kelembapan media tanam, sehingga mendukung proses pertumbuhan tanaman secara optimal.', NULL, NULL, NULL, 'logbook-documentation/LL9mGHKzlMa73euTOVAHfsK4M3mdgErlu1qOtaKJ.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:04:01', NULL, '2026-11-08 20:42:31', '2026-11-08 22:04:01'),
(317, 55, NULL, 'independent', '2026-09-10 14:55:00', 'pemupukan 18 TPR 001-003\r\nMelakukan pemupukan ke 18 tanaman cabai 126 hst menggunakan , Manohara sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/2ihH0YWrfxxHTtebatHRZ05bAkVvLmAISeJjS19M.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:04:36', NULL, '2026-11-08 20:43:34', '2026-11-08 22:04:36'),
(318, 55, NULL, 'independent', '2026-09-10 14:43:00', 'pemupukan 14 T P-09 dan TP-010\r\nMelakukan pemupukan ke 14 tanaman cabai 98 hst menggunakan NPK 16-16-16, Biofospat, MKP, KNO₃ Putih,KCL,Cantik,Subur  sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/70u2sTFjGuq47z9mI1XBRT9Y9I26ajNuzAux4jYD.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:03:39', NULL, '2026-11-08 20:44:24', '2026-11-08 22:03:39'),
(319, 55, NULL, 'independent', '2026-09-10 14:59:00', 'pemupukan 15 TP 04-08\r\nMelakukan pemupukan  Ke 15 tanaman cabai 105 hst menggunakan pupuk , MKP,KNO₃ Putih, Subur sesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan perkembangan generatif tanaman.', NULL, NULL, NULL, 'logbook-documentation/wc4Es0bcxbkjxJBg1u5vHMPvNSj3zlLJDpf4FNgD.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:04:46', NULL, '2026-11-08 20:45:52', '2026-11-08 22:04:46'),
(320, 55, NULL, 'independent', '2026-09-10 15:01:00', 'pemupukan 11 TP-11-19 \r\nMelakukan pemupukan Ke 11 tanaman cabai 77 hst menggunakan pupuk  Biofospat, KNO₃ Merah,MKP,,Subur cantiksesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan vegetatif tanaman.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:04:56', NULL, '2026-11-08 20:46:49', '2026-11-08 22:04:56'),
(321, 55, NULL, 'independent', '2026-09-11 15:05:00', 'panen 4\r\npanen ke 4 cabai keriting,dan di daptkan hasil persilangan yang sudah siap panen', NULL, NULL, NULL, 'logbook-documentation/raEs5nXtJrmrNCkZcczoZ7o0AErDVi0v3FBf8gZq.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:05:07', NULL, '2026-11-08 20:47:34', '2026-11-08 22:05:07'),
(322, 55, NULL, 'independent', '2026-09-11 15:07:00', 'pruning\r\nMelakukan pruning (pemangkasan) pada tanaman cabai dengan membuang tunas air, daun tua, daun yang terserang hama atau penyakit, serta cabang yang tidak produktif untuk mendukung pertumbuhan dan meningkatkan produktivitas tanaman.', NULL, NULL, NULL, 'logbook-documentation/aK3FjjtmMkoZ2FHeyNGlvZzqj1sPXICHnlzCP6OF.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:05:19', NULL, '2026-11-08 20:48:23', '2026-11-08 22:05:19'),
(323, 55, NULL, 'independent', '2026-09-11 15:08:00', 'pengajuan upah\r\nPengajuan upah hok ke bagian keuangan dan melakukan pengupahan ke hok', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1sgt_JE-p_LMa4E5Qis5nMa-aZRdN49nD/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:05:31', NULL, '2026-11-08 20:49:08', '2026-11-08 22:05:31'),
(324, 55, NULL, 'independent', '2026-09-14 15:12:00', 'persilangan \r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/vcQh6NihcB3OXuHa0P0OF7nbjWVJW9BleXF7A7HI.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 21:59:05', NULL, '2026-11-08 20:50:09', '2026-11-08 21:59:05'),
(325, 55, NULL, 'independent', '2026-09-14 15:13:00', 'kebersihan SH  3\r\nPembersihan lantai SH 3 dilakukan untuk mencegah pertumbuhan lumut, mengurangi risiko serangan hama tanah, serta menjaga kebersihan dan keindahan lingkungan.', NULL, NULL, NULL, 'logbook-documentation/BAPJLRDRFRqy6XdTKNmL5qpXXIcXIxQ2LoV5fmjd.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:05:40', NULL, '2026-11-08 20:51:36', '2026-11-08 22:05:40'),
(326, 55, NULL, 'independent', '2026-09-15 15:17:00', 'pruning\r\nMelakukan pruning (pemangkasan) pada tanaman cabai dengan membuang tunas air, daun tua, daun yang terserang hama atau penyakit, serta cabang yang tidak produktif untuk mendukung pertumbuhan dan meningkatkan produktivitas tanaman.', NULL, NULL, NULL, 'logbook-documentation/JtjKY1z4gJbufCzWN30NxMBdNHZsoIcTYK9Wz643.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:05:50', NULL, '2026-11-08 20:52:36', '2026-11-08 22:05:50'),
(327, 55, NULL, 'independent', '2026-09-15 15:18:00', 'penyiraman \r\nPenyiraman tanaman cabai dilakukan guna untuk  mempertahankan kelembapan media tanam, sehingga mendukung proses pertumbuhan tanaman secara optimal.', NULL, NULL, NULL, 'logbook-documentation/s3jV5yhssuPDov1W7QGJlZpqoNnVyaNfNssasDfZ.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:06:02', NULL, '2026-11-08 20:53:30', '2026-11-08 22:06:02'),
(328, 55, NULL, 'independent', '2026-09-15 15:19:00', 'pengamatan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:06:12', NULL, '2026-11-08 20:54:05', '2026-11-08 22:06:12'),
(329, 55, NULL, 'independent', '2026-09-16 15:57:00', 'pruning\r\nMelakukan pruning (pemangkasan) pada tanaman cabai dengan membuang tunas air, daun tua, daun yang terserang hama atau penyakit, serta cabang yang tidak produktif untuk mendukung pertumbuhan dan meningkatkan produktivitas tanaman.', NULL, NULL, NULL, 'logbook-documentation/HpmMg7LneYXvpFYGKWkaY30PYmxOpQbMJiZj8ljj.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:06:39', NULL, '2026-11-08 20:55:15', '2026-11-08 22:06:39'),
(330, 55, NULL, 'independent', '2026-09-16 15:55:00', 'pemupukan 19 TPR 001-003\r\nMelakukan pemupukan ke 19 tanaman cabai 133 hst menggunakan , Yara mila sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/JrkfHzUrT6EUTtlVzNEss7uqEWZpJzBHUskOpjUY.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:06:29', NULL, '2026-11-08 20:55:55', '2026-11-08 22:06:29');
INSERT INTO `logbooks` (`id`, `user_id`, `task_id`, `logbook_type`, `date`, `activity`, `ai_summary`, `obstacle`, `documentation`, `documentation_image`, `documentation_images`, `documentation_link`, `documentation_links`, `next_plan`, `status`, `progress`, `reviewed_by`, `reviewed_at`, `review_note`, `created_at`, `updated_at`) VALUES
(331, 55, NULL, 'independent', '2026-09-16 16:00:00', 'pemupukan 15 TP-09 dan TP-010\r\nMelakukan pemupukan ke 15 tanaman cabai 105 hst menggunakan  Biofospat, MKP, KNO₃ Putih,MKP,Cantik,Subur  sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/hXTr7yWb7h4U8SRRrwZRlZAMrWTxrpoeOyLanGd6.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:06:58', NULL, '2026-11-08 20:56:42', '2026-11-08 22:06:58'),
(332, 55, NULL, 'independent', '2026-09-16 16:03:00', 'Meeting dengan ibu direktur\r\nMembahas progres kegiatan pada setiap divisi, evaluasi pekerjaan, serta rencana tindak lanjut ke depan', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:07:06', NULL, '2026-11-08 20:57:22', '2026-11-08 22:07:06'),
(333, 55, NULL, 'independent', '2026-09-17 09:28:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/PPIhKfSQm7zAHkbhvmQKc4Rz49SjEQeGdEyXwi5y.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:07:36', NULL, '2026-11-08 20:58:29', '2026-11-08 22:07:36'),
(334, 55, NULL, 'independent', '2026-09-17 09:33:00', 'pemupukan 16 TP 004-008 \r\nMelakukan pemupukan  Ke 16 tanaman cabai 112 hst menggunakan pupuk , MKP,KNO₃ Putih, Subur sesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan perkembangan generatif tanaman.', NULL, NULL, NULL, 'logbook-documentation/EbWmt4djYQBPSBYr676rSEOrFpJxtQxiGU8ptsLe.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:07:44', NULL, '2026-11-08 20:59:24', '2026-11-08 22:07:44'),
(335, 55, NULL, 'independent', '2026-09-17 09:34:00', 'kebersihan SH3', NULL, NULL, NULL, 'logbook-documentation/EjeGRfuoCsYA2Dq6EHgaAEmfFtFXtybPMB6NCB1v.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:07:52', NULL, '2026-11-08 21:01:31', '2026-11-08 22:07:52'),
(336, 55, NULL, 'independent', '2026-09-17 09:36:00', 'pemupukan 12 TP 011-019 \r\nMelakukan pemupukan Ke 12 tanaman cabai 84 hst menggunakan pupuk  Biofospat, KNO₃ Merah,MKP,,Subur cantiksesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan vegetatif tanaman.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:07:59', NULL, '2026-11-08 21:02:04', '2026-11-08 22:07:59'),
(337, 55, NULL, 'independent', '2026-09-17 11:02:00', 'membuat laporan ke wadir\r\n\r\nlaporan  ke wadir tentang progres persilangan dan  kendala.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/14E0jvNhfrRafte10fhhv9R9PWfBX7ktb/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:42:52', NULL, '2026-11-08 21:02:52', '2026-11-08 22:42:52'),
(338, 55, NULL, 'independent', '2026-09-18 09:45:00', 'panen\r\npanen cabai TPR 001-003', NULL, NULL, NULL, 'logbook-documentation/DoGPMJ5DuHWNkmhG5UGIpeSUwL3bzPJ256WhGIzG.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:43:04', NULL, '2026-11-08 21:04:07', '2026-11-08 22:43:04'),
(339, 55, NULL, 'independent', '2026-09-18 09:46:00', 'Ngajir\r\nmengajir tanaman cabai agar tidak roboh', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:43:17', NULL, '2026-11-08 21:04:33', '2026-11-08 22:43:17'),
(340, 55, NULL, 'independent', '2026-09-18 09:49:00', 'pengajuan upah HOK\r\nPengajuan upah hok ke bagian keuangan dan melakukan pengupahan ke hok', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1BVPRgoLwlTHRsD-3UNGCu-e70j6-PZ1R/view', NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:43:27', NULL, '2026-11-08 21:05:32', '2026-11-08 22:43:27'),
(341, 55, NULL, 'independent', '2026-09-21 09:50:00', 'kebersihan SH\r\nPembersihan lantai SH 3 dilakukan untuk mencegah pertumbuhan lumut, mengurangi risiko serangan hama tanah, serta menjaga kebersihan dan keindahan lingkungan.', NULL, NULL, NULL, 'logbook-documentation/0sq7uE1W0s73QIPZYwDckwMcfrFDtvHckIlbuB5D.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:43:47', NULL, '2026-11-08 21:06:23', '2026-11-08 22:43:47'),
(342, 55, NULL, 'independent', '2026-09-22 11:06:00', 'Kebersihan SH3\r\nPembersihan lantai SH 3 dilakukan untuk mencegah pertumbuhan lumut, mengurangi risiko serangan hama tanah, serta menjaga kebersihan dan keindahan lingkungan.', NULL, NULL, NULL, 'logbook-documentation/LvON0dqlgQq3rxx2vXy8aHkLGJmkvu4zTKtL63w8.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:44:27', NULL, '2026-11-08 21:07:17', '2026-11-08 22:44:27'),
(343, 55, NULL, 'independent', '2026-09-22 09:56:00', 'penyiraman\r\npenyiraman dilakukan untuk menjaga kelembapan dan ketersedian air dalam  media tetap optimal', NULL, NULL, NULL, 'logbook-documentation/pGTebbTpI2QS1Czsi6y382yzaYvJdBr6ZLcjqdnE.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:44:02', NULL, '2026-11-08 21:09:02', '2026-11-08 22:44:02'),
(344, 55, NULL, 'independent', '2026-09-22 09:57:00', 'penyemprotan\r\npenyemprotan dilakukan menggunakan insektisida dan fungisida guna untuk mencegah dan menangulangi serangan hama dan penyakit', NULL, NULL, NULL, 'logbook-documentation/wblms9pYtFElUKemfO4Y1hklZxuNBiMZt0XF8nB2.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:44:15', NULL, '2026-11-08 21:09:46', '2026-11-08 22:44:15'),
(345, 55, NULL, 'independent', '2026-09-23 09:58:00', 'kebersihan SH\r\nKebersihan lantai SH 3', NULL, NULL, NULL, 'logbook-documentation/fOOi9lRiyjW20caBeHYIKWggVMWg4mbpyQVVewFk.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:44:36', NULL, '2026-11-08 21:10:29', '2026-11-08 22:44:36'),
(346, 55, NULL, 'independent', '2026-09-23 10:10:00', 'pemupukan 20 TPR 001-003\r\nMelakukan pemupukan ke 20 tanaman cabai 140 hst menggunakan , Yara mila sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/6zbSuXIDx0blSiAbIyG4tW6ybc6ZR7ymuN28vYoP.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:44:50', NULL, '2026-11-08 21:11:23', '2026-11-08 22:44:50'),
(347, 55, NULL, 'independent', '2026-09-23 11:11:00', 'pemupukan 16 TP-09 dan TP-010\r\nMelakukan pemupukan ke 16 tanaman cabai 112 hst menggunakan  Biofospat, MKP, KNO₃ Putih,MKP,Cantik,Subur  sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/b6swlLfqzR6uN3TGdfPN6e3ttrnoN8tgJrqEMOsi.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:45:14', NULL, '2026-11-08 21:12:35', '2026-11-08 22:45:14'),
(348, 55, NULL, 'independent', '2026-09-23 10:26:00', 'penanaman benih \r\n\r\n\r\nWhatsApp Image 2026-09-24 at 14.42.20 (1) - KHDTK IT DEL.jpeg\r\nPratinjau thumbnail untuk URL yang ditautkan\r\nPegawai TSTH2 adalah pemilik\r\nAnda belum pernah melihat file ini\r\n 	\r\nDaftar Cabai yang Disemai :\r\n1.Brengos \r\n2.Master \r\n3.Kaliber \r\n4.ORI 212 \r\n5.Langgeng Tavi \r\n6.Drone Tavi \r\n7.Asmoro', NULL, NULL, NULL, 'logbook-documentation/KuAk5P9r4gwcbOYudo8uhpOWOkxhXqmTZiQLtKWS.jpg', NULL, NULL, NULL, NULL, 'approved', NULL, 45, '2026-11-08 22:45:03', NULL, '2026-11-08 21:14:05', '2026-11-08 22:45:03'),
(350, 55, NULL, 'independent', '2026-09-24 14:13:00', 'penyiraman \r\npenyiraman dilakukan untuk menjaga kelembapan dan ketersedian air dalam  media tetap optimal', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:12:18', '2026-11-08 23:12:18'),
(351, 55, NULL, 'independent', '2026-09-24 14:12:00', 'kebersihan sekeliling sh\r\nkebersihan sekeliling gh/sh dilakukan untuk menjaga kebesihan  dan keasrian lingkungan gh/sh', NULL, NULL, NULL, 'logbook-documentation/yeYemwpFtqGzpVvfFd72A75nye4dDP12ZvZSu8b3.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:13:22', '2026-11-08 23:13:22'),
(352, 55, NULL, 'independent', '2026-09-24 14:19:00', 'pemupukan 17 TP 004-008\r\nMelakukan pemupukan  Ke 17 tanaman cabai 119 hst menggunakan pupuk  sesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan perkembangan generatif tanaman.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:14:58', '2026-11-08 23:14:58'),
(353, 55, NULL, 'independent', '2026-09-24 14:20:00', 'pemupukan 13 TP 011-019 \r\nMelakukan pemupukan Ke 13 tanaman cabai 91 hst menggunakan pupuk  Biofospat, KNO₃ Merah,MKP,,Subur cantiksesuai dosis dan jadwal pemupukan untuk memenuhi kebutuhan hara serta mendukung pertumbuhan vegetatif tanaman.', NULL, NULL, NULL, 'logbook-documentation/aPWrUrOjrmp2ptGIdwN3pyNSZhfwFayRPmPTu8cn.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:16:00', '2026-11-08 23:16:00'),
(354, 55, NULL, 'independent', '2026-09-25 14:26:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/DlUcW6nGkbnYYJdIGaJZLFYfzigw97PioLiHDjEg.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:16:52', '2026-11-08 23:16:52'),
(355, 55, NULL, 'independent', '2026-09-25 14:30:00', 'panen \r\npanen cabai keriting TPR 001-003 dan cabai rawit TP-009', NULL, NULL, NULL, 'logbook-documentation/JnAaEdpq6muSIYbhbn270bPeJPkSa4rbYdsDDY2z.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:18:20', '2026-11-08 23:18:20'),
(356, 55, NULL, 'independent', '2026-09-25 14:30:00', 'Kunjungan DEN', NULL, NULL, NULL, 'logbook-documentation/XIMCTcnFearn1inMuyuoc8ibjoNs9diyO1v71mdi.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:19:13', '2026-11-08 23:19:13'),
(357, 55, NULL, 'independent', '2026-09-25 14:33:00', 'pengajuan upah \r\nPengajuan upah hok ke bagian keuangan dan melakukan pengupahan ke hok', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1SbpnaVnWYD92lXQ3yun3-idung8jzmHf/view', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:20:09', '2026-11-08 23:20:09'),
(358, 55, NULL, 'independent', '2026-09-25 14:33:00', 'pengajuan upah \r\nPengajuan upah hok ke bagian keuangan dan melakukan pengupahan ke hok', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1SbpnaVnWYD92lXQ3yun3-idung8jzmHf/view', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:20:10', '2026-11-08 23:20:10'),
(359, 55, NULL, 'independent', '2026-09-28 14:42:00', 'penyiraman \r\npenyiraman dilakukan untuk menjaga kelembapan dan ketersedian air dalam  media tetap optimal', NULL, NULL, NULL, 'logbook-documentation/Al6533qR1LRts6uxNVp2tNPe2AhiwBl5UajEDzzE.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:21:41', '2026-11-08 23:21:41'),
(360, 55, NULL, 'independent', '2026-09-28 14:45:00', 'persilangan\r\nPersilangan dilakukan antar aksesi cabai keriting untuk memperoleh hasil persilangan sesuai dengan karakter yang diinginkan.', NULL, NULL, NULL, 'logbook-documentation/ISUCkygIBqEB51QnMbtJj4lcJnoeZShnkuGRNr4k.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:23:45', '2026-11-08 23:23:45'),
(361, 55, NULL, 'independent', '2026-09-30 08:40:00', 'penyiraman \r\npenyiraman dilakukan untuk menjaga kelembapan dan ketersedian air dalam  media tetap optimal', NULL, NULL, NULL, 'logbook-documentation/utAYzVt6TTDxc7TgyZKlx2P2593SemZUPXTlQgB6.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:25:18', '2026-11-08 23:25:18'),
(362, 55, NULL, 'independent', '2026-09-30 08:43:00', 'pemupukan 21 TPR 001- 003\r\nMelakukan pemupukan ke 20 tanaman cabai 147 hst menggunakan , Manohara sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/4kGd4ZXXHRDyD2aXuWyUknu4kY2Ye6XrEvVFW1Uv.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:27:05', '2026-11-08 23:27:05'),
(363, 55, NULL, 'independent', '2026-09-30 08:48:00', 'pemupukan 17 TP-09 dan TP-010\r\nMelakukan pemupukan ke 17 tanaman cabai 119 hst menggunakan  Biofospat, KNO₃ Putih,yara liva  sesuai dosis yang telah ditetapkan untuk mendukung pertumbuhan dan perkembangan tanaman.', NULL, NULL, NULL, 'logbook-documentation/xwhaUf3y9BQX8DAHdg3yRwgOl8PjcwxzHK1aDTxq.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:27:54', '2026-11-08 23:27:54'),
(364, 55, NULL, 'independent', '2026-09-30 08:59:00', 'kebersihan\r\nkebersihan insectnet guna  menjaga dri lumut dan kotoran yang menempel agar menjaga ketahanana dan kebersihan.', NULL, NULL, NULL, 'logbook-documentation/Sk4W44ZWelYjAa890jkwDF4xP8HfMFAgLDJVlLf3.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:28:39', '2026-11-08 23:28:39'),
(365, 55, NULL, 'independent', '2026-09-30 08:59:00', 'kebersihan\r\nkebersihan insectnet guna  menjaga dri lumut dan kotoran yang menempel agar menjaga ketahanana dan kebersihan.', NULL, NULL, NULL, 'logbook-documentation/c344MAuzxqDpSS2EwSI4QFm0kYXeGGQmIJgp3Mrd.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:28:40', '2026-11-08 23:28:40'),
(366, 55, NULL, 'independent', '2026-09-30 09:14:00', 'pembuatan media semai dan semai \r\npembuatan medi semai dan penyemaian benih cabai', NULL, NULL, NULL, 'logbook-documentation/AEPEeWCEKulGD3wlsPQlTHttHNllbAj6lT8KMfUw.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-08 23:29:36', '2026-11-08 23:29:36'),
(370, 52, NULL, 'independent', '2026-09-01 15:53:00', 'Six Curcuma accessions DNA extraction and quality measurement\r\n\r\n1. Performed DNA extraction for turmeric (Curcuma longa) accessions CL-2 and CL-4 in the morning.\r\n2. Performed DNA extraction for four additional Curcuma samples, CEK-4, CEK-5, TR-3B, and TR-10, in the afternoon.\r\n3. Measured DNA concentration and purity using the Qubit Fluorometer and NanoDrop spectrophotometer.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/file/d/1uO1WpjMe1hKQVmSdeK9xH42BuCn363s5/view', NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:53:23', NULL, '2026-11-08 23:55:14', '2026-11-09 02:53:23'),
(371, 52, NULL, 'independent', '2026-09-02 15:22:00', 'DNA extraction and Qubit measurement of eight Curcuma accessions\r\n\r\n1. Performed DNA extraction for eight Curcuma accessions: CL-37, CL-44, CL-93, CL-95, TR-02, CL-66, CL-31, and CL-81.\r\n2. Measured DNA concentration using the Qubit Fluorometer to evaluate the extraction results.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1QAy0xiEBGqsJKlX4EhP5th_pWe1c4f_j', NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:53:32', NULL, '2026-11-08 23:56:08', '2026-11-09 02:53:32'),
(373, 52, NULL, 'independent', '2026-09-03 15:26:00', 'Internal meeting, Qubit measurement, turmeric database update, and DNA extraction\r\n\r\n1.Attended an internal morning meeting to discuss ongoing laboratory activities \r\n2. Measured DNA concentration of 8 samples using the Qubit Fluorometer.\r\n3. Updated the turmeric (Curcuma longa) sample database, including GH sample records.\r\n4. Performed DNA extraction for turmeric (Curcuma longa) accessions CL-13 and CL-61.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1b1lppcYdUscrReOXjFY_dvBsN9PIxXjn', NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:53:42', NULL, '2026-11-08 23:57:28', '2026-11-09 02:53:42'),
(374, 52, NULL, 'independent', '2026-09-04 15:33:00', 'Turmeric field survey, plant database update, extraction assessment, and internal meeting\r\n 	\r\n1. Conducted a field survey of turmeric (Curcuma longa) plants to assess plant condition and sample availability.\r\n2. Updated the field plant database, including sample identification and records.\r\n3. Checked available plants to determine which samples were available for DNA extraction.\r\n4. Attended an internal meeting to discuss the work plan and activities for the following week.', NULL, NULL, NULL, 'logbook-documentation/FDpZJBJPNCJaNPjOymo2wZV64P1dOjHFlQVkb9D4.jpg', NULL, 'https://drive.google.com/open?id=1AGDe2XNfzcSApszFtrSYVMw0MoRANYtK', NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:53:54', NULL, '2026-11-08 23:58:38', '2026-11-09 02:53:54'),
(375, 52, NULL, 'independent', '2026-09-07 16:11:00', 'DNA extraction report writing and turmeric DNA extraction optimization\r\n 	\r\n1. Completed the DNA extraction reports for experiments conducted from August 31 to September 3, including documentation and observations.\r\n2. Performed DNA extraction for turmeric (Curcuma longa) accessions CL-96, CL-32, CL-58, and CL-12 using an optimized step of air-drying the beads with the cap open for 6 minutes.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1gXYdFwTByfaSVX2SOYfTA0b47I0WHXB2', NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:54:03', NULL, '2026-11-09 00:01:11', '2026-11-09 02:54:03'),
(376, 52, NULL, 'independent', '2026-09-08 16:16:00', 'DNA extraction optimization (4 accessions of turmeric)\r\nPerformed DNA extraction for turmeric (Curcuma longa) accessions CL-55, CL-84, CL-24, and CL-21 using an optimized bead air-drying step of 7 minutes with the cap open.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1HTyczd6RbUmRR2I4O2pqz_xQsVPf8fhP', '[\"https:\\/\\/drive.google.com\\/open?id=1HTyczd6RbUmRR2I4O2pqz_xQsVPf8fhP\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:54:11', NULL, '2026-11-09 01:35:22', '2026-11-09 02:54:11'),
(377, 52, NULL, 'independent', '2026-09-09 16:23:00', 'Field survey, data entry, and summary of five empon-empon species\r\n\r\n\r\nScreenshot 2026-09-11 at 16.18.54 - ester sinaga.png\r\nPratinjau thumbnail untuk URL yang ditautkan\r\nPegawai TSTH2 adalah pemilik\r\nTidak ada perubahan sejak Anda melihat file ini terakhir kali\r\n 	\r\n1. Prepared the survey form for the field data collection.\r\n2. Surveyed five empon-empon species in the field and greenhouse (GH).\r\n3. Entered the collected survey data into the database.\r\n4. Compiled a summary of the collected data for further review.', NULL, NULL, NULL, 'logbook-documentation/vLCO9KMEmP3NlA8zXuQeNdBV78Hj89afKVzrv5Mk.png', '[\"logbook-documentation\\/vLCO9KMEmP3NlA8zXuQeNdBV78Hj89afKVzrv5Mk.png\"]', NULL, NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:54:21', NULL, '2026-11-09 02:24:41', '2026-11-09 02:54:21'),
(378, 52, NULL, 'independent', '2026-09-10 16:28:00', 'DNA extraction optimization of four Curcuma accessions and Qubit measurement of 16 samples\r\n\r\n1.Performed DNA extraction for Curcuma accessions CL-49, CL-78, CL-85, and TR-04 with an optimization involving RNase addition.\r\n2. Measured DNA concentration of 16 samples using the Qubit Fluorometer.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1Mk7YTvwqIRGecj57-6nSMp12L9YdL0HR', '[\"https:\\/\\/drive.google.com\\/open?id=1Mk7YTvwqIRGecj57-6nSMp12L9YdL0HR\",\"https:\\/\\/drive.google.com\\/open?id=1GoUoVeQtgdw6IEPvui68OeH9psxQ9Rmj\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:54:30', NULL, '2026-11-09 02:26:26', '2026-11-09 02:54:30'),
(379, 52, NULL, 'independent', '2026-09-11 16:35:00', 'DNA normalization and electrophoresis preparation\r\n\r\n\r\n10.09 - ester sinaga.2026 after\r\nPratinjau thumbnail untuk URL yang ditautkan\r\nPegawai TSTH2 adalah pemilik\r\nTidak ada perubahan sejak Anda melihat file ini terakhir kali\r\n 	\r\n1. Normalized 45 DNA samples in preparation for the electrophoresis procedure.\r\n2. Prepared and organized the equipment and consumables required for the electrophoresis activity at ITDel.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1cmQTeF2TLR7xwrrQHuy9yBwHkfT4mKS8fDnpfM6Abso', '[\"https:\\/\\/drive.google.com\\/open?id=1cmQTeF2TLR7xwrrQHuy9yBwHkfT4mKS8fDnpfM6Abso\",\"https:\\/\\/drive.google.com\\/open?id=1FFxFw7thsfwbG5XAQHhyz77BkN1T4wuH\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:54:39', NULL, '2026-11-09 02:28:17', '2026-11-09 02:54:39'),
(380, 52, NULL, 'independent', '2026-09-14 14:17:00', 'Travel to ITDel, equipment setup, equipment borrowing, and DNA extraction report completion\r\n	\r\n1. Traveled to ITDel for the planned laboratory activities.\r\n2. Unboxed and organized the equipment and consumables brought to ITDel.\r\n3. The required equipment and instruments were introduced by the biotec laboratory technician, followed by completing the borrowing form and borrowing the equipment from the Faculty of Biotechnology.\r\n4. Completed the DNA extraction reports for experiments conducted from September 7-10, 2026', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:54:46', NULL, '2026-11-09 02:29:45', '2026-11-09 02:54:46'),
(381, 52, NULL, 'independent', '2026-09-15 14:30:00', 'DNA electrophoresis – Day 1\r\n\r\n1. Prepared the agarose gel and electrophoresis equipment.\r\n2. Prepared and loaded DNA samples and DNA ladder onto the gel.\r\n3. Ran the electrophoresis procedure and documented the gel visualization results.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1H-8jqT-rn07IohFyLrbE4bNSgh9Q5hdm', '[\"https:\\/\\/drive.google.com\\/open?id=1H-8jqT-rn07IohFyLrbE4bNSgh9Q5hdm\",\"https:\\/\\/drive.google.com\\/open?id=1LzlACWBgk4ueVYqWaQNuLdEd_0bX2QoZ\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:54:54', NULL, '2026-11-09 02:31:47', '2026-11-09 02:54:54'),
(382, 52, NULL, 'independent', '2026-09-16 14:32:00', 'DNA electrophoresis – Day 2 \r\n\r\n1. Prepared the agarose gel and electrophoresis equipment.\r\n2. Prepared and loaded the DNA samples and DNA ladder onto the gel.\r\n3. Ran the electrophoresis procedure and documented the gel visualization results.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1LbLKlLQ_MEGp9J5TSMIbrhXP9ak0_Grx', '[\"https:\\/\\/drive.google.com\\/open?id=1LbLKlLQ_MEGp9J5TSMIbrhXP9ak0_Grx\",\"https:\\/\\/drive.google.com\\/open?id=1UF9fx1jdmzJDzZ4KjAz0_78MkeNmxjth\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:03', NULL, '2026-11-09 02:33:29', '2026-11-09 02:55:03'),
(383, 52, NULL, 'independent', '2026-09-17 14:35:00', 'DNA electrophoresis – Day 3\r\n 	\r\n1. Prepared the agarose gel and electrophoresis equipment.\r\n2. Prepared and loaded the DNA samples and DNA ladder onto the gel.\r\n3. Ran the electrophoresis procedure and documented the gel visualization results.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1sI8UIRRzUpjtNqzBMhmFQMNG87UiPDiJ', '[\"https:\\/\\/drive.google.com\\/open?id=1sI8UIRRzUpjtNqzBMhmFQMNG87UiPDiJ\",\"https:\\/\\/drive.google.com\\/open?id=1Xo7Sg8p8ZbXsXdDdlNGxpCbq-jglKjB5\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:10', NULL, '2026-11-09 02:35:08', '2026-11-09 02:55:10'),
(384, 52, NULL, 'independent', '2026-09-18 14:35:00', 'Electrophoresis report writing and travel back to TSTH2\r\n 	\r\n1.Completed the DNA electrophoresis report, including the results and observations from the electrophoresis activities.\r\n2. Traveled back to TSTH2', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1kWgnYmotD0SPsPWVFlocz8jHmRhXOdiW', '[\"https:\\/\\/drive.google.com\\/open?id=1kWgnYmotD0SPsPWVFlocz8jHmRhXOdiW\",\"https:\\/\\/drive.google.com\\/open?id=1URmP5uFpWYSNqYl3ycQxeMvh6-PeyFHx\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:37', NULL, '2026-11-09 02:36:52', '2026-11-09 02:55:37'),
(385, 52, NULL, 'independent', '2026-09-21 14:50:00', 'Genomics laboratory inventory update and primer selection form work\r\n1. Updated the inventory of BHP and laboratory equipment received by the genomic laboratory.\r\n2. Worked on the turmeric primer selection, including compiling and updating the required primer information from paper and tmcalculator.neb', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1Tjr_AoV5vOY46qkn6nO6bVmxweafALHq', '[\"https:\\/\\/drive.google.com\\/open?id=1Tjr_AoV5vOY46qkn6nO6bVmxweafALHq\",\"https:\\/\\/drive.google.com\\/open?id=1iGcAGzPzcLWEBQ-WSPwUVbyBXXrsKAMF\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:45', NULL, '2026-11-09 02:39:14', '2026-11-09 02:55:45'),
(386, 52, NULL, 'independent', '2026-09-22 14:56:00', 'Turmeric field survey and primer selection data update\r\n\r\n1. Surveyed turmeric (Curcuma longa) plants in the field and screen house to check sample availability for DNA extraction.\r\n2. Continued working on the turmeric primer selection, including compiling and updating primer information using the NEB Tm Calculator and checking chromosome information using NCBI Primer-BLAST', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1cx4xH1cRY3g6ZChO32RPDlmS49fKwuGt', '[\"https:\\/\\/drive.google.com\\/open?id=1cx4xH1cRY3g6ZChO32RPDlmS49fKwuGt\",\"https:\\/\\/drive.google.com\\/open?id=1VYMhIe5jiFQBTc1vNEW43groBCQc_ybc\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:52', NULL, '2026-11-09 02:41:01', '2026-11-09 02:55:52'),
(387, 52, NULL, 'independent', '2026-09-23 16:42:00', 'Turmeric primer selection and DNA extraction sample preparation\r\n\r\n1. Completed turmeric primer selection and finalized the selected primer candidates.\r\n2.  Selected available turmeric (Curcuma longa) samples for DNA extraction scheduled for tomorrow', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1as1wZ5HvP6HpHtkeowC6kMJGOSAIaRt_', '[\"https:\\/\\/drive.google.com\\/open?id=1as1wZ5HvP6HpHtkeowC6kMJGOSAIaRt_\",\"https:\\/\\/drive.google.com\\/open?id=1fr2VwYEpGBlRfYbyicTWTenHlL1gldSg\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:55:59', NULL, '2026-11-09 02:43:11', '2026-11-09 02:55:59'),
(388, 52, NULL, 'independent', '2026-09-24 16:49:00', 'DNA extraction of six Curcuma accessions, quality control, and turmeric database update\r\n\r\n1.Extracted DNA from six turmeric (Curcuma longa) accessions: CEK-1, CEK-2, CEK-50, CL-45, CL-64, and CL-90.\r\n2. Measured DNA quality and concentration using NanoDrop and Qubit Fluorometer.\r\n3. Updated the turmeric field survey data in the Excel dataset to support sample selection for future DNA extraction.\r\n4. Updated the turmeric accession database, including records of samples that have undergone DNA extraction and electrophoresis.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1vUxabcqwVye0cPZqWek5pQj8w0wc-7ho', '[\"https:\\/\\/drive.google.com\\/open?id=1vUxabcqwVye0cPZqWek5pQj8w0wc-7ho\",\"https:\\/\\/drive.google.com\\/open?id=1EnxzDiF-okoC7Bxpp1-RpVr878VUPBjg\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:56:24', NULL, '2026-11-09 02:44:23', '2026-11-09 02:56:24'),
(389, 52, NULL, 'independent', '2026-09-25 13:44:00', 'DNA extraction of four Curcuma accessions \r\n\r\n1.Extracted DNA from six turmeric (Curcuma longa) accessions: CEK-3, , CL-05, CL-79, and CL-92.\r\n2. Measured DNA quality and concentration using NanoDrop\r\n3. Prepared and stood by as backup MC for the DEN Chair\'s and guest visit to TSTH2.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1pndIR-dz2TxX4MgIaxnq3Gg-EQGUGDuM', '[\"https:\\/\\/drive.google.com\\/open?id=1pndIR-dz2TxX4MgIaxnq3Gg-EQGUGDuM\",\"https:\\/\\/drive.google.com\\/open?id=1TwTIFvwnY0MIBBJAev0IvhT2nvEdHcOe\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:56:33', NULL, '2026-11-09 02:45:51', '2026-11-09 02:56:33'),
(390, 52, NULL, 'independent', '2026-09-28 17:00:00', 'DNA extraction report, monthly report, and laboratory consumables request\r\n 	\r\n1.Completed the DNA extraction reports for experiments conducted on September 24–25.\r\n2. Helped update and complete the monthly laboratory report.\r\n3. Helped update the monthly laboratory consumables (BHP) request spreadsheet.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'approved', NULL, 46, '2026-11-09 02:56:48', NULL, '2026-11-09 02:46:43', '2026-11-09 02:56:48'),
(391, 52, NULL, 'independent', '2026-09-29 16:46:00', 'DNA extraction of four turmeric accessions, Qubit measurement, report writing, and survey preparation\r\n\r\n1. Extracted DNA from four turmeric (Curcuma longa) accessions: CL-20, CL-41, CL-65, and CL-91.\r\n2. Measured DNA concentration using Qubit Fluorometer.\r\n3. Continued updating the DNA extraction report.\r\n4. Prepared the survey form for the upcoming turmeric field survey.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1BncaSpTwlssdkPZX3ZG7aleM-ym7D-78', '[\"https:\\/\\/drive.google.com\\/open?id=1BncaSpTwlssdkPZX3ZG7aleM-ym7D-78\",\"https:\\/\\/drive.google.com\\/open?id=1UsAkX3JNiJKfcLFXDiuNOMOubNIzAjhE\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:56:55', NULL, '2026-11-09 02:47:59', '2026-11-09 02:56:55'),
(392, 52, NULL, 'independent', '2026-09-30 16:48:00', 'Turmeric field survey and DNA extraction of four accessions \r\n\r\n1. Conducted a field survey of turmeric plants to assess sample availability and field conditions.\r\n2. Extracted DNA from four turmeric  accessions: CL-09, CL-40, CL-29, and CL-83.', NULL, NULL, NULL, NULL, NULL, 'https://drive.google.com/open?id=1gdQ01vkgRY5BgWHCJyddXL3kT2nr9dsA', '[\"https:\\/\\/drive.google.com\\/open?id=1gdQ01vkgRY5BgWHCJyddXL3kT2nr9dsA\",\"https:\\/\\/drive.google.com\\/open?id=1-TGr92KzeYNL9TqGJHWlg9wByJ392ubA\"]', NULL, 'approved', NULL, 46, '2026-11-09 02:57:17', NULL, '2026-11-09 02:49:37', '2026-11-09 02:57:17'),
(394, 56, NULL, 'independent', '2026-09-03 08:34:00', 'Pemeliharaan tanaman herbal \r\nMengarahkan penyemprotan pestisida dan  pengecekan serta pemotesan bagian tanaman yang terserang hama dan penyakit.', NULL, NULL, NULL, 'logbook-documentation/5bkAnZB8mAoCO7ZlmHrsYAxYeYrDWKaqpDjrXeG9.png', '[\"logbook-documentation\\/5bkAnZB8mAoCO7ZlmHrsYAxYeYrDWKaqpDjrXeG9.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:13:27', '2026-11-11 19:13:27'),
(395, 56, NULL, 'independent', '2026-09-03 08:37:00', 'Kunjungan Tim FITE IT Del\r\nMendampingi tim FITE Del dalam melakukan kunjungan dan melihat koleksi tanaman herbal di screenhouse (SH).', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:14:57', '2026-11-11 19:14:57'),
(396, 56, NULL, 'independent', '2026-09-04 10:46:00', 'Empon-empon\r\nMengarahkan penyiraman tanaman empon-empon di pagi hari', NULL, NULL, NULL, 'logbook-documentation/YSku2uk9P7UwFYJo7701lDekxWj6zfG3Sn2AISQX.png', '[\"logbook-documentation\\/YSku2uk9P7UwFYJo7701lDekxWj6zfG3Sn2AISQX.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:17:26', '2026-11-11 19:17:26'),
(397, 56, NULL, 'independent', '2026-09-04 10:47:00', 'Pemeliharaan Tanaman Herbal\r\nMengarahkan pengendalian hama dengan memotes bagian yang terserang dan bagian tanaman yang sudah menguning.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:19:02', '2026-11-11 19:19:02'),
(398, 56, NULL, 'independent', '2026-09-07 11:00:00', 'Empon-empon\r\nMengarahkan penyiraman tanaman empon-empon di pagi hari.', NULL, NULL, NULL, 'logbook-documentation/HvIvlz7ZT8GtMw1YyqCc2IbF8u7nvgKwPFqrsWNM.png', '[\"logbook-documentation\\/HvIvlz7ZT8GtMw1YyqCc2IbF8u7nvgKwPFqrsWNM.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:20:09', '2026-11-11 19:20:09'),
(399, 56, NULL, 'independent', '2026-09-08 11:10:00', 'Empon-empon\r\nMengarahkan pemberian nutrisi pada tanaman empon-empon di lahan, dengan melarutkan Gandasil D 30 gr + 60 ml POC', NULL, NULL, NULL, 'logbook-documentation/LRXguGV1IqUdg834YZzE1plRh7AeaaBoeYHn1k3p.png', '[\"logbook-documentation\\/LRXguGV1IqUdg834YZzE1plRh7AeaaBoeYHn1k3p.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:22:46', '2026-11-11 19:22:46'),
(400, 56, NULL, 'independent', '2026-09-08 11:11:00', 'Empon-empon \r\nMengarahkan penyiraman tanaman empon-empon di pagi hari', NULL, NULL, NULL, 'logbook-documentation/npDKYVYulO1Dml4hMcZPjuTZDEAyEO9Y1fzMM1kw.png', '[\"logbook-documentation\\/npDKYVYulO1Dml4hMcZPjuTZDEAyEO9Y1fzMM1kw.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:23:53', '2026-11-11 19:23:53'),
(401, 56, NULL, 'independent', '2026-09-08 11:16:00', 'Kebersihan SH Herbal\r\nMengarahkan kegiatan kebersihan lingkungan di area herbal dengan melakukan penyapuan lantai.', NULL, NULL, NULL, 'logbook-documentation/cgJpEYa7VX9OhW7GLSEoQuDDQo9Qpfa5YmKRJrRa.png', '[\"logbook-documentation\\/cgJpEYa7VX9OhW7GLSEoQuDDQo9Qpfa5YmKRJrRa.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:24:48', '2026-11-11 19:24:48'),
(402, 56, NULL, 'independent', '2026-09-09 11:19:00', 'Empon-empon\r\nMengarahkan kegiatan penyiraman di pagi hari', NULL, NULL, NULL, 'logbook-documentation/D2r2V2Qnz7eafzUGshSsln45YhUzMkWmunFRzITZ.png', '[\"logbook-documentation\\/D2r2V2Qnz7eafzUGshSsln45YhUzMkWmunFRzITZ.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:26:14', '2026-11-11 19:26:14'),
(403, 56, NULL, 'independent', '2026-09-10 11:22:00', 'Empon-empon\r\nMengarahkan kegiatan penyiraman di  pagi hari', NULL, NULL, NULL, 'logbook-documentation/DixuUEL0UfL7mufbwtv88nFptkZyjXdfxflO06nx.png', '[\"logbook-documentation\\/DixuUEL0UfL7mufbwtv88nFptkZyjXdfxflO06nx.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:28:31', '2026-11-11 19:28:31'),
(404, 56, NULL, 'independent', '2026-09-10 11:31:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet \r\nMelakukan survei dan pengambilan tanaman Pecut Kuda dari kawasan KHDTK IT Del hingga Aek Nauli, kemudian melakukan penanaman dalam polybag sebelum dipindahkan ke lahan.', NULL, NULL, NULL, 'logbook-documentation/UsVMTFPiVWnnlPsKAbHayx5o53aPlj6yqFOrSSkt.png', '[\"logbook-documentation\\/UsVMTFPiVWnnlPsKAbHayx5o53aPlj6yqFOrSSkt.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:29:30', '2026-11-11 19:29:30'),
(405, 56, NULL, 'independent', '2026-09-11 11:33:00', 'Empon-empon\r\nMengarahkan kegiatan penyiraman di pagi hari', NULL, NULL, NULL, 'logbook-documentation/Z6jRwcqYdNHLYr0Peh6qidfGmRmKC551yKYOzCTQ.png', '[\"logbook-documentation\\/Z6jRwcqYdNHLYr0Peh6qidfGmRmKC551yKYOzCTQ.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:30:42', '2026-11-11 19:30:42'),
(406, 56, NULL, 'independent', '2026-09-11 11:35:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet\r\nMelakukan survei dan pengambilan tanaman Pecut Kuda lanjutan dari kawasan KHDTK IT Del hingga Aek Nauli, kemudian melakukan penanaman dalam polybag sebelum dipindahkan ke lahan.', NULL, NULL, NULL, 'logbook-documentation/DKmOzwkCLOPd0MU05FRK5RS9fJGzCoUSJL1AouQE.png', '[\"logbook-documentation\\/DKmOzwkCLOPd0MU05FRK5RS9fJGzCoUSJL1AouQE.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:31:37', '2026-11-11 19:31:37'),
(407, 56, NULL, 'independent', '2026-09-14 11:50:00', 'Pemeliharaan Tanaman Herbal \r\nMengarahkan kegiatan penyiraman tanaman herbal di pagi hari', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:32:28', '2026-11-11 19:32:28'),
(408, 56, NULL, 'independent', '2026-09-14 11:50:00', 'Pemeliharaan Tanaman Herbal \r\nMengarahkan kegiatan penyiraman tanaman herbal di pagi hari', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:32:28', '2026-11-11 19:32:28'),
(409, 56, NULL, 'independent', '2026-09-14 11:53:00', 'Kebersihan SH Herbal \r\nMengarahkan kegiatan kebersihan di area herbal dengan melakukan penyapuan dan pencabutan rumput.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:51:24', '2026-11-11 19:51:24'),
(410, 56, NULL, 'independent', '2026-09-14 11:56:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet  \r\nMelakukan survei dan pengambilan pecut kuda di daerah Aek Nauli', NULL, NULL, NULL, 'logbook-documentation/UMQYHCbcB5jiHIOjzNouSVcVZTP8tAqxlsVUl3sc.png', '[\"logbook-documentation\\/UMQYHCbcB5jiHIOjzNouSVcVZTP8tAqxlsVUl3sc.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:54:09', '2026-11-11 19:54:09'),
(411, 56, NULL, 'independent', '2026-09-14 12:02:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet \r\nMelakukan percobaan penanaman dengan membentuk tanaman sebagai pagar sebelum dilakukan penataan lahan.', NULL, NULL, NULL, 'logbook-documentation/dhZMK83jwZnsR4jERneYKJYc7f7FUHxSGyEwt1cW.png', '[\"logbook-documentation\\/dhZMK83jwZnsR4jERneYKJYc7f7FUHxSGyEwt1cW.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 19:56:11', '2026-11-11 19:56:11'),
(412, 56, NULL, 'independent', '2026-09-14 12:03:00', 'Pemeliharaan Tanaman Herbal  \r\nMengarahkan pemotesan dan pengecekan tanaman herbal dari serangan hama ulat', NULL, NULL, NULL, 'logbook-documentation/HH1vQgTyz6AX2JKB0YnB4wWGPAw6fjgaJGYksCSA.png', '[\"logbook-documentation\\/HH1vQgTyz6AX2JKB0YnB4wWGPAw6fjgaJGYksCSA.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:00:01', '2026-11-11 20:00:01'),
(413, 56, NULL, 'independent', '2026-09-15 13:15:00', 'Empon-empon\r\nMengarahkan kegiatan penyiraman di pagi hari', NULL, NULL, NULL, 'logbook-documentation/KWXNo3z3HvBepLNpFFAxAL5Djyy0diEfLwRL9W6S.png', '[\"logbook-documentation\\/KWXNo3z3HvBepLNpFFAxAL5Djyy0diEfLwRL9W6S.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:01:18', '2026-11-11 20:01:18'),
(414, 56, NULL, 'independent', '2026-09-15 13:25:00', 'Empon-empon\r\nMengarahkan pemberian nutrisi pada tanaman empon-empon di lahan, dengan melarutkan Gandasil D 30 gr + 60 ml POC', NULL, NULL, NULL, 'logbook-documentation/sYVD2kzt0JuGSGa0LpRwEhM4GUHjZSvheO4YmZ4P.png', '[\"logbook-documentation\\/sYVD2kzt0JuGSGa0LpRwEhM4GUHjZSvheO4YmZ4P.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:02:27', '2026-11-11 20:02:27'),
(415, 56, NULL, 'independent', '2026-09-15 13:27:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet \r\nMelakukan survei dan pengambilan tanaman Pecut Kuda dari kawasan KHDTK IT Del hingga Aek Nauli.', NULL, NULL, NULL, 'logbook-documentation/wBj9gx3B9pm4zyndgdrDEly9zwWJTHUOMf6QtV7x.png', '[\"logbook-documentation\\/wBj9gx3B9pm4zyndgdrDEly9zwWJTHUOMf6QtV7x.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:04:18', '2026-11-11 20:04:18'),
(417, 56, NULL, 'independent', '2026-09-15 13:30:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet \r\nMengarahkan  percobaan penanaman dengan membentuk tanaman sebagai pagar sebelum dilakukan penataan lahan.', NULL, NULL, NULL, 'logbook-documentation/CU5mXdiGOcGMonhum8xwNpi5x6HWaHRqpn1c6KyF.png', '[\"logbook-documentation\\/CU5mXdiGOcGMonhum8xwNpi5x6HWaHRqpn1c6KyF.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:08:49', '2026-11-11 20:08:49'),
(418, 56, NULL, 'independent', '2026-09-16 13:33:00', 'Empon-empon\r\nMengarahkan kegiatan penyiraman di pagi hari', NULL, NULL, NULL, 'logbook-documentation/ZKpbnjE1MwVbPjQdtoizKSb3TAmPHD5mTThHPjHG.png', '[\"logbook-documentation\\/ZKpbnjE1MwVbPjQdtoizKSb3TAmPHD5mTThHPjHG.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:10:28', '2026-11-11 20:10:28'),
(419, 56, NULL, 'independent', '2026-09-16 13:40:00', 'Kebersihan SH Herbal\r\nMengarahkan kebersihan lingkungan dalam SH Herbal dengan melakukan kegiatan penyapuan lantai', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:11:30', '2026-11-11 20:11:30'),
(420, 56, NULL, 'independent', '2026-09-17 13:43:00', 'Taman Koleksi Pecut Kuda dan Bulung Paet \r\nMengarahkan  percobaan penanaman lanjutan pecut kuda dengan membentuk tanaman sebagai pagar sebelum dilakukan penataan lahan.', NULL, NULL, NULL, 'logbook-documentation/NTjxNfRqmyJVrnJ8BtAUkPAZc7YppDX4d3wMGIcc.png', '[\"logbook-documentation\\/NTjxNfRqmyJVrnJ8BtAUkPAZc7YppDX4d3wMGIcc.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:12:21', '2026-11-11 20:12:21'),
(421, 56, NULL, 'independent', '2026-09-17 13:46:00', 'Kebersihan SH Herbal\r\nMengarahkan pelaksanaan kegiatan kebersihan lanjutan lingkungan di area herbal melalui kegiatan menyapu dan mengepel lantai', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:13:15', '2026-11-11 20:13:15'),
(422, 56, NULL, 'independent', '2026-09-18 13:50:00', 'Kebersihan SH Herbal\r\nMengarahkan pelaksanaan kegiatan kebersihan lanjutan lingkungan di area herbal dengan mengepel lantai', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:14:52', '2026-11-11 20:14:52'),
(423, 56, NULL, 'independent', '2026-09-21 13:53:00', 'Kebersihan SH \r\nMengarahkan kebersihan llingkungan dalam SH 3 dengan melakukan kegiatan menyikat lantai.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:15:32', '2026-11-11 20:15:32'),
(424, 56, NULL, 'independent', '2026-09-22 13:57:00', 'Kebersihan SH  \r\nMengarahkan  percobaan penanaman lanjutan pecut kuda dengan membentuk tanaman sebagai pagar sebelum dilakukan penataan lahan.', NULL, NULL, NULL, 'logbook-documentation/yfDiDbwqW3AVPZ06bHVTFfK5P8CEezAXt3fVmQmr.png', '[\"logbook-documentation\\/yfDiDbwqW3AVPZ06bHVTFfK5P8CEezAXt3fVmQmr.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:16:39', '2026-11-11 20:16:39'),
(425, 56, NULL, 'independent', '2026-09-23 14:01:00', 'Kebersihan SH\r\nMengarahkan kebersihan lanjutan llingkungan dalam SH 3 dengan melakukan kegiatan menyikat lantai.', NULL, NULL, NULL, 'logbook-documentation/G7ST457gmn58HsdA83zMB8KHPIBgvna1XTbsHZId.png', '[\"logbook-documentation\\/G7ST457gmn58HsdA83zMB8KHPIBgvna1XTbsHZId.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:18:55', '2026-11-11 20:18:55'),
(427, 56, NULL, 'independent', '2026-09-28 14:04:00', 'Pemeliharaan Herbal\r\nMengarahkan penyiraman tanaman herbal di pagi hari', NULL, NULL, NULL, 'logbook-documentation/rGDnSNkhmwE1GnGwecKpbrFbGScyy2GtFtU3vYxf.png', '[\"logbook-documentation\\/rGDnSNkhmwE1GnGwecKpbrFbGScyy2GtFtU3vYxf.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:21:15', '2026-11-11 20:21:15'),
(428, 56, NULL, 'independent', '2026-09-28 14:06:00', 'Empon-empon\r\nMengarahkan pemberian nutrisi pada tanaman empon-empon dengan memberikan Urea sesuai dengan kebutuhan tanaman', NULL, NULL, NULL, 'logbook-documentation/y2RFPJc8kb4PPo7yPii7s7EY1C9lgmfPiZQE9JPa.png', '[\"logbook-documentation\\/y2RFPJc8kb4PPo7yPii7s7EY1C9lgmfPiZQE9JPa.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:22:07', '2026-11-11 20:22:07'),
(429, 56, NULL, 'independent', '2026-09-29 14:09:00', 'Pemeliharaan Herbal\r\nMengarahkan penyemprotan pestisida dengan dosis Antracol 1,5 sdm + Trontop 1 tutup botol + Atonik 1 tutup botol + Ken Agro 20 ml', NULL, NULL, NULL, 'logbook-documentation/JaNbaFiWNFOxfeSo8gBTqmkyvg9XDL03qCMiTsPZ.png', '[\"logbook-documentation\\/JaNbaFiWNFOxfeSo8gBTqmkyvg9XDL03qCMiTsPZ.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:26:03', '2026-11-11 20:26:03'),
(430, 56, NULL, 'independent', '2026-09-29 14:10:00', 'Empon-empon\r\nMengarahkan pemberian nutrisi pada tanaman empon-empon dengan dosis Gandasil D 30 gr + POC 60 ml', NULL, NULL, NULL, 'logbook-documentation/ao6b9nyRHCQBzvPNb2yE3MPID6qA0W7rVcFytcqw.png', '[\"logbook-documentation\\/ao6b9nyRHCQBzvPNb2yE3MPID6qA0W7rVcFytcqw.png\"]', NULL, NULL, NULL, 'pending', NULL, NULL, NULL, NULL, '2026-11-11 20:27:12', '2026-11-11 20:27:12');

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
(4, '2026_09_03_033926_add_role_to_users_table', 1),
(5, '2026_09_03_042052_create_divisions_table', 1),
(6, '2026_09_03_045814_create_logbooks_table', 1),
(7, '2026_09_03_061434_add_division_to_users_table', 1),
(8, '2026_09_03_063923_create_comments_table', 1),
(9, '2026_09_03_080326_add_division_to_logbooks_table', 1),
(10, '2026_09_03_081610_remove_division_from_logbooks_table', 1),
(11, '2026_09_07_161026_change_date_to_datetime_in_logbooks_table', 1),
(12, '2026_09_07_162948_change_date_to_datetime_in_logbooks_table', 1),
(13, '2026_09_08_215024_add_ai_summary_to_logbooks_table', 1),
(14, '2026_09_10_000000_add_review_fields_to_logbooks_table', 1),
(15, '2026_09_10_000001_add_documentation_to_logbooks_table', 1),
(16, '2026_09_10_000002_expand_roles_and_logbook_statuses', 1),
(17, '2026_09_10_000003_create_roles_table', 1),
(18, '2026_09_10_000004_convert_user_role_to_string', 1),
(19, '2026_09_10_000005_add_documentation_image_to_logbooks_table', 1),
(20, '2026_09_14_083229_drop_roles_table', 1),
(21, '2026_09_17_083719_create_departments_table', 1),
(22, '2026_09_17_083908_add_department_and_division_to_users_table', 1),
(23, '2026_09_17_090421_add_department_id_to_divisions_table', 1),
(24, '2026_09_17_140342_update_role_enum_on_users_table', 1),
(25, '2026_09_17_154717_create_targets_table', 1),
(26, '2026_09_18_101022_create_tasks_table', 1),
(27, '2026_09_18_103617_add_task_id_to_logbooks_table', 1),
(28, '2026_09_18_165321_update_logbooks_status_enum', 1),
(29, '2026_09_24_095021_create_sub_targets_table', 1),
(30, '2026_09_24_112053_add_work_type_to_tasks_table', 1),
(31, '2026_09_24_120447_add_period_to_sub_targets_table', 1),
(32, '2026_09_25_150910_add_sub_target_id_to_tasks_table', 1),
(33, '2026_10_01_152642_rename_work_type_other_to_other_work_type_on_tasks_table', 1),
(34, '2026_10_06_115624_add_division_id_to_targets_table', 1),
(35, '2026_10_06_150131_update_status_enum_on_targets_table', 1),
(36, '2026_10_07_084240_remove_weight_from_tasks_table', 1),
(37, '2026_10_07_090917_remove_weight_and_target_id_from_tasks_table', 1),
(38, '2026_10_07_122105_restore_target_id_on_tasks_table', 1),
(39, '2026_10_07_160251_create_projects_table', 1),
(40, '2026_10_07_161251_add_project_id_to_targets_table', 1),
(41, '2026_10_07_162336_create_project_divisions_table', 1),
(42, '2026_10_08_111331_add_cross_division_fields_to_projects_targets_subtargets_tables', 1),
(43, '2026_10_13_161737_add_profile_fields_to_users_table', 1),
(44, '2026_10_16_082309_add_asal_to_users_table', 1),
(45, '2026_10_16_130754_add_logbook_type_to_logbooks_table', 1),
(46, '2026_10_20_000001_add_employee_code_and_join_year_to_users_table', 1),
(47, '2026_10_20_000002_add_documentation_link_to_logbooks_table', 1),
(48, '2026_10_26_034729_create_permission_tables', 1),
(49, '2026_11_02_113500_make_progress_nullable_on_logbooks_table', 1),
(50, '2026_11_09_140000_add_multiple_documentation_to_logbooks_table', 1),
(51, '2026_xx_xx_xxxxxx_add_division_to_users_table', 1),
(52, '2026_11_23_100000_add_status_and_force_logout_to_users_table', 2),
(53, '2026_11_26_112603_create_email_otps_table', 2),
(54, '2026_11_27_140000_drop_status_from_users_table', 3),
(55, '2026_11_27_142748_create_notifications_table', 4),
(56, '2026_11_28_213227_add_username_to_users_table', 5),
(57, '2026_11_28_221128_create_user_credentials_table', 6),
(58, '2026_11_29_001533_make_email_nullable_on_users_table', 7),
(59, '2026_12_01_000010_drop_personal_auth_and_spatie_tables', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('010f27b1-0f12-49c7-8d27-37ed11b53314', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 104, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('01cb97aa-240a-4fc9-825c-c029374d4041', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 48, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('06e1c094-d9ed-41e7-96b6-0829af263e13', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 49, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('087ba3b4-861c-4174-a807-708794f0f6c1', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 57, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('09b11629-cb9a-4553-92b6-97a4727d11db', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 58, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('0bf1874d-7706-409f-b330-f3ff45dc1fff', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 56, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('0c086221-fe15-46f1-997b-d0736e8a5f2a', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 57, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('10a4e8a2-9abd-4a96-a4e7-b261257d5014', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 55, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('127c6871-439a-424c-aed6-f027e6bcee7e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 49, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('12b5117d-0ecf-44cd-a3f3-db0023040dd3', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 43, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('13232ae1-5284-4db0-b0e6-2003f30be6c4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 105, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('13bb8cfb-10a8-4fc7-a58f-64d271810017', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 55, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-29 10:45:09', '2026-11-27 07:32:48', '2026-11-29 10:45:09'),
('155de8ad-fd07-4907-b05d-6eeb433ac8f8', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 103, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('1913868e-3bac-4c95-b726-bac3cb661864', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 59, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('19a54052-ec78-47d2-981c-4d2c57c58a2f', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 44, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('1f1e2d03-4eb7-40cf-ad24-a9111b9a7df9', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 43, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('23695d53-1617-4e55-a1b3-8e9ebd4b836a', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 200, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-27 08:00:43', '2026-11-27 07:55:33', '2026-11-27 08:00:43'),
('2436868a-ce8b-40e9-9982-5a74e45e56b9', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 43, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('254bdf34-cebd-4cee-b01d-ba35093018fc', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 2, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('25da911f-8260-4bc1-8b2d-cb2e2af0790f', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 208, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('26551c89-27d5-4c3b-8737-e45c7acee7d2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 1, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Selamat Ulang Tahun untuk Anda, Admin! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu.\"}', '2026-11-27 07:38:10', '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('269861ff-6dbb-4cae-97d1-48210e3be76b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 222, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('288ed105-f6ab-48ab-917f-67167e262d1c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 48, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('28da8e0e-62ce-42b2-af9b-f6a494a989c6', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 49, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('2a07526a-d481-4993-b73b-8247ff9d4708', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 53, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-27 07:47:00', '2026-11-27 07:38:10', '2026-11-27 07:47:00'),
('2b72152b-1c70-49b3-8263-addb7134bead', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 45, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-27 07:43:21', '2026-11-27 07:38:10', '2026-11-27 07:43:21'),
('2da00119-3bfd-4a4e-b944-44cbbf6905e9', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 102, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('30a7c8eb-2bfd-43da-9ea9-db49f8326e1c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 213, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('317b4954-ed29-4bfc-a479-f84c6d429bc1', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 106, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('3411b5f0-d86e-43b5-8484-c78103130b34', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 53, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('34d85a4c-c5a4-41d5-8aa0-28d5ad75fd8f', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 226, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('34db032a-4303-483f-a5ec-5ad8d249986b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 57, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('35dc11f1-aeb2-4bbe-8d8f-39fef555895e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 55, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('37a8ade5-e36d-4c99-8231-1d2a78d7177c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 2, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-30 07:30:28', '2026-11-27 07:32:48', '2026-11-30 07:30:28'),
('383eb870-3682-42b4-9db1-2f2b896bee7e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 228, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Selamat Ulang Tahun untuk Anda, Samuel Rizki Sinambela! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu.\"}', '2026-12-03 09:44:20', '2026-12-03 09:44:03', '2026-12-03 09:44:20'),
('3855389c-b145-462d-8cc2-832f084635c3', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 59, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('3903d351-9b90-47f9-892f-7f360394f3a2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 58, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('3bf65e43-c7b3-4375-b478-17d5e47637e0', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 214, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('3c39d242-427a-497e-8e16-81b3cca0ff11', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 224, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('3cb2ccb3-167e-489d-8eae-902efad34615', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 43, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('3e0ee34d-a043-4d57-8b8e-6e18b9ff9bfc', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 45, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Selamat Ulang Tahun untuk Anda, Ika Yuliasari! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu.\"}', '2026-11-27 08:00:27', '2026-11-27 07:32:48', '2026-11-27 08:00:27'),
('3f30f30e-871a-4d10-b3c2-d469036fbab4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 48, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('3f5cccd3-9571-4101-a9f8-ee061a617047', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 60, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('426a1a48-0ecd-40fc-b76c-6dddff2efeb2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 45, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('44803a80-4a8a-4501-9393-6faeb74d852f', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 44, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('45023ee5-7fef-4400-b54d-4e9bdb76a471', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 53, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('45a8b5b9-aab0-4f6b-b557-b6009f36cc8b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 50, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('45e1262b-b853-47b7-8072-6fb99f34b471', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 225, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('46812383-4d4d-49ca-9762-acc6ea58e368', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 1, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('47a544b3-8f24-4176-a2af-3f827cae9649', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 209, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('4b9a3bbb-b097-48c4-93a5-b82b779812ca', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 2, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('4be0b76f-04f1-41e4-a961-5ad0d162bedb', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 48, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('4e866662-44ae-4e0b-81ca-a8678f557480', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 60, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('5471a69a-11fa-42e7-b86f-57029f2abd77', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 46, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('588e85c0-d64d-4381-8693-9c6f06fb8eb4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 50, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('5b1ff288-6072-4294-b35c-b07f93ec923e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 1, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-29 13:46:24', '2026-11-27 08:01:27', '2026-11-29 13:46:24'),
('5bfb85a6-b254-4e40-a893-0f967dc869ce', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 47, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('5e31b64b-2f91-4f01-8205-b405c8fcfe5e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 46, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('5e548aa2-bf53-49c9-87a2-93f6e6ce5795', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 56, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('60e862c4-4ee4-4833-8a6a-c5596f9f4d80', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 52, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('62c8ae8a-c053-4680-a11b-53e666e1616f', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 52, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('6a02b20f-a1db-441e-8955-2150466251fd', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 46, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('6fe61b8e-6f4d-4352-86dc-1817014ae23b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 105, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:49', '2026-11-27 07:32:49'),
('7074a197-2646-4a3a-9516-d2a6b919c0a4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 218, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('71de3b9b-b3ab-4e3f-b797-d3db9ba0cf2a', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 106, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('7225c776-e923-456f-b6aa-86d7dfc7de14', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 50, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('7409c74f-a1c5-4b70-ab35-4f4563a200bf', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 223, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('76bb660b-7a9e-4e1a-8fdc-d8660f5237e3', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 52, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('779626db-0508-46fa-9c17-1d0790b00d22', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 105, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('7804b559-338a-449a-aa33-5ea0f71e7fb1', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 200, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Selamat Ulang Tahun untuk Anda, samuel sinambela! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu.\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('7a340be1-48ad-490a-a813-930afc1fe3c3', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 59, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('7f71242b-9ed1-442c-81fc-383e92da77e9', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 106, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('7fc7b6c8-852f-4fea-bf92-5134db67b421', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 58, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('82adecf3-e9df-4430-89e1-17cbeef2166c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 60, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('840bcb9b-a4c9-465d-9eed-7f05b24f8def', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 50, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('884b5ad7-6e8e-4870-becd-ece259e93c51', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 56, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('8901e02f-1dea-4e97-ab69-7b63a336b049', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 44, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('8ab89955-b4d4-4832-a0bd-c1f5cac2af2b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 55, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-29 10:45:11', '2026-11-27 07:38:10', '2026-11-29 10:45:11'),
('8b0f1ebf-637a-41f1-bf95-65ba983fc0c2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 2, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-30 07:30:15', '2026-11-27 07:38:10', '2026-11-30 07:30:15'),
('8b996d76-bc8e-4be2-b167-b0a724b8dfb6', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 207, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Selamat Ulang Tahun untuk Anda, Samuel Sinambela! Semoga senantiasa diberikan kesehatan, kebahagiaan, dan kesuksesan selalu.\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('8cc7c566-4993-477c-bc11-8c950467aeb2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 52, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('8d295bf9-b2e8-4872-87e2-7ad18b20b33e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 53, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('8e36d1c0-f9eb-49b6-b104-0aa61c4461df', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 220, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('8ec55016-b10f-46cc-9ab9-ff1838a39198', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 50, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('91c883b6-1db4-442a-8b6f-81e9167f48be', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 106, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('94ddc384-9ce5-4e3a-bfad-ff269bf099b6', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 1, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('95bbf52e-e2bf-4721-ab65-4e89f2056e87', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 60, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('980a8535-2350-4a52-bbb1-1469191cab31', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 102, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('9810c53d-6b73-48e7-b9d0-2d0aa6e95762', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 59, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('991ce94f-fa68-4396-81da-cbe3b5a0e392', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 53, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42');
INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('9b7809e3-a55f-4e20-8d69-4a78061053ca', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 47, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('9de1d1f8-0122-4901-92ed-3c521a46d77c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 216, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('9e11164d-11f7-4655-b6ad-d91d2830fb20', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 103, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('9efdf531-dc6a-443f-8213-70fb38d63b10', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 46, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('a05112b6-02c7-4655-95eb-e8c8a5908b8c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 49, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('a4e4e3c2-142c-4e76-ae3e-8ee626219d15', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 49, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('a718c347-8142-49db-a428-5af230ba9fef', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 102, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('a758b847-4c97-4e1f-8920-fb68a7c4fc7b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 101, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('a9e28c90-1de4-477e-a173-620d4094b160', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 105, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('adc4ab3a-7515-482d-a6e4-570ac3716290', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 44, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('b1d36aee-b266-4092-892e-d7b7080f7bd6', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 102, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('b7ada956-5f4b-40ea-b369-8478244e4c83', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 57, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('b7f688bd-66e3-4445-91dc-3f21c68a13f8', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 1, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-27 07:34:19', '2026-11-27 07:32:48', '2026-11-27 07:34:19'),
('b96e5d22-6340-4861-944a-b8e17b0ac1b9', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 105, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('b989f08a-06f5-4df9-8fb1-52eb1f97f32b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 46, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('bba8927c-2819-4ce9-a2c7-58c9b8fa7033', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 104, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:49', '2026-11-27 07:32:49'),
('bba97873-e1de-4f5b-90b3-97e80326aeeb', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 101, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('bcc5f439-06f5-4691-9956-23740ee166b4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 103, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('bda564c5-9033-4512-87cd-106d2c201032', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 221, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('be68986b-eb30-4f92-8cab-2368b394c098', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 59, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('bea5215e-b120-4afa-8e52-f425fbd72279', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 52, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('c2fdfa1a-1f31-4d3e-ba42-a3cad688ea36', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 215, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('c4dc5dbc-dc90-4967-a426-443ab4d5403b', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 43, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('cab3ac3e-a442-4bba-b0bd-80b42d8e463d', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 45, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-28 14:05:05', '2026-11-27 08:01:27', '2026-11-28 14:05:05'),
('cecd5946-abd5-440e-912d-a3b49909acfe', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 55, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('cfb3e495-949a-459d-a2fb-59f2522df857', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 45, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('d446affe-fcf8-4655-ada3-bd18bb7b2257', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 106, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:49', '2026-11-27 07:32:49'),
('d875b796-d252-4b59-b380-9ccc346dc703', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 205, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('d97d609b-565e-408c-817b-1e978b982341', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 102, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('db16e915-5f9c-40c3-8707-de6372c4f578', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 104, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('db459af1-c87c-4704-babc-980792a11cbc', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 217, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('db7f6c09-eeed-453c-aef1-9d6fbc707168', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 101, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('dc974181-fe2b-4c0f-b26b-3aaeb0004eb2', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 227, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('dd0a79f7-c2e2-40b1-ac75-dba31d0a8faf', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 58, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('df850dfe-75e6-4851-b440-806290af029a', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 101, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('e2068daf-2cbd-404d-a573-b4c49b0d673c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 47, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('e256616b-46aa-4a92-8085-ff1faa604d10', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 57, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('e4467fae-b0aa-42f7-b232-fddd11805983', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 47, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('e8fd1912-63d9-4c93-968a-284f88b0cdf5', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 56, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('ea7ee6b9-3d3a-4b9b-b22b-93c8cc07322c', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 211, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('eb8060d5-3688-4888-a9ef-c7eb864f5ef1', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 60, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48'),
('eba6991f-0c0c-4c22-a652-ad8a884b9a51', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 219, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('ee5a2787-ee1f-4844-a014-bb70cc02184e', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 56, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('eee99985-d4c7-4655-aed4-aeafa2aff802', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 104, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('ef29402c-7bec-4099-80f1-d822e4121684', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 212, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('f076614d-f78b-46fb-b585-2b762a26c105', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 44, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('f0b0418c-1240-421c-b527-8f829b850604', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 47, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('f11945d9-36a5-49e5-8b9d-716aad6b1528', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 101, '{\"type\":\"birthday\",\"employee_id\":1,\"employee_name\":\"Admin\",\"employee_photo\":\"profile-photos\\/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg\",\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"27 Nov 2026\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Admin\",\"message\":\"Hari ini Admin sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:38:10', '2026-11-27 07:38:10'),
('f366dfc1-afdf-47b4-8bef-70b79f7b2e73', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 205, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('f42bc38d-5199-43d6-aab9-5c3625cad586', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 104, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('f5e89bfc-7291-443b-ac13-4910e8ef34a8', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 2, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', '2026-11-30 07:30:24', '2026-11-29 14:24:42', '2026-11-30 07:30:24'),
('f6cada34-1b1b-4503-a927-88857a274607', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 103, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('f81d8983-b30f-4811-b22a-d7506a9b74d4', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 210, '{\"type\":\"birthday\",\"employee_id\":228,\"employee_name\":\"Samuel Rizki Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"03 Dec 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Rizki Sinambela\",\"message\":\"Hari ini Samuel Rizki Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-12-03 09:44:03', '2026-12-03 09:44:03'),
('f9b421cf-bdf5-4a66-afd3-65c839763975', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 48, '{\"type\":\"birthday\",\"employee_id\":207,\"employee_name\":\"Samuel Sinambela\",\"employee_photo\":null,\"employee_department\":null,\"employee_division\":null,\"birth_date\":\"29 Nov 2000\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Samuel Sinambela\",\"message\":\"Hari ini Samuel Sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-29 14:24:42', '2026-11-29 14:24:42'),
('f9d8139f-5a84-4347-8f98-a8731e5f0d1a', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 103, '{\"type\":\"birthday\",\"employee_id\":200,\"employee_name\":\"samuel sinambela\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 2005\",\"celebration_year\":2026,\"title\":\"Ulang Tahun samuel sinambela\",\"message\":\"Hari ini samuel sinambela sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 08:01:27', '2026-11-27 08:01:27'),
('fa271d17-2dfa-4a55-8d81-113d8b7f6f30', 'App\\Notifications\\BirthdayNotification', 'App\\Models\\User', 58, '{\"type\":\"birthday\",\"employee_id\":45,\"employee_name\":\"Ika Yuliasari\",\"employee_photo\":null,\"employee_department\":\"Riset dan Inovasi TSTH2\",\"employee_division\":null,\"birth_date\":\"27 Nov 1990\",\"celebration_year\":2026,\"title\":\"Ulang Tahun Ika Yuliasari\",\"message\":\"Hari ini Ika Yuliasari sedang berulang tahun. Mari berikan ucapan dan doa terbaik!\"}', NULL, '2026-11-27 07:32:48', '2026-11-27 07:32:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `projects`
--

CREATE TABLE `projects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','pending','completed','inactive') NOT NULL DEFAULT 'active',
  `progress` int(11) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `projects`
--

INSERT INTO `projects` (`id`, `name`, `description`, `start_date`, `end_date`, `status`, `progress`, `created_by`, `created_at`, `updated_at`) VALUES
(4, 'Optimalisasi Produksi dan Pemanfaatan Hasil Panen Tanaman Greenhouse', 'Kegiatan optimalisasi proses produksi tanaman di greenhouse melalui pemantauan kondisi lingkungan, evaluasi hasil panen, serta identifikasi potensi pemanfaatan hasil panen menjadi produk bernilai tambah.', '2026-10-10', '2026-12-10', 'active', 0, 48, '2026-10-30 01:47:37', '2026-10-30 01:47:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `project_divisions`
--

CREATE TABLE `project_divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `project_divisions`
--

INSERT INTO `project_divisions` (`id`, `project_id`, `division_id`, `created_at`, `updated_at`) VALUES
(8, 4, 3, NULL, NULL),
(9, 4, 5, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_targets`
--

CREATE TABLE `sub_targets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `target_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `percentage` tinyint(3) UNSIGNED NOT NULL,
  `progress` int(11) NOT NULL DEFAULT 0,
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sub_targets`
--

INSERT INTO `sub_targets` (`id`, `target_id`, `title`, `description`, `percentage`, `progress`, `period_start`, `period_end`, `created_at`, `updated_at`) VALUES
(77, 33, 'Pendataan Dokumen Administrasi', 'Mengumpulkan, memeriksa, dan mengelompokkan dokumen administrasi yang diperlukan.', 25, 0, '2026-09-01', '2026-09-07', '2026-10-20 18:51:22', '2026-10-20 18:51:22'),
(78, 33, 'Pengelolaan Surat dan Arsip', 'Menyusun surat, memperbarui arsip, dan memastikan dokumen tersimpan dengan baik.', 25, 0, '2026-09-08', '2026-09-14', '2026-10-20 18:51:53', '2026-10-20 18:51:53'),
(79, 33, 'Rekapitulasi Data Kegiatan', 'Mengumpulkan dan merekap data kegiatan dari setiap bagian terkait.', 25, 0, '2026-09-15', '2026-09-21', '2026-10-20 18:52:15', '2026-10-20 18:52:15'),
(80, 33, 'Penyusunan Laporan Administrasi', 'Menyusun laporan akhir administrasi dan memeriksa kelengkapan dokumen.', 25, 0, '2026-09-22', '2026-09-30', '2026-10-20 18:52:35', '2026-10-20 18:52:35'),
(81, 34, 'Evaluasi dan Laporan Operasional', 'Mengevaluasi hasil kegiatan dan menyusun laporan operasional.', 25, 100, '2026-09-22', '2026-09-30', '2026-10-20 18:54:38', '2026-10-20 20:08:57'),
(82, 34, 'Pelaksanaan dan Monitoring Operasional', 'Memantau kegiatan operasional dan mencatat kendala selama pelaksanaan.', 25, 70, '2026-09-15', '2026-09-21', '2026-10-20 18:55:08', '2026-10-20 20:08:18'),
(83, 34, 'Persiapan Pelaksanaan Kegiatan', 'Menyiapkan peralatan, fasilitas, dan kebutuhan berdasarkan rencana kerja.', 25, 70, '2026-09-08', '2026-09-14', '2026-10-20 18:55:37', '2026-10-20 20:07:47'),
(84, 34, 'Identifikasi Kebutuhan Operasional', 'Mendata kebutuhan alat, bahan, fasilitas, dan sumber daya kegiatan.', 25, 60, '2026-09-01', '2026-09-07', '2026-10-20 18:55:57', '2026-10-20 20:07:29'),
(85, 36, 'Pendataan dan Persiapan Sampel', 'Mendata sampel dan memeriksa kelengkapan informasi serta kebutuhan kegiatan.', 25, 100, '2026-09-01', '2026-09-07', '2026-10-20 19:34:57', '2026-10-20 20:38:56'),
(86, 36, 'Persiapan Data dan Peralatan', 'Memeriksa kesiapan data, peralatan, dan dokumentasi pendukung kegiatan genomic.', 25, 100, '2026-09-08', '2026-09-14', '2026-10-20 19:35:42', '2026-10-25 18:53:53'),
(87, 36, 'Pengelolaan Data Kegiatan', 'Mencatat, mengelompokkan, dan memeriksa kelengkapan data hasil kegiatan.', 25, 70, '2026-09-15', '2026-09-21', '2026-10-20 19:36:17', '2026-10-25 18:54:17'),
(88, 36, 'Rekapitulasi dan Laporan Genomic', 'Merekap data kegiatan dan menyusun dokumentasi serta laporan perkembangan.', 25, 100, '2026-09-22', '2026-09-30', '2026-10-20 19:36:38', '2026-11-08 18:58:02'),
(89, 37, 'Identifikasi Potensi Hilirisasi', 'Mendata hasil kegiatan atau produk yang berpotensi dikembangkan lebih lanjut.', 25, 100, '2026-09-01', '2026-09-07', '2026-10-20 19:37:44', '2026-10-20 20:21:35'),
(90, 37, 'Persiapan Pengembangan Produk', 'Mengumpulkan informasi dan menyiapkan kebutuhan pendukung pengembangan produk.', 25, 70, '2026-09-08', '2026-09-14', '2026-10-20 19:38:10', '2026-10-20 20:21:54'),
(91, 37, 'Monitoring Proses Hilirisasi', 'Mencatat perkembangan kegiatan dan mengidentifikasi kendala pelaksanaan.', 25, 0, '2026-09-15', '2026-09-21', '2026-10-20 19:38:33', '2026-10-20 19:38:33'),
(92, 37, 'Evaluasi dan Laporan Hilirisasi', 'Mengevaluasi hasil kegiatan serta menyusun laporan perkembangan hilirisasi.', 25, 0, '2026-09-22', '2026-09-30', '2026-10-20 19:38:51', '2026-10-20 19:38:51'),
(93, 38, 'Pemeriksaan Kondisi GH/SH', 'Memeriksa kondisi fasilitas, kebersihan area, dan kesiapan sarana pendukung.', 25, 100, '2026-09-01', '2026-09-07', '2026-10-20 19:39:29', '2026-10-21 01:36:40'),
(94, 38, 'Pemeliharaan Fasilitas dan Tanaman', 'Melaksanakan pemeliharaan rutin sesuai kebutuhan dan prosedur yang berlaku.', 25, 70, '2026-09-08', '2026-09-14', '2026-10-20 19:39:52', '2026-10-21 01:35:14'),
(95, 38, 'Monitoring Kondisi Tanaman', 'Mencatat kondisi tanaman, perkembangan pertumbuhan, dan temuan selama pemantauan.', 25, 100, '2026-09-15', '2026-09-21', '2026-10-20 19:40:18', '2026-10-21 01:36:46'),
(96, 38, 'Rekapitulasi Pemeliharaan dan Evaluasi', 'Merekap kegiatan pemeliharaan dan menyusun laporan kondisi GH/SH.', 25, 80, '2026-09-22', '2026-09-30', '2026-10-20 19:40:39', '2026-10-21 01:36:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `targets`
--

CREATE TABLE `targets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `project_id` bigint(20) UNSIGNED DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `target_progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `weight` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Bobot target per divisi',
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `status` enum('active','pending','completed','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `targets`
--

INSERT INTO `targets` (`id`, `project_id`, `department_id`, `division_id`, `title`, `description`, `target_progress`, `weight`, `period_start`, `period_end`, `status`, `created_at`, `updated_at`) VALUES
(33, NULL, 1, 2, 'Pengelolaan Administrasi dan Dokumentasi Kegiatan', 'Memastikan dokumen, data kegiatan, surat-menyurat, dan laporan administrasi tersusun rapi, lengkap, dan tepat waktu.', 0, 0.00, '2026-09-01', '2026-09-30', 'active', '2026-10-20 18:50:31', '2026-10-20 18:50:31'),
(34, NULL, 1, 1, 'Optimalisasi Kegiatan dan Pelaksanaan Operasional', 'Memastikan kegiatan operasional berjalan sesuai rencana, kebutuhan tersedia, serta pelaksanaan dan hasil kegiatan terdokumentasi.', 75, 0.00, '2026-09-01', '2026-09-30', 'active', '2026-10-20 18:53:32', '2026-10-20 20:08:57'),
(36, NULL, 2, 4, 'Pengelolaan Data dan Pelaksanaan Kegiatan Genomic', 'Mendukung persiapan kegiatan genomic, pengelolaan data sampel, dokumentasi proses, dan penyusunan laporan hasil kegiatan.', 93, 0.00, '2026-09-01', '2026-09-30', 'active', '2026-10-20 19:32:25', '2026-11-08 18:58:02'),
(37, NULL, 2, 5, 'Pengembangan dan Monitoring Kegiatan Hilirisasi', 'Mendukung pengelolaan kegiatan hilirisasi, dokumentasi proses, evaluasi hasil, serta penyusunan laporan perkembangan.', 43, 0.00, '2026-09-01', '2026-09-30', 'active', '2026-10-20 19:33:28', '2026-10-20 20:21:54'),
(38, NULL, 2, 3, 'Pemeliharaan dan Monitoring Greenhouse/Shade House', 'Memastikan kondisi fasilitas, pemantauan tanaman, pencatatan pemeliharaan, dan dokumentasi kegiatan GH/SH berjalan teratur.', 88, 0.00, '2026-09-01', '2026-09-30', 'active', '2026-10-20 19:34:02', '2026-10-21 01:36:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sub_target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `work_type` varchar(255) DEFAULT NULL,
  `other_work_type` varchar(255) DEFAULT NULL,
  `assigned_by` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `division_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `target_progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 100,
  `reported_progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `verified_progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('draft','assigned','in_progress','revision','completed') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tasks`
--

INSERT INTO `tasks` (`id`, `target_id`, `sub_target_id`, `work_type`, `other_work_type`, `assigned_by`, `assigned_to`, `department_id`, `division_id`, `title`, `description`, `target_progress`, `reported_progress`, `verified_progress`, `status`, `created_at`, `updated_at`) VALUES
(69, 34, 84, 'project', NULL, 57, 60, 1, 1, 'Pendataan Kebutuhan Operasional', 'Mendata alat, bahan, fasilitas, dan kebutuhan sumber daya untuk mendukung kegiatan operasional.', 100, 100, 60, 'in_progress', '2026-10-20 19:52:17', '2026-10-20 20:07:29'),
(70, 34, 83, 'project', NULL, 57, 58, 1, 1, 'Persiapan Fasilitas Operasional', 'Memeriksa dan menyiapkan peralatan serta fasilitas agar siap digunakan sesuai rencana kegiatan.', 100, 100, 70, 'in_progress', '2026-10-20 19:52:51', '2026-10-20 20:07:47'),
(71, 34, 82, 'project', NULL, 57, 59, 1, 1, 'Monitoring Pelaksanaan Operasional', 'Memantau kegiatan operasional, mencatat perkembangan pekerjaan, dan mendokumentasikan kendala.', 100, 100, 70, 'in_progress', '2026-10-20 19:53:21', '2026-10-20 20:08:18'),
(72, 34, 81, 'project', NULL, 57, 60, 1, 1, 'Penyusunan Laporan Operasional', 'Merekap pelaksanaan kegiatan, mengevaluasi hasil, dan menyusun laporan operasional.', 100, 100, 100, 'completed', '2026-10-20 19:53:50', '2026-10-20 20:08:57'),
(76, 36, 85, 'project', NULL, 46, 52, 2, 4, 'Pendataan Sampel Genomic', 'Mendata identitas sampel dan memeriksa kelengkapan informasi pendukung.', 100, 100, 100, 'completed', '2026-10-20 20:26:41', '2026-10-20 20:38:56'),
(77, 36, 86, 'project', NULL, 46, 50, 2, 4, 'Pemeriksaan Kesiapan Data dan Peralatan', 'Memeriksa kesiapan data, peralatan, dan dokumentasi pendukung kegiatan.', 100, 100, 100, 'completed', '2026-10-20 20:27:03', '2026-10-25 18:53:53'),
(78, 36, 87, 'project', NULL, 46, 52, 2, 4, 'Rekapitulasi Data Genomic', 'Mengelompokkan, memeriksa, dan memperbarui data hasil kegiatan genomic.', 100, 100, 70, 'in_progress', '2026-10-20 20:27:43', '2026-10-25 18:54:17'),
(79, 36, 88, 'project', NULL, 46, 50, 2, 4, 'Penyusunan Laporan Genomic', 'Menyusun rekapitulasi data, dokumentasi, dan laporan perkembangan kegiatan.', 100, 100, 100, 'completed', '2026-10-20 20:28:14', '2026-11-08 18:58:02'),
(80, 38, 93, 'project', NULL, 45, 53, 2, 3, 'Pemeriksaan Fasilitas GH/SH', 'Memeriksa kondisi fasilitas, kebersihan area, dan kesiapan sarana pendukung.', 100, 100, 100, 'in_progress', '2026-10-21 01:07:50', '2026-11-18 22:07:41'),
(81, 38, 94, 'project', NULL, 45, 44, 2, 3, 'Pemeliharaan Tanaman dan Fasilitas', 'Melaksanakan pemeliharaan rutin fasilitas dan tanaman sesuai kebutuhan.', 100, 100, 70, 'in_progress', '2026-10-21 01:08:13', '2026-10-21 01:35:14'),
(82, 38, 95, 'project', NULL, 45, 55, 2, 3, 'Monitoring Pertumbuhan Tanaman', 'Mengamati kondisi tanaman dan mencatat perkembangan serta temuan pemantauan.', 100, 100, 100, 'completed', '2026-10-21 01:08:51', '2026-10-21 01:36:46'),
(83, 38, 96, 'project', NULL, 45, 56, 2, 3, 'Laporan Pemeliharaan GH/SH', 'Merekap kegiatan pemeliharaan dan menyusun laporan kondisi fasilitas.', 100, 80, 80, 'in_progress', '2026-10-21 01:09:27', '2026-11-11 19:13:57');

--
-- Indeks untuk tabel yang dibuang
--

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
-- Indeks untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_logbook_id_foreign` (`logbook_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Indeks untuk tabel `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `divisions_name_unique` (`name`),
  ADD KEY `divisions_department_id_foreign` (`department_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `logbooks`
--
ALTER TABLE `logbooks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `logbooks_user_id_foreign` (`user_id`),
  ADD KEY `logbooks_reviewed_by_foreign` (`reviewed_by`),
  ADD KEY `logbooks_task_id_foreign` (`task_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indeks untuk tabel `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `project_divisions`
--
ALTER TABLE `project_divisions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_divisions_project_id_division_id_unique` (`project_id`,`division_id`),
  ADD KEY `project_divisions_division_id_foreign` (`division_id`);

--
-- Indeks untuk tabel `sub_targets`
--
ALTER TABLE `sub_targets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sub_targets_target_id_foreign` (`target_id`);

--
-- Indeks untuk tabel `targets`
--
ALTER TABLE `targets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `targets_department_id_foreign` (`department_id`),
  ADD KEY `targets_division_id_foreign` (`division_id`),
  ADD KEY `targets_project_id_foreign` (`project_id`);

--
-- Indeks untuk tabel `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_assigned_by_foreign` (`assigned_by`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`),
  ADD KEY `tasks_department_id_foreign` (`department_id`),
  ADD KEY `tasks_division_id_foreign` (`division_id`),
  ADD KEY `tasks_sub_target_id_foreign` (`sub_target_id`),
  ADD KEY `tasks_target_id_foreign` (`target_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `logbooks`
--
ALTER TABLE `logbooks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=502;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT untuk tabel `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `project_divisions`
--
ALTER TABLE `project_divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `sub_targets`
--
ALTER TABLE `sub_targets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT untuk tabel `targets`
--
ALTER TABLE `targets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT untuk tabel `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=200;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_logbook_id_foreign` FOREIGN KEY (`logbook_id`) REFERENCES `logbooks` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `divisions`
--
ALTER TABLE `divisions`
  ADD CONSTRAINT `divisions_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `logbooks`
--
ALTER TABLE `logbooks`
  ADD CONSTRAINT `logbooks_task_id_foreign` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `project_divisions`
--
ALTER TABLE `project_divisions`
  ADD CONSTRAINT `project_divisions_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_divisions_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `sub_targets`
--
ALTER TABLE `sub_targets`
  ADD CONSTRAINT `sub_targets_target_id_foreign` FOREIGN KEY (`target_id`) REFERENCES `targets` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `targets`
--
ALTER TABLE `targets`
  ADD CONSTRAINT `targets_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `targets_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `targets_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_sub_target_id_foreign` FOREIGN KEY (`sub_target_id`) REFERENCES `sub_targets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_target_id_foreign` FOREIGN KEY (`target_id`) REFERENCES `targets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
