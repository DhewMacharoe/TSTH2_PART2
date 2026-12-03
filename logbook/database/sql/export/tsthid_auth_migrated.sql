-- ============================================================================
-- TSTH2 CENTRAL AUTH & SPATIE DATABASE (MIGRATED EXPORT)
-- Gabungan data akun, kredensial, OTP, dan Spatie roles dari:
--   1. tsthid_logbook (46 akun, mempertahankan ID asli agar relasi logbook/task tetap cocok)
--   2. tsthid_gudang & tsthid_pengunjung (8 akun unik tambahan, termasuk piclab@tsth2.id di ID 4)
-- Total: 54 akun terpusat tanpa duplikasi email/username.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `tsthid_auth`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tsthid_auth`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. Struktur & Data `users`
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NULL DEFAULT NULL,
  `username` VARCHAR(255) NULL DEFAULT NULL,
  `profile_photo` VARCHAR(255) NULL DEFAULT NULL,
  `birth_date` DATE NULL DEFAULT NULL,
  `phone` VARCHAR(20) NULL DEFAULT NULL,
  `asal` VARCHAR(255) NULL DEFAULT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'employee',
  `force_logout` TINYINT(1) NOT NULL DEFAULT 0,
  `divisi` VARCHAR(255) NULL DEFAULT NULL,
  `division` VARCHAR(255) NULL DEFAULT NULL,
  `department_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `division_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `employee_code` VARCHAR(20) NULL DEFAULT NULL,
  `join_year` SMALLINT UNSIGNED NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_employee_code_unique` (`employee_code`),
  KEY `users_department_id_index` (`department_id`),
  KEY `users_division_id_index` (`division_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (
  `id`, `name`, `email`, `username`, `profile_photo`, `birth_date`, `phone`, `asal`,
  `email_verified_at`, `password`, `role`, `force_logout`, `divisi`, `division`,
  `department_id`, `division_id`, `employee_code`, `join_year`, `remember_token`,
  `created_at`, `updated_at`
) VALUES
-- Akun dari tsthid_logbook (ID dipertahankan persis)
(1, 'Admin', 'admin@gmail.com', NULL, 'profile-photos/WtKkIsB03WQo77YHi4mFxYYqi0Oc31scIyILsjsB.jpg', NULL, NULL, NULL, NULL, '$2y$12$nGIixukHe.FV/1rDXF0KYOa3v//zAzbjFQL2RcimQR0NvmSmgR5ZW', 'admin', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'pBZ0CC8tomvodZcxqgogwhJ3BjDInHolTSZIZyMu4HnM0hl9frnIaLUCtDlQ', '2026-09-18 03:36:51', '2026-11-29 11:25:11'),
(2, 'Pimpinan', 'pimpinan@gmail.com', NULL, 'profile-photos/NI4QFq5QrhVq4ik0w6ux5aloN7Uq3luBiugix80n.jpg', '2005-10-09', '082217384723', NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'pimpinan', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'Uo2zUiFjUfb15FOFnTvo14HP5Ln870QoXD91hQ0bAEuAi6KsbqhnQHHiMK4h', '2026-09-18 03:36:51', '2026-10-28 00:02:27'),
-- ID 4 dipertahankan dari tsthid_gudang agar referensi aktivitas_gudangs.user_id = 4 & satuan_barangs.created_by = 4 tetap cocok
(4, 'Dr. Hendra Wijaya', 'piclab@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$GPPUb9M2aeHXXOdc7hIEbeeTeX46aGOWCbw0SmEc/o7LdtEe42QGe', 'pic_lab', 0, 'Riset dan Inovasi', NULL, NULL, NULL, NULL, NULL, 'lkQdiOQshWQwmdtBXM0OWNr723QbgpdyDUhiUI4HkfBQH9pWynyFaO3AYaR9', '2026-11-19 18:14:07', '2026-11-19 19:41:54'),
(43, 'Abdon Marusaha Lumban Gaol', 'abdon@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 5, '02RHI25001', 2025, NULL, '2026-10-20 02:02:46', '2026-10-20 02:02:46'),
(44, 'Natalia Lumban Gaol', 'natalia@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 3, '02RGS26001', 2026, NULL, '2026-10-20 02:05:33', '2026-10-20 02:05:33'),
(45, 'Ika Yuliasari', 'ika@gmail.com', NULL, NULL, '1990-11-27', NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_divisi', 0, NULL, NULL, 2, 3, '02RGS24001', 2024, 'MEamENUebc6BJwuplCcBLKXqs7zLVeBc6qHFJYn8u5Nv1R123DuM6VzD1xUO', '2026-10-20 02:06:49', '2026-11-27 07:20:36'),
(46, 'Alfonsus Sadewa', 'alfonsus@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_divisi', 0, NULL, NULL, 2, 4, '02RGE23001', 2023, NULL, '2026-10-20 02:08:24', '2026-10-20 02:08:24'),
(47, 'Donni Napitupulu', 'donni@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_departemen', 0, NULL, NULL, 1, NULL, '01GKD22001', 2022, '5BocpeqJYpmim3Jnfwfh8cDFiRxj0KRrdv06f8J34NzLxbuOiykiSUJyiACT', '2026-10-20 02:10:44', '2026-11-18 21:26:52'),
(48, 'Maria Elfiana Ina Kewa Helan', 'maria@gmail.com', NULL, NULL, '1978-11-19', '082276383621', 'medan', NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_departemen', 0, NULL, NULL, 2, NULL, '02RKD23001', 2023, 'WTUoHEgQ493zi8FJEhAusZewmxZVbu4LMf9c7QnZj9hIxDSohnlmwWP4KUea', '2026-10-20 02:13:07', '2026-11-19 02:08:06'),
(49, 'Panca Sibuea', 'panca@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_divisi', 0, NULL, NULL, 2, 5, '02RHI24001', 2024, NULL, '2026-10-20 02:16:38', '2026-10-20 02:16:38'),
(50, 'Miftah Rizqan Khalid', 'miftah@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 4, '02RGE24001', 2024, NULL, '2026-10-20 02:22:38', '2026-10-20 02:22:38'),
(52, 'Ester Rosdiana Sinaga', 'ester@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 4, '02RGE24002', 2024, NULL, '2026-10-20 02:25:11', '2026-10-20 02:25:11'),
(53, 'Herbinawan Nainggolan', 'herbinawan@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 3, '02RGS24002', 2024, NULL, '2026-10-20 02:30:01', '2026-10-20 02:30:01'),
(55, 'Srifani Nainggolan', 'srifani@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 3, '02RGS25001', 2025, NULL, '2026-10-20 02:32:52', '2026-10-20 02:32:52'),
(56, 'Timoria Novalinda', 'timo@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 2, 3, '02RGS24003', 2024, NULL, '2026-10-20 02:34:03', '2026-10-20 02:34:03'),
(57, 'Joy Damanik', 'joy@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'kepala_divisi', 0, NULL, NULL, 1, 1, '01GOP23001', 2023, NULL, '2026-10-20 02:35:48', '2026-10-20 02:35:48'),
(58, 'Welkincon Butar - Butar', 'welrkincon@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 1, 1, '01GOP24001', 2024, NULL, '2026-10-20 02:38:03', '2026-11-08 20:05:11'),
(59, 'Dionisius Situmorang', 'dionisius@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 1, 1, '01GOP24002', 2024, 'dREsFJ1Kt9CUrTWlSa61gCpXwD6txbgTGX4BwvgfhgQOZIf64qjXcTLeFe1r', '2026-10-20 02:40:31', '2026-10-20 02:40:31'),
(60, 'Irvandi', 'irvandi@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$w2OC3zzZmfRvlLEdawFHhO3m0FCdWaKulwBomBw9wl/vA./.rhcTi', 'employee', 0, NULL, NULL, 1, 1, '01GOP24003', 2024, 'NWAHAFSSXPPt2KWuz0Gsb766EjzBeyvDBGt0417xaeFXlVOTde4qKTVXfkja', '2026-10-20 02:41:22', '2026-10-20 02:41:22'),
(101, 'Admin Logbook', 'admin@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'admin', 0, NULL, NULL, NULL, NULL, 'ADM001', 2023, '4QBpmNP1mGhsW6EHxWChL71nyt4Uxd4wONG5X1A2BrPDb20TFtCsuarMGwfK', '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(102, 'Pimpinan TSTH2', 'pimpinan@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'pimpinan', 0, NULL, NULL, NULL, NULL, 'PMP001', 2023, 'XJreMww4dYtofNOz0tiPlenHcjDDzx95eU9FwPlS9vO9wwXMadRqAj2H8hU9', '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(103, 'Kepala Departemen General Affair', 'kadep@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'kepala_departemen', 0, NULL, NULL, 1, NULL, 'KADEP01', 2023, 'Z7dBRmq2vCKa5wGnTmZJ5ABaomLfQJxskzywivzcHSfdNeA1Hfqy27LP1kBH', '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(104, 'Kepala Divisi Operasional', 'kadiv@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'kepala_divisi', 0, NULL, NULL, 1, 1, 'KADIV01', 2023, '4ySV7hfA1nDp8VCJYd1z2SZRhVAUXDkngVS9LkEaho79v1vzmyTiRXXr2DN8', '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(105, 'Karyawan Operasional', 'ko@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'employee', 0, NULL, NULL, 1, 1, 'EMPKO01', 2024, NULL, '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(106, 'Karyawan TSTH2', 'karyawan@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$x8Mv6JtKSThoue2xg1AHL./MQFwCeONHhGc5k8abPXravArvS7O4S', 'employee', 0, 'lapangan', NULL, 1, 1, 'EMPTSTH01', 2024, NULL, '2026-11-20 02:41:52', '2026-11-20 02:41:52'),
(205, 'Sri Fatmawati', 'srifatmawati@gmail.com', 'sri.fatmawati', NULL, NULL, NULL, NULL, NULL, '$2y$12$Ei8G6Q5rNPofn72wV7gDeugtwHVTEOKkO/33YNhfNy.dWofKZHW0.', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, 'BCjuMu4SinMLltdG4u0ehirVuwBhjLYwPWqiLrWVzGpQ68VG51KZqoxGRr9q', '2026-11-28 15:47:51', '2026-11-28 15:47:51'),
(208, 'Agung Karuniawan', NULL, 'agung.karuniawan', NULL, NULL, NULL, NULL, NULL, '$2y$12$olJ50.TdZWezkt8SJPNbTOVJPdThacx.Mz4KszEo7TH05gsValoNC', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:40:49', '2026-11-30 02:40:49'),
(209, 'Donni Napitupulu', NULL, 'donni.napitupulu', NULL, NULL, NULL, NULL, NULL, '$2y$12$dI0EKOp5uvl7Tat.8Af1pu1fGEMwjfZ.HfIozfzLWmgxIx1GfoEpi', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:41:22', '2026-11-30 02:41:22'),
(210, 'Maria Elfiana Ina Kewa Helan', NULL, 'maria.ina', NULL, NULL, NULL, NULL, NULL, '$2y$12$FxQsSzhEpBAihzVFZlYbZemolF0/SRWbjrBapqzrXn7AIHvo3Ibey', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:41:52', '2026-11-30 02:41:52'),
(211, 'Panca Sibuea', NULL, 'panca.sibuea', NULL, NULL, NULL, NULL, NULL, '$2y$12$BqC9mLW7k3h3wWXCr91fK.xFs.wCu7I81H2xviAww3ObQzJVO101.', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:42:23', '2026-11-30 02:42:23'),
(212, 'Ika Yuliasari', NULL, 'ika.yuliasari', NULL, NULL, NULL, NULL, NULL, '$2y$12$88EHom.m3NofDtR4L27HtulMURfEBi4//GtmjNvZ5Gwemxl/aqw9.', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:43:03', '2026-11-30 02:43:03'),
(213, 'Alfonsus Sadewa', NULL, 'Alfonsus.Sadewa', NULL, NULL, NULL, NULL, NULL, '$2y$12$A9yQM0/SRy/z497r1/2veOJMOpwrM4iNy/3r5EWe6OqXVi6f9fl0q', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:43:40', '2026-11-30 02:43:40'),
(214, 'Abdon Marusaha Lumban Gaol', NULL, 'Abdon.lumbangaol', NULL, NULL, NULL, NULL, NULL, '$2y$12$gWVll16tUnA5KN0qi.TwWu4lGH.1E.VwPymzLexVlL56Rr3qt/5KS', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:44:08', '2026-11-30 02:44:08'),
(215, 'Natalia Lumban Gaol', NULL, 'Natalia.Lumbangaol', NULL, NULL, NULL, NULL, NULL, '$2y$12$.ArjRVfR1t0wH6CO8VMLCOGmdnFDO2iiw29.f421.mB6O2zar/Zta', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:44:37', '2026-11-30 02:44:37'),
(216, 'Herbinawan Nainggolan', NULL, 'Herbinawan.nainggolan', NULL, NULL, NULL, NULL, NULL, '$2y$12$o9KoUqRVtgt8XtqusnQ2FeEp2KgJkLzSxLOKuBsoZP6e9cuGYOYWS', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:45:10', '2026-11-30 02:45:10'),
(217, 'Srifani Nainggolan', NULL, 'Srifani.nainggolan', NULL, NULL, NULL, NULL, NULL, '$2y$12$T1sGN9FCVeAzIDgQGlubF.XeDkmgCSYl2/5B/V7wh.hcneKoLQjyu', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:45:36', '2026-11-30 02:45:36'),
(218, 'Timoria Novalinda', NULL, 'Timoria.novalinda', NULL, NULL, NULL, NULL, NULL, '$2y$12$2v/K8eNl7OB8lpQBTM3nxOo20WQw.c545TpFFs.3F56Z4JYUNJOY2', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:46:00', '2026-11-30 02:46:00'),
(219, 'Seven Lumban Gaol', NULL, 'Seven.lumbangaol', NULL, NULL, NULL, NULL, NULL, '$2y$12$tFHRAk8zY.3Wle4rJWuu8uIUhOXcGCWtkazneEmD2tTc2BwuVIZ1a', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:46:38', '2026-11-30 02:46:38'),
(220, 'Welkincon Butar - Butar', NULL, 'Welkincon.Butarbutar', NULL, NULL, NULL, NULL, NULL, '$2y$12$gRFExwA5dUjEkrphJvvpN.P9n0vwyJnZTo8VKCyIIXZekavQ2NwAi', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:49:08', '2026-11-30 02:49:08'),
(221, 'Dionisius Situmorang', NULL, 'Dionisius.situmorang', NULL, NULL, NULL, NULL, NULL, '$2y$12$n2fp89SnemUWdlpuhqCsDuQyVUy1ZTLaFQu75Uy5qhZlMyzf6H35e', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:49:35', '2026-11-30 02:49:35'),
(222, 'Naila Najma Rachmadianka', NULL, 'Naila.Najma', NULL, NULL, NULL, NULL, NULL, '$2y$12$510IJ4Ca4b7ZeeeK3kEvXeCdWvSTgDnQrn.aWyKogCyFMV8N3KkIW', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:50:13', '2026-11-30 02:50:13'),
(223, 'Mufti Wendi Maulana', NULL, 'Mufti.Wendi', NULL, NULL, NULL, NULL, NULL, '$2y$12$HlJO0Hj6WcxIFzfAXC7zGuO7jBgFjarNe/lWQFChuk74WNzYZ.Qx6', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:51:12', '2026-11-30 02:51:12'),
(224, 'Lashirah Muntas', NULL, 'Lashirah.Muntas', NULL, NULL, NULL, NULL, NULL, '$2y$12$XgijSStBOJ9fyy0gbQT50.SvfMpTGrpqG95pO6foY/JpJxI/6SNZi', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:52:00', '2026-11-30 02:52:00'),
(225, 'Rizka Putri Devanty', NULL, 'Rizka.Putri', NULL, NULL, NULL, NULL, NULL, '$2y$12$umnAw4yWbLelsY6lDh3Vru3m6ImjDxCvGoPOPhCsiHpf6vJ5D4HZG', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:52:36', '2026-11-30 02:52:36'),
(226, 'Titania Aphrodita Az Zahra', NULL, 'Titania.Aphrodita', NULL, NULL, NULL, NULL, NULL, '$2y$12$xME/KhIcVIS4vagQeshKouRygwfd5stGpFYP/wXFMUFHdjDGnjvcu', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:53:11', '2026-11-30 02:53:11'),
(227, 'Annisa Zakiyah Darojat', NULL, 'Annisa.Zakiyah', NULL, NULL, NULL, NULL, NULL, '$2y$12$85k0s6CMhHVWcPtYTSIkpOiyROHsX7FbZRiHqK30FG8In./Ftt6qu', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, NULL, '2026-11-30 02:54:05', '2026-11-30 02:54:05'),
(228, 'Samuel Rizki Sinambela', NULL, 'samuel.sinambela', NULL, '2005-12-03', '082217263727', NULL, NULL, '$2y$12$DLW9w4t7lOa62VpuoCR6duqbXkpNSlAkuLRoeZ4zlZozuHgu8qqgO', 'employee', 0, NULL, NULL, NULL, NULL, NULL, 2026, 'BlkkL6fjS85OkbfMQwzIvSWEmrFlvrXGLqeH6Y6Y6fXLIIAHEs8uVtzGPxHf', '2026-11-30 07:05:02', '2026-12-03 09:44:03'),
-- Akun unik dari tsthid_gudang & tsthid_pengunjung
(229, 'Andi Setiawan', 'web@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$VkpRhPSGvPyp.48sRErWtOdgcxjp1isBGE.lPjpubLK.ohgdHvg8i', 'web_admin', 0, NULL, NULL, NULL, NULL, NULL, NULL, 'UzGZU87t3M6gPWOzppRF9jMMaZZKciIcATk4JsLtu3d9BGubYwVsFBpUKZ14', '2026-11-19 18:14:06', '2026-11-19 19:41:53'),
(230, 'PIC Gudang Logistik', 'gudang@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$bLg1pPmX.la4kwW2dn2YROpWuX7jtw8ngaMFDaeWgpCtc6Xod4Som', 'pic_gudang', 0, 'General Affair', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:07', '2026-11-19 19:41:53'),
(231, 'PIC Gudang Logistik', 'pic@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$B3PEmtMfxf.49yoQ7/Lp1OK7K4ZntK/0kvubA04CWm.X.KGqy/O/m', 'pic_gudang', 0, 'General Affair', NULL, NULL, NULL, NULL, NULL, '2ps2NTokOBQz6sncjBnUQ2U1oHZUsnBjGYjUl7kkTFD6iS2jCVtaTZ9YczwR', '2026-11-19 18:14:07', '2026-11-19 19:41:53'),
(232, 'Staf Warehouse', 'wh@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$R6D/UtFYWyaJGvCuEUrE8e3g9xyhabSVRLs6hI7VyJPoHgNNyt/tK', 'warehouse', 0, 'gudang', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:07', '2026-11-19 19:41:54'),
(233, 'Agronom Lapangan', 'agro@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$1D7IZChzPfCoSD84Ij9pIe4xbR4JuWFO9YlW7xLVnzGrFjnGpkbCS', 'agronom', 0, 'lapangan', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 19:41:54'),
(234, 'Direktur Eksekutif TSTH2', 'dir@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$NHRxh.rbQhDcbnakEgFTfOeJXne9zSoVwFEWm/xNVnc7K3rQBL9jC', 'pimpinan', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:08', '2026-11-19 19:41:55'),
(235, 'Admin new', 'admin_new@tsth2.id', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$FqL5iPVb7W7JvlbC4i4HJ.BtjS20xI3nkScKW0wbFU3IXsCX85fDy', 'web_admin', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 18:14:09', '2026-11-19 19:41:55');

ALTER TABLE `users` AUTO_INCREMENT = 236;

-- ----------------------------------------------------------------------------
-- 2. Struktur & Data `user_credentials`
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `user_credentials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `username` VARCHAR(255) NULL DEFAULT NULL,
  `email` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_credentials_username_unique` (`username`),
  UNIQUE KEY `user_credentials_email_unique` (`email`),
  CONSTRAINT `user_credentials_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_credentials` (`id`, `user_id`, `username`, `email`, `created_at`, `updated_at`) VALUES
(1, 1, 'admin', 'admin@gmail.com', '2026-11-28 15:12:17', '2026-11-29 11:03:14'),
(2, 2, NULL, 'pimpinan@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(3, 43, NULL, 'abdon@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(4, 44, NULL, 'natalia@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(5, 45, NULL, 'ika@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(6, 46, NULL, 'alfonsus@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(7, 47, NULL, 'donni@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(8, 48, NULL, 'maria@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(9, 49, NULL, 'panca@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(10, 50, NULL, 'miftah@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(11, 52, NULL, 'ester@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(12, 53, NULL, 'herbinawan@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(13, 55, NULL, 'srifani@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(14, 56, NULL, 'timo@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(15, 57, NULL, 'joy@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(16, 58, NULL, 'welrkincon@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(17, 59, NULL, 'dionisius@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(18, 60, NULL, 'irvandi@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(19, 101, NULL, 'admin@tsth2.id', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(20, 102, NULL, 'pimpinan@tsth2.id', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(21, 103, NULL, 'kadep@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(22, 104, NULL, 'kadiv@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(23, 105, NULL, 'ko@gmail.com', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(24, 106, NULL, 'karyawan@tsth2.id', '2026-11-28 15:12:17', '2026-11-28 15:12:17'),
(30, 205, 'sri.fatmawati', 'srifatmawati@gmail.com', '2026-11-28 15:47:51', '2026-11-28 15:47:51'),
(33, 208, 'agung.karuniawan', NULL, '2026-11-30 02:40:49', '2026-11-30 02:40:49'),
(34, 209, 'donni.napitupulu', NULL, '2026-11-30 02:41:22', '2026-11-30 02:41:22'),
(35, 210, 'maria.ina', NULL, '2026-11-30 02:41:52', '2026-11-30 02:41:52'),
(36, 211, 'panca.sibuea', NULL, '2026-11-30 02:42:23', '2026-11-30 02:42:23'),
(37, 212, 'ika.yuliasari', NULL, '2026-11-30 02:43:03', '2026-11-30 02:43:03'),
(38, 213, 'Alfonsus.Sadewa', NULL, '2026-11-30 02:43:40', '2026-11-30 02:43:40'),
(39, 214, 'Abdon.lumbangaol', NULL, '2026-11-30 02:44:08', '2026-11-30 02:44:08'),
(40, 215, 'Natalia.Lumbangaol', NULL, '2026-11-30 02:44:37', '2026-11-30 02:44:37'),
(41, 216, 'Herbinawan.nainggolan', NULL, '2026-11-30 02:45:10', '2026-11-30 02:45:10'),
(42, 217, 'Srifani.nainggolan', NULL, '2026-11-30 02:45:36', '2026-11-30 02:45:36'),
(43, 218, 'Timoria.novalinda', NULL, '2026-11-30 02:46:00', '2026-11-30 02:46:00'),
(44, 219, 'Seven.lumbangaol', NULL, '2026-11-30 02:46:38', '2026-11-30 02:46:38'),
(45, 220, 'Welkincon.Butarbutar', NULL, '2026-11-30 02:49:08', '2026-11-30 02:49:08'),
(46, 221, 'Dionisius.situmorang', NULL, '2026-11-30 02:49:35', '2026-11-30 02:49:35'),
(47, 222, 'Naila.Najma', NULL, '2026-11-30 02:50:13', '2026-11-30 02:50:13'),
(48, 223, 'Mufti.Wendi', NULL, '2026-11-30 02:51:12', '2026-11-30 02:51:12'),
(49, 224, 'Lashirah.Muntas', NULL, '2026-11-30 02:52:00', '2026-11-30 02:52:00'),
(50, 225, 'Rizka.Putri', NULL, '2026-11-30 02:52:36', '2026-11-30 02:52:36'),
(51, 226, 'Titania.Aphrodita', NULL, '2026-11-30 02:53:11', '2026-11-30 02:53:11'),
(52, 227, 'Annisa.Zakiyah', NULL, '2026-11-30 02:54:05', '2026-11-30 02:54:05'),
(53, 228, 'samuel.sinambela', NULL, '2026-11-30 07:05:02', '2026-11-30 07:05:02'),
(54, 4, NULL, 'piclab@tsth2.id', '2026-11-19 18:14:07', '2026-11-19 19:41:54'),
(55, 229, NULL, 'web@tsth2.id', '2026-11-19 18:14:06', '2026-11-19 19:41:53'),
(56, 230, NULL, 'gudang@tsth2.id', '2026-11-19 18:14:07', '2026-11-19 19:41:53'),
(57, 231, NULL, 'pic@tsth2.id', '2026-11-19 18:14:07', '2026-11-19 19:41:53'),
(58, 232, NULL, 'wh@tsth2.id', '2026-11-19 18:14:07', '2026-11-19 19:41:54'),
(59, 233, NULL, 'agro@tsth2.id', '2026-11-19 18:14:08', '2026-11-19 19:41:54'),
(60, 234, NULL, 'dir@tsth2.id', '2026-11-19 18:14:08', '2026-11-19 19:41:55'),
(61, 235, NULL, 'admin_new@tsth2.id', '2026-11-19 18:14:09', '2026-11-19 19:41:55');

ALTER TABLE `user_credentials` AUTO_INCREMENT = 62;

-- ----------------------------------------------------------------------------
-- 3. Struktur & Data `password_reset_tokens` & `email_otps` & `sessions`
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `email_otps` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `purpose` VARCHAR(30) NOT NULL,
  `otp_hash` VARCHAR(255) NOT NULL,
  `new_email` VARCHAR(255) NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NOT NULL,
  `last_sent_at` TIMESTAMP NULL DEFAULT NULL,
  `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_otps_email_purpose_index` (`email`, `purpose`),
  KEY `email_otps_user_id_purpose_index` (`user_id`, `purpose`),
  CONSTRAINT `email_otps_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `email_otps` (`id`, `user_id`, `email`, `purpose`, `otp_hash`, `new_email`, `expires_at`, `last_sent_at`, `attempts`, `verified_at`, `created_at`, `updated_at`) VALUES
(2, 205, 'srifatmawati@gmail.com', 'change_password', '$2y$12$T5YsqH9ejnKYM5q2e4dy..GVwBr97mzP84/aoVxPZKlJ3QiqrDspm', NULL, '2026-11-29 13:30:22', '2026-11-29 13:20:22', 0, NULL, '2026-11-29 13:20:22', '2026-11-29 13:20:22'),
(4, 228, 'samuelsinambela0910@gmail.com', 'verify_new_email', '$2y$12$.k6lKvOyi.hQn1l3.3Mh3.hPXqTqOdluQ/DXuc4tq7aW17poNfjlK', 'samuelsinambela0910@gmail.com', '2026-12-03 10:26:35', '2026-12-03 10:16:35', 0, NULL, '2026-11-30 07:06:52', '2026-12-03 10:16:35');

ALTER TABLE `email_otps` AUTO_INCREMENT = 5;

CREATE TABLE IF NOT EXISTS `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Struktur & Data Spatie Laravel Permission
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `guard_name` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'web_admin', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(2, 'pic_gudang', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(3, 'pic_lab', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(4, 'warehouse', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(5, 'agronom', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(6, 'pimpinan', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(7, 'admin', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(8, 'kepala_departemen', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(9, 'kepala_divisi', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(10, 'employee', 'web', '2026-11-19 19:45:51', '2026-11-19 19:45:51'),
(11, 'admin_katalog', 'web', NOW(), NOW()),
(12, 'leader', 'web', NOW(), NOW()),
(13, 'karyawan', 'web', NOW(), NOW());

ALTER TABLE `roles` AUTO_INCREMENT = 14;

CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `model_id`, `model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255) NOT NULL,
  `model_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `model_id`, `model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(7, 'App\\Models\\User', 1),
