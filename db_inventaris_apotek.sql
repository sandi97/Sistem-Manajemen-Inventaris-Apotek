-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2026 at 02:46 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventaris_apotek`
--
CREATE DATABASE IF NOT EXISTS `db_inventaris_apotek` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_inventaris_apotek`;

-- --------------------------------------------------------

--
-- Table structure for table `batch_obat`
--

CREATE TABLE `batch_obat` (
  `id_batch` int(11) NOT NULL,
  `nomor_batch` varchar(50) NOT NULL,
  `id_obat` int(11) NOT NULL,
  `tanggal_kedaluwarsa` date NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `jumlah_stok` int(11) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `batch_obat`
--

INSERT INTO `batch_obat` (`id_batch`, `nomor_batch`, `id_obat`, `tanggal_kedaluwarsa`, `id_lokasi`, `jumlah_stok`) VALUES
(1, 'B2501', 1, '2027-12-31', 1, 93),
(2, 'B2502', 2, '2027-06-30', 2, 48),
(3, 'B2503', 3, '2027-09-30', 1, 40),
(4, 'B2601-A', 1, '2027-02-01', 1, 25),
(5, 'B2602-A', 2, '2027-08-15', 4, 36),
(6, 'B2604-A', 4, '2027-02-26', 1, 25),
(7, 'B2604-B', 4, '2027-12-13', 1, 60),
(8, 'B2605-A', 5, '2027-10-04', 2, 44),
(9, 'B2606-A', 6, '2027-10-24', 1, 72),
(10, 'B2607-A', 7, '2027-02-11', 1, 20),
(11, 'B2607-B', 7, '2028-01-22', 1, 55),
(12, 'B2608-A', 8, '2027-11-13', 2, 80),
(13, 'B2609-A', 9, '2027-12-03', 2, 65),
(14, 'B2610-A', 10, '2027-09-14', 2, 42),
(15, 'B2611-A', 11, '2028-02-11', 3, 24),
(16, 'B2612-A', 12, '2027-10-14', 3, 40),
(17, 'B2613-A', 13, '2028-03-12', 3, 103),
(18, 'B2614-A', 14, '2027-07-06', 5, 24),
(19, 'B2615-A', 15, '2027-09-04', 6, 20),
(20, 'B2616-A', 16, '2027-06-16', 6, 6),
(21, 'B2617-A', 17, '2027-07-16', 4, 5),
(22, 'B2618-A', 18, '2026-12-03', 1, 5),
(23, 'B2618-B', 18, '2027-11-23', 1, 35),
(24, 'B2619-A', 19, '2027-05-17', 7, 2),
(25, 'B2620-A', 20, '2028-05-01', 6, 30);

-- --------------------------------------------------------

--
-- Table structure for table `detail_obat_keluar`
--

CREATE TABLE `detail_obat_keluar` (
  `id_detail_keluar` int(11) NOT NULL,
  `id_keluar` int(11) NOT NULL,
  `id_batch` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_jual` decimal(12,2) DEFAULT NULL
) ;

--
-- Dumping data for table `detail_obat_keluar`
--

INSERT INTO `detail_obat_keluar` (`id_detail_keluar`, `id_keluar`, `id_batch`, `jumlah`, `harga_jual`) VALUES
(1, 1, 1, 5, 4500.00),
(2, 2, 1, 2, 4500.00),
(3, 3, 4, 5, 4500.00),
(4, 3, 6, 10, 7000.00),
(5, 3, 15, 4, 26000.00),
(6, 4, 5, 4, 9000.00),
(7, 4, 8, 6, 11500.00),
(8, 4, 19, 4, 14000.00),
(9, 4, 21, 4, 18500.00),
(10, 5, 9, 8, 4000.00),
(11, 5, 10, 5, 6500.00),
(12, 5, 17, 15, 2000.00),
(13, 6, 12, 10, 5500.00),
(14, 6, 13, 5, 8000.00),
(15, 6, 14, 3, 8500.00),
(16, 6, 20, 4, 18000.00),
(17, 6, 24, 1, 145000.00),
(18, 7, 18, 3, NULL),
(19, 8, 22, 10, NULL),
(20, 9, 18, 1, 16500.00),
(21, 9, 2, 1, 9000.00),
(22, 10, 24, 1, 145000.00),
(23, 10, 17, 2, 2000.00),
(24, 11, 2, 1, 9000.00),
(25, 12, 21, 3, 18500.00);

--
-- Triggers `detail_obat_keluar`
--
DELIMITER $$
CREATE TRIGGER `trg_keluar_stok` AFTER INSERT ON `detail_obat_keluar` FOR EACH ROW UPDATE batch_obat SET jumlah_stok = jumlah_stok - NEW.jumlah WHERE id_batch = NEW.id_batch
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_obat_masuk`
--

CREATE TABLE `detail_obat_masuk` (
  `id_detail_masuk` int(11) NOT NULL,
  `id_masuk` int(11) NOT NULL,
  `id_batch` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL
) ;

--
-- Dumping data for table `detail_obat_masuk`
--

INSERT INTO `detail_obat_masuk` (`id_detail_masuk`, `id_masuk`, `id_batch`, `jumlah`, `harga_beli`) VALUES
(1, 1, 1, 100, 3000.00),
(2, 1, 2, 50, 6000.00),
(3, 1, 3, 40, 8000.00),
(4, 2, 4, 30, 3000.00),
(5, 2, 5, 40, 6000.00),
(6, 2, 6, 35, 4500.00),
(7, 2, 9, 80, 2500.00),
(8, 2, 10, 25, 4000.00),
(9, 2, 22, 15, 3500.00),
(10, 3, 7, 60, 4500.00),
(11, 3, 8, 50, 7500.00),
(12, 3, 12, 90, 3500.00),
(13, 3, 13, 70, 5000.00),
(14, 4, 11, 55, 4000.00),
(15, 4, 14, 45, 5500.00),
(16, 4, 15, 30, 18000.00),
(17, 4, 16, 40, 5000.00),
(18, 4, 17, 120, 1200.00),
(19, 5, 18, 28, 11000.00),
(20, 5, 19, 24, 9000.00),
(21, 5, 20, 10, 12000.00),
(22, 5, 21, 12, 12500.00),
(23, 6, 23, 35, 3500.00),
(24, 6, 24, 4, 115000.00),
(25, 6, 25, 30, 16000.00);

--
-- Triggers `detail_obat_masuk`
--
DELIMITER $$
CREATE TRIGGER `trg_masuk_stok` AFTER INSERT ON `detail_obat_masuk` FOR EACH ROW UPDATE batch_obat SET jumlah_stok = jumlah_stok + NEW.jumlah WHERE id_batch = NEW.id_batch
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `izin_akses`
--

CREATE TABLE `izin_akses` (
  `id_izin` int(11) NOT NULL,
  `id_peran` int(11) NOT NULL,
  `objek` varchar(50) NOT NULL,
  `tindakan` enum('SELECT','INSERT','UPDATE','DELETE','ALL') NOT NULL,
  `catatan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `izin_akses`
--

INSERT INTO `izin_akses` (`id_izin`, `id_peran`, `objek`, `tindakan`, `catatan`) VALUES
(1, 1, 'laporan persediaan, penerimaan, penjualan', 'SELECT', 'hanya baca'),
(2, 2, 'obat', 'SELECT', 'kelola informasi obat'),
(3, 2, 'obat', 'INSERT', 'kelola informasi obat'),
(4, 2, 'obat', 'UPDATE', 'kelola informasi obat'),
(5, 2, 'koreksi_stok', 'UPDATE', 'setujui atau tolak koreksi'),
(6, 3, 'obat_masuk / detail_obat_masuk', 'INSERT', 'catat penerimaan'),
(7, 3, 'obat_keluar / detail_obat_keluar', 'INSERT', 'catat pengeluaran'),
(8, 3, 'koreksi_stok', 'INSERT', 'ajukan penyesuaian stok'),
(9, 3, 'batch_obat', 'SELECT', 'lihat persediaan'),
(10, 4, 'pemasok', 'INSERT', 'kelola pemasok'),
(11, 4, 'pemasok', 'UPDATE', 'kelola pemasok'),
(12, 4, 'obat_masuk', 'SELECT', 'lihat data pembelian'),
(13, 5, 'obat_keluar / detail_obat_keluar', 'INSERT', 'catat penjualan'),
(14, 5, 'obat (tanpa harga_beli)', 'SELECT', 'info obat terbatas'),
(15, 6, 'db_apotek', 'ALL', 'konfigurasi dan hak akses, bukan transaksi rutin'),
(16, 3, 'lokasi_penyimpanan', 'SELECT', 'Phase 3: baca lokasi penyimpanan'),
(17, 3, 'lokasi_penyimpanan', 'INSERT', 'Phase 3: tambah lokasi penyimpanan'),
(18, 3, 'lokasi_penyimpanan', 'UPDATE', 'Phase 3: ubah lokasi penyimpanan'),
(19, 4, 'pemasok', 'SELECT', 'Phase 3: baca data pemasok'),
(20, 3, 'obat', 'SELECT', 'Phase 4: pilih obat untuk penerimaan'),
(21, 3, 'pemasok', 'SELECT', 'Phase 4: pilih pemasok untuk penerimaan'),
(22, 3, 'batch_obat', 'INSERT', 'Phase 4: buat batch melalui penerimaan'),
(23, 6, 'log_aktivitas', 'SELECT', 'Phase 6: audit read-only');

-- --------------------------------------------------------

--
-- Table structure for table `koreksi_stok`
--

CREATE TABLE `koreksi_stok` (
  `id_koreksi` int(11) NOT NULL,
  `id_batch` int(11) NOT NULL,
  `jumlah_baru` int(11) NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `diajukan_oleh` int(11) NOT NULL,
  `tgl_pengajuan` datetime DEFAULT current_timestamp(),
  `status` enum('diajukan','disetujui','ditolak') NOT NULL DEFAULT 'diajukan',
  `disetujui_oleh` int(11) DEFAULT NULL,
  `tgl_persetujuan` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `koreksi_stok`
--

INSERT INTO `koreksi_stok` (`id_koreksi`, `id_batch`, `jumlah_baru`, `alasan`, `diajukan_oleh`, `tgl_pengajuan`, `status`, `disetujui_oleh`, `tgl_persetujuan`) VALUES
(1, 1, 90, 'Selisih hitung fisik', 3, '2026-11-07 12:02:55', 'ditolak', 2, '2026-11-07 16:12:42'),
(2, 15, 24, '[MOCK] Stock opname: 2 botol Vitamin C penyok saat penyimpanan', 10, '2026-12-15 13:00:00', 'disetujui', 9, '2026-12-15 15:00:00'),
(3, 12, 78, '[MOCK] Selisih hitung rak Metformin belum terverifikasi', 10, '2026-12-16 13:00:00', 'ditolak', 9, '2026-12-16 15:00:00'),
(4, 25, 28, '[MOCK] Pengajuan opname rutin Betadine 60ml (2 botol rusak segel)', 10, '2026-12-18 13:00:00', 'diajukan', NULL, NULL);

--
-- Triggers `koreksi_stok`
--
DELIMITER $$
CREATE TRIGGER `trg_koreksi_disetujui` AFTER UPDATE ON `koreksi_stok` FOR EACH ROW UPDATE batch_obat SET jumlah_stok = NEW.jumlah_baru WHERE id_batch = NEW.id_batch AND NEW.status = 'disetujui' AND OLD.status <> 'disetujui'
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_koreksi_ajukan` AFTER INSERT ON `koreksi_stok` FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.diajukan_oleh, 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil')
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_log_koreksi_putus` AFTER UPDATE ON `koreksi_stok` FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.disetujui_oleh, CONCAT('KOREKSI_', UPPER(NEW.status)), 'koreksi_stok', 'berhasil')
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `tindakan` varchar(30) NOT NULL,
  `objek` varchar(50) NOT NULL,
  `hasil` enum('berhasil','ditolak') NOT NULL DEFAULT 'berhasil'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_pengguna`, `waktu`, `tindakan`, `objek`, `hasil`) VALUES
(1, 3, '2026-12-16 15:46:23', 'INSERT', 'obat_masuk', 'berhasil'),
(2, 5, '2026-12-16 15:46:23', 'INSERT', 'obat_keluar', 'berhasil'),
(3, 5, '2026-12-16 15:46:23', 'INSERT', 'obat_keluar', 'berhasil'),
(4, 3, '2026-12-16 15:46:23', 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil'),
(5, 2, '2026-12-16 15:46:23', 'KOREKSI_DITOLAK', 'koreksi_stok', 'berhasil'),
(6, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_masuk', 'berhasil'),
(7, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_masuk', 'berhasil'),
(8, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_masuk', 'berhasil'),
(9, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_masuk', 'berhasil'),
(10, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_masuk', 'berhasil'),
(11, 12, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(12, 12, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(13, 12, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(14, 12, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(15, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(16, 10, '2026-12-18 15:15:14', 'INSERT', 'obat_keluar', 'berhasil'),
(17, 10, '2026-12-18 15:15:14', 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil'),
(18, 9, '2026-12-18 15:15:14', 'KOREKSI_DISETUJUI', 'koreksi_stok', 'berhasil'),
(19, 10, '2026-12-18 15:15:14', 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil'),
(20, 9, '2026-12-18 15:15:14', 'KOREKSI_DITOLAK', 'koreksi_stok', 'berhasil'),
(21, 10, '2026-12-18 15:15:14', 'AJUKAN_KOREKSI', 'koreksi_stok', 'berhasil'),
(22, 12, '2026-12-18 15:30:03', 'INSERT', 'obat_keluar', 'berhasil'),
(23, 12, '2026-12-19 01:14:49', 'INSERT', 'obat_keluar', 'berhasil'),
(24, 12, '2026-12-19 01:23:09', 'INSERT', 'obat_keluar', 'berhasil'),
(25, 12, '2026-12-19 01:33:09', 'INSERT', 'obat_keluar', 'berhasil');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi_penyimpanan`
--

CREATE TABLE `lokasi_penyimpanan` (
  `id_lokasi` int(11) NOT NULL,
  `kode_lokasi` varchar(20) NOT NULL,
  `nama_lokasi` varchar(100) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lokasi_penyimpanan`
--

INSERT INTO `lokasi_penyimpanan` (`id_lokasi`, `kode_lokasi`, `nama_lokasi`, `keterangan`) VALUES
(1, 'RAK-A1', 'Rak A1', 'Obat bebas'),
(2, 'RAK-B1', 'Rak B1', 'Obat keras'),
(3, 'RAK-A2', 'Rak A2', 'Vitamin, suplemen, dan elektrolit'),
(4, 'RAK-B2', 'Rak B2', 'Antibiotik dan obat resep'),
(5, 'RAK-C1', 'Rak C1', 'Sirup, suspensi, dan cairan'),
(6, 'RAK-D1', 'Rak D1', 'Salep, tetes mata, dan antiseptik'),
(7, 'KULKAS-01', 'Lemari Pendingin', 'Penyimpanan suhu dingin 2-8 C');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_user_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_16_000001_create_peran_table', 2),
(6, '2026_12_16_000002_create_lokasi_penyimpanan_table', 2),
(7, '2026_12_16_000003_create_obat_table', 2),
(8, '2026_12_16_000004_create_pemasok_table', 2),
(9, '2026_12_16_000005_create_pengujian_hak_akses_table', 2),
(10, '2026_12_16_000006_create_pengguna_table', 2),
(11, '2026_12_16_000007_create_izin_akses_table', 2),
(12, '2026_12_16_000008_create_batch_obat_table', 2),
(13, '2026_12_16_000009_create_obat_masuk_table', 2),
(14, '2026_12_16_000010_create_detail_obat_masuk_table', 2),
(15, '2026_12_16_000011_create_obat_keluar_table', 2),
(16, '2026_12_16_000012_create_detail_obat_keluar_table', 2),
(17, '2026_12_16_000013_create_koreksi_stok_table', 2),
(18, '2026_12_16_000014_create_log_aktivitas_table', 2),
(19, '2026_12_16_000015_create_apotek_triggers', 2),
(20, '2026_12_16_000016_add_phase_three_master_data_permissions', 3),
(21, '2026_12_16_000017_add_phase_four_transaction_permissions', 4),
(22, '2026_12_17_000018_add_phase_six_audit_permission', 5),
(23, '2026_12_17_000019_add_phase_six_reporting_indexes', 5),
(24, '2026_12_18_000020_add_profile_fields_to_pengguna_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `id_obat` int(11) NOT NULL,
  `kode_obat` varchar(20) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `jenis_obat` varchar(50) DEFAULT NULL,
  `satuan` varchar(20) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok_minimum` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`id_obat`, `kode_obat`, `nama_obat`, `jenis_obat`, `satuan`, `deskripsi`, `harga_beli`, `harga_jual`, `stok_minimum`) VALUES
(1, 'OBT001', 'Paracetamol 500mg', 'Tablet', 'strip', 'Pereda demam dan nyeri', 3000.00, 4500.00, 20),
(2, 'OBT002', 'Amoxicillin 500mg', 'Kapsul', 'strip', 'Antibiotik', 6000.00, 9000.00, 15),
(3, 'OBT003', 'OBH Sirup 100ml', 'Sirup', 'botol', 'Obat batuk', 8000.00, 12000.00, 10),
(4, 'OBT004', 'Cetirizine 10mg', 'Tablet', 'strip', 'Antihistamin pereda gejala alergi', 4500.00, 7000.00, 20),
(5, 'OBT005', 'Omeprazole 20mg', 'Kapsul', 'strip', 'Penghambat pompa proton untuk asam lambung', 7500.00, 11500.00, 15),
(6, 'OBT006', 'Antasida DOEN', 'Tablet Kunyah', 'strip', 'Pereda maag dan nyeri ulu hati', 2500.00, 4000.00, 25),
(7, 'OBT007', 'Ibuprofen 400mg', 'Tablet', 'strip', 'Analgesik dan antiinflamasi nonsteroid', 4000.00, 6500.00, 20),
(8, 'OBT008', 'Metformin 500mg', 'Tablet', 'strip', 'Antidiabetes oral tipe 2', 3500.00, 5500.00, 30),
(9, 'OBT009', 'Amlodipine 5mg', 'Tablet', 'strip', 'Antihipertensi penghambat kanal kalsium', 5000.00, 8000.00, 25),
(10, 'OBT010', 'Simvastatin 10mg', 'Tablet', 'strip', 'Penurun kadar kolesterol darah', 5500.00, 8500.00, 20),
(11, 'OBT011', 'Vitamin C 500mg', 'Tablet', 'botol', 'Suplemen daya tahan tubuh isi 30 tablet', 18000.00, 26000.00, 10),
(12, 'OBT012', 'Zinc Sulfate 20mg', 'Tablet Dispersibel', 'strip', 'Terapi pelengkap diare anak', 5000.00, 8000.00, 15),
(13, 'OBT013', 'Oralit 200ml', 'Serbuk', 'sachet', 'Pengganti cairan dan elektrolit tubuh', 1200.00, 2000.00, 40),
(14, 'OBT014', 'Ambroxol Sirup 60ml', 'Sirup', 'botol', 'Mukolitik pengencer dahak', 11000.00, 16500.00, 12),
(15, 'OBT015', 'Salep Hidrokortison 2.5%', 'Salep', 'tube', 'Kortikosteroid topikal pereda gatal', 9000.00, 14000.00, 10),
(16, 'OBT016', 'Tetes Mata Kloramfenikol', 'Tetes Mata', 'botol', 'Antibiotik topikal infeksi mata', 12000.00, 18000.00, 10),
(17, 'OBT017', 'Cefadroxil 500mg', 'Kapsul', 'strip', 'Antibiotik spektrum luas golongan sefalosporin', 12500.00, 18500.00, 15),
(18, 'OBT018', 'Loperamide 2mg', 'Tablet', 'strip', 'Obat antidiare akut', 3500.00, 6000.00, 15),
(19, 'OBT019', 'Insulin Glargine Pen', 'Injeksi', 'pen', 'Insulin kerja panjang (simpan di lemari pendingin)', 115000.00, 145000.00, 5),
(20, 'OBT020', 'Betadine Antiseptik 60ml', 'Cairan Antiseptik', 'botol', 'Povidone iodine antiseptik luka luar', 16000.00, 23000.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `obat_keluar`
--

CREATE TABLE `obat_keluar` (
  `id_keluar` int(11) NOT NULL,
  `no_transaksi` varchar(30) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `tujuan_pengeluaran` enum('penjualan','rusak','kedaluwarsa','lainnya') NOT NULL DEFAULT 'penjualan',
  `id_pengguna` int(11) NOT NULL COMMENT 'petugas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `obat_keluar`
--

INSERT INTO `obat_keluar` (`id_keluar`, `no_transaksi`, `tanggal`, `tujuan_pengeluaran`, `id_pengguna`) VALUES
(1, 'OUT-0001', '2026-11-07 11:03:51', 'penjualan', 5),
(2, 'OUT-0002', '2026-11-07 11:42:01', 'penjualan', 5),
(3, 'OUT-MOCK-001', '2026-12-12 10:15:00', 'penjualan', 12),
(4, 'OUT-MOCK-002', '2026-12-14 14:15:00', 'penjualan', 12),
(5, 'OUT-MOCK-003', '2026-12-15 16:15:00', 'penjualan', 12),
(6, 'OUT-MOCK-004', '2026-12-17 11:15:00', 'penjualan', 12),
(7, 'OUT-MOCK-005', '2026-12-16 15:15:00', 'rusak', 10),
(8, 'OUT-MOCK-006', '2026-12-17 17:15:00', 'kedaluwarsa', 10),
(9, 'OUT-20261218-811FDB8417A1E63F', '2026-12-18 15:30:03', 'penjualan', 12),
(10, 'OUT-20261219-3B318FF07BB781B0', '2026-12-19 01:14:49', 'penjualan', 12),
(11, 'OUT-20261219-2EA0227A111721C7', '2026-12-19 08:23:09', 'penjualan', 12),
(12, 'OUT-20261219-9C79DA1CE07293E0', '2026-12-19 08:33:09', 'penjualan', 12);

--
-- Triggers `obat_keluar`
--
DELIMITER $$
CREATE TRIGGER `trg_log_keluar` AFTER INSERT ON `obat_keluar` FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.id_pengguna, 'INSERT', 'obat_keluar', 'berhasil')
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `obat_masuk`
--

CREATE TABLE `obat_masuk` (
  `id_masuk` int(11) NOT NULL,
  `no_transaksi` varchar(30) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `id_pemasok` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `obat_masuk`
--

INSERT INTO `obat_masuk` (`id_masuk`, `no_transaksi`, `tanggal`, `id_pemasok`, `id_pengguna`) VALUES
(1, 'IN-0001', '2026-11-07 11:03:51', 1, 3),
(2, 'IN-MOCK-001', '2026-12-04 09:30:00', 1, 10),
(3, 'IN-MOCK-002', '2026-12-08 09:30:00', 2, 10),
(4, 'IN-MOCK-003', '2026-12-11 09:30:00', 3, 10),
(5, 'IN-MOCK-004', '2026-12-14 09:30:00', 4, 10),
(6, 'IN-MOCK-005', '2026-12-16 09:30:00', 5, 10);

--
-- Triggers `obat_masuk`
--
DELIMITER $$
CREATE TRIGGER `trg_log_masuk` AFTER INSERT ON `obat_masuk` FOR EACH ROW INSERT INTO log_aktivitas (id_pengguna, tindakan, objek, hasil) VALUES (NEW.id_pengguna, 'INSERT', 'obat_masuk', 'berhasil')
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemasok`
--

CREATE TABLE `pemasok` (
  `id_pemasok` int(11) NOT NULL,
  `nama_pemasok` varchar(100) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemasok`
--

INSERT INTO `pemasok` (`id_pemasok`, `nama_pemasok`, `alamat`, `telepon`, `email`) VALUES
(1, 'PT Sehat Farma', 'Jl. Raya Bekasi No. 1', '0211234567', 'sales@sehatfarma.test'),
(2, 'PT Kimia Nusantara PBF', 'Jl. Jend. Sudirman Kav. 45, Jakarta', '0215550192', 'order@kimianusantara.test'),
(3, 'PT Anugrah Medika Distribusi', 'Jl. Soekarno Hatta No. 112, Bandung', '0227501188', 'distribusi@anugrahmedika.test'),
(4, 'PT Bina Sanjaya Farma', 'Jl. Pemuda No. 88, Semarang', '0248312209', 'cs@binasanjaya.test'),
(5, 'CV Sentosa Alkes & Obat', 'Jl. Ahmad Yani No. 27, Surabaya', '0318294410', 'sales@sentosaalkes.test');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `salt` char(32) DEFAULT NULL,
  `id_peran` int(11) NOT NULL,
  `status_akun` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `username`, `email`, `no_hp`, `foto`, `password_hash`, `salt`, `id_peran`, `status_akun`, `created_at`) VALUES
(1, 'Pak Pemilik', 'pemilik01', NULL, NULL, NULL, '0ea5f90d0fc3ab86945595205171dcb4577324290e62a75101d2452d4945fcd1', '031f686a1c399e8d80baf5cb4dee3e25', 1, 'aktif', '2026-11-06 21:03:51'),
(2, 'Apt. Sari', 'apoteker01', NULL, NULL, NULL, '53ee0aa95f0d3124a4a6f002d275aa35d0b736e694125497748c3211d74940dc', '675e972974bd03405fd3dfbf0af23128', 2, 'aktif', '2026-11-06 21:03:51'),
(3, 'Andi Gudang', 'gudang01', NULL, NULL, NULL, 'de145c7a051caab49fd2018a83cdb9cf615c78baf69f95c779647f8d974034b0', 'ce1981006d6ab913c75f4a5ab6df0da2', 3, 'aktif', '2026-11-06 21:03:51'),
(4, 'Dewi Pembelian', 'beli01', NULL, NULL, NULL, '15e8044517bd92ab417e1e2197d82820ed3a2d4e1ff1e6f57f48484305d7da48', '238037fce74a85c26b927cca54f2e339', 4, 'aktif', '2026-11-06 21:03:51'),
(5, 'Budi Kasir', 'kasir01', NULL, NULL, NULL, 'e6aba99fb97461aa06ebd597441e3ee850ba8982856ae136027f2b714a3cc703', '031588ed36a8b35f00763d14170e2ccf', 5, 'aktif', '2026-11-06 21:03:51'),
(6, 'Tim Teknis', 'teknis01', NULL, NULL, NULL, 'df0bdfd3053422b20067d8135866e4dc9672890f3d2e6d80e06f6b0f93b39983', '0d5e96d6f090f44bc363db6f95636195', 6, 'aktif', '2026-11-06 21:03:51'),
(7, 'Akun Uji Phase 3', 'uji_apoteker', NULL, NULL, NULL, '$2y$12$Sta8IErj1BDMi1MUpegIs.QSNp.IGkkE1IVrc57Al.BfR0TdE2IjC', NULL, 2, 'aktif', '2026-12-16 10:05:37'),
(8, 'Pemilik Apotek', 'pemilik', NULL, NULL, NULL, '$2y$12$OE6kD9wAVb53dQ5O9O9PV.jdczcKtJzCf9G.kqbp4SGNRj6XafJzy', NULL, 1, 'aktif', '2026-12-16 17:03:18'),
(9, 'Apoteker Utama', 'apoteker', NULL, NULL, NULL, '$2y$12$PcEuUWhaWxevSAqqMW4RgeGORR4XIyMQwZY0Tj63Ig/66RfiCEptm', NULL, 2, 'aktif', '2026-12-16 17:03:18'),
(10, 'Staff Gudang', 'gudang', NULL, NULL, NULL, '$2y$12$X0q7WC6tpfva35n0FvOfkuYevZ3a0xqkRbncHbnQ5mA/EmfwoJdra', NULL, 3, 'aktif', '2026-12-16 17:03:18'),
(11, 'Staff Pembelian', 'pembelian', NULL, NULL, NULL, '$2y$12$KTskqHQowuRyH2qbUID.F.BW2FIQtUcZTiJsHaXoi.1SBUnedg3Cm', NULL, 4, 'aktif', '2026-12-16 17:03:19'),
(12, 'Kasir Apotek', 'kasir', NULL, NULL, NULL, '$2y$12$9C2u89Z85Zf1ttD3./oTq.A9c9yva4K1IIRR.SEZOvr3JPNbDM2/y', NULL, 5, 'aktif', '2026-12-16 17:03:19'),
(13, 'Admin Teknis', 'teknis', NULL, NULL, NULL, '$2y$12$RjGyOevwGwBwzWnSKgqbce7z87R71ey7vWs2e5lVVsx3xmgns6RDS', NULL, 6, 'aktif', '2026-12-16 17:03:19'),
(14, 'Siti Rahma (Kasir)', 'kasir02', NULL, NULL, NULL, '$2y$12$zzhVmc0o9POdyg2gtEcniOH0DLR.LKDKANWLC.kSXnAbwr0ZbJKIW', NULL, 5, 'aktif', '2026-12-18 08:15:14'),
(15, 'Rina Permata (Nonaktif)', 'gudang02', NULL, NULL, NULL, '$2y$12$Z8Mudrkt/eGhjIYJNIAgR.P1Asm/Ioz9q5M8LslFyt0gOGzCsMbGG', NULL, 3, 'nonaktif', '2026-12-18 08:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `pengujian_hak_akses`
--

CREATE TABLE `pengujian_hak_akses` (
  `id_uji` int(11) NOT NULL,
  `akun_atau_peran` varchar(50) NOT NULL,
  `objek_pengujian` varchar(50) NOT NULL,
  `tindakan` varchar(30) NOT NULL,
  `hasil_diharapkan` enum('diizinkan','ditolak') NOT NULL,
  `hasil_aktual` enum('diizinkan','ditolak') DEFAULT NULL,
  `status_pengujian` enum('belum diuji','sesuai','tidak sesuai') NOT NULL DEFAULT 'belum diuji',
  `tanggal_uji` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengujian_hak_akses`
--

INSERT INTO `pengujian_hak_akses` (`id_uji`, `akun_atau_peran`, `objek_pengujian`, `tindakan`, `hasil_diharapkan`, `hasil_aktual`, `status_pengujian`, `tanggal_uji`) VALUES
(1, 'kasir_apotek', 'obat (harga_beli)', 'SELECT harga_beli', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 12:04:28'),
(2, 'kasir_apotek', 'obat (harga_jual)', 'SELECT nama_obat, harga_jual', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 16:06:17'),
(3, 'kasir_apotek', 'obat_keluar', 'INSERT', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 16:06:17'),
(4, 'kasir_apotek', 'batch_obat', 'UPDATE jumlah_stok', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 16:06:17'),
(5, 'kasir_apotek', 'obat_masuk', 'SELECT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 16:06:17'),
(6, 'kasir_apotek', 'pengguna', 'SELECT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 16:06:17'),
(7, 'pemilik_apotek', 'obat_keluar', 'SELECT', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 16:06:17'),
(8, 'pemilik_apotek', 'obat_keluar', 'INSERT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 16:06:17'),
(9, 'apoteker_apotek', 'obat', 'UPDATE', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 17:10:08'),
(10, 'apoteker_apotek', 'koreksi_stok', 'UPDATE status', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 17:10:08'),
(11, 'apoteker_apotek', 'obat_keluar', 'INSERT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 17:10:08'),
(12, 'gudang_apotek', 'koreksi_stok', 'INSERT', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 16:06:17'),
(13, 'gudang_apotek', 'obat_masuk', 'DELETE', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 16:06:17'),
(14, 'gudang_apotek', 'pengguna', 'SELECT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 17:10:08'),
(15, 'beli_apotek', 'pemasok', 'UPDATE', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 17:10:08'),
(16, 'beli_apotek', 'obat_keluar', 'SELECT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 17:10:08'),
(17, 'penguji_apotek', 'pengujian_hak_akses', 'UPDATE', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 16:39:43'),
(18, 'penguji_apotek', 'obat', 'SELECT', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 17:10:08'),
(19, 'backup_apotek', 'db_apotek', 'SELECT (dump)', 'diizinkan', 'diizinkan', 'sesuai', '2026-11-07 17:10:08'),
(20, 'backup_apotek', 'obat', 'DELETE', 'ditolak', 'ditolak', 'sesuai', '2026-11-07 17:10:08');

-- --------------------------------------------------------

--
-- Table structure for table `peran`
--

CREATE TABLE `peran` (
  `id_peran` int(11) NOT NULL,
  `nama_peran` varchar(50) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `peran`
--

INSERT INTO `peran` (`id_peran`, `nama_peran`, `keterangan`) VALUES
(1, 'pemilik', 'Pemilik apotek / manajemen'),
(2, 'apoteker', 'Mengawasi dan menyetujui data obat'),
(3, 'gudang', 'Penerimaan, penyimpanan, pengeluaran obat'),
(4, 'pembelian', 'Pengadaan obat dan data pemasok'),
(5, 'kasir', 'Mencatat penjualan'),
(6, 'teknis', 'Administrator, pengembang, penguji');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` enum('0','1','2') NOT NULL DEFAULT '0',
  `status` tinyint(1) NOT NULL,
  `password` varchar(255) NOT NULL,
  `hp` varchar(13) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `role`, `status`, `password`, `hp`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@admin.com', '1', 1, '$2y$12$cJRzBCj/m4uHISDzIFGskOpiS3n0.PGGGcD2BieDFT7lVVR7oSrfu', '0812345678901', NULL, '2026-12-16 08:46:23', '2026-12-16 08:46:23'),
(2, 'Joshua Graham', 'joshuagraham@admin.com', '0', 1, '$2y$12$j8ikLR6wggfOZ853UBZs.erqXsaPb1pF3cemv3Wdgb5S1jqheOLrC', '081234567892', NULL, '2026-12-16 08:46:24', '2026-12-16 08:46:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batch_obat`
--
ALTER TABLE `batch_obat`
  ADD PRIMARY KEY (`id_batch`),
  ADD UNIQUE KEY `batch_obat_nomor_batch_id_obat_unique` (`nomor_batch`,`id_obat`),
  ADD KEY `batch_obat_id_obat_foreign` (`id_obat`),
  ADD KEY `batch_obat_id_lokasi_foreign` (`id_lokasi`),
  ADD KEY `batch_obat_kedaluwarsa_index` (`tanggal_kedaluwarsa`);

--
-- Indexes for table `detail_obat_keluar`
--
ALTER TABLE `detail_obat_keluar`
  ADD PRIMARY KEY (`id_detail_keluar`),
  ADD KEY `detail_obat_keluar_id_keluar_foreign` (`id_keluar`),
  ADD KEY `detail_obat_keluar_id_batch_foreign` (`id_batch`);

--
-- Indexes for table `detail_obat_masuk`
--
ALTER TABLE `detail_obat_masuk`
  ADD PRIMARY KEY (`id_detail_masuk`),
  ADD KEY `detail_obat_masuk_id_masuk_foreign` (`id_masuk`),
  ADD KEY `detail_obat_masuk_id_batch_foreign` (`id_batch`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `izin_akses`
--
ALTER TABLE `izin_akses`
  ADD PRIMARY KEY (`id_izin`),
  ADD KEY `izin_akses_id_peran_foreign` (`id_peran`);

--
-- Indexes for table `koreksi_stok`
--
ALTER TABLE `koreksi_stok`
  ADD PRIMARY KEY (`id_koreksi`),
  ADD KEY `koreksi_stok_id_batch_foreign` (`id_batch`),
  ADD KEY `koreksi_stok_disetujui_oleh_foreign` (`disetujui_oleh`),
  ADD KEY `koreksi_stok_tgl_index` (`tgl_pengajuan`),
  ADD KEY `koreksi_stok_user_tgl_index` (`diajukan_oleh`,`tgl_pengajuan`),
  ADD KEY `koreksi_stok_status_tgl_index` (`status`,`tgl_pengajuan`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `log_aktivitas_id_pengguna_foreign` (`id_pengguna`),
  ADD KEY `log_aktivitas_waktu_index` (`waktu`);

--
-- Indexes for table `lokasi_penyimpanan`
--
ALTER TABLE `lokasi_penyimpanan`
  ADD PRIMARY KEY (`id_lokasi`),
  ADD UNIQUE KEY `lokasi_penyimpanan_kode_lokasi_unique` (`kode_lokasi`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id_obat`),
  ADD UNIQUE KEY `obat_kode_obat_unique` (`kode_obat`);

--
-- Indexes for table `obat_keluar`
--
ALTER TABLE `obat_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD UNIQUE KEY `obat_keluar_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `obat_keluar_tanggal_index` (`tanggal`),
  ADD KEY `obat_keluar_user_tanggal_index` (`id_pengguna`,`tanggal`);

--
-- Indexes for table `obat_masuk`
--
ALTER TABLE `obat_masuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD UNIQUE KEY `obat_masuk_no_transaksi_unique` (`no_transaksi`),
  ADD KEY `obat_masuk_id_pemasok_foreign` (`id_pemasok`),
  ADD KEY `obat_masuk_tanggal_index` (`tanggal`),
  ADD KEY `obat_masuk_user_tanggal_index` (`id_pengguna`,`tanggal`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemasok`
--
ALTER TABLE `pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `pengguna_username_unique` (`username`),
  ADD KEY `pengguna_id_peran_foreign` (`id_peran`);

--
-- Indexes for table `pengujian_hak_akses`
--
ALTER TABLE `pengujian_hak_akses`
  ADD PRIMARY KEY (`id_uji`);

--
-- Indexes for table `peran`
--
ALTER TABLE `peran`
  ADD PRIMARY KEY (`id_peran`),
  ADD UNIQUE KEY `peran_nama_peran_unique` (`nama_peran`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `batch_obat`
--
ALTER TABLE `batch_obat`
  MODIFY `id_batch` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_obat_keluar`
--
ALTER TABLE `detail_obat_keluar`
  MODIFY `id_detail_keluar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_obat_masuk`
--
ALTER TABLE `detail_obat_masuk`
  MODIFY `id_detail_masuk` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `izin_akses`
--
ALTER TABLE `izin_akses`
  MODIFY `id_izin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `koreksi_stok`
--
ALTER TABLE `koreksi_stok`
  MODIFY `id_koreksi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `lokasi_penyimpanan`
--
ALTER TABLE `lokasi_penyimpanan`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `obat`
--
ALTER TABLE `obat`
  MODIFY `id_obat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `obat_keluar`
--
ALTER TABLE `obat_keluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `obat_masuk`
--
ALTER TABLE `obat_masuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pemasok`
--
ALTER TABLE `pemasok`
  MODIFY `id_pemasok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pengujian_hak_akses`
--
ALTER TABLE `pengujian_hak_akses`
  MODIFY `id_uji` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `peran`
--
ALTER TABLE `peran`
  MODIFY `id_peran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `batch_obat`
--
ALTER TABLE `batch_obat`
  ADD CONSTRAINT `batch_obat_id_lokasi_foreign` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi_penyimpanan` (`id_lokasi`),
  ADD CONSTRAINT `batch_obat_id_obat_foreign` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`);

--
-- Constraints for table `detail_obat_keluar`
--
ALTER TABLE `detail_obat_keluar`
  ADD CONSTRAINT `detail_obat_keluar_id_batch_foreign` FOREIGN KEY (`id_batch`) REFERENCES `batch_obat` (`id_batch`),
  ADD CONSTRAINT `detail_obat_keluar_id_keluar_foreign` FOREIGN KEY (`id_keluar`) REFERENCES `obat_keluar` (`id_keluar`);

--
-- Constraints for table `detail_obat_masuk`
--
ALTER TABLE `detail_obat_masuk`
  ADD CONSTRAINT `detail_obat_masuk_id_batch_foreign` FOREIGN KEY (`id_batch`) REFERENCES `batch_obat` (`id_batch`),
  ADD CONSTRAINT `detail_obat_masuk_id_masuk_foreign` FOREIGN KEY (`id_masuk`) REFERENCES `obat_masuk` (`id_masuk`);

--
-- Constraints for table `izin_akses`
--
ALTER TABLE `izin_akses`
  ADD CONSTRAINT `izin_akses_id_peran_foreign` FOREIGN KEY (`id_peran`) REFERENCES `peran` (`id_peran`);

--
-- Constraints for table `koreksi_stok`
--
ALTER TABLE `koreksi_stok`
  ADD CONSTRAINT `koreksi_stok_diajukan_oleh_foreign` FOREIGN KEY (`diajukan_oleh`) REFERENCES `pengguna` (`id_pengguna`),
  ADD CONSTRAINT `koreksi_stok_disetujui_oleh_foreign` FOREIGN KEY (`disetujui_oleh`) REFERENCES `pengguna` (`id_pengguna`),
  ADD CONSTRAINT `koreksi_stok_id_batch_foreign` FOREIGN KEY (`id_batch`) REFERENCES `batch_obat` (`id_batch`);

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Constraints for table `obat_keluar`
--
ALTER TABLE `obat_keluar`
  ADD CONSTRAINT `obat_keluar_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Constraints for table `obat_masuk`
--
ALTER TABLE `obat_masuk`
  ADD CONSTRAINT `obat_masuk_id_pemasok_foreign` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`),
  ADD CONSTRAINT `obat_masuk_id_pengguna_foreign` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Constraints for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD CONSTRAINT `pengguna_id_peran_foreign` FOREIGN KEY (`id_peran`) REFERENCES `peran` (`id_peran`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
