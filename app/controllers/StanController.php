<?php
// app/controllers/StanController.php - Controller Pemilik Stan Sesuai CLASS DIAGRAM.md, DIAGRAMS.md, dan APALAH

class StanController extends Controller {
    protected $currentStanId;
    protected $currentStan;

    public function __construct() {
        parent::__construct();

        $user = Session::get('user');
        if (!$user || strtoupper($user['role'] ?? '') !== 'PEMILIK_STAN') {
            Session::flash('warning', 'Silakan masuk (login) sebagai Pemilik Stan untuk mengakses panel ini!');
            redirect('login');
        }

        // Ambil ID stan dari pemilik yang sedang login atau query
        $myStan = Stan::findByPemilik($user['id_user']);
        $stanId = (int)($_GET['stan_id'] ?? ($myStan['id_stan'] ?? Session::get('active_stan_id', 1)));
        if ($stanId <= 0) $stanId = 1;

        $stan = Stan::findWithPemilik($stanId);
        if (!$stan) {
            $stan = Stan::findWithPemilik(1);
            $stanId = 1;
        }

        $this->currentStanId = $stanId;
        $this->currentStan = $stan;
        Session::set('active_stan_id', $stanId);
    }

    /**
     * Helper untuk inject data umum stan ke view
     */
    protected function getCommonData() {
        $allStans = Stan::all();
        return [
            'stan' => $this->currentStan,
            'allStans' => $allStans,
            'stanId' => $this->currentStanId
        ];
    }

    /**
     * 1. Dashboard Utama Pemilik Stan
     */
    public function index() {
        $common = $this->getCommonData();
        $orders = Pesanan::getByStan($this->currentStanId);
        $menus = Menu::getByStan($this->currentStanId);
        $ulasans = Ulasan::getByStan($this->currentStanId);

        // Hitung statistik
        $pendingOrders = count(array_filter($orders, fn($o) => $o['status'] === 'WAITING_ACCEPTANCE'));
        $inProcessOrders = count(array_filter($orders, fn($o) => $o['status'] === 'IN_PROCESS'));
        $readyOrders = count(array_filter($orders, fn($o) => $o['status'] === 'READY'));
        $completedOrders = count(array_filter($orders, fn($o) => $o['status'] === 'COMPLETED'));

        $omsetToday = array_sum(array_column($orders, 'subtotal'));

        $data = array_merge($common, [
            'judul' => 'Dashboard Pemilik Stan - ' . $this->currentStan['nama_stan'],
            'halaman' => 'dashboard',
            'orders' => array_slice($orders, 0, 5),
            'menus' => $menus,
            'ulasans' => array_slice($ulasans, 0, 4),
            'pendingOrders' => $pendingOrders,
            'inProcessOrders' => $inProcessOrders,
            'readyOrders' => $readyOrders,
            'completedOrders' => $completedOrders,
            'omsetToday' => $omsetToday,
            'totalMenu' => count($menus)
        ]);

        return $this->view('stan/dashboard', $data, 'layouts/stan');
    }

    /**
     * 2. Modul Pemrosesan Pesanan Masuk (Kitchen Display System) - Sequence B di APALAH
     */
    public function pesanan() {
        $common = $this->getCommonData();
        $filter = $_GET['filter'] ?? 'ALL';
        $orders = Pesanan::getByStan($this->currentStanId, $filter);

        $data = array_merge($common, [
            'judul' => 'Manajemen Pesanan Masuk - ' . $this->currentStan['nama_stan'],
            'halaman' => 'pesanan',
            'orders' => $orders,
            'activeFilter' => $filter
        ]);

        return $this->view('stan/pesanan', $data, 'layouts/stan');
    }

    /**
     * Aksi Ubah Status Pesanan (Terima/Masak -> Siap -> Selesai) - Sequence B di APALAH
     */
    public function updateStatusPesanan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_order = (int)($_POST['id_order'] ?? 0);
            $status_baru = trim($_POST['status'] ?? '');

