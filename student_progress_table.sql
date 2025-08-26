
-- SQL untuk menambahkan tabel student_progress yang hilang
-- Import file ini ke database anastasya_vocal_arts

USE `anastasya_vocal_arts`;

-- Struktur tabel student_progress untuk tracking perkembangan siswa
CREATE TABLE IF NOT EXISTS `student_progress` (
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

-- Insert beberapa sample data untuk testing (opsional)
-- Uncomment baris di bawah jika ingin menambahkan data sample
/*
INSERT INTO `student_progress` (`siswa_id`, `session_date`, `session_time`, `checkin_time`, `checkout_time`, `nilai_teknik`, `nilai_pitch`, `nilai_rhythm`, `nilai_expression`, `keterangan`, `status`) VALUES 
(1, '2025-01-15', '09:00:00', '2025-01-15 09:00:00', '2025-01-15 10:00:00', 8, 7, 9, 8, 'Perkembangan bagus, teknik pernapasan sudah membaik', 'completed'),
(1, '2025-01-16', '09:00:00', '2025-01-16 09:00:00', '2025-01-16 10:00:00', 7, 8, 8, 9, 'Pitch control lebih stabil, ekspresi sangat baik', 'completed');
*/
