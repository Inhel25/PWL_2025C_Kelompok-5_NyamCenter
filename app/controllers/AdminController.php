<?php
// app/controllers/AdminController.php - Controller Administrator Sesuai CLASS DIAGRAM.md & DIAGRAMS.md (Diagram 1.C)

class AdminController extends Controller {

    public function __construct() {
        parent::__construct();
        $user = Session::get('user');
        if (!$user || strtoupper($user['role'] ?? '') !== 'ADMIN') {
            Session::flash('warning', 'Silakan masuk (login) sebagai Administrator untuk mengakses panel ini!');
            redirect('login');
        }
    }

    /**
     * 1. Dashboard Utama Administrator
     */
    public function index() {
        $stans = Stan::allWithPemilik();
        $users = User::all();
        $orders = Pesanan::allWithRelations(15);
        $biayaLayanan = (float)Pengaturan::get('biaya_layanan', 2000);

        // Rekap Statistik Global Platform
        $totalStan = count($stans);
        $stanAktif = count(array_filter($stans, fn($s) => $s['status'] === 'AKTIF'));
        $stanPending = count(array_filter($stans, fn($s) => $s['status'] === 'PENDING'));
        $stanSuspended = count(array_filter($stans, fn($s) => $s['status'] === 'SUSPENDED'));

        $totalUser = count($users);
        $totalPelanggan = count(array_filter($users, fn($u) => $u['role'] === 'PELANGGAN'));
        $totalPemilikStan = count(array_filter($users, fn($u) => $u['role'] === 'PEMILIK_STAN'));

        $rekap = Pesanan::getLaporanRekap();

        $data = [
            'judul' => 'Dashboard Administrator - NyamCenter Sentra Kuliner',
            'halaman' => 'dashboard',
            'stans' => $stans,
            'orders' => $orders,
            'totalStan' => $totalStan,
            'stanAktif' => $stanAktif,
            'stanPending' => $stanPending,
            'stanSuspended' => $stanSuspended,
            'totalUser' => $totalUser,
            'totalPelanggan' => $totalPelanggan,
            'totalPemilikStan' => $totalPemilikStan,
            'totalTransaksi' => (int)($rekap['total_transaksi'] ?? 0),
            'totalOmset' => (float)($rekap['total_omset'] ?? 0),
            'totalBiayaLayanan' => (float)($rekap['total_biaya_layanan'] ?? 0),
            'biayaLayanan' => $biayaLayanan
        ];

        return $this->view('admin/dashboard', $data, 'layouts/admin');
    }

    /**
     * 2. Modul Kelola Stan (Verifikasi, Suspend, Detail Stan) - Diagram 1.C
     */
    public function stan() {
        $stans = Stan::allWithPemilik();
        $users = User::getByRole('PEMILIK_STAN');

        $data = [
            'judul' => 'Kelola Stan Pujasera - Administrator NyamCenter',
            'halaman' => 'stan',
            'stans' => $stans,
            'pemilikList' => $users
        ];

        return $this->view('admin/stan', $data, 'layouts/admin');
    }

    /**
     * Aksi Verifikasi Stan (PENDING -> AKTIF)
     */
    public function verifikasiStan($id) {
        Stan::verifikasiStan($id);
        Session::flash('success', 'Stan berhasil diverifikasi dan kini berstatus AKTIF.');
        redirect('admin/stan');
    }

    /**
     * Aksi Suspend Stan (Toggle SUSPENDED / AKTIF)
     */
    public function toggleSuspendStan($id) {
        $stan = Stan::find($id);
        if ($stan) {
            $isSuspended = ($stan['status'] === 'SUSPENDED');
            Stan::suspendStan($id, !$isSuspended);
            $msg = $isSuspended ? 'Penangguhan stan dicabut, stan kini AKTIF kembali.' : 'Stan berhasil di-SUSPEND (dibekukan).';
            Session::flash('info', $msg);
        }
        redirect('admin/stan');
    }

    /**
     * 3. Modul Kelola Pengguna (User Management) - Diagram 1.C & CLASS DIAGRAM.md
     */
    public function pengguna() {
        $users = User::all();

        $data = [
            'judul' => 'Kelola Pengguna Sistem - Administrator NyamCenter',
            'halaman' => 'pengguna',
            'users' => $users
        ];

        return $this->view('admin/pengguna', $data, 'layouts/admin');
    }

