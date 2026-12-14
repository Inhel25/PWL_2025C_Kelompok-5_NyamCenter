<?php
// NyamCenter/init_db.php - Setup Database Tables & Seed Data for UAS NyamCenter
require_once __DIR__ . '/app/init.php';

try {
    $db = new PDO("sqlite:" . DB_FILE);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo "Membuat tabel database sesuai CLASS DIAGRAM.md...\n";

    // Drop old tables to guarantee matching CLASS DIAGRAM.md
    $db->exec("DROP TABLE IF EXISTS detail_pesanans");
    $db->exec("DROP TABLE IF EXISTS ulasans");
    $db->exec("DROP TABLE IF EXISTS pesanans");
    $db->exec("DROP TABLE IF EXISTS menus");
    $db->exec("DROP TABLE IF EXISTS stans");
    $db->exec("DROP TABLE IF EXISTS kategoris");
    $db->exec("DROP TABLE IF EXISTS users");
    $db->exec("DROP TABLE IF EXISTS pengaturans");
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id_user INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        no_telepon TEXT,
        role TEXT NOT NULL CHECK(role IN ('ADMIN', 'PEMILIK_STAN', 'PELANGGAN')),
        tingkat_akses TEXT DEFAULT 'Super Admin',
        no_rekening TEXT DEFAULT '',
        nama_bank TEXT DEFAULT '',
        alamat_pengantaran TEXT DEFAULT '',
        status_akun TEXT DEFAULT 'AKTIF',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Stans Table
    $db->exec("CREATE TABLE IF NOT EXISTS stans (
        id_stan INTEGER PRIMARY KEY AUTOINCREMENT,
        id_pemilik INTEGER,
        nama_stan TEXT NOT NULL,
        nomor_lokasi TEXT NOT NULL,
        deskripsi TEXT,
        foto_stan TEXT,
        jam_buka TEXT DEFAULT '09:00',
        jam_tutup TEXT DEFAULT '22:00',
        status TEXT NOT NULL DEFAULT 'AKTIF' CHECK(status IN ('PENDING', 'AKTIF', 'SUSPENDED', 'TUTUP')),
        rating_rata_rata REAL DEFAULT 4.8,
        total_penjualan INTEGER DEFAULT 0,
        FOREIGN KEY (id_pemilik) REFERENCES users(id_user) ON DELETE SET NULL
    )");

    // 3. Kategoris Table
    $db->exec("CREATE TABLE IF NOT EXISTS kategoris (
        id_kategori INTEGER PRIMARY KEY AUTOINCREMENT,
        nama_kategori TEXT NOT NULL,
        ikon_kategori TEXT
    )");

    // 4. Menus Table
    $db->exec("CREATE TABLE IF NOT EXISTS menus (
        id_menu INTEGER PRIMARY KEY AUTOINCREMENT,
        id_stan INTEGER NOT NULL,
        id_kategori INTEGER NOT NULL,
        nama_menu TEXT NOT NULL,
        deskripsi TEXT,
        harga REAL NOT NULL,
        foto_menu TEXT,
        is_tersedia INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_stan) REFERENCES stans(id_stan) ON DELETE CASCADE,
        FOREIGN KEY (id_kategori) REFERENCES kategoris(id_kategori) ON DELETE CASCADE
    )");

    // 5. Pesanans Table
    $db->exec("CREATE TABLE IF NOT EXISTS pesanans (
        id_order INTEGER PRIMARY KEY AUTOINCREMENT,
        nomor_pesanan TEXT UNIQUE NOT NULL,
        id_pelanggan INTEGER NOT NULL,
        id_stan INTEGER NOT NULL,
        tanggal_order DATETIME DEFAULT CURRENT_TIMESTAMP,
        subtotal REAL NOT NULL,
        biaya_layanan REAL DEFAULT 2000,
        total_bayar REAL NOT NULL,
        status TEXT NOT NULL DEFAULT 'WAITING_ACCEPTANCE' CHECK(status IN ('PENDING_PAYMENT', 'WAITING_ACCEPTANCE', 'IN_PROCESS', 'READY', 'COMPLETED')),
        catatan_pemesan TEXT,
        alasan_penolakan TEXT,
        metode_pembayaran TEXT DEFAULT 'QRIS',
        status_pembayaran TEXT DEFAULT 'SUCCESS',
        FOREIGN KEY (id_pelanggan) REFERENCES users(id_user),
        FOREIGN KEY (id_stan) REFERENCES stans(id_stan)
    )");

    // 6. DetailPesanans Table
    $db->exec("CREATE TABLE IF NOT EXISTS detail_pesanans (
        id_detail INTEGER PRIMARY KEY AUTOINCREMENT,
        id_order INTEGER NOT NULL,
        id_menu INTEGER,
        nama_menu_snapshot TEXT NOT NULL,
        jumlah INTEGER NOT NULL DEFAULT 1,
        harga_satuan_snapshot REAL NOT NULL,
        subtotal REAL NOT NULL,
        catatan TEXT,
        FOREIGN KEY (id_order) REFERENCES pesanans(id_order) ON DELETE CASCADE
    )");

    // 7. Ulasans Table
    $db->exec("CREATE TABLE IF NOT EXISTS ulasans (
        id_ulasan INTEGER PRIMARY KEY AUTOINCREMENT,
        id_order INTEGER,
        id_pelanggan INTEGER NOT NULL,
        id_stan INTEGER NOT NULL,
        rating INTEGER NOT NULL CHECK(rating BETWEEN 1 AND 5),
        komentar TEXT,
        tanggal_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_order) REFERENCES pesanans(id_order),
        FOREIGN KEY (id_pelanggan) REFERENCES users(id_user),
        FOREIGN KEY (id_stan) REFERENCES stans(id_stan)
    )");

    // 8. Pengaturan Platform (Biaya Layanan, Kontak, dsb)
    $db->exec("CREATE TABLE IF NOT EXISTS pengaturans (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kunci TEXT UNIQUE NOT NULL,
        nilai TEXT NOT NULL
    )");

    // Inisialisasi Pengaturan Default
    $db->exec("INSERT OR IGNORE INTO pengaturans (kunci, nilai) VALUES ('biaya_layanan', '2000')");
    $db->exec("INSERT OR IGNORE INTO pengaturans (kunci, nilai) VALUES ('nama_pujasera', 'NyamCenter Sentra Kuliner')");
    $db->exec("INSERT OR IGNORE INTO pengaturans (kunci, nilai) VALUES ('jam_operasional', '09:00 - 22:00 WIB')");

    // SEED DATA jika tabel users kosong
    $userCount = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($userCount == 0) {
        echo "Mengisi seed data (Pengguna, Stan, Kategori, Menu, Pesanan, Ulasan)...\n";

        // Seed Users
        $db->exec("INSERT INTO users (id_user, nama, email, password, no_telepon, role, tingkat_akses, no_rekening, nama_bank, alamat_pengantaran) VALUES
            (1, 'Administrator Utama', 'admin@nyamcenter.id', 'admin123', '081234567890', 'ADMIN', 'Super Admin Pujasera', '', '', ''),
            (2, 'Ibu Sri Rahayu', 'mboksri@nyamcenter.id', 'stan123', '081398765432', 'PEMILIK_STAN', 'Tenant', '1400019283741', 'Bank Mandiri', ''),
            (3, 'Chef Ardiansyah', 'depotwagyu@nyamcenter.id', 'stan123', '081255566777', 'PEMILIK_STAN', 'Tenant', '0887123490', 'BCA', ''),
            (4, 'Sutan Bagindo', 'minangasli@nyamcenter.id', 'stan123', '081288899900', 'PEMILIK_STAN', 'Tenant', '5340981273', 'BRI', ''),
            (5, 'Koh Hendra', 'bakmi88@nyamcenter.id', 'stan123', '081377766554', 'PEMILIK_STAN', 'Tenant', '4120987654', 'BCA', ''),
            (6, 'Kristina Ina Helan', 'kristina@gmail.com', 'user123', '082133445566', 'PELANGGAN', 'Member Gold', '', '', 'Meja 14, Lantai 1 Pujasera'),
            (7, 'Budi Santoso', 'budi@gmail.com', 'user123', '081987654321', 'PELANGGAN', 'Member Silver', '', '', 'Meja 08, Zona Outdoor')");

        // Seed Kategoris
        $db->exec("INSERT INTO kategoris (id_kategori, nama_kategori, ikon_kategori) VALUES
            (1, 'Makanan Berat', 'fa-solid fa-bowl-rice'),
            (2, 'Jajanan & Dimsum', 'fa-solid fa-cookie-bite'),
            (3, 'Minuman & Kopi', 'fa-solid fa-mug-saucer'),
            (4, 'Paket Hemat', 'fa-solid fa-box-open'),
            (5, 'Healthy & Salad', 'fa-solid fa-carrot')");

        // Seed Stans
        $db->exec("INSERT INTO stans (id_stan, id_pemilik, nama_stan, nomor_lokasi, deskripsi, foto_stan, jam_buka, jam_tutup, status, rating_rata_rata, total_penjualan) VALUES
            (1, 2, 'Stand 01 • Mbok Sri Nusantara', 'Booth A-01 (Zona Barat)', 'Spesialis aneka penyetan sambal ulek segar dan lalapan khas Jawa Timur.', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=500&auto=format&fit=crop&q=80', '09:00', '21:30', 'AKTIF', 4.9, 128),
            (2, 3, 'Stand 02 • Depot Wagyu & Grill', 'Booth A-02 (Zona Barat)', 'Nasi goreng wagyu melimpah daging empuk dan aneka grill modern.', 'https://images.unsplash.com/photo-1544025162-d76694265947?w=500&auto=format&fit=crop&q=80', '10:00', '22:00', 'AKTIF', 4.8, 96),
            (3, 4, 'Stand 03 • Minang Asli Salero', 'Booth B-01 (Zona Tengah)', 'Masakan otentik Minangkabau dengan rempah rendang asli kelapa tua.', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=500&auto=format&fit=crop&q=80', '09:00', '21:00', 'AKTIF', 4.7, 85),
            (4, 5, 'Stand 04 • Bakmi 88 Halal', 'Booth B-02 (Zona Tengah)', 'Mie kenyal buatan tangan dengan kaldu ayam gurih tanpa MSG.', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=500&auto=format&fit=crop&q=80', '09:30', '21:30', 'AKTIF', 4.8, 110),
            (5, NULL, 'Stand 05 • Dimsum House Hong Kong', 'Booth C-01 (Zona Timur)', 'Kukusan dimsum hangat, hakau udang premium, dan xiao long bao juicy.', 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=500&auto=format&fit=crop&q=80', '10:00', '22:00', 'PENDING', 4.6, 15),
            (6, NULL, 'Stand 06 • Kopi & Cendol Durian', 'Booth C-02 (Zona Timur)', 'Kopi susu gula aren artisanal dan es cendol durian legit khas nusantara.', 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500&auto=format&fit=crop&q=80', '08:30', '22:00', 'SUSPENDED', 4.2, 40)");

        // Seed Menus
        $db->exec("INSERT INTO menus (id_menu, id_stan, id_kategori, nama_menu, deskripsi, harga, foto_menu, is_tersedia) VALUES
            (1, 1, 1, 'Ayam Geprek Sambal Matah', 'Ayam krispi renyah di luar juicy di dalam, digeprek dengan sambal matah khas Bali segar.', 32000, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80', 1),
            (2, 1, 1, 'Bebek Goreng Kremes Sambal Korek', 'Bebek empuk bumbu rempah kuning gurih bertabur kremesan garing dan sambal pedas nampol.', 42000, 'https://images.unsplash.com/photo-1518492104633-130d0cc84637?w=600&auto=format&fit=crop&q=80', 1),
            (3, 1, 3, 'Es Teh Manis Jumbo Melati', 'Teh racikan melati harum dingin menyegarkan dengan gula tebu asli.', 8000, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&auto=format&fit=crop&q=80', 1),
            (4, 1, 2, 'Tahu & Tempe Bacem Goreng', 'Tahu sutra dan tempe kedelai gurih legit manis gurih pas untuk pendamping.', 12000, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80', 1),
            (5, 2, 1, 'Nasi Goreng Wagyu Meltique', 'Nasi goreng smokey dengan irisan wagyu meltique lezat, telur setengah matang, dan acar.', 45000, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&auto=format&fit=crop&q=80', 1),
            (6, 2, 1, 'Beef Gyudon Saus Teriyaki', 'Irisan daging sapi empuk dengan saus manis gurih khas Jepang di atas nasi hangat.', 39000, 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=600&auto=format&fit=crop&q=80', 1),
            (7, 3, 1, 'Nasi Rendang Daging Sapi Salero', 'Rendang daging sapi santan kental gurih empuk dimasak perlahan 6 jam.', 38000, 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=600&auto=format&fit=crop&q=80', 1),
            (8, 4, 1, 'Bakmi Ayam Jamur Pangsit Rebus', 'Bakmi kenyal ayam jamur kecap gurih dengan sup kaldu bening dan 3 pcs pangsit udang.', 34000, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=600&auto=format&fit=crop&q=80', 1),
            (9, 4, 2, 'Pangsit Goreng Mayonaise (5 pcs)', 'Pangsit renyah keemasan isi olahan ayam udang disajikan bersama saus mayo manis gurih.', 22000, 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?w=600&auto=format&fit=crop&q=80', 1)");

        // Seed Pesanans & Detail
        $db->exec("INSERT INTO pesanans (id_order, nomor_pesanan, id_pelanggan, id_stan, tanggal_order, subtotal, biaya_layanan, total_bayar, status, catatan_pemesan, alasan_penolakan, metode_pembayaran, status_pembayaran) VALUES
            (1, 'ORD-20261008-001', 6, 1, '2026-10-08 09:15:00', 40000, 2000, 42000, 'WAITING_ACCEPTANCE', 'Sambal matah dipisah ya mbok, jangan terlalu pedas.', NULL, 'QRIS', 'SUCCESS'),
            (2, 'ORD-20261008-002', 7, 1, '2026-10-08 09:30:00', 50000, 2000, 52000, 'IN_PROCESS', 'Ayamnya digoreng garing banget ya.', NULL, 'VIRTUAL_ACCOUNT', 'SUCCESS'),
            (3, 'ORD-20261008-003', 6, 1, '2026-10-08 08:45:00', 74000, 2000, 76000, 'READY', 'Makan di tempat meja 14.', NULL, 'QRIS', 'SUCCESS'),
            (4, 'ORD-20261008-004', 7, 1, '2026-10-08 08:00:00', 42000, 2000, 44000, 'COMPLETED', 'Terima kasih, pelayanan cepat.', NULL, 'E_WALLET', 'SUCCESS'),
            (5, 'ORD-20261007-005', 6, 2, '2026-10-07 19:20:00', 45000, 2000, 47000, 'COMPLETED', 'Telur setengah matang.', NULL, 'QRIS', 'SUCCESS'),
            (6, 'ORD-20261007-006', 7, 1, '2026-10-07 18:30:00', 32000, 2000, 34000, 'COMPLETED', 'Minta tambah nasi 3 porsi.', NULL, 'TUNAI', 'SUCCESS')");

        // Seed Detail Pesanans
        $db->exec("INSERT INTO detail_pesanans (id_order, id_menu, nama_menu_snapshot, jumlah, harga_satuan_snapshot, subtotal, catatan) VALUES
            (1, 1, 'Ayam Geprek Sambal Matah', 1, 32000, 32000, 'Sambal dipisah'),
            (1, 3, 'Es Teh Manis Jumbo Melati', 1, 8000, 8000, 'Es sedikit'),
            (2, 2, 'Bebek Goreng Kremes Sambal Korek', 1, 42000, 42000, 'Garing'),
            (2, 3, 'Es Teh Manis Jumbo Melati', 1, 8000, 8000, 'Manis sedang'),
            (3, 1, 'Ayam Geprek Sambal Matah', 2, 32000, 64000, 'Pedas sedang'),
            (3, 4, 'Tahu & Tempe Bacem Goreng', 1, 10000, 10000, ''),
            (4, 2, 'Bebek Goreng Kremes Sambal Korek', 1, 42000, 42000, ''),
            (5, 5, 'Nasi Goreng Wagyu Meltique', 1, 45000, 45000, 'Telor ceplok matang'),
            (6, 1, 'Ayam Geprek Sambal Matah', 1, 32000, 32000, '')");

        // Seed Ulasans
        $db->exec("INSERT INTO ulasans (id_ulasan, id_order, id_pelanggan, id_stan, rating, komentar, tanggal_ulasan) VALUES
            (1, 4, 7, 1, 5, 'Bebeknya bener-bener empuk dan kremesnya kriuk gurih! Sambalnya mantap pol!', '2026-10-08 08:35:00'),
            (2, 5, 6, 2, 5, 'Nasi goreng wagyu paling rekomen di Pujasera NyamCenter. Aroma smokey-nya dapet banget.', '2026-10-07 20:00:00'),
            (3, NULL, 6, 1, 4, 'Ayam geprek sambal matahnya harum serai, porsi nasinya pas mengenyangkan.', '2026-10-06 14:10:00'),
            (4, NULL, 7, 4, 5, 'Mie kenyal dan kuah kaldunya segar alami. Sangat cocok buat makan siang!', '2026-10-06 12:45:00')");
    }

    echo "✅ Database berhasil diinisialisasi dengan sukses!\n";
} catch (Exception $e) {
    die("❌ Gagal inisialisasi database: " . $e->getMessage() . "\n");
}
