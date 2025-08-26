
-- Database untuk Anastasya Vocal Arts
-- Menggabungkan struktur lama dengan yang baru

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `anastasya_vocal_arts` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `anastasya_vocal_arts`;

-- Struktur tabel admin
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin` (`username`, `password`, `nama_lengkap`, `email`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@anastasyavocalarts.com');

-- Struktur tabel admin_settings
CREATE TABLE `admin_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `whatsapp_number` varchar(20) DEFAULT '6281234567890',
  `admin_email` varchar(255) DEFAULT 'admin@anastasyavocalarts.com',
  `enable_email_notifications` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `admin_settings` VALUES (1, '6281233009283', 'ava@anastasyavocalarts.co', 0, '2025-08-12 20:20:16', '2025-08-12 20:23:18');

-- Struktur tabel email_settings
CREATE TABLE `email_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `smtp_host` varchar(255) DEFAULT 'localhost',
  `smtp_port` int(11) DEFAULT 587,
  `smtp_username` varchar(255) DEFAULT '',
  `smtp_password` varchar(255) DEFAULT '',
  `from_email` varchar(255) NOT NULL DEFAULT 'ava@anastasya.co',
  `from_name` varchar(255) NOT NULL DEFAULT 'Anastasya Vocal Arts',
  `is_active` tinyint(1) DEFAULT 1,
  `send_invoice` tinyint(1) DEFAULT 1,
  `send_notification` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `email_settings` VALUES (1, 'localhost', 587, '', '', 'ava@anastasya.co', 'Anastasya Vocal Arts', 1, 1, 1, '2025-08-12 20:20:16', '2025-08-12 20:26:23');

-- Struktur tabel midtrans_settings
CREATE TABLE `midtrans_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `server_key` varchar(255) NOT NULL,
  `client_key` varchar(255) NOT NULL,
  `is_production` tinyint(1) DEFAULT 0,
  `merchant_id` varchar(100) DEFAULT NULL,
  `enabled_payments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `midtrans_settings` VALUES (1, 'SB-Mid-server-jZdM53mvHFetHdLK11VEzTjM', 'SB-Mid-client-Q-sik9HB-Mtgrfff', 0, 'G481003237', '[\"credit_card\",\"gopay\",\"shopeepay\",\"qris\",\"bank_transfer\",\"bca_va\",\"alfamart\",\"indomaret\"]', '2025-08-12 20:22:58', '2025-08-12 20:22:58');

-- Struktur tabel promo_codes
CREATE TABLE `promo_codes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_promo` varchar(50) NOT NULL,
  `nama_promo` varchar(100) NOT NULL,
  `harga_kursus` decimal(10,2) NOT NULL,
  `biaya_pendaftaran` decimal(10,2) NOT NULL DEFAULT 200000.00,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_promo` (`kode_promo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `promo_codes` VALUES 
(1, 'PRIVATESALEAVA00', 'Private Sale Early Bird', 500000.00, 200000.00, 'Harga spesial private sale untuk pendaftar awal', 'aktif', '2025-08-12 20:20:16', '2025-08-12 20:20:16'),
(2, 'PRESALEAVA01', 'Pre Sale Promo', 650000.00, 200000.00, 'Harga pre sale untuk pendaftar early bird', 'aktif', '2025-08-12 20:20:16', '2025-08-12 20:20:16'),
(3, 'REGULER', 'Harga Reguler', 800000.00, 200000.00, 'Harga reguler tanpa promo', 'aktif', '2025-08-12 20:20:16', '2025-08-12 20:20:48');

-- Struktur tabel jadwal
CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hari` varchar(20) NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `is_booked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_schedule` (`hari`, `jam_mulai`, `jam_selesai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jadwal` VALUES 
(1, 'Senin', '09:00:00', '10:00:00', 0, NOW()),
(2, 'Selasa', '10:00:00', '11:00:00', 0, NOW()),
(3, 'Rabu', '14:00:00', '15:00:00', 0, NOW()),
(4, 'Kamis', '16:00:00', '17:00:00', 0, NOW());

-- Struktur tabel guru
CREATE TABLE `guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `guru` VALUES (1, 'guru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Guru AVA', 'guru@anastasyavocalarts.com', '08123456789', NOW());

-- Struktur tabel siswa (updated dengan field dari students)
CREATE TABLE `siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(255) NOT NULL,
  `nama_panggilan` varchar(100) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `alamat_lengkap` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_orang_tua` varchar(255) DEFAULT NULL,
  `pekerjaan_orang_tua` varchar(255) DEFAULT NULL,
  `telepon_orang_tua` varchar(20) DEFAULT NULL,
  `email_orang_tua` varchar(255) DEFAULT NULL,
  `pendidikan_terakhir` varchar(255) DEFAULT NULL,
  `kelas_semester` varchar(100) DEFAULT NULL,
  `hobi_minat` text DEFAULT NULL,
  `pengalaman_musik` text DEFAULT NULL,
  `genre_favorit` text DEFAULT NULL,
  `pernah_lomba` varchar(10) DEFAULT NULL,
  `detail_lomba` text DEFAULT NULL,
  `motivasi_harapan` text DEFAULT NULL,
  `referensi_lagu` text DEFAULT NULL,
  `riwayat_kesehatan` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `kode_promo` varchar(50) DEFAULT NULL,
  `jadwal_id` int(11) DEFAULT NULL,
  `durasi_bulan` int(11) DEFAULT 1,
  `biaya_per_bulan` decimal(10,2) DEFAULT 500000.00,
  `tanggal_mulai` date DEFAULT NULL,
  `status_pembayaran` enum('pending','paid','failed','expired','Belum Lunas','Lunas','Cicil') DEFAULT 'pending',
  `qr_code_identifier` varchar(100) DEFAULT NULL,
  `active_stream_id` varchar(100) DEFAULT NULL,
  `tanggal_pendaftaran` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `jadwal_id` (`jadwal_id`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel payments (updated)
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `gross_amount` decimal(10,2) NOT NULL,
  `harga_kursus` decimal(10,2) NOT NULL,
  `biaya_pendaftaran` decimal(10,2) NOT NULL,
  `midtrans_fee` decimal(10,2) DEFAULT 0.00,
  `kode_promo` varchar(50) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `transaction_status` varchar(50) DEFAULT 'pending',
  `snap_token` varchar(255) DEFAULT NULL,
  `snap_redirect_url` text DEFAULT NULL,
  `transaction_time` timestamp NULL DEFAULT NULL,
  `settlement_time` timestamp NULL DEFAULT NULL,
  `expiry_time` timestamp NULL DEFAULT NULL,
  `fraud_status` varchar(50) DEFAULT NULL,
  `pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel tagihan
CREATE TABLE `tagihan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `invoice_kode` varchar(50) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `bulan_ke` int(11) NOT NULL,
  `tanggal_terbit` date NOT NULL,
  `tanggal_jatuh_tempo` date DEFAULT NULL,
  `status` enum('Belum Lunas','Lunas','Terlambat') DEFAULT 'Belum Lunas',
  `snap_token` varchar(255) DEFAULT NULL,
  `midtrans_order_id` varchar(100) DEFAULT NULL,
  `tanggal_bayar` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_kode` (`invoice_kode`),
  KEY `siswa_id` (`siswa_id`),
  CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel absensi
CREATE TABLE `absensi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `keterangan` varchar(100) DEFAULT 'Hadir',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `siswa_tanggal` (`siswa_id`, `tanggal`),
  KEY `siswa_id` (`siswa_id`),
  CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel ebook (yang digunakan admin/ebook.php)
CREATE TABLE `ebooks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `cover_path` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel ijin
CREATE TABLE `ijin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `tanggal_ijin` date NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `tanggal_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  CONSTRAINT `ijin_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel settings
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel pengaturan
CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pengaturan` varchar(100) NOT NULL,
  `nilai_pengaturan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_pengaturan` (`nama_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Struktur tabel student_progress untuk tracking perkembangan siswa
CREATE TABLE `student_progress` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `session_time` time NOT NULL,
  `checkin_time` timestamp NULL DEFAULT NULL,
  `checkout_time` timestamp NULL DEFAULT NULL,
  `nilai_teknik` int(11) DEFAULT NULL COMMENT 'Nilai 1-10',
  `nilai_pitch` int(11) DEFAULT NULL COMMENT 'Nilai 1-10', 
  `nilai_rhythm` int(11) DEFAULT NULL COMMENT 'Nilai 1-10',
  `nilai_expression` int(11) DEFAULT NULL COMMENT 'Nilai 1-10',
  `keterangan` text DEFAULT NULL,
  `status` enum('scheduled','in_progress','completed') DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  CONSTRAINT `student_progress_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
