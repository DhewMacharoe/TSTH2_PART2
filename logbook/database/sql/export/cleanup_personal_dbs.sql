-- ============================================================================
-- SCRIPT PEMBERSIHAN DATABASE PERSONAL (LOGBOOK, PENGUNJUNG, GUDANG)
-- Gunakan script ini jika Anda hanya ingin menghapus tabel akun, session,
-- OTP, kredensial, dan Spatie dari ketiga database personal TANPA menghapus
-- data logbook, tugas, barang, berita, tanaman, dan konten lainnya.
--
-- PENTING:
-- 1. Import `tsthid_auth_migrated.sql` terlebih dahulu sebelum menjalankan ini!
-- 2. Pastikan nama database (`tsthid_logbook`, `tsthid_pengunjung`, `tsthid_gudang`)
--    sesuai dengan nama database di server/cPanel Anda.
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. Bersihkan database `tsthid_logbook`
-- ----------------------------------------------------------------------------
USE `tsthid_logbook`;

ALTER TABLE `comments` DROP FOREIGN KEY `comments_user_id_foreign`;
ALTER TABLE `logbooks` DROP FOREIGN KEY `logbooks_reviewed_by_foreign`;
ALTER TABLE `logbooks` DROP FOREIGN KEY `logbooks_user_id_foreign`;
ALTER TABLE `projects` DROP FOREIGN KEY `projects_created_by_foreign`;
ALTER TABLE `tasks` DROP FOREIGN KEY `tasks_assigned_by_foreign`;
ALTER TABLE `tasks` DROP FOREIGN KEY `tasks_assigned_to_foreign`;

DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `user_credentials`;
DROP TABLE IF EXISTS `email_otps`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

-- Tandai migration drop sudah dijalankan agar `php artisan migrate` sinkron
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_01_000010_drop_personal_auth_and_spatie_tables', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_01_000010_drop_personal_auth_and_spatie_tables'
);

-- ----------------------------------------------------------------------------
-- 2. Bersihkan database `tsthid_pengunjung`
-- ----------------------------------------------------------------------------
USE `tsthid_pengunjung`;

ALTER TABLE `kategori_barangs` DROP FOREIGN KEY `kategori_barangs_created_by_foreign`;
ALTER TABLE `obrolan_permintaan` DROP FOREIGN KEY `obrolan_permintaan_user_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_pic_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_staff_gudang_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_user_id_foreign`;
ALTER TABLE `satuan_barangs` DROP FOREIGN KEY `satuan_barangs_created_by_foreign`;

DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_01_000010_drop_personal_auth_and_spatie_tables', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_01_000010_drop_personal_auth_and_spatie_tables'
);

-- ----------------------------------------------------------------------------
-- 3. Bersihkan database `tsthid_gudang`
-- ----------------------------------------------------------------------------
USE `tsthid_gudang`;

ALTER TABLE `kategori_barangs` DROP FOREIGN KEY `kategori_barangs_created_by_foreign`;
ALTER TABLE `lokasi_barangs` DROP FOREIGN KEY `lokasi_barangs_created_by_foreign`;
ALTER TABLE `obrolan_permintaan` DROP FOREIGN KEY `obrolan_permintaan_user_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_pic_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_staff_gudang_id_foreign`;
ALTER TABLE `permintaan_barangs` DROP FOREIGN KEY `permintaan_barangs_user_id_foreign`;
ALTER TABLE `satuan_barangs` DROP FOREIGN KEY `satuan_barangs_created_by_foreign`;

DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_01_000010_drop_personal_auth_and_spatie_tables', COALESCE(MAX(`batch`), 0) + 1
FROM `migrations`
WHERE NOT EXISTS (
  SELECT 1 FROM `migrations` WHERE `migration` = '2026_12_01_000010_drop_personal_auth_and_spatie_tables'
);

SET FOREIGN_KEY_CHECKS = 1;