            if ($id_order > 0 && in_array($status_baru, ['IN_PROCESS', 'READY', 'COMPLETED'])) {
                Pesanan::updateStatus($id_order, $status_baru);

                $msgMap = [
                    'IN_PROCESS' => 'Pesanan berhasil DITERIMA dan status beralih ke SEDANG DIMASAK.',
                    'READY' => 'Pesanan telah SIAP dan notifikasi pengambilan diteruskan ke pembeli.',
                    'COMPLETED' => 'Pesanan telah SELESAI diserahkan kepada pelanggan.'
                ];

                Session::flash('success', $msgMap[$status_baru] ?? 'Status pesanan berhasil diperbarui.');
            }
        }
        redirect('stan/pesanan?stan_id=' . $this->currentStanId);
    }

    /**
     * 3. Modul Manajemen Menu (CRUD & Stok) - Sequence C & Diagram 1.B
     */
    public function menu() {
        $common = $this->getCommonData();
        $menus = Menu::getByStan($this->currentStanId);
        $kategoris = Kategori::all();

        $data = array_merge($common, [
            'judul' => 'Katalog & Manajemen Stok Menu - ' . $this->currentStan['nama_stan'],
            'halaman' => 'menu',
            'menus' => $menus,
            'kategoris' => $kategoris
        ]);

        return $this->view('stan/menu', $data, 'layouts/stan');
    }

    /**
     * Aksi Simpan / Tambah Menu Baru (Sequence C)
     */
    public function simpanMenu() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_menu = (int)($_POST['id_menu'] ?? 0);
            $nama = trim($_POST['nama_menu'] ?? '');
            $id_kategori = (int)($_POST['id_kategori'] ?? 1);
            $harga = (float)($_POST['harga'] ?? 0);
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $foto = trim($_POST['foto_menu'] ?? '');
            if (empty($foto)) {
                $foto = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80';
            }

            if ($id_menu > 0) {
                // Update Menu
                Menu::updateInfoMenu($id_menu, [
                    'nama_menu' => $nama,
                    'id_kategori' => $id_kategori,
                    'harga' => $harga,
                    'deskripsi' => $deskripsi,
                    'foto_menu' => $foto
                ]);
                Session::flash('success', "Menu [{$nama}] berhasil diperbarui.");
            } else {
                // Tambah Menu Baru
                $db = new Database();
                $db->query("INSERT INTO menus (id_stan, id_kategori, nama_menu, deskripsi, harga, foto_menu, is_tersedia) 
                            VALUES (:id_stan, :kategori, :nama, :deskripsi, :harga, :foto, 1)");
                $db->bind('id_stan', $this->currentStanId);
                $db->bind('kategori', $id_kategori);
                $db->bind('nama', $nama);
                $db->bind('deskripsi', $deskripsi);
                $db->bind('harga', $harga);
                $db->bind('foto', $foto);
                $db->execute();
                Session::flash('success', "Menu baru [{$nama}] berhasil ditambahkan ke stan!");
            }
        }
        redirect('stan/menu?stan_id=' . $this->currentStanId);
    }

    /**
     * Aksi Hapus Menu (Diagram 1.B)
     */
    public function hapusMenu($id) {
        Menu::delete($id);
        Session::flash('info', 'Menu telah dihapus dari katalog stan.');
        redirect('stan/menu?stan_id=' . $this->currentStanId);
    }

    /**
     * Aksi Toggle Stok Menu Real-Time (Sequence C)
     */
    public function toggleStok() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_menu = (int)($_POST['id_menu'] ?? 0);
            $tersedia = (int)($_POST['is_tersedia'] ?? 1);

            Menu::toggleStatusStok($id_menu, $tersedia);
            $statusLabel = $tersedia ? 'TERSEDIA' : 'HABIS';
            Session::flash('success', "Status stok menu berhasil diubah menjadi {$statusLabel}.");
        }
        redirect('stan/menu?stan_id=' . $this->currentStanId);
    }

    /**
     * 4. Modul Rating & Ulasan (Sequence D)
     */
    public function ulasan() {
        $common = $this->getCommonData();
        $ulasans = Ulasan::getByStan($this->currentStanId);

        $totalReview = count($ulasans);
        $avgScore = $this->currentStan['rating_rata_rata'] ?? 5.0;

        $data = array_merge($common, [
            'judul' => 'Ulasan & Kepuasan Pelanggan - ' . $this->currentStan['nama_stan'],
            'halaman' => 'ulasan',
            'ulasans' => $ulasans,
            'totalReview' => $totalReview,
            'avgScore' => $avgScore
        ]);

        return $this->view('stan/ulasan', $data, 'layouts/stan');
    }

    /**
     * 5. Profil Stan & Rekening Bank (CLASS DIAGRAM.md)
     */
    public function profil() {
        $common = $this->getCommonData();

        $data = array_merge($common, [
            'judul' => 'Profil Stan & Informasi Rekening - ' . $this->currentStan['nama_stan'],
            'halaman' => 'profil'
        ]);

        return $this->view('stan/profil', $data, 'layouts/stan');
    }

    /**
     * Aksi Simpan Profil Stan
     */
    public function simpanProfil() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_stan = trim($_POST['nama_stan'] ?? '');
            $nomor_lokasi = trim($_POST['nomor_lokasi'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');
            $jam_buka = trim($_POST['jam_buka'] ?? '09:00');
            $jam_tutup = trim($_POST['jam_tutup'] ?? '22:00');
            $no_rekening = trim($_POST['no_rekening'] ?? '');
            $nama_bank = trim($_POST['nama_bank'] ?? '');

            $db = new Database();
            $db->query("UPDATE stans SET nama_stan = :nama, nomor_lokasi = :lokasi, deskripsi = :deskripsi, jam_buka = :buka, jam_tutup = :tutup WHERE id_stan = :id");
            $db->bind('nama', $nama_stan);
            $db->bind('lokasi', $nomor_lokasi);
            $db->bind('deskripsi', $deskripsi);
            $db->bind('buka', $jam_buka);
            $db->bind('tutup', $jam_tutup);
            $db->bind('id', $this->currentStanId);
            $db->execute();

            // Update info rekening pada user pemilik
            if (!empty($this->currentStan['id_pemilik'])) {
                $db->query("UPDATE users SET no_rekening = :rek, nama_bank = :bank WHERE id_user = :id_u");
                $db->bind('rek', $no_rekening);
                $db->bind('bank', $nama_bank);
                $db->bind('id_u', $this->currentStan['id_pemilik']);
                $db->execute();
            }

            Session::flash('success', 'Profil stan dan informasi rekening berhasil diperbarui!');
        }
        redirect('stan/profil?stan_id=' . $this->currentStanId);
    }

    /**
     * Aksi Toggle Buka / Tutup Stan (Method bukaStan & tutupStan di CLASS DIAGRAM)
     */
    public function toggleBukaTutup() {
        $stan = Stan::find($this->currentStanId);
        if ($stan) {
            if ($stan['status'] === 'AKTIF') {
                Stan::tutupStan($this->currentStanId);
                Session::flash('warning', 'Stan telah ditutup. Menu tidak akan muncul untuk pemesanan baru.');
            } else {
                Stan::bukaStan($this->currentStanId);
                Session::flash('success', 'Stan berhasil DIBUKA! Siap menerima pesanan baru dari pelanggan.');
            }
        }
        redirect('stan?stan_id=' . $this->currentStanId);
    }
}
