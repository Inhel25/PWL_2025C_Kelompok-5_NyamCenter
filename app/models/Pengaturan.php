<?php
// app/models/Pengaturan.php - Model Konfigurasi Sistem Platform

class Pengaturan extends Model {
    protected static $table = 'pengaturans';
    protected static $primaryKey = 'id';

    public static function get($kunci, $default = null) {
        $db = new Database();
        $db->query("SELECT nilai FROM pengaturans WHERE kunci = :kunci LIMIT 1");
        $db->bind('kunci', $kunci);
        $res = $db->single();
        return $res ? $res['nilai'] : $default;
    }

    public static function set($kunci, $nilai) {
        $existing = self::get($kunci);
        $db = new Database();
        if ($existing !== null) {
            $db->query("UPDATE pengaturans SET nilai = :nilai WHERE kunci = :kunci");
        } else {
            $db->query("INSERT INTO pengaturans (kunci, nilai) VALUES (:kunci, :nilai)");
        }
        $db->bind('kunci', $kunci);
        $db->bind('nilai', (string)$nilai);
        return $db->execute();
    }
}
