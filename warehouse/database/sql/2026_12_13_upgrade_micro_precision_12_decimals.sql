-- SQL Migration untuk Hosting (phpMyAdmin / MySQL / MariaDB)
-- Upgrade presisi skala mikro/nano hingga 12 angka di belakang koma pada stok & transaksi
-- serta 16 angka di belakang koma pada multiplier konversi (mendukung misal 3,08946 mg, 0,0001 ml = 1 tabung, 1/4 tabung, ng/kg, nl/L).

ALTER TABLE `barang_batches`
    MODIFY COLUMN `stok` DECIMAL(28, 12) NOT NULL DEFAULT 0.000000000000;

ALTER TABLE `permintaan_barangs`
    MODIFY COLUMN `jumlah` DECIMAL(28, 12) NOT NULL,
    MODIFY COLUMN `jumlah_dikembalikan` DECIMAL(28, 12) NULL DEFAULT NULL;

ALTER TABLE `satuan_konversis`
    MODIFY COLUMN `multiplier` DECIMAL(32, 16) NOT NULL;

ALTER TABLE `aktivitas_gudangs`
    MODIFY COLUMN `jumlah` DECIMAL(28, 12) NULL DEFAULT NULL,
    MODIFY COLUMN `stok_sebelum` DECIMAL(28, 12) NULL DEFAULT NULL,
    MODIFY COLUMN `stok_sesudah` DECIMAL(28, 12) NULL DEFAULT NULL;
