<?php
// app/models/Menu.php - Model Menu Makanan Sesuai CLASS DIAGRAM.md

class Menu extends Model {
    protected static $table = 'menus';
    protected static $primaryKey = 'id_menu';

    /**
     * Ambil semua menu milik suatu stan tertentu
     */
    public static function getByStan($id_stan) {
        $db = new Database();
        $db->query("SELECT m.*, k.nama_kategori, k.ikon_kategori 
                    FROM menus m 
                    LEFT JOIN kategoris k ON m.id_kategori = k.id_kategori 
                    WHERE m.id_stan = :id_stan 
                    ORDER BY m.id_menu DESC");
        $db->bind('id_stan', $id_stan);
        return $db->resultSet();
    }

    /**
     * Ambil semua menu untuk katalog lengkap
     */
    public static function allWithStan() {
        $db = new Database();
        $db->query("SELECT m.*, s.nama_stan, s.nomor_lokasi, k.nama_kategori 
                    FROM menus m 
                    JOIN stans s ON m.id_stan = s.id_stan 
                    JOIN kategoris k ON m.id_kategori = k.id_kategori 
                    ORDER BY m.id_menu DESC");
        return $db->resultSet();
    }

    /**
     * Toggle status stok menu (Tersedia / Habis)
     * Sesuai Sequence Diagram C di APALAH & CLASS DIAGRAM.md
     */
    public static function toggleStatusStok($id_menu, $is_tersedia) {
        $db = new Database();
        $db->query("UPDATE menus SET is_tersedia = :stok WHERE id_menu = :id");
        $db->bind('stok', $is_tersedia ? 1 : 0);
        $db->bind('id', $id_menu);
        return $db->execute();
    }

    /**
     * Update harga menu
     */
    public static function updateHarga($id_menu, $harga_baru) {
        $db = new Database();
        $db->query("UPDATE menus SET harga = :harga WHERE id_menu = :id");
        $db->bind('harga', (float)$harga_baru);
        $db->bind('id', $id_menu);
        return $db->execute();
    }

    /**
     * Update seluruh informasi menu
     */
    public static function updateInfoMenu($id_menu, array $data) {
        $db = new Database();
        $db->query("UPDATE menus SET 
                    nama_menu = :nama, 
                    id_kategori = :kategori, 
                    harga = :harga, 
                    deskripsi = :deskripsi, 
                    foto_menu = :foto 
                    WHERE id_menu = :id");
        $db->bind('nama', $data['nama_menu']);
        $db->bind('kategori', $data['id_kategori']);
        $db->bind('harga', $data['harga']);
        $db->bind('deskripsi', $data['deskripsi'] ?? '');
        $db->bind('foto', $data['foto_menu'] ?? '');
        $db->bind('id', $id_menu);
        return $db->execute();
    }
}
