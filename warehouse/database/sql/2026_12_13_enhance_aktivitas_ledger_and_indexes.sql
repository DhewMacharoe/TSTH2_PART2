-- SQL Migration untuk Hosting (phpMyAdmin / MySQL / MariaDB)
-- Upgrade Buku Besar / Kartu Stok Gudang agar jelas untuk ribuan transaksi per hari:
-- 1. Menambah kolom pelacakan saldo (stok_sebelum -> mutasi -> stok_sesudah), kode_barang, batch_no, referensi.
-- 2. Menambah composite index performa tinggi pada aktivitas_gudangs, permintaan_barangs, dan barang_batches.

ALTER TABLE `aktivitas_gudangs`
    ADD COLUMN `kode_barang` VARCHAR(50) NULL DEFAULT NULL AFTER `barang_id`,
    ADD COLUMN `batch_no` VARCHAR(50) NULL DEFAULT NULL AFTER `nama_barang`,
    ADD COLUMN `referensi` VARCHAR(100) NULL DEFAULT NULL AFTER `satuan`,
    ADD COLUMN `stok_sebelum` DECIMAL(20, 6) NULL DEFAULT NULL AFTER `referensi`,
    ADD COLUMN `stok_sesudah` DECIMAL(20, 6) NULL DEFAULT NULL AFTER `stok_sebelum`;

CREATE INDEX `idx_akt_mutasi_created` ON `aktivitas_gudangs` (`tipe_mutasi`, `created_at`);
CREATE INDEX `idx_akt_barang_mutasi_created` ON `aktivitas_gudangs` (`barang_id`, `tipe_mutasi`, `created_at`);
CREATE INDEX `idx_akt_kode_barang` ON `aktivitas_gudangs` (`kode_barang`);

CREATE INDEX `idx_permintaan_barang_status_created` ON `permintaan_barangs` (`barang_id`, `status`, `created_at`);
CREATE INDEX `idx_batch_barang_stok_exp` ON `barang_batches` (`barang_id`, `stok`, `tanggal_kadaluarsa`);
