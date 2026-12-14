<?php
// app/models/User.php - Model Pengguna Sesuai CLASS DIAGRAM.md (User, Admin, PemilikStan, Pelanggan)

class User extends Model {
    protected static $table = 'users';
    protected static $primaryKey = 'id_user';

    /**
     * Otentikasi login pengguna
     */
    public static function login($email, $password) {
        $db = new Database();
        $db->query("SELECT * FROM users WHERE email = :email LIMIT 1");
        $db->bind('email', $email);
        $user = $db->single();

        if ($user && ($user['password'] === $password || password_verify($password, $user['password']))) {
            return $user;
        }
        return false;
    }

    /**
     * Cari pengguna berdasarkan email
     */
    public static function findByEmail($email) {
        $db = new Database();
        $db->query("SELECT * FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1");
        $db->bind('email', trim($email));
        return $db->single();
    }

    /**
     * Registrasi pengguna baru (khusus Pelanggan sesuai CLASS DIAGRAM.md)
     */
    public static function register($data) {
        $db = new Database();
        $db->query("INSERT INTO users (nama, email, password, no_telepon, role, tingkat_akses, alamat_pengantaran, created_at, updated_at) 
                    VALUES (:nama, :email, :password, :no_telepon, 'PELANGGAN', 'Member Gold', :alamat, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        $db->bind('nama', trim($data['nama']));
        $db->bind('email', trim($data['email']));
        $db->bind('password', $data['password']);
        $db->bind('no_telepon', trim($data['no_telepon'] ?? ''));
        $db->bind('alamat', trim($data['alamat_pengantaran'] ?? 'Meja Pelanggan'));
        $db->execute();
        $newId = $db->lastInsertId();
        return self::find($newId);
    }

    /**
     * Update profil pengguna (nama, no_telepon)
     */
    public static function updateProfil($id_user, $nama, $no_telepon) {
        $db = new Database();
        $db->query("UPDATE users SET nama = :nama, no_telepon = :no_telepon, updated_at = CURRENT_TIMESTAMP WHERE id_user = :id");
        $db->bind('nama', $nama);
        $db->bind('no_telepon', $no_telepon);
        $db->bind('id', $id_user);
        return $db->execute();
    }

    /**
     * Reset password pengguna
     */
    public static function resetPassword($id_user, $password_baru) {
        $db = new Database();
        $db->query("UPDATE users SET password = :pwd, updated_at = CURRENT_TIMESTAMP WHERE id_user = :id");
        $db->bind('pwd', $password_baru);
        $db->bind('id', $id_user);
        return $db->execute();
    }

    /**
     * Ambil data berdasarkan role
     */
    public static function getByRole($role) {
        $db = new Database();
        $db->query("SELECT * FROM users WHERE role = :role ORDER BY id_user ASC");
        $db->bind('role', strtoupper($role));
        return $db->resultSet();
    }
}
