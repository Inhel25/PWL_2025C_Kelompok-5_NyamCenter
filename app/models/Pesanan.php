<?php
// app/models/Pesanan.php - Model Pesanan Sesuai CLASS DIAGRAM.md & APALAH (Sequence Diagram B)

class Pesanan extends Model {
    protected static $table = 'pesanans';
    protected static $primaryKey = 'id_order';

    /**
     * Ambil pesanan milik stan tertentu lengkap dengan data pelanggan
     */
    public static function getByStan($id_stan, $filterStatus = null) {
        $db = new Database();
        $sql = "SELECT p.*, u.nama as nama_pelanggan, u.no_telepon as no_telp_pelanggan, u.alamat_pengantaran 
                FROM pesanans p 
                LEFT JOIN users u ON p.id_pelanggan = u.id_user 
                WHERE p.id_stan = :id_stan ";
        
        if ($filterStatus && $filterStatus !== 'ALL') {
            $sql .= "AND p.status = :status ";
        }
        $sql .= "ORDER BY p.id_order DESC";

        $db->query($sql);
        $db->bind('id_stan', $id_stan);
        if ($filterStatus && $filterStatus !== 'ALL') {
            $db->bind('status', $filterStatus);
        }
        $orders = $db->resultSet();

        // Sertakan rincian item untuk tiap pesanan
        foreach ($orders as &$order) {
            $order['items'] = self::getDetailItems($order['id_order']);
        }

        return $orders;
    }

    /**
     * Ambil semua transaksi pesanan pujasera untuk Admin
     */
    public static function allWithRelations($limit = 50) {
        $db = new Database();
        $db->query("SELECT p.*, u.nama as nama_pelanggan, s.nama_stan, s.nomor_lokasi 
                    FROM pesanans p 
                    LEFT JOIN users u ON p.id_pelanggan = u.id_user 
                    LEFT JOIN stans s ON p.id_stan = s.id_stan 
                    ORDER BY p.id_order DESC LIMIT :limit");
        $db->bind('limit', (int)$limit);
        $orders = $db->resultSet();

        foreach ($orders as &$order) {
            $order['items'] = self::getDetailItems($order['id_order']);
        }

        return $orders;
    }

    /**
     * Ambil detail item per pesanan
     */
    public static function getDetailItems($id_order) {
        $db = new Database();
        $db->query("SELECT * FROM detail_pesanans WHERE id_order = :id ORDER BY id_detail ASC");
        $db->bind('id', $id_order);
        return $db->resultSet();
    }

    /**
     * Pembaruan Status Pesanan (Sesuai Alur Linear Sequence B di APALAH)
     * Status: WAITING_ACCEPTANCE -> IN_PROCESS -> READY -> COMPLETED
     */
    public static function updateStatus($id_order, $status_baru) {
        $db = new Database();
        $db->query("UPDATE pesanans SET status = :status WHERE id_order = :id");
        $db->bind('status', $status_baru);
        $db->bind('id', $id_order);
        return $db->execute();
    }

    /**
     * Dapatkan data ringkasan rekap penjualan untuk Laporan Admin
     */
    public static function getLaporanRekap($periode_mulai = null, $periode_selesai = null) {
        $db = new Database();
        $sql = "SELECT 
                    COUNT(id_order) as total_transaksi,
                    SUM(total_bayar) as total_omset,
                    SUM(biaya_layanan) as total_biaya_layanan,
                    SUM(subtotal) as total_pendapatan_stan
                FROM pesanans WHERE 1=1 ";

        if ($periode_mulai) {
            $sql .= "AND date(tanggal_order) >= :mulai ";
        }
        if ($periode_selesai) {
            $sql .= "AND date(tanggal_order) <= :selesai ";
        }

        $db->query($sql);
        if ($periode_mulai) $db->bind('mulai', $periode_mulai);
        if ($periode_selesai) $db->bind('selesai', $periode_selesai);

        return $db->single();
    }
}
