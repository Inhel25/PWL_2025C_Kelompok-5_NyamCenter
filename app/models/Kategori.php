<?php
// app/models/Kategori.php - Model Kategori Sesuai CLASS DIAGRAM.md

class Kategori extends Model {
    protected static $table = 'kategoris';
    protected static $primaryKey = 'id_kategori';

    /**
     * Dapatkan daftar menu dalam kategori ini
     */
    public static function getDaftarMenu($id_kategori) {
        $db = new Database();
        $db->query("SELECT m.*, s.nama_stan 
                    FROM menus m 
                    JOIN stans s ON m.id_stan = s.id_stan 
                    WHERE m.id_kategori = :id AND m.is_tersedia = 1 
                    ORDER BY m.id_menu DESC");
        $db->bind('id', $id_kategori);
        return $db->resultSet();
    }
}
