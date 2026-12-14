<?php
// app/controllers/AuthController.php - Controller Otentikasi (Login & Registrasi Pengguna) Sesuai CLASS DIAGRAM.md

class AuthController extends Controller {

    /**
     * Tampilkan Halaman Login
     */
    public function showLogin() {
        // Jika sudah login, arahkan ke halaman sesuai role masing-masing
        if (Session::has('user')) {
            $user = Session::get('user');
            $role = strtoupper($user['role'] ?? '');
            if ($role === 'ADMIN') {
                return redirect('admin');
            } elseif ($role === 'PEMILIK_STAN') {
                return redirect('stan');
            } else {
                return redirect('/');
            }
        }

        $data = [
            'judul' => 'Masuk ke Akun - NyamCenter Kuliner',
            'activeTab' => 'login'
        ];

        return $this->view('auth/login', $data);
    }

    /**
     * Proses Submit Form Login (Admin, Pemilik Stan, & Pelanggan)
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return redirect('login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            Session::flash('danger', 'Email dan kata sandi wajib diisi!');
            return redirect('login');
        }

        $user = User::login($email, $password);

        if (!$user) {
            Session::flash('danger', 'Email atau kata sandi tidak cocok. Silakan periksa kembali!');
            return redirect('login');
        }

        // Simpan sesi user
        Session::set('user', $user);

        $role = strtoupper($user['role'] ?? '');

        // Jika peran adalah Pemilik Stan, hubungkan stan aktifnya
        if ($role === 'PEMILIK_STAN') {
            $stan = Stan::findByPemilik($user['id_user']);
            if ($stan) {
                Session::set('active_stan_id', (int)$stan['id_stan']);
            }
            Session::flash('success', 'Selamat datang kembali, ' . htmlspecialchars($user['nama']) . '! Membuka Dashboard Stan Anda.');
            return redirect('stan');
        } elseif ($role === 'ADMIN') {
            Session::flash('success', 'Selamat datang, Administrator Utama! Anda kini berada di Panel Kontrol.');
            return redirect('admin');
        } else {
            Session::flash('success', 'Selamat datang, ' . htmlspecialchars($user['nama']) . '! Silakan pilih dan pesan santapan kuliner favorit Anda.');
            return redirect('/');
        }
    }

    /**
     * Tampilkan Halaman Registrasi (Khusus Pelanggan Baru)
     */
    public function showRegister() {
        if (Session::has('user')) {
            return redirect('/');
        }

        $data = [
            'judul' => 'Daftar Akun Pelanggan Baru - NyamCenter',
            'activeTab' => 'register'
        ];

        return $this->view('auth/login', $data);
    }

    /**
     * Proses Submit Registrasi Pelanggan Baru
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return redirect('register');
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $passwordConfirmation = trim($_POST['password_confirmation'] ?? '');
        $noTelepon = trim($_POST['no_telepon'] ?? '');
        $alamat = trim($_POST['alamat_pengantaran'] ?? '');

        // Validasi kelengkapan
        if (empty($nama) || empty($email) || empty($password)) {
            Session::flash('danger', 'Nama lengkap, email, dan kata sandi wajib diisi!');
            return redirect('register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('danger', 'Format alamat email tidak valid!');
            return redirect('register');
        }

        if (strlen($password) < 4) {
            Session::flash('danger', 'Kata sandi minimal terdiri dari 4 karakter!');
            return redirect('register');
        }

        if (!empty($passwordConfirmation) && $password !== $passwordConfirmation) {
            Session::flash('danger', 'Konfirmasi kata sandi tidak cocok!');
            return redirect('register');
        }

        // Cek apakah email sudah terdaftar
        $existing = User::findByEmail($email);
        if ($existing) {
            Session::flash('danger', 'Alamat email ini sudah terdaftar! Silakan langsung login.');
            return redirect('login');
        }

        // Registrasi entitas Pelanggan baru (Sesuai CLASS DIAGRAM.md: User -> Pelanggan)
        $newUser = User::register([
            'nama' => $nama,
            'email' => $email,
            'password' => $password,
            'no_telepon' => $noTelepon,
            'alamat_pengantaran' => !empty($alamat) ? $alamat : 'Meja Pujasera'
        ]);

        if ($newUser) {
            // Otomatis login pengguna yang baru terdaftar
            Session::set('user', $newUser);
            Session::flash('success', 'Registrasi berhasil! Selamat datang di NyamCenter Sentra Kuliner, ' . htmlspecialchars($newUser['nama']) . '.');
            return redirect('/');
        } else {
            Session::flash('danger', 'Terjadi kesalahan sistem saat mendaftarkan akun. Silakan coba lagi.');
            return redirect('register');
        }
    }

    /**
     * Logout Pengguna
     */
    public function logout() {
        Session::remove('user');
        Session::remove('active_stan_id');
        Session::flash('info', 'Anda telah berhasil keluar (logout) dari akun.');
        return redirect('login');
    }
}
