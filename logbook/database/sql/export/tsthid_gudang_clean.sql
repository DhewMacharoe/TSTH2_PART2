-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 03 Des 2026 pada 21.59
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
-- Basis data: `tsthid_gudang`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aktivitas_gudangs`
--

CREATE TABLE `aktivitas_gudangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) NOT NULL DEFAULT 'Sistem',
  `user_role` varchar(255) DEFAULT NULL,
  `modul` varchar(255) NOT NULL DEFAULT 'gudang',
  `aksi` varchar(255) NOT NULL,
  `tipe_mutasi` varchar(255) NOT NULL DEFAULT 'netral',
  `barang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `jumlah` double DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `keterangan` text NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aktivitas_gudangs`
--

INSERT INTO `aktivitas_gudangs` (`id`, `user_id`, `user_name`, `user_role`, `modul`, `aksi`, `tipe_mutasi`, `barang_id`, `nama_barang`, `jumlah`, `satuan`, `keterangan`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 4, 'Dr. Hendra Wijaya', 'pic_lab', 'satuan', 'tambah', 'netral', NULL, NULL, NULL, NULL, 'Satuan baru \'ml\' [Barang Lab] (Kategori: Bahan Kimia) ditambahkan oleh Dr. Hendra Wijaya.', '127.0.0.1', '2026-11-20 01:06:05', '2026-11-20 01:06:05'),
(2, 4, 'Dr. Hendra Wijaya', 'pic_lab', 'satuan', 'tambah', 'netral', NULL, NULL, NULL, NULL, 'Satuan baru \'liter\' [Barang Lab] (Kategori: Bahan Kimia) ditambahkan oleh Dr. Hendra Wijaya.', '127.0.0.1', '2026-11-20 01:06:26', '2026-11-20 01:06:26'),
(3, 4, 'Dr. Hendra Wijaya', 'pic_lab', 'satuan', 'tambah', 'netral', NULL, NULL, NULL, NULL, 'Satuan baru \'botol(1 liter)\' [Barang Lab] (Kategori: Bahan Kimia) ditambahkan oleh Dr. Hendra Wijaya.', '127.0.0.1', '2026-11-20 01:06:41', '2026-11-20 01:06:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(50) DEFAULT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `merk` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) NOT NULL,
  `tipe_barang` varchar(20) NOT NULL DEFAULT 'lapangan',
  `jenis_barang` varchar(255) NOT NULL DEFAULT 'lapangan',
  `satuan_dasar` varchar(255) DEFAULT NULL,
  `konversi_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`konversi_detail`)),
  `gambar` varchar(255) DEFAULT NULL,
  `lokasi_blok` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barangs`
--

INSERT INTO `barangs` (`id`, `kode_barang`, `nama_barang`, `merk`, `kategori`, `tipe_barang`, `jenis_barang`, `satuan_dasar`, `konversi_detail`, `gambar`, `lokasi_blok`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '1111', 'Pupuk NPK Mutiara 16-16-16', 'YaraMila', 'Pupuk', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pupuk_npk.png', 'Blok A - Rak 1', NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(2, '3221', 'Cangkul Baja Hitam', 'Krokodil', 'Alat Budidaya', 'lapangan', 'lapangan', NULL, NULL, 'barangs/cangkul_baja.png', 'Blok B - Rak 2', NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(3, '2311', 'Pestisida Pembasmi Hama', 'Regent 50 SC', 'Bahan Kimia', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pestisida_regent.png', 'Blok C - Rak 1', NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(4, '4951', 'Bibit Pohon Jati Unggul', 'Perhutani', 'Bibit Tanaman', 'lapangan', 'lapangan', NULL, NULL, 'barangs/bibit_jati.png', 'Area Pembibitan Utara', NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(5, '1112', 'Pupuk NPK Mutiara 16-16-16', 'YaraMila', 'Pupuk', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pupuk_npk.png', 'Blok A - Rak 1', NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(6, '3222', 'Cangkul Baja Hitam', 'Krokodil', 'Alat Budidaya', 'lapangan', 'lapangan', NULL, NULL, 'barangs/cangkul_baja.png', 'Blok B - Rak 2', NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(7, '2312', 'Pestisida Pembasmi Hama', 'Regent 50 SC', 'Bahan Kimia', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pestisida_regent.png', 'Blok C - Rak 1', NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(8, '4952', 'Bibit Pohon Jati Unggul', 'Perhutani', 'Bibit Tanaman', 'lapangan', 'lapangan', NULL, NULL, 'barangs/bibit_jati.png', 'Area Pembibitan Utara', NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(9, '1113', 'Pupuk NPK Mutiara 16-16-16', 'YaraMila', 'Pupuk', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pupuk_npk.png', 'Blok A - Rak 1', NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(10, '3223', 'Cangkul Baja Hitam', 'Krokodil', 'Alat Budidaya', 'lapangan', 'lapangan', NULL, NULL, 'barangs/cangkul_baja.png', 'Blok B - Rak 2', NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(11, '2313', 'Pestisida Pembasmi Hama', 'Regent 50 SC', 'Bahan Kimia', 'lapangan', 'lapangan', NULL, NULL, 'barangs/pestisida_regent.png', 'Blok C - Rak 1', NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(12, '4953', 'Bibit Pohon Jati Unggul', 'Perhutani', 'Bibit Tanaman', 'lapangan', 'lapangan', NULL, NULL, 'barangs/bibit_jati.png', 'Area Pembibitan Utara', NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang_batches`
--

CREATE TABLE `barang_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `batch_no` varchar(20) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_kedatangan` date NOT NULL,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `satuan` varchar(255) DEFAULT NULL,
  `stok_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`stok_detail`)),
  `status_keterbukaan` varchar(255) NOT NULL DEFAULT 'Utuh',
  `kondisi` varchar(255) NOT NULL DEFAULT 'Bagus',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barang_batches`
--

INSERT INTO `barang_batches` (`id`, `batch_no`, `created_by`, `barang_id`, `tanggal_kedatangan`, `tanggal_kadaluarsa`, `stok`, `satuan`, `stok_detail`, `status_keterbukaan`, `kondisi`, `created_at`, `updated_at`) VALUES
(1, '001', NULL, 1, '2026-11-10', '2027-05-20', 150, 'sack', '[{\"satuan\":\"sack\",\"kondisi\":\"Tersegel\",\"stok\":150}]', 'Utuh', 'Tersegel', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(2, '001', NULL, 2, '2026-10-20', NULL, 25, 'unit', '[{\"satuan\":\"unit\",\"kondisi\":\"Baru\",\"stok\":25}]', 'Utuh', 'Baru', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(3, '001', NULL, 3, '2026-09-20', '2027-11-20', 0, 'botol', '[{\"satuan\":\"botol\",\"kondisi\":\"Tersegel\",\"stok\":0}]', 'Utuh', 'Tersegel', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(4, '001', NULL, 4, '2026-11-15', NULL, 500, 'bibit', '[{\"satuan\":\"bibit\",\"kondisi\":\"Bagus\",\"stok\":500}]', 'Utuh', 'Bagus', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(5, '001', NULL, 5, '2026-11-10', '2027-05-20', 150, 'sack', '[{\"satuan\":\"sack\",\"kondisi\":\"Tersegel\",\"stok\":150}]', 'Utuh', 'Tersegel', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(6, '001', NULL, 6, '2026-10-20', NULL, 25, 'unit', '[{\"satuan\":\"unit\",\"kondisi\":\"Baru\",\"stok\":25}]', 'Utuh', 'Baru', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(7, '001', NULL, 7, '2026-09-20', '2027-11-20', 0, 'botol', '[{\"satuan\":\"botol\",\"kondisi\":\"Tersegel\",\"stok\":0}]', 'Utuh', 'Tersegel', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(8, '001', NULL, 8, '2026-11-15', NULL, 500, 'bibit', '[{\"satuan\":\"bibit\",\"kondisi\":\"Bagus\",\"stok\":500}]', 'Utuh', 'Bagus', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(9, '001', NULL, 9, '2026-11-10', '2027-05-20', 150, 'sack', '[{\"satuan\":\"sack\",\"kondisi\":\"Tersegel\",\"stok\":150}]', 'Utuh', 'Tersegel', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(10, '001', NULL, 10, '2026-10-20', NULL, 25, 'unit', '[{\"satuan\":\"unit\",\"kondisi\":\"Baru\",\"stok\":25}]', 'Utuh', 'Baru', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(11, '001', NULL, 11, '2026-09-20', '2027-11-20', 0, 'botol', '[{\"satuan\":\"botol\",\"kondisi\":\"Tersegel\",\"stok\":0}]', 'Utuh', 'Tersegel', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(12, '001', NULL, 12, '2026-11-15', NULL, 500, 'bibit', '[{\"satuan\":\"bibit\",\"kondisi\":\"Bagus\",\"stok\":500}]', 'Utuh', 'Bagus', '2026-11-19 19:41:55', '2026-11-19 19:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `category`, `title`, `description`, `date`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Berita', 'Ekspedisi Peradaban Kemenyan Sumatera: Mengungkap Jejak Riset, Resin, dan Ritual', '<p>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) melaksanakan <strong>Ekspedisi Peradaban Kemenyan Sumatera</strong> pada Juli–Agustus 2025. Program riset ini dikembangkan untuk menelusuri hubungan antara kemenyan (<i>Styrax</i> spp.), masyarakat, ekosistem hutan, sejarah perdagangan, serta peluang pengembangannya dalam bioekonomi Indonesia.</p><p>Kemenyan tidak hanya dikenal sebagai hasil hutan bernilai ekonomi. Bagi masyarakat di sejumlah wilayah Sumatera Utara, khususnya Tapanuli dan Humbang Hasundutan, kemenyan merupakan bagian dari kehidupan sosial, budaya, dan pengetahuan yang diwariskan antargenerasi.</p><p>Melalui ekspedisi ini, TSTH2 berupaya mengungkap bagaimana resin aromatik dari hutan Sumatera membentuk sistem pengelolaan lahan, mata pencaharian masyarakat, tradisi lokal, dan jaringan perdagangan yang berkembang hingga ke pasar internasional.</p><h2>Menelusuri Jejak Peradaban Kemenyan</h2><p>Sejak masa perdagangan kuno, kemenyan telah dikenal sebagai salah satu resin aromatik penting. Komoditas ini digunakan dalam berbagai kegiatan budaya, spiritual, pengobatan tradisional, serta perdagangan lintas wilayah.</p><p>Masyarakat penghasil kemenyan memiliki pengetahuan khusus mengenai pemilihan pohon, penyadapan, pemanenan resin, pembagian lahan, dan pemeliharaan kawasan hutan. Praktik tersebut menunjukkan bahwa kemenyan tidak dapat dipisahkan dari sistem sosial dan ekologis masyarakat setempat.</p><p>Ekspedisi ini mendokumentasikan pengetahuan tersebut melalui pendekatan etnobotani dan sejarah ekologi. Dokumentasi dilakukan untuk memahami hubungan antara manusia dan hutan sekaligus menjaga pengetahuan lokal agar tetap relevan bagi generasi mendatang.</p><h2>Menghubungkan Sains dan Pengetahuan Lokal</h2><p>Ekspedisi Peradaban Kemenyan Sumatera melibatkan berbagai pendekatan keilmuan, mulai dari kimia bahan alam, biologi, ekologi, antropologi, hingga ekonomi.</p><p>Dari sisi ilmiah, riset diarahkan pada karakterisasi resin dan senyawa volatil yang terkandung di dalamnya. Kajian ini penting untuk memahami kualitas, karakter aroma, dan potensi pemanfaatan kemenyan sebagai bahan baku produk bernilai tambah.</p><p>Pada aspek ekologi, pengamatan dilakukan terhadap kondisi pohon, habitat, karakteristik tanah, ketinggian wilayah, regenerasi tanaman, serta praktik pengelolaan yang diterapkan masyarakat. Informasi tersebut diperlukan untuk mendukung pengelolaan hutan kemenyan yang produktif dan berkelanjutan.</p><p>Pendekatan antropologi dan etnobotani juga digunakan untuk menggali pengetahuan masyarakat mengenai kemenyan. Pengetahuan lokal tersebut menjadi bagian penting dalam menjaga keseimbangan antara pemanfaatan ekonomi dan keberlanjutan ekosistem.</p><h2>Dari Resin Menuju Produk Bernilai Tambah</h2><p>Kemenyan Sumatera memiliki peluang besar untuk dikembangkan dalam industri parfum, kosmetik alami, aromaterapi, produk perawatan tubuh, kesehatan, dan industri berbasis bahan alam lainnya.</p><p>Melalui program ini, TSTH2 mulai mengeksplorasi pengembangan ekstrak aromatik, bahan dasar parfum alami, serta formulasi berbasis senyawa bioaktif. Pengembangan tersebut memerlukan proses riset yang mencakup karakterisasi bahan, standardisasi mutu, pengujian keamanan, dan pengembangan teknologi pengolahan.</p><p>Upaya hilirisasi diharapkan dapat meningkatkan posisi kemenyan dari sekadar bahan mentah menjadi produk yang memiliki nilai ekonomi dan daya saing lebih tinggi.</p><h2>Masyarakat sebagai Mitra Utama</h2><p>Ekspedisi ini menempatkan masyarakat lokal sebagai mitra utama dalam pengembangan kemenyan. Di berbagai desa, resin kemenyan masih menjadi salah satu sumber penghidupan penting bagi keluarga petani.</p><p>Namun, keterbatasan pengolahan dan panjangnya rantai perdagangan menyebabkan nilai ekonomi yang diterima masyarakat belum optimal. Karena itu, TSTH2 mendorong pengembangan model peningkatan nilai tambah yang melibatkan petani dan komunitas lokal.</p><p>Model tersebut dapat dikembangkan melalui penguatan kelembagaan petani, peningkatan mutu resin, diversifikasi produk, pengembangan koperasi berbasis riset, serta penerapan sistem agroforestri yang berkelanjutan.</p><p>Pendekatan ini diharapkan dapat meningkatkan kesejahteraan masyarakat sekaligus menjaga keberadaan hutan kemenyan sebagai bagian dari lanskap ekologis dan budaya Sumatera.</p><h2>Menjaga Warisan, Membangun Masa Depan</h2><p>Bagi TSTH2, kemenyan merupakan <strong>warisan hidup</strong> yang menghubungkan alam, ilmu pengetahuan, budaya, dan ekonomi masyarakat.</p><p>Ekspedisi Peradaban Kemenyan Sumatera menjadi langkah awal untuk membangun basis pengetahuan yang lebih kuat mengenai biodiversitas, praktik tradisional, potensi industri, dan masa depan pengelolaan kemenyan.</p><p>Melalui integrasi antara kearifan lokal dan sains modern, Sumatera diharapkan tidak hanya dikenal sebagai wilayah penghasil resin, tetapi juga sebagai pusat pengetahuan, inovasi, dan pengembangan produk berbasis kemenyan.</p><p>Program ini menegaskan komitmen TSTH2 untuk menghasilkan riset yang tidak berhenti pada publikasi ilmiah, tetapi juga memberikan manfaat nyata bagi masyarakat, kelestarian lingkungan, penguatan ekonomi daerah, dan pengembangan bioekonomi Indonesia.</p>', '2025-09-07', '1776764138_ekspedisi-peradaban-kemenyan-sumatera--riset--resin--ritual.jpg', 'published', '2026-04-21 02:35:38', '2026-11-19 19:41:55'),
(2, 'Berita', 'TSTH2 Perkuat Sinergi Riset untuk Mempercepat Hilirisasi Produk', '<p><strong>24 Januari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) terus memperkuat kolaborasi lintas sektor untuk mempercepat transformasi hasil penelitian menjadi produk bernilai tambah yang memberikan dampak nyata bagi masyarakat.</p><p>Sebagai pusat riset herbal dan hortikultura, TSTH2 mendorong kemitraan strategis bersama Pemerintah Provinsi Sumatera Utara, Badan Riset dan Inovasi Nasional (BRIN), IPB University, Universitas Gadjah Mada, PT Mayora Indah Tbk, Balai Besar Pengawas Obat dan Makanan (BBPOM) di Medan, serta Pemerintah Kabupaten Humbang Hasundutan.</p><p>Kolaborasi yang melibatkan pemerintah, perguruan tinggi, lembaga penelitian, regulator, dan industri ini diarahkan untuk membangun ekosistem inovasi yang terintegrasi. Melalui sinergi tersebut, hasil penelitian diharapkan tidak berhenti pada publikasi ilmiah, tetapi dapat dikembangkan menjadi prototipe, teknologi, dan produk yang siap dimanfaatkan oleh masyarakat maupun industri.</p><h2>Dari Riset Menuju Produk Unggulan</h2><p>Melalui kolaborasi multipihak, TSTH2 menargetkan pengembangan berbagai prototipe produk unggulan berbasis tanaman herbal dan hortikultura. Program ini juga diarahkan untuk meningkatkan kapasitas penelitian, memperluas jejaring industri berkelanjutan, serta memperkuat dukungan terhadap proses komersialisasi hasil riset.</p><p>Kolaborasi akan dikembangkan melalui penelitian bersama, penyusunan proyek percontohan, pengembangan prototipe, pengujian produk, hingga pendampingan menuju kesiapan industri.</p><p>Setiap mitra memiliki peran yang saling melengkapi. Perguruan tinggi dan lembaga penelitian berkontribusi melalui kepakaran serta pengembangan teknologi, pemerintah mendukung kebijakan dan penguatan ekosistem, regulator memastikan aspek keamanan dan mutu, sedangkan industri menjadi mitra penting dalam pengembangan skala produksi dan akses pasar.</p><p>Pendekatan tersebut diharapkan dapat mempercepat perjalanan hasil penelitian dari laboratorium menuju produk yang aman, berkualitas, dan memiliki daya saing.</p><h2>Membangun Ekosistem Inovasi Terintegrasi</h2><p>Inisiatif ini menjadi bagian dari pengembangan ekosistem inovasi TSTH2 yang mencakup seluruh tahapan dari hulu hingga hilir.</p><p>Proses tersebut dimulai dari pengelolaan lahan dan sumber daya air untuk menjamin keberlanjutan budidaya tanaman. Tahapan berikutnya mencakup pengendalian kualitas bahan baku, pengembangan teknologi ekstraksi dan formulasi, pengujian keamanan serta mutu produk, hingga persiapan teknologi dan proses produksi menuju skala industri.</p><p>Integrasi setiap tahapan menjadi penting karena kualitas produk herbal dan hortikultura sangat dipengaruhi oleh mutu bahan baku sejak proses budidaya. Kondisi lahan, kualitas air, bahan tanam, metode panen, serta penanganan pascapanen dapat memengaruhi kandungan dan konsistensi bahan yang digunakan.</p><p>Dengan pendekatan terintegrasi, setiap hasil penelitian dapat dikembangkan secara lebih terukur dan ditelusuri. Proses tersebut juga membantu memastikan bahwa inovasi yang dihasilkan memiliki dasar ilmiah, memenuhi persyaratan mutu, serta relevan dengan kebutuhan pasar.</p><h2>Memperkuat Riset Pemuliaan Tanaman</h2><p>Selain pengembangan produk, TSTH2 turut memperkuat program pemuliaan tanaman untuk mengidentifikasi, mengembangkan, dan menghasilkan varietas unggul.</p><p>Program ini diarahkan untuk memperoleh varietas dengan produktivitas tinggi, kemampuan adaptasi yang baik, kualitas hasil yang konsisten, serta karakter yang sesuai dengan kebutuhan petani dan industri.</p><p>Pengembangan varietas unggul menjadi salah satu fondasi penting dalam membangun sistem pertanian yang berkelanjutan. Varietas yang produktif dan adaptif dapat membantu petani menghadapi perubahan kondisi lingkungan, serangan organisme pengganggu tanaman, serta berbagai tantangan dalam proses budidaya.</p><p>Selain meningkatkan kinerja tanaman, program pemuliaan juga diharapkan mampu menjamin ketersediaan bahan baku yang berkelanjutan bagi kegiatan penelitian dan pengembangan industri.</p><p>Ketersediaan bahan baku dengan mutu yang terjaga akan memperkuat proses standardisasi produk, meningkatkan konsistensi produksi, serta mendukung pengembangan rantai nilai herbal dan hortikultura nasional.</p><h2>Mendukung Kemandirian Pangan dan Industri Berbasis Hayati</h2><p>Kolaborasi yang dikembangkan TSTH2 tidak hanya berorientasi pada penciptaan produk komersial. Program tersebut juga diarahkan untuk memperkuat kemandirian pangan, meningkatkan kapasitas pertanian nasional, dan mendukung pertumbuhan industri berbasis sumber daya hayati Indonesia.</p><p>Di tengah perubahan iklim, dinamika pasar, dan meningkatnya kebutuhan terhadap produk yang aman serta berkelanjutan, pengembangan varietas unggul dan produk berbasis penelitian menjadi semakin penting.</p><p>Indonesia memiliki biodiversitas yang besar dan sumber daya genetik tanaman yang beragam. Namun, potensi tersebut memerlukan dukungan riset, teknologi, standardisasi, serta kemitraan industri agar dapat memberikan nilai tambah yang lebih tinggi.</p><p>Melalui integrasi antara riset, budidaya, pengujian, pengembangan teknologi, dan hilirisasi, TSTH2 berupaya mengubah potensi biodiversitas menjadi inovasi yang mampu menjawab kebutuhan masyarakat dan industri.</p><h2>Kolaborasi untuk Dampak yang Lebih Besar</h2><p>Penguatan sinergi lintas sektor menjadi langkah penting dalam mempercepat proses hilirisasi hasil penelitian. Tidak ada satu institusi yang dapat menjalankan seluruh proses pengembangan produk secara mandiri, mulai dari penelitian dasar hingga komersialisasi.</p><p>Karena itu, keterlibatan pemerintah, akademisi, peneliti, regulator, industri, dan pemerintah daerah menjadi kekuatan utama dalam membangun ekosistem inovasi yang berkelanjutan.</p><p>Melalui kolaborasi ini, TSTH2 menegaskan komitmennya untuk menghadirkan riset yang tidak hanya unggul secara ilmiah, tetapi juga menghasilkan solusi yang dapat diterapkan.</p><p>Dengan menghubungkan kekuatan ilmu pengetahuan, teknologi, kebijakan, dan industri, TSTH2 terus mendorong lahirnya produk herbal dan hortikultura yang berkualitas, berdaya saing, serta memberikan manfaat nyata bagi petani, masyarakat, dan perekonomian nasional.</p>', '2026-01-24', '1785740311_tsth2-perkuat-sinergi-riset-untuk-mempercepat-hilirisasi-produk.jpg', 'published', '2026-08-02 23:58:31', '2026-11-19 19:41:55'),
(3, 'Berita', 'TSTH2 Membangun Laboratorium Berkelas Dunia melalui Penerapan Standar ISO', '<p><strong>6–7 Februari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menyelenggarakan pelatihan penerapan standar ISO sebagai langkah strategis dalam membangun laboratorium yang kompeten, profesional, dan tepercaya. Kegiatan tersebut berlangsung di Ruang Rapat Lantai 1, Gedung Manajemen TSTH2.</p><p>Pelatihan ini merupakan bagian dari upaya TSTH2 dalam mempersiapkan sistem pengelolaan laboratorium yang terstruktur sekaligus memperkuat kesiapan menuju proses akreditasi. Melalui pemahaman standar yang tepat, laboratorium diharapkan mampu menjaga konsistensi proses kerja, menjamin validitas hasil, dan meningkatkan kepercayaan terhadap layanan pengujian maupun penelitian yang dilakukan.</p><p>“Penerapan standar ISO merupakan langkah awal yang strategis untuk menjadi laboratorium yang kompeten dan tepercaya. Melalui pemahaman standar yang tepat, laboratorium dapat membangun sistem mutu yang terstruktur, memastikan hasil yang valid, dan memperkuat kesiapan menuju akreditasi,” ujar Direktur TSTH2, <strong>Sri Fatmawati, Ph.D.</strong></p><p>Menurut Sri Fatmawati, pelatihan tersebut menandai dimulainya transformasi laboratorium TSTH2 menuju institusi yang semakin kredibel, profesional, dan berdaya saing.</p><h2>Membangun Sistem Mutu yang Terstruktur</h2><p>Laboratorium yang kompeten tidak hanya ditentukan oleh ketersediaan instrumen dan fasilitas yang memadai. Keandalan laboratorium juga bergantung pada sistem kerja yang terdokumentasi, kompetensi personel, ketertelusuran proses, pengendalian mutu, serta konsistensi dalam menjalankan prosedur.</p><p>Melalui pelatihan ini, staf laboratorium memperoleh pemahaman mengenai prinsip-prinsip sistem manajemen mutu yang perlu diterapkan dalam seluruh aktivitas laboratorium. Penerapan tersebut mencakup perencanaan kegiatan, pelaksanaan pengujian, pengelolaan dokumen dan data, pemeliharaan serta kalibrasi peralatan, evaluasi kompetensi personel, pengendalian risiko, hingga penanganan ketidaksesuaian.</p><p>Sistem mutu yang terstruktur diperlukan untuk memastikan setiap tahapan pekerjaan dilaksanakan dengan metode yang jelas, konsisten, dan dapat ditelusuri. Dengan demikian, hasil pengujian dan penelitian yang dihasilkan dapat dipertanggungjawabkan secara ilmiah serta memiliki tingkat keandalan yang tinggi.</p><p>Hal ini menjadi penting karena hasil laboratorium akan menjadi dasar bagi berbagai kegiatan TSTH2, mulai dari pengembangan bahan baku, penelitian tanaman herbal dan hortikultura, pengujian mutu dan keamanan, hingga hilirisasi produk berbasis biodiversitas.</p><h2>ISO sebagai Budaya Kerja</h2><p>Penerapan standar ISO bukan sekadar upaya untuk memenuhi persyaratan administratif atau memperoleh pengakuan formal. Lebih dari itu, ISO merupakan proses membangun budaya mutu, integritas, dan perbaikan berkelanjutan di kalangan staf laboratorium TSTH2.</p><p>Budaya mutu mendorong setiap personel untuk melaksanakan pekerjaan sesuai prosedur, menjaga ketelitian, dan bertanggung jawab terhadap kualitas setiap proses. Integritas diperlukan untuk memastikan bahwa seluruh data dan hasil pengujian dicatat, dikelola, serta dilaporkan secara benar dan transparan.</p><p>Sementara itu, prinsip perbaikan berkelanjutan mendorong laboratorium untuk terus mengevaluasi sistem kerja, mengidentifikasi kekurangan, dan melakukan penyempurnaan secara konsisten. Setiap hasil evaluasi tidak hanya dipandang sebagai temuan administratif, tetapi sebagai peluang untuk meningkatkan efektivitas dan kualitas layanan laboratorium.</p><p>Penerapan prinsip-prinsip tersebut menjadi dasar dalam memperkuat komitmen TSTH2 terhadap keunggulan. Dengan budaya kerja yang berorientasi pada mutu, laboratorium diharapkan mampu menjaga kepercayaan mitra dan memastikan bahwa setiap hasil yang dikeluarkan memenuhi standar yang dapat dipertanggungjawabkan.</p><h2>Komitmen sebagai Fondasi Utama</h2><p>Selama pelatihan, komitmen menjadi salah satu pesan utama yang ditekankan kepada seluruh peserta. Kompetensi teknis dan kelengkapan dokumentasi merupakan unsur penting dalam penerapan standar ISO. Namun, keberhasilan implementasinya sangat bergantung pada komitmen kepemimpinan dan keterlibatan seluruh anggota tim.</p><p>Penerapan standar tidak dapat dilakukan oleh satu individu atau satu bagian saja. Sistem mutu membutuhkan keterlibatan seluruh personel, mulai dari pimpinan, manajer laboratorium, analis, peneliti, teknisi, hingga staf administrasi.</p><p>Komitmen pimpinan diperlukan untuk memastikan tersedianya kebijakan, sumber daya, fasilitas, serta dukungan bagi peningkatan kompetensi personel. Di sisi lain, setiap anggota tim memiliki tanggung jawab untuk menjalankan prosedur secara konsisten, menjaga integritas data, melaporkan ketidaksesuaian, dan terlibat dalam proses evaluasi serta perbaikan.</p><p>Keterlibatan penuh seluruh tim menjadi fondasi agar sistem mutu tidak hanya tersusun dalam dokumen, tetapi benar-benar diterapkan dalam aktivitas laboratorium sehari-hari.</p><h2>Memperkuat Kredibilitas Riset TSTH2</h2><p>Penguatan laboratorium menjadi bagian penting dari pembangunan ekosistem riset TSTH2. Laboratorium dengan sistem mutu yang terstruktur akan mendukung pelaksanaan penelitian yang lebih andal, dapat ditelusuri, dan dapat dipertanggungjawabkan.</p><p>Keandalan hasil laboratorium juga berperan penting dalam mendukung standardisasi bahan baku, karakterisasi senyawa, pengujian mutu dan keamanan, pengembangan teknologi ekstraksi dan formulasi, serta hilirisasi hasil penelitian menjadi produk bernilai tambah.</p><p>Dengan penerapan standar yang konsisten, TSTH2 diharapkan dapat meningkatkan kepercayaan pemerintah, perguruan tinggi, lembaga penelitian, regulator, industri, dan berbagai mitra kolaborasi terhadap kapasitas laboratorium yang dimiliki.</p><p>Penguatan sistem mutu juga membuka peluang kerja sama yang lebih luas dalam bidang penelitian, pengujian, pengembangan teknologi, pemanfaatan fasilitas bersama, serta pengembangan produk herbal dan hortikultura yang memenuhi persyaratan mutu.</p><h2>Menuju Laboratorium Profesional dan Berdaya Saing</h2><p>Pelatihan penerapan standar ISO menjadi awal dari proses penguatan mutu laboratorium TSTH2 secara berkelanjutan. Setelah membangun pemahaman dasar, tahapan berikutnya memerlukan penyusunan dan penerapan sistem, peningkatan kompetensi personel, evaluasi berkala, audit internal, serta tindak lanjut terhadap setiap temuan dan ketidaksesuaian.</p><p>Melalui proses tersebut, TSTH2 menegaskan komitmennya untuk membangun laboratorium yang tidak hanya unggul dari sisi instrumen dan fasilitas, tetapi juga memiliki tata kelola, kompetensi, budaya kerja, dan sistem mutu yang kuat.</p><p>Transformasi ini diharapkan dapat memperkuat posisi TSTH2 sebagai pusat riset herbal dan hortikultura yang kredibel serta mampu menghasilkan data, teknologi, dan inovasi yang diakui secara nasional maupun internasional.</p><p>Bagi TSTH2, perjalanan menuju laboratorium berkelas dunia dimulai dari fondasi yang sama: komitmen untuk menjaga mutu, menjunjung integritas, dan terus melakukan perbaikan dalam setiap proses.</p>', '2026-02-07', '1785741067_tsth2-membangun-laboratorium-berkelas-dunia-melalui-penerapan-standar-iso.jpg', 'published', '2026-08-03 00:11:07', '2026-11-19 19:41:55'),
(4, 'Berita', 'Perkuat Sinergi, Satukan Langkah untuk TSTH2 yang Lebih Tangguh', '<p><strong>9–11 Februari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menyelenggarakan <strong>Annual Meeting dan Outbound</strong> di Berastagi sebagai forum strategis untuk merumuskan arah serta prioritas riset TSTH2 selama tiga tahun mendatang.</p><p>Kegiatan ini juga menjadi momentum untuk memperkuat kebersamaan, komunikasi, dan kekompakan seluruh staf dalam membangun organisasi yang semakin harmonis, tangguh, dan berdaya saing.</p><p>Pembahasan prioritas riset turut dihadiri oleh perwakilan Institut Teknologi Del dan Kawasan Hutan dengan Tujuan Khusus (KHDTK). Kehadiran berbagai unsur tersebut memperkuat komitmen bersama untuk menyelaraskan pengembangan TSTH2 dengan kebutuhan riset, inovasi, dan pembangunan berbasis potensi biodiversitas Indonesia.</p><h2>Menetapkan Arah Riset Tiga Tahun Mendatang</h2><p>Annual Meeting menjadi ruang penting bagi TSTH2 untuk mengevaluasi perkembangan program sekaligus menetapkan fokus kerja yang lebih terarah. Dalam pertemuan tersebut, peserta membahas berbagai peluang, tantangan, serta strategi pengembangan riset herbal dan hortikultura untuk tiga tahun ke depan.</p><p>TSTH2 menegaskan komitmennya untuk memusatkan kegiatan penelitian pada komoditas herbal dan hortikultura prioritas yang memiliki potensi ilmiah, ekonomi, dan sosial. Penentuan komoditas unggulan diperlukan agar sumber daya, fasilitas, dan kepakaran yang tersedia dapat dimanfaatkan secara lebih efektif dan menghasilkan dampak yang terukur.</p><p>Fokus riset tidak hanya diarahkan pada pengembangan ilmu pengetahuan, tetapi juga mencakup pemuliaan tanaman, peningkatan kualitas bahan baku, pengembangan teknologi budidaya, standardisasi, hingga hilirisasi produk bernilai tambah.</p><p>Melalui arah riset yang lebih fokus, TSTH2 diharapkan mampu mempercepat lahirnya inovasi yang relevan dengan kebutuhan petani, masyarakat, industri, dan pembangunan nasional.</p><h2>Komunikasi dan Kolaborasi sebagai Fondasi</h2><p>Salah satu pesan utama dalam kegiatan ini adalah pentingnya komunikasi yang efektif dan kolaborasi yang kuat dalam membangun organisasi.</p><p>Keberhasilan program tidak hanya ditentukan oleh kemampuan individu, tetapi juga oleh keselarasan antarunit, keterbukaan dalam berkomunikasi, serta kesediaan seluruh tim untuk saling mendukung.</p><p>Melalui sesi diskusi dan kegiatan kebersamaan, para peserta didorong untuk memahami peran masing-masing sekaligus melihat bagaimana setiap fungsi di TSTH2 saling terhubung. Peneliti, tenaga laboratorium, tim lapangan, manajemen, dan staf pendukung memiliki kontribusi yang sama pentingnya dalam memastikan seluruh program berjalan dengan baik.</p><p>Kolaborasi yang kuat akan membantu organisasi menghadapi tantangan secara lebih adaptif, mengambil keputusan dengan lebih efektif, dan menjaga kesinambungan program dalam jangka panjang.</p><h2>Memperluas Dampak melalui Program Magang Mahasiswa</h2><p>Sejalan dengan semangat kampus berdampak, TSTH2 juga akan mengembangkan program magang mahasiswa sebagai bagian dari penguatan ekosistem riset dan inovasi.</p><p>Program tersebut dirancang untuk memberikan kesempatan kepada mahasiswa agar terlibat secara langsung dalam kegiatan penelitian, pengelolaan laboratorium, budidaya tanaman, pengumpulan dan analisis data, serta pengembangan inovasi herbal dan hortikultura.</p><p>Keterlibatan mahasiswa diharapkan dapat memperluas kontribusi perguruan tinggi terhadap penyelesaian berbagai persoalan nyata. Pada saat yang sama, mahasiswa memperoleh pengalaman praktis, keterampilan riset, dan pemahaman yang lebih kuat mengenai hubungan antara ilmu pengetahuan dan penerapannya di lapangan.</p><p>Program magang juga akan menjadi ruang pertukaran gagasan antara mahasiswa, dosen, peneliti, dan tenaga profesional. Melalui interaksi tersebut, TSTH2 dapat mendorong lahirnya generasi peneliti muda yang adaptif, kolaboratif, dan berorientasi pada dampak.</p><h2>Membangun Tim yang Lebih Solid</h2><p>Selain membahas agenda riset, kegiatan outbound dirancang untuk memperkuat hubungan antarpersonel. Berbagai aktivitas kelompok menjadi sarana untuk melatih komunikasi, kepercayaan, kepemimpinan, koordinasi, serta kemampuan menyelesaikan tantangan secara bersama-sama.</p><p>Kebersamaan yang dibangun dalam kegiatan ini menjadi modal penting bagi TSTH2. Organisasi yang kuat membutuhkan tim yang tidak hanya kompeten, tetapi juga memiliki rasa saling percaya, kepedulian, dan tujuan yang sama.</p><p>Melalui interaksi di luar lingkungan kerja sehari-hari, para peserta dapat mengenal karakter dan cara kerja satu sama lain secara lebih dekat. Hal tersebut diharapkan dapat menciptakan lingkungan kerja yang lebih terbuka, positif, dan produktif.</p><h2>Bergerak Maju sebagai Satu Tim</h2><p>Annual Meeting dan Outbound 2026 menegaskan kembali komitmen TSTH2 untuk tumbuh sebagai organisasi yang berorientasi pada mutu, kolaborasi, dan dampak.</p><p>Dengan prioritas riset yang semakin terarah, komunikasi yang lebih kuat, serta kebersamaan yang terus diperkuat, TSTH2 siap melangkah menuju tiga tahun berikutnya dengan energi dan semangat baru.</p><p>Kegiatan ini bukan sekadar pertemuan tahunan, tetapi titik penting untuk menyatukan visi dan memperkuat komitmen seluruh tim. Setiap langkah yang diambil akan diarahkan untuk membangun ekosistem riset herbal dan hortikultura yang semakin relevan, kompetitif, dan memberikan manfaat nyata.</p><p>Setelah kegiatan ini, TSTH2 kembali dengan semangat yang diperbarui—lebih solid, lebih tangguh, dan siap bergerak maju sebagai satu tim untuk tumbuh bersama serta membentuk masa depan yang lebih kuat.</p>', '2026-02-12', '1785742024_perkuat-sinergi-satukan-langkah-untuk-tsth2-yang-lebih-tangguh.jpg', 'published', '2026-08-03 00:27:04', '2026-11-19 19:41:55'),
(5, 'Berita', 'Revitalisasi Berbuah: Panen Perdana Tomat di Kawasan TSTH2', '<p><strong>13 Januari 2026</strong> — Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) melaksanakan panen perdana tomat di lahan agroforestri seluas <strong>1,10 hektare</strong>. Panen ini menjadi salah satu hasil nyata dari revitalisasi kawasan yang sebelumnya merupakan lahan bekas tanaman eukaliptus dengan kondisi kurang produktif.</p><p>Melalui proses pemulihan dan pengelolaan secara bertahap, lahan tersebut kini mulai berkembang menjadi kawasan pertanian yang produktif. Keberhasilan panen tomat menunjukkan bahwa lahan dengan kondisi awal yang kurang mendukung tetap dapat dioptimalkan melalui penataan, perbaikan kondisi tanah, penerapan teknik budidaya yang tepat, serta kolaborasi dengan masyarakat lokal.</p><p>Pengelolaan lahan dilakukan bersama para petani lokal di bawah naungan <strong>CV Roberkat</strong>. Keterlibatan petani mencakup proses pengolahan lahan, penanaman, pemeliharaan tanaman, hingga pelaksanaan panen.</p><h2>Mengubah Lahan Terdegradasi Menjadi Produktif</h2><p>Sebelum direvitalisasi menjadi kawasan TSTH2, area tersebut merupakan lahan bekas penanaman eukaliptus yang memerlukan pemulihan dan penataan kembali. Kondisi tanah menjadi salah satu tantangan utama dalam pengembangan kawasan untuk kegiatan pertanian dan penelitian.</p><p>Revitalisasi dilakukan untuk memperbaiki fungsi lahan sekaligus membuka peluang pemanfaatan kawasan secara lebih produktif dan berkelanjutan. Budidaya tomat menjadi salah satu langkah dalam melihat kemampuan lahan mendukung pertumbuhan tanaman hortikultura setelah melalui proses pemulihan.</p><p>Panen perdana ini menjadi indikator awal bahwa proses revitalisasi mulai memberikan hasil. Keberhasilan tersebut juga menjadi bahan evaluasi untuk menyempurnakan pengelolaan tanah, teknik budidaya, pemupukan, pengairan, dan pemilihan komoditas yang sesuai dengan karakteristik kawasan.</p><h2>Bertumbuh Bersama Petani Lokal</h2><p>Keterlibatan petani lokal merupakan bagian penting dalam pengelolaan lahan agroforestri TSTH2. Para petani membawa pengalaman praktis mengenai kondisi lapangan, kebutuhan tanaman, serta berbagai tantangan yang muncul selama proses budidaya.</p><p>Di bawah naungan CV Roberkat, para petani bekerja bersama TSTH2 untuk mengembangkan lahan tersebut menjadi kawasan yang produktif. Kolaborasi ini mempertemukan pengalaman petani dengan pendekatan pengelolaan dan inovasi pertanian yang dikembangkan di TSTH2.</p><p>Proses tersebut juga menjadi ruang pertukaran pengetahuan. Pendekatan berbasis penelitian dapat diterapkan dan dievaluasi secara langsung di lahan, sementara pengalaman petani menjadi masukan penting untuk menghasilkan metode budidaya yang lebih sesuai dengan kondisi setempat.</p><p>Kolaborasi ini diharapkan tidak hanya meningkatkan produktivitas lahan, tetapi juga memperluas manfaat pengembangan kawasan bagi masyarakat di sekitar TSTH2.</p><h2>Panen Perdana, Langkah Awal Pengembangan</h2><p>Panen tomat ini bukan sekadar hasil dari satu musim tanam, tetapi menjadi penanda dimulainya pemanfaatan lahan revitalisasi secara lebih produktif.</p><p>Ke depan, kawasan agroforestri tersebut dapat dikembangkan melalui penanaman berbagai komoditas yang disesuaikan dengan kondisi lahan, tujuan penelitian, serta potensi ekonomi bagi masyarakat. Setiap tahapan pengelolaan akan terus diamati dan dievaluasi untuk menghasilkan sistem budidaya yang efektif dan berkelanjutan.</p><p>Pengembangan kawasan juga diarahkan untuk mengintegrasikan kegiatan penelitian, praktik pertanian, pengelolaan lingkungan, dan pemberdayaan masyarakat. Dengan pendekatan tersebut, lahan tidak hanya dimanfaatkan sebagai area produksi, tetapi juga sebagai ruang pembelajaran dan pengembangan inovasi.</p><h2>Revitalisasi yang Menghasilkan Dampak Nyata</h2><p>Panen perdana tomat menunjukkan bahwa revitalisasi lahan dapat memberikan dampak nyata ketika dilakukan melalui perencanaan yang terarah, pengelolaan yang konsisten, dan kolaborasi yang kuat.</p><p>Bagi TSTH2, keberhasilan ini sejalan dengan upaya membangun kawasan riset yang mampu menghubungkan ilmu pengetahuan dengan kebutuhan masyarakat dan lingkungan. Pengembangan lahan agroforestri diharapkan dapat menjadi bagian dari model pengelolaan kawasan yang produktif, inklusif, dan berkelanjutan.</p><p>Dari lahan bekas eukaliptus yang sebelumnya kurang produktif, kini tumbuh tanaman hortikultura yang memberikan hasil. Panen perdana tomat menjadi awal dari perjalanan panjang TSTH2 dalam mengubah lahan yang telah direvitalisasi menjadi sumber pengetahuan, produktivitas, dan manfaat bagi masyarakat lokal.</p>', '2026-01-13', '1785744330_dari-lahan-bekas-eukaliptus-tsth2-petik-panen-perdana-tomat.jpg', 'published', '2026-08-03 01:05:30', '2026-11-19 19:41:55'),
(6, 'Berita', 'Parsingguran II Panen Bawang Putih, TSTH2 dan CV Roberkat Perkuat Potensi Hortikultura', '<p><strong>24 Februari 2026</strong> — Hamparan bawang putih di Desa Parsingguran II, Kecamatan Pollung, Kabupaten Humbang Hasundutan, akhirnya memasuki masa panen. Umbi yang tumbuh di lahan CV Roberkat tersebut merupakan hasil kerja sama budidaya bersama Taman Sains Teknologi Herbal dan Hortikultura (TSTH2).</p><p>Panen ini merekam perjalanan selama satu musim tanam, mulai dari penyiapan lahan, penanaman, pemeliharaan, hingga pengangkatan umbi dari dalam tanah. Bagi TSTH2 dan CV Roberkat, hasil yang diperoleh bukan hanya bawang putih yang siap dipanen, tetapi juga sumber pembelajaran untuk memahami potensi budidayanya di dataran tinggi Humbang Hasundutan.</p><p>Setiap hasil panen memberikan informasi mengenai pertumbuhan tanaman, pembentukan umbi, respons terhadap kondisi lahan, serta efektivitas teknik budidaya yang diterapkan. Informasi tersebut penting sebagai dasar untuk menentukan perbaikan pada musim tanam berikutnya.</p><h2>Membaca Potensi dari Lahan</h2><p>Budidaya bawang putih sangat dipengaruhi oleh kondisi lingkungan. Suhu, ketinggian, struktur tanah, kelembapan, kualitas bahan tanam, serta ketepatan dalam pemeliharaan akan menentukan pertumbuhan dan mutu umbi yang dihasilkan.</p><p>Parsingguran II memiliki karakter dataran tinggi yang berpotensi mendukung pengembangan bawang putih. Namun, potensi suatu wilayah tidak cukup hanya dinilai berdasarkan kondisi geografis. Hasil budidaya di lapangan tetap menjadi ukuran penting untuk melihat kesesuaian tanaman terhadap lingkungan setempat.</p><p>Selama masa tanam, berbagai aspek menjadi perhatian, termasuk pertumbuhan daun, kesehatan tanaman, pembentukan umbi, pengelolaan air, pemupukan, dan pengendalian organisme pengganggu tanaman.</p><p>Panen yang dilaksanakan pada 24 Februari 2026 memberikan gambaran awal mengenai kemampuan bawang putih tumbuh pada kondisi lahan di Parsingguran II. Hasil tersebut akan menjadi bahan evaluasi untuk memahami bagian yang telah berjalan baik dan aspek yang masih perlu disempurnakan.</p><h2>Ketika Riset Hadir di Lapangan</h2><p>Kerja sama antara TSTH2 dan CV Roberkat mempertemukan pendekatan ilmiah dengan pengalaman pengelolaan pertanian secara langsung.</p><p>TSTH2 berkontribusi melalui kegiatan pengamatan, evaluasi, dan pengembangan metode budidaya. Sementara itu, CV Roberkat memiliki pengalaman dalam mengelola lahan serta memahami kondisi pertanian di wilayah tersebut.</p><p>Melalui kerja sama ini, setiap tantangan selama masa budidaya dapat menjadi bahan pembelajaran. Perbedaan ukuran umbi, keseragaman pertumbuhan, kondisi tanaman, efektivitas pemupukan, hingga ketepatan waktu panen dapat digunakan untuk menyusun strategi pengelolaan yang lebih baik.</p><p>Lahan budidaya tidak hanya berfungsi sebagai tempat produksi, tetapi juga sebagai ruang untuk menguji berbagai pendekatan. Pengetahuan yang diperoleh dari lapangan diharapkan dapat membantu pengembangan metode budidaya yang lebih sesuai dengan karakter lingkungan Humbang Hasundutan.</p><p>Kolaborasi seperti ini juga memperkuat hubungan antara penelitian dan kebutuhan nyata di sektor pertanian. Hasil riset dapat diuji secara langsung, sedangkan pengalaman di lapangan menjadi masukan penting bagi penyusunan program penelitian berikutnya.</p><h2>Panen Menjadi Awal Evaluasi</h2><p>Pengangkatan umbi dari dalam tanah bukan merupakan akhir dari proses budidaya. Setelah panen, hasil yang diperoleh masih perlu diamati dan dievaluasi dari berbagai sisi.</p><p>Evaluasi dapat mencakup ukuran dan keseragaman umbi, kondisi fisik, kualitas hasil, produktivitas lahan, serta tingkat keberhasilan tanaman selama masa pertumbuhan. Tahapan ini diperlukan untuk mengetahui efektivitas metode budidaya yang telah diterapkan.</p><p>Hasil evaluasi juga dapat digunakan untuk menentukan kebutuhan perbaikan, mulai dari pemilihan bahan tanam, pengolahan tanah, jarak tanam, pola pemupukan, pengelolaan air, hingga penanganan menjelang dan setelah panen.</p><p>Satu musim tanam memang belum cukup untuk menjawab seluruh tantangan dalam pengembangan bawang putih. Namun, setiap hasil memberikan pengetahuan baru yang dapat menjadi pijakan untuk meningkatkan kualitas budidaya pada musim berikutnya.</p><p>Dengan pengamatan yang konsisten, lahan di Parsingguran II dapat terus dikembangkan sebagai ruang pembelajaran sekaligus lokasi produksi bawang putih yang sesuai dengan kondisi daerah.</p><h2>Menumbuhkan Potensi Hortikultura Daerah</h2><p>Bawang putih merupakan salah satu komoditas hortikultura strategis yang masih membutuhkan penguatan dari sisi bahan tanam, produktivitas, kemampuan adaptasi, mutu hasil, dan kesinambungan produksi.</p><p>Pengembangan bawang putih di suatu daerah tidak dapat sepenuhnya mengandalkan metode yang diterapkan di wilayah lain. Setiap kawasan memiliki kondisi tanah, iklim, ketinggian, serta tantangan budidaya yang berbeda.</p><p>Karena itu, pengamatan langsung dan pembelajaran dari lahan lokal menjadi bagian penting dalam proses pengembangan. Pengetahuan tersebut dapat digunakan untuk memilih pendekatan yang paling sesuai dengan kondisi setempat.</p><p>Panen bawang putih di Parsingguran II menunjukkan bahwa pengembangan komoditas daerah dapat dimulai melalui kerja yang konkret. Proses tersebut dilakukan dengan menanam, mengamati, mengevaluasi, dan memperbaiki setiap tahapan budidaya secara berkelanjutan.</p><p>Bagi TSTH2 dan CV Roberkat, panen ini menjadi awal untuk melihat peluang pengembangan bawang putih yang lebih luas di Humbang Hasundutan.</p><p>Dari tanah Parsingguran II, bawang putih tidak hanya dipanen sebagai hasil pertanian. Setiap umbi juga membawa data, pengalaman, dan pengetahuan baru bagi pengembangan hortikultura berbasis potensi daerah.</p>', '2026-02-24', '1785748180_parsingguran-ii-panen-bawang-putih-tsth2-dan-cv-roberkat-perkuat-potensi-hortikultura.jpg', 'published', '2026-08-03 02:09:40', '2026-11-19 19:41:55'),
(7, 'Berita', 'Membaca Gen, Menjaga Masa Depan: TSTH2 Dorong Integrasi Genomik untuk Benih Unggul', '<p><strong>01 April 2026 - </strong>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) membahas penguatan riset perbenihan melalui integrasi teknologi genomik. Kegiatan ini dihadiri oleh <strong>Ketua Dewan Ekonomi Nasional (DEN)</strong>, tim dari <strong>College of Pharmaceutical Sciences, Zhejiang University</strong>, <strong>Jinxing Agricultural</strong>, perwakilan pemerintah provinsi, pemerintah kabupaten, serta berbagai pemangku kepentingan terkait.</p><p>Pertemuan tersebut membahas pemanfaatan genomik untuk mengidentifikasi karakter unggul tanaman, mempercepat pengembangan benih, serta memperkuat konservasi sumber daya genetik Indonesia.</p><p>Salah satu teknologi yang menjadi perhatian adalah <strong>DNBSEQ-T7</strong>, platform sequencing berkapasitas tinggi yang memungkinkan analisis materi genetik tanaman dalam skala besar. Teknologi ini dapat digunakan untuk mempelajari keragaman genetik, mengidentifikasi variasi genom, serta menyediakan informasi yang mendukung program pemuliaan tanaman.</p><h2>Mengintegrasikan Riset dari Genom hingga Lapangan</h2><p>TSTH2 mengintegrasikan berbagai tahapan riset, mulai dari analisis genomik, bioinformatika, pemuliaan tanaman, pengamatan karakter agronomis, hingga pengujian di lapangan.</p><p>Pendekatan ini memungkinkan data genetik tidak berhenti sebagai hasil sequencing, tetapi diterjemahkan menjadi informasi yang dapat digunakan dalam proses seleksi dan pengembangan benih unggul.</p><p>Kolaborasi dengan berbagai mitra juga mempertemukan kompetensi dari pemerintah, akademisi, peneliti, mitra internasional, dan sektor pertanian dalam satu agenda pengembangan yang saling terhubung.</p><h2>Dari Genom Menuju Benih Unggul</h2><p>Produktivitas, kualitas hasil, kemampuan beradaptasi, serta ketahanan tanaman terhadap tekanan lingkungan memiliki keterkaitan dengan faktor genetik. Teknologi genomik memungkinkan karakter tersebut dipelajari hingga tingkat DNA.</p><p>Informasi genomik kemudian dapat dipadukan dengan pengamatan karakter tanaman di lapangan untuk memperkuat proses seleksi dan pemuliaan. Dengan pendekatan tersebut, pengembangan varietas dapat dilakukan berdasarkan kombinasi data molekuler dan informasi agronomis.</p><p>Bagi TSTH2, pemanfaatan genomik diarahkan untuk mempercepat lahirnya inovasi benih yang produktif, adaptif, dan relevan dengan kebutuhan pertanian.</p><h2>Memperkuat Bank Benih Nasional</h2><p>Teknologi genomik juga memiliki peran penting dalam mendukung <strong>Bank Benih Nasional</strong>. Koleksi benih tidak hanya perlu disimpan, tetapi juga perlu dipahami identitas, karakter, dan keragaman genetiknya.</p><p>Data genomik dapat membantu membedakan aksesi, memahami hubungan kekerabatan, serta mengidentifikasi sumber daya genetik yang penting untuk dikonservasi maupun dikembangkan.</p><p>Dengan pendekatan ini, Bank Benih Nasional dapat berkembang sebagai sumber informasi strategis bagi konservasi, penelitian, dan pemuliaan tanaman.</p><h2>Menjaga Biodiversitas dan Kedaulatan Pangan</h2><p>Kekayaan sumber daya genetik Indonesia menjadi modal penting dalam menghadapi perubahan iklim, tantangan lingkungan, dan meningkatnya kebutuhan pangan.</p><p>Integrasi teknologi <strong>DNBSEQ-T7</strong>, riset pemuliaan, konservasi sumber daya genetik, dan pengembangan benih di TSTH2 diharapkan dapat memperkuat sistem perbenihan berbasis sains.</p><p>Penguasaan teknologi genomik sekaligus kemampuan menjaga dan memanfaatkan sumber daya genetik menjadi bagian penting dalam memperkuat sistem agrikultur, mempertahankan biodiversitas, mendukung Bank Benih Nasional, dan membangun kedaulatan pangan Indonesia dalam jangka panjang.</p>', '2026-04-01', '1789110329_membaca-gen-menjaga-masa-depan-tsth2-dorong-integrasi-genomik-untuk-benih-unggul.jpg', 'published', '2026-09-11 00:05:29', '2026-11-19 19:41:55'),
(8, 'Berita', 'TSTH2 dan Zhejiang University Dorong Herbal Indonesia Menuju Standar Global', '<p>Prof. Yongping Yu, Deputy Director of Academic Committee, College of Pharmaceutical Sciences, Zhejiang University, bersama tim melakukan <i>kick-off meeting</i> dengan pimpinan Taman Sains Teknologi Herbal dan Hortikultura (TSTH2). Pertemuan ini menjadi langkah awal untuk membangun kolaborasi riset dalam pengembangan tanaman herbal Indonesia menuju obat herbal terstandar yang mampu memenuhi standar farmasi global.</p><p>Kolaborasi tersebut membawa visi untuk meningkatkan posisi herbal Indonesia dari sekadar sumber bahan alam menjadi produk kesehatan berbasis sains. Pendekatan yang dikembangkan menggabungkan pengetahuan tradisional, standardisasi bahan baku, kimia bahan alam, farmakologi, serta teknologi <i>drug discovery</i>, dengan semangat pengembangan yang dapat disejajarkan dengan kemajuan <i>Traditional Chinese Medicine</i>.</p><h2>Membawa Herbal Indonesia Lebih Jauh</h2><p>Salah satu fokus pembahasan adalah pengembangan senyawa aktif herbal melalui <strong>modifikasi molekular</strong>. Pendekatan ini dilakukan untuk meningkatkan potensi, efektivitas, selektivitas, maupun karakteristik senyawa agar lebih sesuai untuk dikembangkan sebagai kandidat obat.</p><p>Riset juga akan mengintegrasikan <strong>drug design</strong> dan analisis <strong>Structure Activity Relationship (SAR)</strong> untuk memahami hubungan antara struktur molekul dan aktivitas biologisnya. Melalui pendekatan ini, peneliti dapat mempelajari bagian struktur yang berperan terhadap aktivitas suatu senyawa serta merancang modifikasi secara lebih rasional.</p><p>Pengembangan herbal dengan pendekatan tersebut memungkinkan penelitian bergerak lebih jauh dari sekadar identifikasi ekstrak aktif. Riset diarahkan untuk memahami senyawa yang bekerja, target biologis yang dipengaruhi, serta mekanisme yang mendasari aktivitasnya.</p><h2>Dari Kick-Off Meeting Menuju Roadmap Kolaborasi</h2><p>Diskusi yang dimulai pada awal April kemudian dilanjutkan pada <strong>19 April 2026</strong>, ketika Direktur TSTH2, <strong>Sri Fatmawati, Ph.D.</strong>, mengunjungi Zhejiang University untuk memperdalam arah kerja sama dan menyusun langkah implementasi berikutnya.</p><p>Pertemuan tersebut memfokuskan pembahasan pada penyusunan <strong>kerangka operasional dan roadmap kolaborasi riset</strong>, sehingga setiap tahap penelitian memiliki arah, target, serta pembagian peran yang jelas.</p><p>Kolaborasi juga dirancang untuk memastikan hubungan yang kuat antara hasil penelitian dan proses hilirisasi. Temuan laboratorium tidak berhenti pada publikasi, tetapi diarahkan menuju pengembangan prototipe, validasi, standardisasi, hingga kesiapan produksi.</p><p>Fokus berikutnya adalah mempercepat pengembangan produk herbal berpotensi tinggi agar dapat memenuhi persyaratan mutu, keamanan, efektivitas, dan konsistensi yang dibutuhkan dalam standar farmasi internasional.</p><h2>Menghubungkan Biodiversitas dengan Industri Farmasi</h2><p>Indonesia memiliki kekayaan tanaman herbal dan senyawa alam yang sangat besar. Tantangannya adalah bagaimana kekayaan tersebut dapat dikembangkan melalui proses ilmiah yang konsisten dan diterjemahkan menjadi produk dengan nilai tambah tinggi.</p><p>Kolaborasi TSTH2 dan Zhejiang University diarahkan untuk menjembatani kesenjangan tersebut. TSTH2 membawa kekuatan biodiversitas, sumber daya tanaman, dan ekosistem riset herbal, sementara Zhejiang University menghadirkan kompetensi dalam ilmu farmasi, desain obat, dan pengembangan kandidat molekul.</p><p>Sinergi ini diharapkan dapat membangun jalur pengembangan herbal yang lebih terintegrasi, mulai dari pemilihan tanaman potensial, identifikasi dan optimasi senyawa aktif, pengujian mekanisme biologis, hingga hilirisasi.</p><p>Bagi TSTH2, tujuan akhirnya bukan hanya menghasilkan penelitian mengenai tanaman herbal Indonesia. Kolaborasi ini diarahkan untuk membawa biodiversitas Indonesia menuju generasi baru produk herbal yang memiliki dasar ilmiah kuat, memenuhi standar farmasi dunia, dan mampu bersaing di tingkat global.</p>', '2026-04-23', '1789112056_tsth2-dan-zhejiang-university-dorong-herbal-indonesia-menuju-standar-global.jpg', 'published', '2026-09-11 00:34:16', '2026-11-19 19:41:55'),
(9, 'Berita', 'TSTH2 dan Kalbe Jajaki Pemetaan Molekuler Senyawa Herbal Indonesia', '<p><strong>05 Mei 2026 - </strong>Taman Sains Teknologi Herbal dan Hortikultura (TSTH2) menerima kunjungan <strong>Sie Djohan, Direktur Kalbe Farma</strong>, bersama <strong>dr. Sandy Qlintang, M.Biomed., Presiden Direktur Regenik Kalbe</strong>, dan tim. Pertemuan ini membahas peluang kolaborasi untuk memperkuat pemanfaatan etnomedisin Indonesia melalui riset ilmiah, bioteknologi, dan bioinformatika.</p><p>Salah satu fokus utama diskusi adalah pengembangan <strong>pustaka senyawa metabolit sekunder</strong> yang diperoleh dari tanaman herbal Indonesia. Pustaka tersebut dapat mengintegrasikan informasi mengenai struktur molekul, sumber tanaman, aktivitas biologis, serta potensi pengembangan masing-masing senyawa.</p><p>Dengan pendekatan ini, kekayaan kimia tanaman herbal Indonesia tidak hanya terdokumentasi, tetapi juga dapat dipelajari secara lebih sistematis sebagai dasar untuk mengidentifikasi senyawa potensial yang dapat diteliti lebih lanjut.</p><h2>Membaca Potensi Senyawa melalui Bioinformatika</h2><p>Bioinformatika menjadi salah satu pendekatan yang dibahas untuk memetakan hubungan antara <strong>struktur molekul, target biologis, potensi terapeutik, serta karakteristik ADME</strong> (<i>Absorption, Distribution, Metabolism, and Excretion</i>).</p><p>Analisis ini dapat membantu menilai potensi suatu senyawa secara lebih terarah sebelum dilanjutkan ke tahap pengujian biologis yang lebih mendalam.</p><h2>Dari Etnomedisin Menuju Riset Berbasis Bukti</h2><p>Indonesia memiliki tradisi panjang dalam pemanfaatan tanaman untuk kesehatan. Pengetahuan etnomedisin tersebut menyimpan informasi penting yang dapat menjadi titik awal dalam mengeksplorasi tanaman dan senyawa dengan potensi biologis maupun terapeutik.</p><p>Melalui pendekatan ilmiah, tanaman yang selama ini digunakan secara tradisional dapat dipelajari kandungan metabolit sekundernya, aktivitas biologisnya, serta kemungkinan interaksinya dengan target molekuler tertentu.</p><p>Pendekatan ini membuka ruang bagi pengembangan obat herbal berbasis bukti ilmiah sekaligus memperkuat pemanfaatan biodiversitas Indonesia dalam riset kesehatan.</p><h2>Menghubungkan Riset dengan Perspektif Industri</h2><p>Diskusi TSTH2 dan Kalbe juga mempertemukan perspektif penelitian bahan alam dengan kebutuhan pengembangan industri.</p><p>TSTH2 memiliki kapasitas dalam eksplorasi tanaman herbal, isolasi dan karakterisasi senyawa, serta pengembangan data ilmiah. Sementara itu, keterlibatan Kalbe memberikan perspektif mengenai validasi, pengembangan kandidat, serta tahapan yang diperlukan untuk membawa hasil penelitian menuju aplikasi yang lebih luas.</p><p>Pertemuan ini menjadi ruang awal untuk melihat berbagai kemungkinan kerja sama yang dapat dikembangkan ke depan, khususnya dalam pemetaan molekuler, bioinformatika, dan pengembangan pustaka senyawa herbal Indonesia.</p>', '2026-05-05', '1789114667_tsth2-dan-kalbe-jajaki-pemetaan-molekuler-senyawa-herbal-indonesia.jpg', 'published', '2026-09-11 01:17:47', '2026-11-19 19:41:55'),
(10, 'Kunjungan', 'Kunjungan Ketua DEN dan Mendikti', 'Dokumentasi kunjungan kerja Ketua Dewan Energi Nasional (DEN) dan Mendikti.', '2026-09-26', 'berita/kunjungan-ketua-den-mendikti.jpg', 'published', '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(11, 'Kegiatan', 'Panen Bawang Putih di Parsingguran', 'Kegiatan panen bawang putih bersama tim di wilayah Parsingguran.', '2026-02-24', 'berita/panen-bawang-putih.jpg', 'published', '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(12, 'Kunjungan', 'Kunjungan Tim China', 'Penerimaan kunjungan kerja dari Tim China untuk pembahasan kerjasama.', '2026-07-28', 'berita/kunjungan-china.jpg', 'published', '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(13, 'Kegiatan', 'Pelatihan ISO', 'Dokumentasi kegiatan pelatihan ISO bagi para staf dan karyawan.', '2026-02-06', 'berita/pelatihan-iso.jpg', 'published', '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(14, 'Kegiatan', 'Panen Tomat', 'Kegiatan panen tomat hasil pengembangan di lahan pertanian.', '2026-01-13', 'berita/panen-tomat.jpg', 'published', '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(15, 'Kunjungan', 'Kunjungan Ketua DEN dan Mendikti', 'Dokumentasi kunjungan kerja Ketua Dewan Energi Nasional (DEN) dan Mendikti.', '2026-09-26', 'berita/kunjungan-ketua-den-mendikti.jpg', 'published', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(16, 'Kegiatan', 'Panen Bawang Putih di Parsingguran', 'Kegiatan panen bawang putih bersama tim di wilayah Parsingguran.', '2026-02-24', 'berita/panen-bawang-putih.jpg', 'published', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(17, 'Kunjungan', 'Kunjungan Tim China', 'Penerimaan kunjungan kerja dari Tim China untuk pembahasan kerjasama.', '2026-07-28', 'berita/kunjungan-china.jpg', 'published', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(18, 'Kegiatan', 'Pelatihan ISO', 'Dokumentasi kegiatan pelatihan ISO bagi para staf dan karyawan.', '2026-02-06', 'berita/pelatihan-iso.jpg', 'published', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(19, 'Kegiatan', 'Panen Tomat', 'Kegiatan panen tomat hasil pengembangan di lahan pertanian.', '2026-01-13', 'berita/panen-tomat.jpg', 'published', '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(20, 'Kunjungan', 'Kunjungan Ketua DEN dan Mendikti', 'Dokumentasi kunjungan kerja Ketua Dewan Energi Nasional (DEN) dan Mendikti.', '2026-09-26', 'berita/kunjungan-ketua-den-mendikti.jpg', 'published', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(21, 'Kegiatan', 'Panen Bawang Putih di Parsingguran', 'Kegiatan panen bawang putih bersama tim di wilayah Parsingguran.', '2026-02-24', 'berita/panen-bawang-putih.jpg', 'published', '2026-11-19 19:41:55', '2026-11-19 19:41:55');
INSERT INTO `berita` (`id`, `category`, `title`, `description`, `date`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
(22, 'Kunjungan', 'Kunjungan Tim China', 'Penerimaan kunjungan kerja dari Tim China untuk pembahasan kerjasama.', '2026-07-28', 'berita/kunjungan-china.jpg', 'published', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(23, 'Kegiatan', 'Pelatihan ISO', 'Dokumentasi kegiatan pelatihan ISO bagi para staf dan karyawan.', '2026-02-06', 'berita/pelatihan-iso.jpg', 'published', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(24, 'Kegiatan', 'Panen Tomat', 'Kegiatan panen tomat hasil pengembangan di lahan pertanian.', '2026-01-13', 'berita/panen-tomat.jpg', 'published', '2026-11-19 19:41:55', '2026-11-19 19:41:55');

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
('tsth2-gudang-cache-kadep@gmail.com|127.0.0.1', 'i:1;', 1795401161),
('tsth2-gudang-cache-kadep@gmail.com|127.0.0.1:timer', 'i:1795401161;', 1795401161),
('tsth2-gudang-cache-kadep@tsth2.id|127.0.0.1', 'i:1;', 1795401148),
('tsth2-gudang-cache-kadep@tsth2.id|127.0.0.1:timer', 'i:1795401148;', 1795401148);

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
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Rimpang & Umbi', 'rimpang-umbi', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(2, 'Daun & Herba', 'daun-herba', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(3, 'Bunga & Biji', 'bunga-biji', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(4, 'Kayu & Kulit', 'kayu-kulit', '2026-11-19 18:14:08', '2026-11-19 18:14:08');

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
-- Struktur dari tabel `galeri_albums`
--

CREATE TABLE `galeri_albums` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `photos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`photos`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galeri_albums`
--

INSERT INTO `galeri_albums` (`id`, `title`, `description`, `event_date`, `photos`, `created_at`, `updated_at`) VALUES
(1, 'Foto Drone Kawasan SH', 'Pengambilan gambar udara menggunakan drone di area SH.', '2026-11-20', '[\"galeri\\/foto-drone-sh-23-juni-2026.jpg\"]', '2026-11-19 18:14:09', '2026-11-19 19:41:55'),
(2, 'Foto Tanaman di SH', 'Dokumentasi pertumbuhan tanaman di lahan SH periode Maret 2026.', '2026-11-20', '[\"galeri\\/foto-tanaman-sh-maret-2026.jpg\"]', '2026-11-19 18:14:09', '2026-11-19 19:41:55'),
(3, 'Foto dan Video Lebaran', 'Dokumentasi momen perayaan kebersamaan Idul Fitri.', '2026-11-20', '[\"galeri\\/foto-lebaran-12-maret.jpg\"]', '2026-11-19 18:14:09', '2026-11-19 19:41:55'),
(4, 'Dokumentasi Acara 17-an', 'Keseruan perayaan kemerdekaan 17 Agustus.', '2026-11-20', '[\"galeri\\/acara-17an-agustus-2026.jpg\"]', '2026-11-19 18:14:09', '2026-11-19 19:41:55');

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
-- Struktur dari tabel `kategori_barangs`
--

CREATE TABLE `kategori_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `jenis_barang` enum('lapangan','lab') NOT NULL DEFAULT 'lapangan',
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_barangs`
--

INSERT INTO `kategori_barangs` (`id`, `nama_kategori`, `jenis_barang`, `deskripsi`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Pupuk', 'lapangan', 'Pupuk organik, anorganik, NPK, dan nutrisi tanaman', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(2, 'Bibit Tanaman', 'lapangan', 'Benih, bibit herbal, dan bibit tanaman hortikultura', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(3, 'Alat Budidaya', 'lapangan', 'Peralatan pertanian, cangkul, sabit, sprayer, dll', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(4, 'Logistik & Perkakas', 'lapangan', 'Perkakas lapangan, terpal, tali, pipa irigasi, dan logistik umum', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(5, 'Lainnya', 'lapangan', 'Kebutuhan umum gudang lapangan lainnya', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(6, 'Reagen & Larutan', 'lab', 'Reagen analisis, pelarut PA, buffer, indikator', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(7, 'Bahan Kimia', 'lab', 'Bahan kimia murni, pestisida lab, ekstrak simplisia', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(8, 'Alat Gelas & Plastik Lab', 'lab', 'Tabung reaksi, beaker glass, erlenmeyer, buret, labu ukur', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(9, 'Instrumen Lab', 'lab', 'Mikropipet, pH meter, timbangan analitik, vorteks, sentrifus', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(10, 'Bahan Habis Pakai Lab', 'lab', 'Kertas saring, tips pipet, eppendorf tube, sarung tangan nitril', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06'),
(11, 'Lainnya', 'lab', 'Kebutuhan laboratorium riset dan inovasi lainnya', NULL, '2026-11-19 18:14:06', '2026-11-19 18:14:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konten`
--

CREATE TABLE `konten` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `konten`
--

INSERT INTO `konten` (`id`, `section`, `key`, `value`, `type`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 'home', 'home_hero_badge', 'Taman Sains Teknologi Herbal dan Hortikultura', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(2, 'home', 'home_hero_title', 'Inovasi Herbal & Hortikultura Indonesia', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(3, 'home', 'home_hero_desc', 'TSTH2 (Indonesian Herbal and Horticultural Science and Technology Park) adalah pusat riset nasional yang diprakarsai oleh Pemerintah Indonesia untuk inovasi herbal dan hortikultura di Sumatera Utara, didirikan di bawah Kementerian Pendidikan Tinggi, Sains, dan Teknologi bekerja sama dengan Institut Teknologi Del.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(4, 'home', 'home_about_title', 'Apa Itu TSTH2?', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(5, 'home', 'home_about_desc', 'TSTH2 (Indonesian Herbal and Horticultural Science and Technology Park) merupakan pusat riset nasional yang diprakarsai oleh Pemerintah Indonesia untuk mendorong inovasi herbal dan hortikultura di Sumatera Utara. Didirikan di bawah Kementerian Pendidikan Tinggi, Sains, dan Teknologi, dengan tata kelola berkolaborasi bersama Institut Teknologi Del.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(6, 'home', 'home_about_bg', NULL, 'image', 'contents/visi_misi_iniigambar.jpg', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(7, 'home', 'home_penelitian_title', 'Fasilitas & Penelitian Utama', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(8, 'home', 'home_penelitian_desc', 'Mengoptimalkan potensi keanekaragaman hayati nusantara melalui pendekatan riset terpadu dan fasilitas yang terus dikembangkan.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(9, 'home', 'home_director', NULL, 'image', 'contents/foto_direktur_tsth2.jpg', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(10, 'home', 'home_director_name', 'Sri Fatmawati, Ph.D', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(11, 'home', 'home_director_title', 'Direktur Indonesian Herbal and Horticultural Science and Technology Park', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(12, 'home', 'home_director_desc', 'Sri Fatmawati, Ph.D menjabat sebagai Direktur TSTH2, memberikan kepemimpinan strategis dalam memajukan ekosistem riset herbal dan hortikultura Indonesia. Dengan keahlian luas di bidang ilmu produk alam dan inovasi, beliau memimpin pengembangan program riset terpadu, varietas tanaman unggul, dan produk herbal berkualitas tinggi.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(13, 'home', 'home_director_quote', '\"Inovasi sejati berasal dari pemahaman mendalam terhadap alam, diiringi teknologi untuk masa depan yang lebih baik.\"', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(14, 'home', 'home_vice_director', NULL, 'image', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(15, 'home', 'home_vice_director_name', '', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(16, 'home', 'home_vice_director_title', 'Wakil Direktur TSTH2', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(17, 'home', 'home_vice_director_desc', '', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(18, 'home', 'home_vice_director_quote', '', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(19, 'about', 'about_vision_title', 'Visi', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(20, 'about', 'about_vision_desc', 'Menjadi pusat riset herbal dan hortikultura terkemuka di Indonesia yang menghasilkan inovasi dan teknologi berdaya saing global, berkelanjutan, dan berdampak sosial.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(21, 'about', 'about_mission_title', 'Misi', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(22, 'about', 'about_mission_desc', 'Memajukan inovasi herbal dan hortikultura dengan mengembangkan sumber daya genetik unggul, memproduksi produk herbal dan hortikultura berkualitas tinggi, memperkuat kolaborasi multi-pemangku kepentingan, memberikan manfaat berkelanjutan bagi masyarakat dan lingkungan, serta mendorong inovasi yang berdampak positif bagi masyarakat dan lingkungan.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(23, 'research', 'penelitian_hero_title', 'Fasilitas & Penelitian', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(24, 'research', 'penelitian_hero_desc', 'Infrastruktur dan fasilitas riset terpadu untuk mengembangkan potensi tanaman herbal dan hortikultura Indonesia.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(25, 'research', 'research_hero_bg', NULL, 'image', 'contents/banner_riset.jpg', '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(26, 'news', 'berita_hero_title', 'Berita', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(27, 'news', 'berita_hero_desc', 'Kabar terbaru seputar inovasi, riset, dan kegiatan strategis di TSTH2.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(28, 'gallery', 'galeri_hero_title', 'Galeri Dokumentasi', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(29, 'gallery', 'galeri_hero_desc', 'Dokumentasi lengkap fasilitas riset, laboratorium, dan kunjungan di TSTH2.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(30, 'layout', 'navbar_title', 'TSTH2', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(31, 'layout', 'navbar_subtitle', 'Taman Sains Teknologi<br>Herbal dan Hortikultura', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(32, 'layout', 'footer_desc', 'Pusat riset nasional inovasi herbal & hortikultura Indonesia di bawah Kemendiktisaintek & Institut Teknologi Del.', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(33, 'layout', 'footer_address', 'Pollung, Humbang Hasundutan, Sumatera Utara', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(34, 'layout', 'footer_email', 'info@tsth2.id', 'text', NULL, '2026-11-19 18:14:08', '2026-11-19 18:14:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `latar_berandas`
--

CREATE TABLE `latar_berandas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `latar_berandas`
--

INSERT INTO `latar_berandas` (`id`, `image_path`, `created_at`, `updated_at`) VALUES
(1, 'contents/home_hero_1.jpg', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(2, 'contents/home_hero_2.jpg', '2026-11-19 19:41:55', '2026-11-19 19:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi_barangs`
--

CREATE TABLE `lokasi_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lokasi` varchar(100) NOT NULL,
  `jenis_barang` enum('lapangan','lab') NOT NULL DEFAULT 'lapangan',
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lokasi_barangs`
--

INSERT INTO `lokasi_barangs` (`id`, `nama_lokasi`, `jenis_barang`, `deskripsi`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Blok A - Rak 1', 'lapangan', 'Rak penyimpanan utama Blok A', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(2, 'Blok B - Rak 2', 'lapangan', 'Rak penyimpanan Blok B', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(3, 'Blok C - Rak 1', 'lapangan', 'Rak penyimpanan Blok C', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(4, 'Area Pembibitan Utara', 'lapangan', 'Area pembibitan sisi utara', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(5, 'Lahan Percobaan Timur', 'lapangan', 'Lahan percobaan sisi timur', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(6, 'Lemari Asam B3', 'lab', 'Penyimpanan bahan kimia berbahaya / asam kuat', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(7, 'Kulkas Reagen 4°C', 'lab', 'Pendingin reagen suhu 4°C', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(8, 'Freezer -20°C', 'lab', 'Freezer suhu -20°C', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(9, 'Rak Alat Kaca L-1', 'lab', 'Rak alat gelas laboratorium L-1', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(10, 'Rak Alat Kaca L-2', 'lab', 'Rak alat gelas laboratorium L-2', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(11, 'Meja Preparasi Lab 1', 'lab', 'Area preparasi sampel Lab 1', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15'),
(12, 'Desikator Kimia', 'lab', 'Penyimpanan bahan higroskopis', NULL, '2026-11-26 00:32:15', '2026-11-26 00:32:15');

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
(4, '2026_09_03_023924_add_role_to_users_table', 1),
(5, '2026_09_03_041330_create_konten_table', 1),
(6, '2026_09_08_095741_create_barangs_table', 1),
(7, '2026_09_08_095741_create_permintaan_barangs_table', 1),
(8, '2026_09_11_045249_create_barang_batches_table', 1),
(9, '2026_09_11_053207_add_foto_keterangan_to_permintaan_barangs_table', 1),
(10, '2026_09_11_072541_add_divisi_to_users_and_jadwal_to_permintaan', 1),
(11, '2026_09_13_083607_create_obrolan_permintaan_table', 1),
(12, '2026_09_13_162607_add_pic_and_staff_to_permintaan_barangs_table', 1),
(13, '2026_09_13_164940_drop_keterangan_columns_from_permintaan_barangs_table', 1),
(14, '2026_09_13_165935_create_baca_obrolan_table', 1),
(15, '2026_09_14_030109_add_channel_to_obrolan_permintaan_table', 1),
(16, '2026_09_15_013057_create_baca_obrolan_divisi_table', 1),
(17, '2026_09_15_013057_create_obrolan_divisi_table', 1),
(18, '2026_09_15_013058_add_catatan_to_permintaan_barangs_table', 1),
(19, '2026_09_17_072403_create_poin_tentang_table', 1),
(20, '2026_09_17_072404_create_berita_table', 1),
(21, '2026_09_17_072404_create_penelitian_table', 1),
(22, '2026_09_17_072404_create_programs_table', 1),
(23, '2026_09_17_072405_create_galeri_table', 1),
(24, '2026_09_17_073532_create_latar_beranda_table', 1),
(25, '2026_09_17_073532_remove_icon_from_programs_and_penelitian', 1),
(26, '2026_09_18_094119_add_image_path_to_programs_table', 1),
(27, '2026_09_18_094119_change_date_to_date_in_berita_table', 1),
(28, '2026_09_18_104849_gudang_system_redesign_add_columns', 1),
(29, '2026_09_23_000001_create_satuan_barangs_table', 1),
(30, '2026_09_23_000002_update_permintaan_barangs_status_and_columns', 1),
(31, '2026_09_23_000003_fix_obrolan_permintaan_columns', 1),
(32, '2026_09_23_085623_add_return_fields_to_permintaan_barangs_table', 1),
(33, '2026_09_23_100001_add_kategori_to_satuan_barangs', 1),
(34, '2026_09_23_100002_add_batch_no_to_barang_batches', 1),
(35, '2026_09_23_100310_alter_barang_batches_add_stok_detail_and_status', 1),
(36, '2026_09_23_102812_alter_barangs_add_konversi', 1),
(37, '2026_09_24_045526_create_satuan_konversis_table', 1),
(38, '2026_09_24_051041_modify_satuan_barangs_unique_constraint', 1),
(39, '2026_09_24_051637_add_kategori_to_satuan_konversis', 1),
(40, '2026_10_05_000001_create_categories_table', 1),
(41, '2026_10_05_000002_create_plants_table', 1),
(42, '2026_10_07_082840_add_status_to_berita_table', 1),
(43, '2026_10_07_093316_create_galeri_albums_and_photos_tables', 1),
(44, '2026_10_08_000000_drop_programs_table', 1),
(45, '2026_10_12_035536_create_barang_konversis_table', 1),
(46, '2026_10_12_073221_cleanup_and_consolidate_database_tables', 1),
(47, '2026_10_12_073845_consolidate_models_and_tables', 1),
(48, '2026_10_12_125706_create_poin_tentangs_table', 1),
(49, '2026_10_12_130131_create_latar_berandas_table', 1),
(50, '2026_10_19_021642_add_kode_barang_to_barangs_table', 1),
(51, '2026_10_20_143239_add_tanggal_pengambilan_to_permintaan_barangs_table', 1),
(52, '2026_10_22_074611_add_dossier_to_penelitian_table', 1),
(53, '2026_10_26_034729_create_permission_tables', 1),
(54, '2026_11_02_072133_add_pic_hierarchy_and_activity_logs_to_warehouse', 1),
(55, '2026_11_09_110000_add_jenis_barang_to_barangs_and_permintaan', 1),
(56, '2026_11_09_110000_add_tipe_barang_and_audit_to_warehouse_tables', 1),
(57, '2026_11_09_113000_add_jenis_barang_to_satuan_tables', 1),
(58, '2026_11_18_170000_create_kategori_barangs_table', 1),
(59, '2026_11_26_143000_create_lokasi_barangs_table', 2),
(60, '2026_12_01_000010_drop_personal_auth_and_spatie_tables', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `obrolan_permintaan`
--

CREATE TABLE `obrolan_permintaan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permintaan_barang_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `channel` varchar(255) NOT NULL DEFAULT 'pic_agronom'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penelitian`
--

CREATE TABLE `penelitian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `field` varchar(255) DEFAULT NULL,
  `status_riset` varchar(255) DEFAULT NULL,
  `facility` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `peneliti` varchar(255) DEFAULT NULL,
  `tujuan` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `roadmap` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`roadmap`)),
  `params` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`params`)),
  `benchmarks` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`benchmarks`)),
  `metrics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metrics`)),
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penelitian`
--

INSERT INTO `penelitian` (`id`, `code`, `title`, `field`, `status_riset`, `facility`, `location`, `peneliti`, `tujuan`, `description`, `roadmap`, `params`, `benchmarks`, `metrics`, `image_path`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Revitalisasi Lahan TSTH2 melalui Sistem Agroforestri Berbasis Ekosistem', NULL, NULL, NULL, NULL, NULL, NULL, 'TSTH2 menginisiasi revitalisasi lahan melalui penerapan sistem agroforestry, sebuah pendekatan ilmiah yang menggabungkan tanaman hutan dengan pertanian dalam satu sistem produksi. Sistem ini dirancang tidak hanya untuk meningkatkan produktivitas, tetapi juga untuk memulihkan fungsi ekologis lahan secara berkelanjutan.rnProgram ini dilaksanakan bersama petani lokal sebagai mitra utama, dengan beberapa komoditas, seperti kopi, jeruk, tomat, kol, dan cabai dalam pola tanam multi-strata. Kombinasi ini memungkinkan pemanfaatan ruang tumbuh yang optimal. Tanaman tahunan berperan sebagai peneduh dan penyangga ekosistem, sementara tanaman hortikultura memberikan hasil yang lebih cepat sebagai sumber pendapatan harian.\n\nTujuan:\nSalah satu aspek penting dari pendekatan ini adalah upaya pemulihan kualitas tanah, khususnya pada lahan eks-eucalyptus yang umumnya mengalami penurunan kandungan unsur hara dan struktur tanah yang kurang optimal. Melalui diversifikasi tanaman dan sistem pengelolaan ramah lingkungan, sistem agroforestri mampu meningkatkan kandungan bahan organik, memperbaiki siklus hara, serta meningkatkan kapasitas tanah dalam menyimpan air.rnDari sisi ekosistem, agroforestri dapat berkontribusi pada peningkatan keanekaragaman hayati, stabilisasi mikroklimat, serta pengurangan risiko erosi dan degradasi lahan. Interaksi antar tanaman dan organisme tanah menciptakan ekosistem yang lebih tahan terhadap tekanan lingkungan, bahkan perubahan iklim.rnSelain itu, dari sisi sosial-ekonomi, agroforestri dapat memberikan dampak yang signifikan bagi petani. Diversifikasi tanaman memungkinkan sumber pendapatan yang lebih beragam dan stabil dibandingkan sistem monokultur. Petani tidak tergantung pada satu jenis tanaman saja, tetapi masih memiliki beberapa komoditas dengan siklus panen yang berbeda, sehingga risiko ekonomi dapat diminimalisir.\n\nPeneliti Utama: Sri Fatmawati Ph.D', NULL, NULL, NULL, NULL, '1776766249_research.jpg', '2026-04-21 03:10:49', '2026-11-19 19:41:55'),
(2, NULL, 'Presisi Riset Benih Kentang di TSTH2: Evaluasi Adaptasi dan Kinerja Lintas Agroekosistem', NULL, NULL, NULL, NULL, NULL, NULL, 'Produksi benih dasar kentang (G0) bukan sekadar tahap awal perbenihan, tetapi fondasi dari sistem pertanian yang kuat dan berkelanjutan. Di balik 20 calon varietas baru yang kini siap uji multilokasi, tersimpan proses riset panjang yang memastikan setiap benih mampu beradaptasi di berbagai kondisi lingkungan.rnUji multilokasi menjadi kunci untuk menguji adaptabilitas varietas di berbagai ekosistem. Hal ini memastikan benih dapat memberikan hasil yang stabil dan tahan terhadap tekanan lingkungan. Uji ini juga dapat diperkuat dengan uji keunggulan dan karakterisasi tanaman, tujuannya adalah menggali potensi produktivitas, kualitas umbi, hingga ketahanan terhadap hama dan penyakit.rnProses aklimatisasi dari kultur in vitro ke kondisi lapangan juga menjadi penentu utama keberhasilan produksi G0. Pada tahap ini, benih diuji untuk beradaptasi secara fisiologis, memastikan kualitas tetap terjaga saat masuk ke tahap produksi massal.rnDengan capaian produksi 3.060 knol benih F1 dan 28.836 knol benih dasar (G0), riset ini menegaskan bahwa benih unggul lahir dari integrasi ilmu, ketelitian, dan inovasi. Riset ini adalah langkah strategis menuju peningkatan produktivitas kentang nasional dan kemandirian sektor pertanian.\n\nTujuan:\nRiset ini adalah langkah strategis menuju peningkatan produktivitas kentang nasional dan kemandirian sektor pertanian.\n\nPeneliti Utama: Sri Fatmawati Ph.D', NULL, NULL, NULL, NULL, '1776766540_research.jpg', '2026-04-21 03:15:40', '2026-11-19 19:41:55'),
(3, NULL, 'Pengembangan Genolab', NULL, NULL, NULL, NULL, NULL, NULL, 'Riset dan dokumentasi aktivitas pengujian yang dilakukan di Genolab.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(4, NULL, 'Pemasangan Pancang di Lahan Kopi', NULL, NULL, NULL, NULL, NULL, NULL, 'Persiapan lahan dan pemasangan pancang untuk riset penanaman bibit kopi unggulan.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(5, NULL, 'FGD Pengembangan Lahan', NULL, NULL, NULL, NULL, NULL, NULL, 'Focus Group Discussion terkait riset dan optimalisasi lahan pertanian.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(6, NULL, 'Kajian TSTH2', NULL, NULL, NULL, NULL, NULL, NULL, 'Dokumentasi riset dan pengembangan Taman Sains dan Teknologi Herbal dan Hortikultura (TSTH2).', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:09', '2026-11-19 18:14:09'),
(7, NULL, 'Pengembangan Genolab', NULL, NULL, NULL, NULL, NULL, NULL, 'Riset dan dokumentasi aktivitas pengujian yang dilakukan di Genolab.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(8, NULL, 'Pemasangan Pancang di Lahan Kopi', NULL, NULL, NULL, NULL, NULL, NULL, 'Persiapan lahan dan pemasangan pancang untuk riset penanaman bibit kopi unggulan.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(9, NULL, 'FGD Pengembangan Lahan', NULL, NULL, NULL, NULL, NULL, NULL, 'Focus Group Discussion terkait riset dan optimalisasi lahan pertanian.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(10, NULL, 'Kajian TSTH2', NULL, NULL, NULL, NULL, NULL, NULL, 'Dokumentasi riset dan pengembangan Taman Sains dan Teknologi Herbal dan Hortikultura (TSTH2).', NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:26:34', '2026-11-19 18:26:34'),
(11, NULL, 'Pengembangan Genolab', NULL, NULL, NULL, NULL, NULL, NULL, 'Riset dan dokumentasi aktivitas pengujian yang dilakukan di Genolab.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(12, NULL, 'Pemasangan Pancang di Lahan Kopi', NULL, NULL, NULL, NULL, NULL, NULL, 'Persiapan lahan dan pemasangan pancang untuk riset penanaman bibit kopi unggulan.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(13, NULL, 'FGD Pengembangan Lahan', NULL, NULL, NULL, NULL, NULL, NULL, 'Focus Group Discussion terkait riset dan optimalisasi lahan pertanian.', NULL, NULL, NULL, NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(14, NULL, 'Kajian TSTH2', NULL, NULL, NULL, NULL, NULL, NULL, 'Dokumentasi riset dan pengembangan Taman Sains dan Teknologi Herbal dan Hortikultura (TSTH2).', NULL, NULL, NULL, NULL, NULL, '2026-11-19 19:41:55', '2026-11-19 19:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `permintaan_barangs`
--

CREATE TABLE `permintaan_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `tipe_permintaan` varchar(20) NOT NULL DEFAULT 'lapangan',
  `jenis_barang` varchar(255) NOT NULL DEFAULT 'lapangan',
  `jumlah` int(11) NOT NULL,
  `satuan_diminta` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `catatan_pic` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `target_approval` varchar(255) NOT NULL DEFAULT 'kepala_divisi',
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `approval_level` varchar(255) DEFAULT NULL,
  `escalated_at` datetime DEFAULT NULL,
  `escalation_reason` text DEFAULT NULL,
  `rejected_by` bigint(20) UNSIGNED DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `catatan_penolakan` text DEFAULT NULL,
  `pending_at` timestamp NULL DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `forum_ends_at` timestamp NULL DEFAULT NULL,
  `is_habis_pakai` tinyint(1) NOT NULL DEFAULT 0,
  `foto_pengembalian` varchar(255) DEFAULT NULL,
  `kondisi_pengembalian` varchar(255) DEFAULT NULL,
  `is_habis_pakai_saat_lapor` tinyint(1) NOT NULL DEFAULT 0,
  `jumlah_dikembalikan` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto_pengambilan` varchar(255) DEFAULT NULL,
  `jadwal_pengambilan` datetime DEFAULT NULL,
  `tanggal_pengambilan` timestamp NULL DEFAULT NULL,
  `pic_id` bigint(20) UNSIGNED DEFAULT NULL,
  `staff_gudang_id` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `plants`
--

CREATE TABLE `plants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `location_type` varchar(255) NOT NULL DEFAULT 'greenhouse',
  `population` int(11) DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `latin_name` varchar(255) DEFAULT NULL,
  `family` varchar(255) DEFAULT NULL,
  `ordo` varchar(255) DEFAULT NULL,
  `genus` varchar(255) DEFAULT NULL,
  `botanist` varchar(255) DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `origin` varchar(255) DEFAULT NULL,
  `origin_distribution` text DEFAULT NULL,
  `description_short` text DEFAULT NULL,
  `description_full` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`image_gallery`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `plants`
--

INSERT INTO `plants` (`id`, `category_id`, `location_type`, `population`, `name`, `slug`, `latin_name`, `family`, `ordo`, `genus`, `botanist`, `benefits`, `origin`, `origin_distribution`, `description_short`, `description_full`, `image`, `image_gallery`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'greenhouse', 0, 'Jahe Merah', 'jahe-merah', 'Zingiber officinale var. rubrum', 'ZINGIBERACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Kaya senyawa gingerol dan shogaol berkhasiat sebagai imunomodulator kuat, anti-inflamasi, pereda nyeri sendiri, serta...', 'Kaya senyawa gingerol dan shogaol berkhasiat sebagai imunomodulator kuat, anti-inflamasi, pereda nyeri sendiri, serta...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(2, 1, 'greenhouse', 0, 'Temulawak', 'temulawak', 'Curcuma xanthorrhiza', 'ZINGIBERACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Herba unggulan Indonesia dengan kandungan kurkuminoid dan xanthorrhizol tinggi untuk hepatoprotektor (pelindung...', 'Herba unggulan Indonesia dengan kandungan kurkuminoid dan xanthorrhizol tinggi untuk hepatoprotektor (pelindung...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(3, 2, 'greenhouse', 0, 'Sambiloto', 'sambiloto', 'Andrographis paniculata', 'ACANTHACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Raja herba pahit nusantara. Mengandung senyawa aktif andrografoid yang terbukti klinis sebagai antivirus, penurun demam,...', 'Raja herba pahit nusantara. Mengandung senyawa aktif andrografoid yang terbukti klinis sebagai antivirus, penurun demam,...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(4, 2, 'greenhouse', 0, 'Pegagan', 'pegagan', 'Centella asiatica', 'APIACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Herba nootropik alami pendukung daya ingat dan fokus otak. Mengandung asiatikosida yang mempercepat...', 'Herba nootropik alami pendukung daya ingat dan fokus otak. Mengandung asiatikosida yang mempercepat...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(5, 1, 'greenhouse', 0, 'Kunyit', 'kunyit', 'Curcuma zedoaria', 'ZINGIBERACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Mengandung Ribosome Inactivating Proteins (RIPs) dan minyak atsiri bernilai farmasi tinggi yang diteliti sebagai agen...', 'Mengandung Ribosome Inactivating Proteins (RIPs) dan minyak atsiri bernilai farmasi tinggi yang diteliti sebagai agen...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(6, 2, 'greenhouse', 0, 'Daun Kelor', 'daun-kelor', 'Moringa oleifera', 'MORINGACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Superfood kebanggaan dunia dengan kandungan vitamin C, asam amino esensial, kalsium, dan kuresetin. Efektif...', 'Superfood kebanggaan dunia dengan kandungan vitamin C, asam amino esensial, kalsium, dan kuresetin. Efektif...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(7, 2, 'greenhouse', 0, 'Kumis Kucing', 'kumis-kucing', 'Orthosiphon aristatus', 'LAMIACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Diuretik alami teruji untuk meluruhkan batu ginjal, meredakan infeksi kandungan kemia, dan menstabilkan tekanan darah...', 'Diuretik alami teruji untuk meluruhkan batu ginjal, meredakan infeksi kandungan kemia, dan menstabilkan tekanan darah...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(8, 2, 'greenhouse', 0, 'Sirih Merah', 'sirih-merah', 'Piper crocatum', 'PIPERACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Antiseptik dan antibakteri spektrum luas. Efektif untuk terapi komplementer diabetes melitus, pembersih antiseptik...', 'Antiseptik dan antibakteri spektrum luas. Efektif untuk terapi komplementer diabetes melitus, pembersih antiseptik...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(9, 4, 'greenhouse', 0, 'Kayu Manis', 'kayu-manis', 'Cinnamomum burmannii', 'LAURACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Kandungan sinamaldehyde dan eugenol tinggi berguna memperbaiki sensitivitas insulin, menurunkan resistensi glukosa,...', 'Kandungan sinamaldehyde dan eugenol tinggi berguna memperbaiki sensitivitas insulin, menurunkan resistensi glukosa,...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(10, 2, 'greenhouse', 0, 'Meniran Hijau', 'meniran-hijau', 'Phyllanthus niruri', 'PHYLLANTHACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Herba imunomodulator teruji klinis yang mengaktivasi proliferasi limfosit T dan fagositosis makrofag, sekaligus...', 'Herba imunomodulator teruji klinis yang mengaktivasi proliferasi limfosit T dan fagositosis makrofag, sekaligus...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(11, 1, 'greenhouse', 0, 'Bangle', 'bangle', 'Zingiber cassumunar', 'ZINGIBERACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Rimpang beraroma khas pedas hangat. Memiliki bioaktivitas anti-asma (bronkodilator alami), pereda kejang otot...', 'Rimpang beraroma khas pedas hangat. Memiliki bioaktivitas anti-asma (bronkodilator alami), pereda kejang otot...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08'),
(12, 4, 'greenhouse', 0, 'Pasak Bumi', 'pasak-bumi', 'Eurycoma longifolia', 'SIMAROUBACEAE', NULL, NULL, NULL, NULL, NULL, NULL, 'Pohon obat legendaris nusantara berkhasiat ergogenik meningkatkan kadar testosteron bebas, ketahanan fisik...', 'Pohon obat legendaris nusantara berkhasiat ergogenik meningkatkan kadar testosteron bebas, ketahanan fisik...', NULL, NULL, 1, '2026-11-19 18:14:08', '2026-11-19 18:14:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `poin_tentangs`
--

CREATE TABLE `poin_tentangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `poin_tentangs`
--

INSERT INTO `poin_tentangs` (`id`, `content`, `created_at`, `updated_at`) VALUES
(1, 'Mengembangkan sumber daya genetik herbal dan hortikultura yang unggul', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(2, 'Memproduksi produk herbal dan hortikultura berkualitas tinggi', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(3, 'Memperkuat kolaborasi multi-pemangku kepentingan nasional & global', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(4, 'Memberikan manfaat berkelanjutan bagi masyarakat dan lingkungan', '2026-11-19 19:41:55', '2026-11-19 19:41:55'),
(5, 'Mendorong inovasi yang berdampak positif bagi masyarakat dan lingkungan', '2026-11-19 19:41:55', '2026-11-19 19:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuan_barangs`
--

CREATE TABLE `satuan_barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_satuan` varchar(50) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `jenis_barang` varchar(20) NOT NULL DEFAULT 'lapangan',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `satuan_barangs`
--

INSERT INTO `satuan_barangs` (`id`, `nama_satuan`, `kategori`, `jenis_barang`, `created_by`, `created_at`, `updated_at`) VALUES
(6, 'sack', 'Pupuk', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(7, 'botol', 'Bahan Kimia', 'lab', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(10, 'set', 'Alat Budidaya', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(11, 'karung', 'Pupuk', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(12, 'biji', 'Bibit Tanaman', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(13, 'buah', 'Alat Budidaya', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(14, 'jerigen', 'Bahan Kimia', 'lab', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(15, 'ampul', 'Bahan Kimia', 'lab', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(16, 'pak', 'Bibit Tanaman', 'lapangan', NULL, '2026-11-19 18:14:04', '2026-11-19 18:14:04'),
(17, 'ml', 'Bahan Kimia', 'lab', 4, '2026-11-20 01:06:05', '2026-11-20 01:06:05'),
(18, 'liter', 'Bahan Kimia', 'lab', 4, '2026-11-20 01:06:26', '2026-11-20 01:06:26'),
(19, 'botol(1 liter)', 'Bahan Kimia', 'lab', 4, '2026-11-20 01:06:41', '2026-11-20 01:06:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuan_konversis`
--

CREATE TABLE `satuan_konversis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `jenis_barang` varchar(20) NOT NULL DEFAULT 'lapangan',
  `dari_satuan` varchar(255) NOT NULL,
  `ke_satuan` varchar(255) NOT NULL,
  `multiplier` decimal(10,2) NOT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `aktivitas_gudangs`
--
ALTER TABLE `aktivitas_gudangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aktivitas_gudangs_modul_aksi_index` (`modul`,`aksi`),
  ADD KEY `aktivitas_gudangs_created_at_index` (`created_at`);

--
-- Indeks untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_barang_unique` (`kode_barang`),
  ADD KEY `barangs_jenis_barang_index` (`jenis_barang`),
  ADD KEY `barangs_tipe_barang_index` (`tipe_barang`);

--
-- Indeks untuk tabel `barang_batches`
--
ALTER TABLE `barang_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `barang_batches_barang_id_foreign` (`barang_id`),
  ADD KEY `barang_batches_batch_no_index` (`batch_no`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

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
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `galeri_albums`
--
ALTER TABLE `galeri_albums`
  ADD PRIMARY KEY (`id`);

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
-- Indeks untuk tabel `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_barangs_nama_kategori_jenis_barang_unique` (`nama_kategori`,`jenis_barang`),
  ADD KEY `kategori_barangs_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `konten`
--
ALTER TABLE `konten`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `konten_key_unique` (`key`),
  ADD KEY `konten_section_index` (`section`);

--
-- Indeks untuk tabel `latar_berandas`
--
ALTER TABLE `latar_berandas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lokasi_barangs`
--
ALTER TABLE `lokasi_barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lokasi_barangs_nama_lokasi_jenis_barang_unique` (`nama_lokasi`,`jenis_barang`),
  ADD KEY `lokasi_barangs_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `obrolan_permintaan`
--
ALTER TABLE `obrolan_permintaan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `obrolan_permintaan_permintaan_barang_id_foreign` (`permintaan_barang_id`),
  ADD KEY `obrolan_permintaan_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `penelitian`
--
ALTER TABLE `penelitian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `permintaan_barangs`
--
ALTER TABLE `permintaan_barangs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `permintaan_barangs_user_id_foreign` (`user_id`),
  ADD KEY `permintaan_barangs_barang_id_foreign` (`barang_id`),
  ADD KEY `permintaan_barangs_pic_id_foreign` (`pic_id`),
  ADD KEY `permintaan_barangs_staff_gudang_id_foreign` (`staff_gudang_id`),
  ADD KEY `permintaan_barangs_jenis_barang_index` (`jenis_barang`),
  ADD KEY `permintaan_barangs_tipe_permintaan_index` (`tipe_permintaan`);

--
-- Indeks untuk tabel `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plants_slug_unique` (`slug`),
  ADD KEY `plants_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `poin_tentangs`
--
ALTER TABLE `poin_tentangs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `satuan_barangs`
--
ALTER TABLE `satuan_barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `satuan_barangs_nama_satuan_kategori_unique` (`nama_satuan`,`kategori`),
  ADD KEY `satuan_barangs_created_by_foreign` (`created_by`),
  ADD KEY `satuan_barangs_jenis_barang_index` (`jenis_barang`);

--
-- Indeks untuk tabel `satuan_konversis`
--
ALTER TABLE `satuan_konversis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `satuan_konversis_kategori_dari_satuan_ke_satuan_unique` (`kategori`,`dari_satuan`,`ke_satuan`),
  ADD KEY `satuan_konversis_jenis_barang_index` (`jenis_barang`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aktivitas_gudangs`
--
ALTER TABLE `aktivitas_gudangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `barang_batches`
--
ALTER TABLE `barang_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `galeri_albums`
--
ALTER TABLE `galeri_albums`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_barangs`
--
ALTER TABLE `kategori_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `konten`
--
ALTER TABLE `konten`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `latar_berandas`
--
ALTER TABLE `latar_berandas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `lokasi_barangs`
--
ALTER TABLE `lokasi_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT untuk tabel `obrolan_permintaan`
--
ALTER TABLE `obrolan_permintaan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penelitian`
--
ALTER TABLE `penelitian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `permintaan_barangs`
--
ALTER TABLE `permintaan_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `plants`
--
ALTER TABLE `plants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `poin_tentangs`
--
ALTER TABLE `poin_tentangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `satuan_barangs`
--
ALTER TABLE `satuan_barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `satuan_konversis`
--
ALTER TABLE `satuan_konversis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barang_batches`
--
ALTER TABLE `barang_batches`
  ADD CONSTRAINT `barang_batches_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `obrolan_permintaan`
--
ALTER TABLE `obrolan_permintaan`
  ADD CONSTRAINT `obrolan_permintaan_permintaan_barang_id_foreign` FOREIGN KEY (`permintaan_barang_id`) REFERENCES `permintaan_barangs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `permintaan_barangs`
--
ALTER TABLE `permintaan_barangs`
  ADD CONSTRAINT `permintaan_barangs_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `plants`
--
ALTER TABLE `plants`
  ADD CONSTRAINT `plants_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
