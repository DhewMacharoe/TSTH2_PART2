-- ============================================================================
-- MIGRASI DATA AKUN EKSISTING KE DATABASE TERPUSAT (`tsthid_auth`)
-- Jalankan script ini SETELAH membuat database `tsthid_auth` (dari tsth2_auth.sql)
-- dan SEBELUM menghapus tabel users dari database personal!
--
-- Sesuaikan nama database berikut bila berbeda di server / cPanel Anda:
--   `tsthid_auth`       = Database akun terpusat baru
--   `tsthid_logbook`    = Database personal Logbook
--   `tsth2_pengunjung`  = Database personal Pengunjung
--   `tsth2_warehouse`   = Database personal Gudang / Warehouse
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Pindahkan akun dari Logbook terlebih dahulu dengan mempertahankan ID asli
--    agar logbooks.user_id, tasks.assigned_to, dan projects.created_by tetap cocok.
INSERT IGNORE INTO `tsthid_auth`.`users` (
  `id`, `name`, `email`, `username`, `profile_photo`, `birth_date`, `phone`, `asal`,
  `email_verified_at`, `password`, `role`, `force_logout`, `division`,
  `department_id`, `division_id`, `employee_code`, `join_year`,
  `remember_token`, `created_at`, `updated_at`
)
SELECT
  `id`, `name`, `email`, `username`, `profile_photo`, `birth_date`, `phone`, `asal`,
  `email_verified_at`, `password`, `role`, `force_logout`, `division`,
  `department_id`, `division_id`, `employee_code`, `join_year`,
  `remember_token`, `created_at`, `updated_at`
FROM `tsthid_logbook`.`users`;

-- 2. Tambahkan akun dari Warehouse & Pengunjung yang belum ada di `tsthid_auth`
--    (diidentifikasi berdasarkan email agar tidak terjadi akun ganda).
INSERT INTO `tsthid_auth`.`users` (
  `name`, `email`, `email_verified_at`, `password`, `role`, `divisi`,
  `remember_token`, `created_at`, `updated_at`
)
SELECT
  w.`name`, w.`email`, w.`email_verified_at`, w.`password`, w.`role`, w.`divisi`,
  w.`remember_token`, w.`created_at`, w.`updated_at`
FROM `tsth2_warehouse`.`users` w
WHERE w.`email` IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `tsthid_auth`.`users` a WHERE a.`email` = w.`email`
  );

INSERT INTO `tsthid_auth`.`users` (
  `name`, `email`, `email_verified_at`, `password`, `role`, `divisi`,
  `remember_token`, `created_at`, `updated_at`
)
SELECT
  p.`name`, p.`email`, p.`email_verified_at`, p.`password`, p.`role`, p.`divisi`,
  p.`remember_token`, p.`created_at`, p.`updated_at`
FROM `tsth2_pengunjung`.`users` p
WHERE p.`email` IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM `tsthid_auth`.`users` a WHERE a.`email` = p.`email`
  );

-- 3. Sinkronkan tabel `user_credentials` untuk semua user terpusat
INSERT IGNORE INTO `tsthid_auth`.`user_credentials` (`user_id`, `username`, `email`, `created_at`, `updated_at`)
SELECT `id`, `username`, `email`, COALESCE(`created_at`, NOW()), COALESCE(`updated_at`, NOW())
FROM `tsthid_auth`.`users`;

-- 4. Pastikan semua role yang dipakai terdaftar di `tsthid_auth.roles`
INSERT IGNORE INTO `tsthid_auth`.`roles` (`name`, `guard_name`, `created_at`, `updated_at`)
SELECT DISTINCT `role`, 'web', NOW(), NOW()
FROM `tsthid_auth`.`users`
WHERE `role` IS NOT NULL AND `role` <> '';

-- 5. Sinkronkan `model_has_roles` di `tsthid_auth` sesuai kolom `users.role`
INSERT IGNORE INTO `tsthid_auth`.`model_has_roles` (`role_id`, `model_type`, `model_id`)
SELECT r.`id`, 'App\\Models\\User', u.`id`
FROM `tsthid_auth`.`users` u
INNER JOIN `tsthid_auth`.`roles` r ON r.`name` = u.`role` AND r.`guard_name` = 'web';

-- 6. Pindahkan OTP aktif dari Logbook (jika ada)
INSERT IGNORE INTO `tsthid_auth`.`email_otps` (
  `id`, `user_id`, `email`, `purpose`, `otp_hash`, `new_email`,
  `expires_at`, `last_sent_at`, `attempts`, `verified_at`, `created_at`, `updated_at`
)
SELECT
  `id`, `user_id`, `email`, `purpose`, `otp_hash`, `new_email`,
  `expires_at`, `last_sent_at`, `attempts`, `verified_at`, `created_at`, `updated_at`
FROM `tsthid_logbook`.`email_otps`;

SET FOREIGN_KEY_CHECKS = 1;
