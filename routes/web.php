<?php
// routes/web.php - Definisi Routing Aplikasi Inainu MVC ala Laravel

use Carbon\Carbon;

// 1. Route Halaman Utama / Dashboard
Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/favorit', [HomeController::class, 'favorit']);

// 2. Route Dokumentasi Interaktif SPA (Modular Bahasa Bayi Edition)
Route::get('/docs', function() {
    require __DIR__ . '/../docs/index.html';
});
Route::get('/docs/pages/{page}', function($page) {
    $cleanPage = basename($page);
    $path = __DIR__ . '/../docs/pages/' . $cleanPage;
    if (file_exists($path)) {
        header('Content-Type: text/html; charset=utf-8');
        readfile($path);
        exit;
    }
    http_response_code(404);
    echo '<div class="alert alert-danger">Halaman dokumentasi tidak ditemukan!</div>';
});

// 3. CONTOH ROUTE DENGAN MIDDLEWARE (Satpam Rute)
// -------------------------------------------------------------
// A. Single Middleware: Hanya user yang sudah login yang bisa akses
Route::get('/vip-area', function() {
    $user = Session::get('user');
    echo "<div style='font-family: sans-serif; padding: 2rem;'>";
    echo "<h2 style='color: #16a34a;'>🎉 Selamat datang di VIP Area!</h2>";
    echo "<p>Halo <strong>" . htmlspecialchars($user['nama'] ?? 'User') . "</strong>, Anda berhasil melewati <code>AuthMiddleware</code>!</p>";
    echo "<a href='" . BASEURL . "home'>&larr; Kembali ke Beranda</a>";
    echo "</div>";
})->middleware('auth');

// B. Multi Middleware: Wajib Login DAN Role harus 'admin'
Route::get('/admin/secret', function() {
    echo "<div style='font-family: sans-serif; padding: 2rem;'>";
    echo "<h2 style='color: #2563eb;'>🛡️ Area Rahasia Administrator</h2>";
    echo "<p>Anda berhasil melewati <code>AuthMiddleware</code> dan <code>AdminMiddleware</code>!</p>";
    echo "<a href='" . BASEURL . "home'>&larr; Kembali ke Beranda</a>";
    echo "</div>";
})->middleware(['auth', 'admin']);

// C. Route Grouping: Membungkus banyak rute dalam satu Middleware
Route::middleware(['auth'])->group(function() {
    Route::get('/dashboard/statistik', function() {
        echo "<div style='font-family: sans-serif; padding: 2rem;'>";
        echo "<h2>📊 Statistik Penjualan (Khusus Member)</h2>";
        echo "<a href='" . BASEURL . "home'>&larr; Kembali</a>";
        echo "</div>";
    });
});

// D. Route Bantuan untuk Simulasi Login & Logout
Route::get('/test-login', function() {
    Session::set('user', ['id' => 1, 'nama' => 'Budi Santoso', 'role' => 'admin']);
    Session::flash('success', 'Berhasil Login Simulasi sebagai Admin (Budi Santoso)! Coba akses /vip-area atau /admin/secret sekarang.');
    return redirect('home');
});

// 4. ROUTE OTENTIKASI SISTEM (Login, Register, Logout Sesuai CLASS DIAGRAM.md)
// -------------------------------------------------------------
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Shortcut Logout Pengujian
Route::get('/test-logout', [AuthController::class, 'logout']);

