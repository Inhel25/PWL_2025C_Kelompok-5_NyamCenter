-- ============================================================================
-- Export Database MySQL - NyamCenter (Sentra Kuliner Pujasera Multi-Vendor)
-- Proyek UAS Pemrograman Web
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `nyamcenter`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `nyamcenter`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detail_pesanans`;
DROP TABLE IF EXISTS `ulasans`;
DROP TABLE IF EXISTS `pesanans`;
DROP TABLE IF EXISTS `menus`;
DROP TABLE IF EXISTS `stans`;
DROP TABLE IF EXISTS `kategoris`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `pengaturans`;

-- 1. Tabel Users
CREATE TABLE `users` (
  `id_user` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `no_telepon` VARCHAR(30) DEFAULT NULL,
  `role` ENUM('ADMIN', 'PEMILIK_STAN', 'PELANGGAN') NOT NULL,
  `tingkat_akses` VARCHAR(100) DEFAULT 'Super Admin',
  `no_rekening` VARCHAR(50) DEFAULT '',
  `nama_bank` VARCHAR(50) DEFAULT '',
  `alamat_pengantaran` VARCHAR(255) DEFAULT '',
  `status_akun` VARCHAR(20) DEFAULT 'AKTIF',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Stans
CREATE TABLE `stans` (
  `id_stan` INT NOT NULL AUTO_INCREMENT,
  `id_pemilik` INT DEFAULT NULL,
  `nama_stan` VARCHAR(150) NOT NULL,
  `nomor_lokasi` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `foto_stan` VARCHAR(500) DEFAULT NULL,
  `jam_buka` VARCHAR(10) DEFAULT '09:00',
  `jam_tutup` VARCHAR(10) DEFAULT '22:00',
  `status` ENUM('PENDING', 'AKTIF', 'SUSPENDED', 'TUTUP') NOT NULL DEFAULT 'AKTIF',
  `rating_rata_rata` DECIMAL(3,1) DEFAULT 4.8,
  `total_penjualan` INT DEFAULT 0,
  PRIMARY KEY (`id_stan`),
  KEY `idx_stans_pemilik` (`id_pemilik`),
  CONSTRAINT `fk_stans_pemilik` FOREIGN KEY (`id_pemilik`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Kategoris
CREATE TABLE `kategoris` (
  `id_kategori` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `ikon_kategori` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Menus
CREATE TABLE `menus` (
  `id_menu` INT NOT NULL AUTO_INCREMENT,
  `id_stan` INT NOT NULL,
  `id_kategori` INT NOT NULL,
  `nama_menu` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `foto_menu` VARCHAR(500) DEFAULT NULL,
  `is_tersedia` TINYINT(1) DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_menu`),
  KEY `idx_menus_stan` (`id_stan`),
  KEY `idx_menus_kategori` (`id_kategori`),
  CONSTRAINT `fk_menus_stan` FOREIGN KEY (`id_stan`) REFERENCES `stans` (`id_stan`) ON DELETE CASCADE,
  CONSTRAINT `fk_menus_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategoris` (`id_kategori`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Pesanans
CREATE TABLE `pesanans` (
  `id_order` INT NOT NULL AUTO_INCREMENT,
  `nomor_pesanan` VARCHAR(50) NOT NULL,
  `id_pelanggan` INT NOT NULL,
  `id_stan` INT NOT NULL,
  `tanggal_order` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `biaya_layanan` DECIMAL(12,2) DEFAULT 2000.00,
  `total_bayar` DECIMAL(12,2) NOT NULL,
  `status` ENUM('PENDING_PAYMENT', 'WAITING_ACCEPTANCE', 'IN_PROCESS', 'READY', 'COMPLETED') NOT NULL DEFAULT 'WAITING_ACCEPTANCE',
  `catatan_pemesan` TEXT DEFAULT NULL,
  `alasan_penolakan` TEXT DEFAULT NULL,
  `metode_pembayaran` VARCHAR(50) DEFAULT 'QRIS',
  `status_pembayaran` VARCHAR(30) DEFAULT 'SUCCESS',
  PRIMARY KEY (`id_order`),
  UNIQUE KEY `uq_pesanans_nomor` (`nomor_pesanan`),
  KEY `idx_pesanans_pelanggan` (`id_pelanggan`),
  KEY `idx_pesanans_stan` (`id_stan`),
  CONSTRAINT `fk_pesanans_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `users` (`id_user`),
  CONSTRAINT `fk_pesanans_stan` FOREIGN KEY (`id_stan`) REFERENCES `stans` (`id_stan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Detail Pesanans
CREATE TABLE `detail_pesanans` (
  `id_detail` INT NOT NULL AUTO_INCREMENT,
  `id_order` INT NOT NULL,
  `id_menu` INT DEFAULT NULL,
  `nama_menu_snapshot` VARCHAR(150) NOT NULL,
  `jumlah` INT NOT NULL DEFAULT 1,
  `harga_satuan_snapshot` DECIMAL(12,2) NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  `catatan` TEXT DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `idx_detail_order` (`id_order`),
  CONSTRAINT `fk_detail_order` FOREIGN KEY (`id_order`) REFERENCES `pesanans` (`id_order`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Ulasans
CREATE TABLE `ulasans` (
  `id_ulasan` INT NOT NULL AUTO_INCREMENT,
  `id_order` INT DEFAULT NULL,
  `id_pelanggan` INT NOT NULL,
  `id_stan` INT NOT NULL,
  `rating` TINYINT NOT NULL,
  `komentar` TEXT DEFAULT NULL,
  `tanggal_ulasan` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ulasan`),
  KEY `idx_ulasans_order` (`id_order`),
  KEY `idx_ulasans_pelanggan` (`id_pelanggan`),
  KEY `idx_ulasans_stan` (`id_stan`),
  CONSTRAINT `chk_ulasans_rating` CHECK (`rating` BETWEEN 1 AND 5),
  CONSTRAINT `fk_ulasans_order` FOREIGN KEY (`id_order`) REFERENCES `pesanans` (`id_order`),
  CONSTRAINT `fk_ulasans_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `users` (`id_user`),
  CONSTRAINT `fk_ulasans_stan` FOREIGN KEY (`id_stan`) REFERENCES `stans` (`id_stan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel Pengaturans
CREATE TABLE `pengaturans` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kunci` VARCHAR(100) NOT NULL,
  `nilai` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pengaturans_kunci` (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- Seed Data Awal
-- ============================================================================

INSERT INTO `pengaturans` (`kunci`, `nilai`) VALUES
  ('biaya_layanan', '2000'),
  ('nama_pujasera', 'NyamCenter Sentra Kuliner'),
  ('jam_operasional', '09:00 - 22:00 WIB');

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `no_telepon`, `role`, `tingkat_akses`, `no_rekening`, `nama_bank`, `alamat_pengantaran`) VALUES
  (1, 'Administrator Utama', 'admin@nyamcenter.id', 'admin123', '081234567890', 'ADMIN', 'Super Admin Pujasera', '', '', ''),
  (2, 'Ibu Sri Rahayu', 'mboksri@nyamcenter.id', 'stan123', '081398765432', 'PEMILIK_STAN', 'Tenant', '1400019283741', 'Bank Mandiri', ''),
  (3, 'Chef Ardiansyah', 'depotwagyu@nyamcenter.id', 'stan123', '081255566777', 'PEMILIK_STAN', 'Tenant', '0887123490', 'BCA', ''),
  (4, 'Sutan Bagindo', 'minangasli@nyamcenter.id', 'stan123', '081288899900', 'PEMILIK_STAN', 'Tenant', '5340981273', 'BRI', ''),
  (5, 'Koh Hendra', 'bakmi88@nyamcenter.id', 'stan123', '081377766554', 'PEMILIK_STAN', 'Tenant', '4120987654', 'BCA', ''),
  (6, 'Kristina Ina Helan', 'kristina@gmail.com', 'user123', '082133445566', 'PELANGGAN', 'Member Gold', '', '', 'Meja 14, Lantai 1 Pujasera'),
  (7, 'Budi Santoso', 'budi@gmail.com', 'user123', '081987654321', 'PELANGGAN', 'Member Silver', '', '', 'Meja 08, Zona Outdoor');

INSERT INTO `kategoris` (`id_kategori`, `nama_kategori`, `ikon_kategori`) VALUES
  (1, 'Makanan Berat', 'fa-solid fa-bowl-rice'),
  (2, 'Jajanan & Dimsum', 'fa-solid fa-cookie-bite'),
  (3, 'Minuman & Kopi', 'fa-solid fa-mug-saucer'),
  (4, 'Paket Hemat', 'fa-solid fa-box-open'),
  (5, 'Healthy & Salad', 'fa-solid fa-carrot');

INSERT INTO `stans` (`id_stan`, `id_pemilik`, `nama_stan`, `nomor_lokasi`, `deskripsi`, `foto_stan`, `jam_buka`, `jam_tutup`, `status`, `rating_rata_rata`, `total_penjualan`) VALUES
  (1, 2, 'Stand 01 • Mbok Sri Nusantara', 'Booth A-01 (Zona Barat)', 'Spesialis aneka penyetan sambal ulek segar dan lalapan khas Jawa Timur.', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=500&auto=format&fit=crop&q=80', '09:00', '21:30', 'AKTIF', 4.9, 128),
  (2, 3, 'Stand 02 • Depot Wagyu & Grill', 'Booth A-02 (Zona Barat)', 'Nasi goreng wagyu melimpah daging empuk dan aneka grill modern.', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=500&auto=format&fit=crop&q=80', '10:00', '22:00', 'AKTIF', 4.8, 96),
  (3, 4, 'Stand 03 • Minang Asli Salero', 'Booth B-01 (Zona Tengah)', 'Masakan otentik Minangkabau dengan rempah rendang asli kelapa tua.', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=500&auto=format&fit=crop&q=80', '09:00', '21:00', 'AKTIF', 4.7, 85),
  (4, 5, 'Stand 04 • Bakmi 88 Halal', 'Booth B-02 (Zona Tengah)', 'Mie kenyal buatan tangan dengan kaldu ayam gurih tanpa MSG.', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500&auto=format&fit=crop&q=80', '09:30', '21:30', 'AKTIF', 4.8, 110),
  (5, NULL, 'Stand 05 • Dimsum House Hong Kong', 'Booth C-01 (Zona Timur)', 'Kukusan dimsum hangat, hakau udang premium, dan xiao long bao juicy.', 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=500&auto=format&fit=crop&q=80', '10:00', '22:00', 'PENDING', 4.6, 15),
  (6, NULL, 'Stand 06 • Kopi & Cendol Durian', 'Booth C-02 (Zona Timur)', 'Kopi susu gula aren artisanal dan es cendol durian legit khas nusantara.', 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500&auto=format&fit=crop&q=80', '08:30', '22:00', 'SUSPENDED', 4.2, 40);

INSERT INTO `menus` (`id_menu`, `id_stan`, `id_kategori`, `nama_menu`, `deskripsi`, `harga`, `foto_menu`, `is_tersedia`) VALUES
  (1, 1, 1, 'Ayam Geprek Sambal Matah', 'Ayam krispi renyah di luar juicy di dalam, digeprek dengan sambal matah khas Bali segar.', 32000.00, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80', 1),
  (2, 1, 1, 'Bebek Goreng Kremes Sambal Korek', 'Bebek empuk bumbu rempah kuning gurih bertabur kremesan garing dan sambal pedas nampol.', 42000.00, 'https://images.unsplash.com/photo-1518492104633-130d0cc84637?w=600&auto=format&fit=crop&q=80', 1),
  (3, 1, 3, 'Es Teh Manis Jumbo Melati', 'Teh racikan melati harum dingin menyegarkan dengan gula tebu asli.', 8000.00, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&auto=format&fit=crop&q=80', 1),
  (4, 1, 2, 'Tahu & Tempe Bacem Goreng', 'Tahu sutra dan tempe kedelai gurih legit manis gurih pas untuk pendamping.', 12000.00, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80', 1),
  (5, 2, 1, 'Nasi Goreng Wagyu Meltique', 'Nasi goreng smokey dengan irisan wagyu meltique lezat, telur setengah matang, dan acar.', 45000.00, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&auto=format&fit=crop&q=80', 1),
  (6, 2, 1, 'Beef Gyudon Saus Teriyaki', 'Irisan daging sapi empuk dengan saus manis gurih khas Jepang di atas nasi hangat.', 39000.00, 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600&auto=format&fit=crop&q=80', 1),
  (7, 3, 1, 'Nasi Rendang Daging Sapi Salero', 'Rendang daging sapi santan kental gurih empuk dimasak perlahan 6 jam.', 38000.00, 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=600&auto=format&fit=crop&q=80', 1),
  (8, 4, 1, 'Bakmi Ayam Jamur Pangsit Rebus', 'Bakmi kenyal ayam jamur kecap gurih dengan sup kaldu bening dan 3 pcs pangsit udang.', 34000.00, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=600&auto=format&fit=crop&q=80', 1),
  (9, 4, 2, 'Pangsit Goreng Mayonaise (5 pcs)', 'Pangsit renyah keemasan isi olahan ayam udang disajikan bersama saus mayo manis gurih.', 22000.00, 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=600&auto=format&fit=crop&q=80', 1);

INSERT INTO `pesanans` (`id_order`, `nomor_pesanan`, `id_pelanggan`, `id_stan`, `tanggal_order`, `subtotal`, `biaya_layanan`, `total_bayar`, `status`, `catatan_pemesan`, `alasan_penolakan`, `metode_pembayaran`, `status_pembayaran`) VALUES
  (1, 'ORD-20261008-001', 6, 1, '2026-10-08 09:15:00', 40000.00, 2000.00, 42000.00, 'WAITING_ACCEPTANCE', 'Sambal matah dipisah ya mbok, jangan terlalu pedas.', NULL, 'QRIS', 'SUCCESS'),
  (2, 'ORD-20261008-002', 7, 1, '2026-10-08 09:30:00', 50000.00, 2000.00, 52000.00, 'IN_PROCESS', 'Ayamnya digoreng garing banget ya.', NULL, 'VIRTUAL_ACCOUNT', 'SUCCESS'),
  (3, 'ORD-20261008-003', 6, 1, '2026-10-08 08:45:00', 74000.00, 2000.00, 76000.00, 'READY', 'Makan di tempat meja 14.', NULL, 'QRIS', 'SUCCESS'),
  (4, 'ORD-20261008-004', 7, 1, '2026-10-08 08:00:00', 42000.00, 2000.00, 44000.00, 'COMPLETED', 'Terima kasih, pelayanan cepat.', NULL, 'E_WALLET', 'SUCCESS'),
  (5, 'ORD-20261007-005', 6, 2, '2026-10-07 19:20:00', 45000.00, 2000.00, 47000.00, 'COMPLETED', 'Telur setengah matang.', NULL, 'QRIS', 'SUCCESS'),
  (6, 'ORD-20261007-006', 7, 1, '2026-10-07 18:30:00', 32000.00, 2000.00, 34000.00, 'COMPLETED', 'Minta tambah nasi 3 porsi.', NULL, 'TUNAI', 'SUCCESS');

INSERT INTO `detail_pesanans` (`id_order`, `id_menu`, `nama_menu_snapshot`, `jumlah`, `harga_satuan_snapshot`, `subtotal`, `catatan`) VALUES
  (1, 1, 'Ayam Geprek Sambal Matah', 1, 32000.00, 32000.00, 'Sambal dipisah'),
  (1, 3, 'Es Teh Manis Jumbo Melati', 1, 8000.00, 8000.00, 'Es sedikit'),
  (2, 2, 'Bebek Goreng Kremes Sambal Korek', 1, 42000.00, 42000.00, 'Garing'),
  (2, 3, 'Es Teh Manis Jumbo Melati', 1, 8000.00, 8000.00, 'Manis sedang'),
  (3, 1, 'Ayam Geprek Sambal Matah', 2, 32000.00, 64000.00, 'Pedas sedang'),
  (3, 4, 'Tahu & Tempe Bacem Goreng', 1, 10000.00, 10000.00, ''),
  (4, 2, 'Bebek Goreng Kremes Sambal Korek', 1, 42000.00, 42000.00, ''),
  (5, 5, 'Nasi Goreng Wagyu Meltique', 1, 45000.00, 45000.00, 'Telor ceplok matang'),
  (6, 1, 'Ayam Geprek Sambal Matah', 1, 32000.00, 32000.00, '');

INSERT INTO `ulasans` (`id_ulasan`, `id_order`, `id_pelanggan`, `id_stan`, `rating`, `komentar`, `tanggal_ulasan`) VALUES
  (1, 4, 7, 1, 5, 'Bebeknya bener-bener empuk dan kremesnya kriuk gurih! Sambalnya mantap pol!', '2026-10-08 08:35:00'),
  (2, 5, 6, 2, 5, 'Nasi goreng wagyu paling rekomen di Pujasera NyamCenter. Aroma smokey-nya dapet banget.', '2026-10-07 20:00:00'),
  (3, NULL, 6, 1, 4, 'Ayam geprek sambal matahnya harum serai, porsi nasinya pas mengenyangkan.', '2026-10-06 14:10:00'),
  (4, NULL, 7, 4, 5, 'Mie kenyal dan kuah kaldunya segar alami. Sangat cocok buat makan siang!', '2026-10-06 12:45:00');