    /**
     * Aksi Simpan / Tambah Pengguna Baru
     */
    public function simpanPengguna() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '123456');
            $no_telepon = trim($_POST['no_telepon'] ?? '');
            $role = strtoupper(trim($_POST['role'] ?? 'PELANGGAN'));
            $tingkat_akses = trim($_POST['tingkat_akses'] ?? ($role === 'ADMIN' ? 'Petugas Operasional' : 'Member'));

            $db = new Database();
            $db->query("INSERT INTO users (nama, email, password, no_telepon, role, tingkat_akses) VALUES (:nama, :email, :password, :telp, :role, :akses)");
            $db->bind('nama', $nama);
            $db->bind('email', $email);
            $db->bind('password', $password);
            $db->bind('telp', $no_telepon);
            $db->bind('role', $role);
            $db->bind('akses', $tingkat_akses);
            $db->execute();

            Session::flash('success', "Pengguna baru [{$nama}] berhasil ditambahkan dengan role [{$role}].");
        }
        redirect('admin/pengguna');
    }

    /**
     * Aksi Toggle Status Pengguna (Aktif / Nonaktif)
     */
    public function toggleStatusPengguna($id) {
        $user = User::find($id);
        if ($user) {
            $newStatus = ($user['status_akun'] === 'AKTIF') ? 'NONAKTIF' : 'AKTIF';
            $db = new Database();
            $db->query("UPDATE users SET status_akun = :status WHERE id_user = :id");
            $db->bind('status', $newStatus);
            $db->bind('id', $id);
            $db->execute();

            Session::flash('info', "Status akun [{$user['nama']}] diubah menjadi {$newStatus}.");
        }
        redirect('admin/pengguna');
    }

    /**
     * 4. Modul Monitoring Transaksi & Fee Layanan - Diagram 1.C
     */
    public function transaksi() {
        $orders = Pesanan::allWithRelations(50);
        $biayaLayanan = (float)Pengaturan::get('biaya_layanan', 2000);
        $rekap = Pesanan::getLaporanRekap();

        $data = [
            'judul' => 'Monitoring Transaksi & Biaya Layanan - Administrator NyamCenter',
            'halaman' => 'transaksi',
            'orders' => $orders,
            'biayaLayanan' => $biayaLayanan,
            'rekap' => $rekap
        ];

        return $this->view('admin/transaksi', $data, 'layouts/admin');
    }

    /**
     * Aksi Atur Biaya Layanan Platform (Method +aturBiayaLayanan di CLASS DIAGRAM)
     */
    public function aturBiayaLayanan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nominal = (float)($_POST['biaya_layanan'] ?? 2000);
            Pengaturan::set('biaya_layanan', $nominal);
            Session::flash('success', "Biaya Layanan Platform berhasil diperbarui menjadi Rp " . number_format($nominal, 0, ',', '.') . " per transaksi.");
        }
        redirect('admin/transaksi');
    }

    /**
     * 5. Modul Laporan Penjualan & Platform - Diagram 1.C & CLASS DIAGRAM.md (Class Laporan)
     */
    public function laporan() {
        $periode_mulai = $_GET['periode_mulai'] ?? date('Y-m-01');
        $periode_selesai = $_GET['periode_selesai'] ?? date('Y-m-d');

        $rekap = Pesanan::getLaporanRekap($periode_mulai, $periode_selesai);
        $orders = Pesanan::allWithRelations(100);

        // Filter orders by date
        $filteredOrders = array_filter($orders, function($o) use ($periode_mulai, $periode_selesai) {
            $orderDate = substr($o['tanggal_order'], 0, 10);
            return ($orderDate >= $periode_mulai && $orderDate <= $periode_selesai);
        });

        // Rekap per stan
        $stans = Stan::allWithPemilik();
        $rekapStan = [];
        foreach ($stans as $s) {
            $stanOrders = array_filter($filteredOrders, fn($o) => $o['id_stan'] == $s['id_stan']);
            $omsetStan = array_sum(array_column($stanOrders, 'subtotal'));
            $trxCount = count($stanOrders);
            $rekapStan[] = [
                'nama_stan' => $s['nama_stan'],
                'nomor_lokasi' => $s['nomor_lokasi'],
                'total_trx' => $trxCount,
                'total_omset' => $omsetStan,
                'share_fee' => $trxCount * (float)Pengaturan::get('biaya_layanan', 2000)
            ];
        }

        $data = [
            'judul' => 'Laporan Penjualan & Platform - Administrator NyamCenter',
            'halaman' => 'laporan',
            'periode_mulai' => $periode_mulai,
            'periode_selesai' => $periode_selesai,
            'rekap' => $rekap,
            'filteredOrders' => $filteredOrders,
            'rekapStan' => $rekapStan
        ];

        return $this->view('admin/laporan', $data, 'layouts/admin');
    }
}
