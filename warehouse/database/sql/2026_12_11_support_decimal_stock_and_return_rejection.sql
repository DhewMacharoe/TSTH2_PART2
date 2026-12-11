-- SQL Migration untuk Hosting (phpMyAdmin / MySQL / MariaDB)
-- Mendukung stok & permintaan desimal (hingga 6 angka di belakang koma, misal 0.005 ml, 98.5 karung),
-- presisi multiplier konversi (10 desimal), pelacakan alokasi batch, satuan pengembalian,
-- serta alasan penolakan bukti pengembalian oleh PIC.

ALTER TABLE `barang_batches`
    MODIFY COLUMN `stok` DECIMAL(20, 6) NOT NULL DEFAULT 0.000000;

ALTER TABLE `permintaan_barangs`
    MODIFY COLUMN `jumlah` DECIMAL(20, 6) NOT NULL,
    MODIFY COLUMN `jumlah_dikembalikan` DECIMAL(20, 6) NULL DEFAULT NULL,
    ADD COLUMN `satuan_dikembalikan` VARCHAR(50) NULL DEFAULT NULL AFTER `jumlah_dikembalikan`,
    ADD COLUMN `batch_alokasi` TEXT NULL AFTER `satuan_dikembalikan`,
    ADD COLUMN `alasan_penolakan_pengembalian` TEXT NULL AFTER `foto_pengembalian`;

ALTER TABLE `satuan_konversis`
    MODIFY COLUMN `multiplier` DECIMAL(24, 10) NOT NULL;

ALTER TABLE `aktivitas_gudangs`
    MODIFY COLUMN `jumlah` DECIMAL(20, 6) NULL DEFAULT NULL;