// 5. ROUTE ROLE SWITCHER (Opsional untuk Kemudahan Testing Penguji UAS)
// -------------------------------------------------------------
Route::get('/switch-role/{role}', function($role) {
    $role = strtolower($role);
    if ($role === 'admin') {
        Session::set('user', [
            'id_user' => 1,
            'nama' => 'Administrator Utama',
            'email' => 'admin@nyamcenter.id',
            'role' => 'ADMIN',
            'tingkat_akses' => 'Super Admin Pujasera'
        ]);
        Session::flash('success', 'Beralih peran: Selamat datang di Panel Administrator!');
        return redirect('admin');
    } elseif ($role === 'stan' || $role === 'pemilik_stan') {
        $stanId = (int)($_GET['stan_id'] ?? Session::get('active_stan_id', 1));
        $stan = Stan::findWithPemilik($stanId) ?: Stan::findWithPemilik(1);
        Session::set('user', [
            'id_user' => $stan['id_pemilik'] ?? 2,
            'nama' => $stan['nama_pemilik'] ?? 'Ibu Sri Rahayu',
            'email' => $stan['email_pemilik'] ?? 'mboksri@nyamcenter.id',
            'role' => 'PEMILIK_STAN',
            'id_stan' => $stan['id_stan'] ?? 1
        ]);
        Session::flash('success', 'Beralih peran: Selamat datang di Panel Pemilik Stan (' . $stan['nama_stan'] . ')!');
        return redirect('stan?stan_id=' . ($stan['id_stan'] ?? 1));
    } else {
        Session::set('user', [
            'id_user' => 6,
            'nama' => 'Kristina Ina Helan',
            'email' => 'kristina@gmail.com',
            'role' => 'PELANGGAN'
        ]);
        Session::flash('info', 'Beralih peran: Menampilkan Aplikasi Pemesanan Pelanggan.');
        return redirect('/');
    }
});

// 5. ROUTE MODUL ADMINISTRATOR (Diagram 1.C & CLASS DIAGRAM.md Admin)
// -------------------------------------------------------------
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::get('/admin/stan', [AdminController::class, 'stan']);
Route::get('/admin/stan/verifikasi/{id}', [AdminController::class, 'verifikasiStan']);
Route::get('/admin/stan/suspend/{id}', [AdminController::class, 'toggleSuspendStan']);
Route::get('/admin/pengguna', [AdminController::class, 'pengguna']);
Route::post('/admin/pengguna/simpan', [AdminController::class, 'simpanPengguna']);
Route::get('/admin/pengguna/simpan', [AdminController::class, 'pengguna']);
Route::get('/admin/pengguna/toggle/{id}', [AdminController::class, 'toggleStatusPengguna']);
Route::get('/admin/transaksi', [AdminController::class, 'transaksi']);
Route::post('/admin/transaksi/fee', [AdminController::class, 'aturBiayaLayanan']);
Route::get('/admin/transaksi/fee', [AdminController::class, 'transaksi']);
Route::get('/admin/laporan', [AdminController::class, 'laporan']);

// 6. ROUTE MODUL PEMILIK STAN (Diagram 1.B, Sequence B, C, D di APALAH)
// -------------------------------------------------------------
Route::get('/stan', [StanController::class, 'index']);
Route::get('/stan/dashboard', [StanController::class, 'index']);
Route::get('/stan/pesanan', [StanController::class, 'pesanan']);
Route::post('/stan/pesanan/update', [StanController::class, 'updateStatusPesanan']);
Route::get('/stan/pesanan/update', [StanController::class, 'pesanan']);
Route::get('/stan/menu', [StanController::class, 'menu']);
Route::post('/stan/menu/simpan', [StanController::class, 'simpanMenu']);
Route::get('/stan/menu/simpan', [StanController::class, 'menu']);
Route::get('/stan/menu/hapus/{id}', [StanController::class, 'hapusMenu']);
Route::post('/stan/menu/toggle-stok', [StanController::class, 'toggleStok']);
Route::get('/stan/menu/toggle-stok', [StanController::class, 'menu']);
Route::get('/stan/ulasan', [StanController::class, 'ulasan']);
Route::get('/stan/profil', [StanController::class, 'profil']);
Route::post('/stan/profil/simpan', [StanController::class, 'simpanProfil']);
Route::get('/stan/profil/simpan', [StanController::class, 'profil']);
Route::get('/stan/toggle-status', [StanController::class, 'toggleBukaTutup']);



