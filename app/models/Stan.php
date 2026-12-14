<?php
// app/models/Stan.php - Model Stan Pujasera Sesuai CLASS DIAGRAM.md

class Stan extends Model {
    protected static $table = 'stans';
    protected static $primaryKey = 'id_stan';

    /**
     * Ambil semua stan lengkap dengan nama pemilik
     */
    public static function allWithPemilik() {
        $db = new Database();
        $db->query("SELECT s.*, u.nama as nama_pemilik, u.email as email_pemilik, u.no_telepon as no_telp_pemilik, u.no_rekening, u.nama_bank 
                    FROM stans s 
                    LEFT JOIN users u ON s.id_pemilik = u.id_user 
                    ORDER BY s.id_stan ASC");
        return $db->resultSet();
    }

    /**
     * Ambil data stan beserta info pemilik berdasarkan ID
     */
    public static function findWithPemilik($id_stan) {
        $db = new Database();
        $db->query("SELECT s.*, u.nama as nama_pemilik, u.email as email_pemilik, u.no_telepon as no_telp_pemilik, u.no_rekening, u.nama_bank 
                    FROM stans s 
                    LEFT JOIN users u ON s.id_pemilik = u.id_user 
                    WHERE s.id_stan = :id LIMIT 1");
        $db->bind('id', $id_stan);
        return $db->single();
    }

    /**
     * Ambil data stan milik user tertentu (Pemilik Stan)
     */
    public static function findByPemilik($id_pemilik) {
        $db = new Database();
        $db->query("SELECT s.*, u.nama as nama_pemilik, u.no_rekening, u.nama_bank 
                    FROM stans s 
                    LEFT JOIN users u ON s.id_pemilik = u.id_user 
                    WHERE s.id_pemilik = :id_pemilik LIMIT 1");
        $db->bind('id_pemilik', $id_pemilik);
        return $db->single();
    }

    /**
     * Buka Stan (Status jadi AKTIF)
     */
    public static function bukaStan($id_stan) {
        $db = new Database();
        $db->query("UPDATE stans SET status = 'AKTIF' WHERE id_stan = :id");
        $db->bind('id', $id_stan);
        return $db->execute();
    }

    /**
     * Tutup Stan (Status jadi TUTUP)
     */
    public static function tutupStan($id_stan) {
        $db = new Database();
        $db->query("UPDATE stans SET status = 'TUTUP' WHERE id_stan = :id");
        $db->bind('id', $id_stan);
        return $db->execute();
    }

    /**
     * Verifikasi Stan oleh Admin (PENDING -> AKTIF)
     */
    public static function verifikasiStan($id_stan) {
        $db = new Database();
        $db->query("UPDATE stans SET status = 'AKTIF' WHERE id_stan = :id");
        $db->bind('id', $id_stan);
        return $db->execute();
    }

    /**
     * Suspend Stan oleh Admin (status -> SUSPENDED atau AKTIF kembali)
     */
    public static function suspendStan($id_stan, $suspend = true) {
        $status = $suspend ? 'SUSPENDED' : 'AKTIF';
        $db = new Database();
        $db->query("UPDATE stans SET status = :status WHERE id_stan = :id");
        $db->bind('status', $status);
        $db->bind('id', $id_stan);
        return $db->execute();
    }

    /**
     * Kalkulasi Rating rata-rata stan dari tabel ulasans
     */
    public static function kalkulasiRating($id_stan) {
        $db = new Database();
        $db->query("SELECT AVG(rating) as avg_rating FROM ulasans WHERE id_stan = :id");
        $db->bind('id', $id_stan);
        $res = $db->single();
        $avg = round((float)($res['avg_rating'] ?? 5.0), 1);

        $db->query("UPDATE stans SET rating_rata_rata = :avg WHERE id_stan = :id");
        $db->bind('avg', $avg);
        $db->bind('id', $id_stan);
        $db->execute();
        return $avg;
    }
}
