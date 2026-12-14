<?php
// app/models/Ulasan.php - Model Ulasan Sesuai CLASS DIAGRAM.md & Sequence Diagram D di APALAH

class Ulasan extends Model {
    protected static $table = 'ulasans';
    protected static $primaryKey = 'id_ulasan';

    /**
     * Ambil ulasan untuk stan tertentu beserta profil pelanggan
     */
    public static function getByStan($id_stan) {
        $db = new Database();
        $db->query("SELECT u.*, usr.nama as nama_pelanggan, p.nomor_pesanan 
                    FROM ulasans u 
                    LEFT JOIN users usr ON u.id_pelanggan = usr.id_user 
                    LEFT JOIN pesanans p ON u.id_order = p.id_order 
                    WHERE u.id_stan = :id_stan 
                    ORDER BY u.id_ulasan DESC");
        $db->bind('id_stan', $id_stan);
        return $db->resultSet();
    }

    /**
     * Simpan ulasan baru dan perbarui rating stan otomatis
     */
    public static function simpanUlasan(array $data) {
        $db = new Database();
        $db->query("INSERT INTO ulasans (id_order, id_pelanggan, id_stan, rating, komentar, tanggal_ulasan) 
                    VALUES (:id_order, :id_pelanggan, :id_stan, :rating, :komentar, CURRENT_TIMESTAMP)");
        $db->bind('id_order', $data['id_order'] ?? null);
        $db->bind('id_pelanggan', $data['id_pelanggan']);
        $db->bind('id_stan', $data['id_stan']);
        $db->bind('rating', $data['rating']);
        $db->bind('komentar', $data['komentar'] ?? '');
        $success = $db->execute();

        if ($success) {
            Stan::kalkulasiRating($data['id_stan']);
        }

        return $success;
    }
}