(6, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 4),
(10, 'App\\Models\\User', 43),
(10, 'App\\Models\\User', 44),
(9, 'App\\Models\\User', 45),
(9, 'App\\Models\\User', 46),
(8, 'App\\Models\\User', 47),
(8, 'App\\Models\\User', 48),
(9, 'App\\Models\\User', 49),
(10, 'App\\Models\\User', 50),
(10, 'App\\Models\\User', 52),
(10, 'App\\Models\\User', 53),
(10, 'App\\Models\\User', 55),
(10, 'App\\Models\\User', 56),
(9, 'App\\Models\\User', 57),
(10, 'App\\Models\\User', 58),
(10, 'App\\Models\\User', 59),
(10, 'App\\Models\\User', 60),
(7, 'App\\Models\\User', 101),
(6, 'App\\Models\\User', 102),
(8, 'App\\Models\\User', 103),
(9, 'App\\Models\\User', 104),
(10, 'App\\Models\\User', 105),
(10, 'App\\Models\\User', 106),
(10, 'App\\Models\\User', 205),
(10, 'App\\Models\\User', 208),
(10, 'App\\Models\\User', 209),
(10, 'App\\Models\\User', 210),
(10, 'App\\Models\\User', 211),
(10, 'App\\Models\\User', 212),
(10, 'App\\Models\\User', 213),
(10, 'App\\Models\\User', 214),
(10, 'App\\Models\\User', 215),
(10, 'App\\Models\\User', 216),
(10, 'App\\Models\\User', 217),
(10, 'App\\Models\\User', 218),
(10, 'App\\Models\\User', 219),
(10, 'App\\Models\\User', 220),
(10, 'App\\Models\\User', 221),
(10, 'App\\Models\\User', 222),
(10, 'App\\Models\\User', 223),
(10, 'App\\Models\\User', 224),
(10, 'App\\Models\\User', 225),
(10, 'App\\Models\\User', 226),
(10, 'App\\Models\\User', 227),
(10, 'App\\Models\\User', 228),
(1, 'App\\Models\\User', 229),
(2, 'App\\Models\\User', 230),
(2, 'App\\Models\\User', 231),
(4, 'App\\Models\\User', 232),
(5, 'App\\Models\\User', 233),
(6, 'App\\Models\\User', 234),
(1, 'App\\Models\\User', 235);

CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
