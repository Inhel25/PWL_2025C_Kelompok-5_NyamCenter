# NyamCenter — Sistem Informasi Pemesanan Makanan & Sentra Wisata Kuliner Multi-Vendor

Tugas Ujian Akhir Semester (UAS) Mata Kuliah **Pemrograman Web**  
**Dosen Pengampu:** Ari Kurniawan, S.Kom, M.T.  
**Program Studi:** D4 Manajemen Informatika — Fakultas Vokasi, Universitas Negeri Surabaya (UNESA)

<p align="center">
  <img src="public/images/nyamcenter-mascot-16x9.gif" alt="Maskot Kucing NyamCenter — Nyam Nyam!" width="560">
</p>
<p align="center"><em>Maskot Resmi NyamCenter — "Nyam! Nyam!" 🍜🐱</em></p>

---

## Anggota Kelompok 5 (C05)

| No | Nama Mahasiswa | NIM | Peran |
| :---: | :--- | :--- | :--- |
| 1 | Kristina Ina Helan | 25091397085 | Administrator |
| 2 | Anisa Dini Septianda | 25091397092 | Pelanggan |
| 3 | Riska Nuraini | 25091397102 | Pemilik Stan |

---

## Deskripsi & Fitur Utama

**NyamCenter** adalah aplikasi web pujasera multi-vendor berbasis **PHP Native (arsitektur MVC buatan sendiri, tanpa framework PHP)** dengan **Composer** sebagai package manager dan autoloader class PHP, serta **MySQL (PDO)** sebagai basis data.

Aplikasi mencakup 3 modul peran utama:
1. **Pelanggan (`/`, `/home`):** Katalog menu pujasera, pencarian & filter kategori, keranjang pemesanan, simulasi checkout & struk digital, serta autentikasi (`/login`, `/register`).
2. **Pemilik Stan (`/stan`):** Dashboard ringkasan stan, kelola pesanan masuk (`WAITING_ACCEPTANCE` → `IN_PROCESS` → `READY` → `COMPLETED`), kelola daftar menu & status stok, lihat ulasan pelanggan, serta profil & status buka/tutup stan.
3. **Administrator (`/admin`):** Dashboard KPI pujasera, kelola kemitraan stan (verifikasi stan *pending* & *suspend*), kelola akun pengguna, monitoring transaksi & pengaturan biaya layanan platform, serta laporan penjualan per periode.

---

## Teknologi & Ketentuan Teknis

- **Backend:** PHP Native (pola MVC buatan sendiri di `app/core/`, tanpa framework pihak ketiga seperti Laravel/CodeIgniter).
- **Package Manager & Autoloader PHP:** **Composer** (`composer.json` mengelola library `nesbot/carbon` serta `autoload` *classmap* untuk seluruh class di `app/core/`, `app/controllers/`, `app/models/`, `app/middlewares/`, dan file helper).
- **Database:** **MySQL** via PDO (`database/nyamcenter.sql`), dengan konfigurasi koneksi melalui `.env`.
- **Frontend:** HTML, Vanilla CSS Modular (`resources/css/modules/`), Vanilla JavaScript (`resources/js/vanilla-ui.js`), Font Awesome, dan Vite (hasil build di `public/build/`).

---

## Klarifikasi Arsitektur: Mengapa Proyek Ini Bukan Laravel & Bukan Framework

Sekilas, struktur direktori proyek ini (`app/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `storage/`) serta beberapa gaya penulisan seperti `Route::get(...)` dan file `.env` memang **sengaja mengadopsi konvensi penataan folder ala Laravel** agar kode rapi dan mudah dipahami. Namun secara teknis, **NyamCenter sepenuhnya adalah aplikasi PHP Native (tanpa framework)** — bukan Laravel, dan bukan pula sebuah framework PHP.

Berikut alasan-alasan teknisnya:

1. **Tidak Ada `laravel/framework` maupun Komponen `illuminate/*` di `composer.json`**
   - Pada [`composer.json`](composer.json), satu-satunya library eksternal yang dipasang hanyalah `nesbot/carbon` (untuk utilitas format tanggal/waktu).
   - Composer di proyek ini hanya dimanfaatkan sebagai **package loader & autoloader** (`classmap` dan `files`) untuk memuat file-file PHP buatan sendiri, bukan untuk menginstal framework Laravel atau paket `illuminate/*`.

2. **Seluruh Mesin Aplikasi Ditulis Sendiri dengan PHP Native (`app/core/`)**
   - Semua komponen inti—mulai dari [`App.php`](app/core/App.php), [`Route.php`](app/core/Route.php), [`Controller.php`](app/core/Controller.php), [`Model.php`](app/core/Model.php), [`Database.php`](app/core/Database.php), [`Middleware.php`](app/core/Middleware.php), [`Session.php`](app/core/Session.php), [`Csrf.php`](app/core/Csrf.php), [`Validator.php`](app/core/Validator.php), [`Storage.php`](app/core/Storage.php), hingga [`Env.php`](app/core/Env.php)—dibangun secara manual menggunakan PHP murni tanpa mengimpor atau mewarisi class dari framework pihak ketiga mana pun.

3. **Akses Database Menggunakan PDO Native, Bukan Eloquent ORM**
   - [`Database.php`](app/core/Database.php) hanya membungkus koneksi **PHP Data Objects (`PDO`)** standar untuk menyiapkan dan mengeksekusi query SQL, dan [`Model.php`](app/core/Model.php) hanya menyediakan helper SQL sederhana di atas PDO tersebut—bukan Eloquent ORM maupun Query Builder milik Laravel.

4. **Tampilan Menggunakan PHP Biasa, Bukan Blade Template Engine**
   - Seluruh file view di `resources/views/` (seperti `welcome.php`, `auth/login.php`, `admin/dashboard.php`) adalah file `.php` murni yang dimuat lewat `extract($data)` dan `require` di [`Controller.php`](app/core/Controller.php), tanpa mesin kompilasi Blade (`.blade.php`, `@extends`, `@section`, `@foreach`, dll.).

5. **Tidak Ada `artisan`, Service Container, Facade, maupun Kernel Laravel**
   - Entry point [`public/index.php`](public/index.php) hanya memanggil [`app/init.php`](app/init.php) dan menjalankan `new App()`, tanpa `bootstrap/app.php`, HTTP Kernel, Service Container (Dependency Injection otomatis), Service Providers, ataupun Facades.
   - File [`NyamCenter`](NyamCenter) di root proyek adalah skrip CLI PHP native sederhana (berisi `switch ($command)` untuk `serve`, `dev`, `build`, `route:list`, dll.), bukan `artisan` milik Laravel.

6. **Meniru Struktur Folder ≠ Menggunakan atau Membangun Framework**
   - Sebuah **framework** dirancang bersifat umum (*reusable*) lintas proyek dengan arsitektur abstrak (Service Container, *Inversion of Control*, driver cache/queue/mail, dsb.).
   - Sebaliknya, kode di `app/core/` dibuat khusus untuk kebutuhan aplikasi **NyamCenter** saja, sementara penamaan folder ala Laravel hanya dipakai sebagai **pola organisasi kode (MVC)** agar terstruktur dan tidak bercampur aduk dalam satu file.

---

## Struktur Direktori Utama

```text
NyamCenter/
├── app/
│   ├── controllers/        # AdminController, AuthController, HomeController, StanController
│   ├── core/               # Engine MVC native (App, Route, Controller, Model, Database, Middleware, Session, Csrf, Validator, Storage, Env, helpers)
│   ├── middlewares/        # AdminMiddleware, AuthMiddleware, GuestMiddleware
│   ├── models/             # Kategori, Menu, Pengaturan, Pesanan, Stan, Ulasan, User
│   └── init.php            # Bootstrap aplikasi & pemuatan Composer autoloader
├── config/
│   └── config.php          # Konstanta aplikasi & database dari .env
├── database/
│   └── nyamcenter.sql      # Export database MySQL (skema 8 tabel + seed data awal)
├── public/
│   ├── build/              # Asset CSS & JS hasil kompilasi Vite
│   └── index.php           # Entry point aplikasi web
├── resources/
│   ├── css/                # Stylesheet sumber (app.css)
│   ├── js/                 # Script sumber (app.js)
│   └── views/              # Tampilan HTML/PHP (home, auth, admin, stan, layouts, partials)
├── routes/
│   └── web.php             # Definisi rute web aplikasi
├── .env.example            # Contoh konfigurasi environment
├── composer.json           # Konfigurasi Composer (package & autoload class PHP)
├── package.json            # Konfigurasi dependency frontend (Vite)
├── NyamCenter              # CLI helper lokal (serve, dev, build, route:list)
└── vite.config.js          # Konfigurasi Vite
```

---

## Cara Setup Awal Setelah Clone & Menjalankan Aplikasi

### Prasyarat
- **Git**
- **PHP** `>= 8.1` (dengan ekstensi `pdo_mysql`)
- **MySQL** / MariaDB (mis. Laragon atau XAMPP)
- **Composer**
- **Node.js & npm** *(diperlukan untuk meng-install Vite & membangun asset di `public/build/` setelah clone)*

### Langkah Setup Awal

1. **Clone Repository**
   ```bash
   git clone https://github.com/Inhel25/NYAM-CENTER.git
   cd NYAM-CENTER
   ```

2. **Konfigurasi File `.env`**
   - Salin file `.env.example` menjadi `.env` (file `.env` di-ignore oleh `.gitignore` sehingga tidak ikut di repository):
     - **Windows (CMD / PowerShell):**
       ```bash
       copy .env.example .env
       ```
     - **Linux / macOS / Git Bash:**
       ```bash
       cp .env.example .env
       ```
   - Pastikan konfigurasi MySQL pada `.env` sesuai dengan environment lokal Anda:
     ```env
     APP_NAME="NyamCenter"
     APP_ENV=development
     APP_URL="http://127.0.0.1:8000/"

     DB_DRIVER=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_NAME=nyamcenter
     DB_USER=root
     DB_PASS=
     ```

3. **Import Database MySQL**
   - Jalankan service MySQL (XAMPP / Laragon).
   - Import file [`database/nyamcenter.sql`](database/nyamcenter.sql) melalui **phpMyAdmin**, HeidiSQL, atau terminal:
     ```bash
     mysql -u root < database/nyamcenter.sql
     ```
   - File tersebut otomatis membuat database `nyamcenter`, 8 tabel (`users`, `stans`, `kategoris`, `menus`, `pesanans`, `detail_pesanans`, `ulasans`, `pengaturans`), relasi *foreign key*, serta data awal.

4. **Install Dependency PHP & Frontend**
   - Install dependency PHP (`nesbot/carbon`) dan generate autoloader Composer (karena folder `vendor/` tidak ikut di repository):
     ```bash
     composer install
     ```
   - Install dependency Node.js dan build asset Vite ke `public/build/` (karena `node_modules/` dan `public/build/` di-ignore oleh `.gitignore`):
     ```bash
     npm install
     npm run build
     ```

5. **Jalankan Server Aplikasi**
   - **Cara 1 — Mode Siap Pakai (Menggunakan hasil build di `public/build/`):**
     ```bash
     php NyamCenter serve
     ```
     *(Atau langsung: `php -S 127.0.0.1:8000 -t public`)*
   - **Cara 2 — Mode Development (PHP Server + Vite Live Reload / HMR):**
     ```bash
     php NyamCenter dev 
     ```
     *(Pastikan port `8000` dan `5173` dalam keadaan kosong. Untuk mengganti port PHP, gunakan `php NyamCenter dev 8080`.)*

6. **Buka di Browser**
   - Akses aplikasi pada **`http://127.0.0.1:8000/`** (atau `http://localhost:8000/`).

---

## Akun Demo & Rute Pengujian

Data seed pada [`database/nyamcenter.sql`](database/nyamcenter.sql) menyediakan akun berikut untuk pengujian di halaman `/login`:

| Peran | Email | Password | Halaman Utama |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@nyamcenter.id` | `admin123` | `/admin` |
| **Pemilik Stan (Stand 01)** | `mboksri@nyamcenter.id` | `stan123` | `/stan` |
| **Pelanggan** | `kristina@gmail.com` | `user123` | `/` |

Tersedia juga rute shortcut untuk berpindah peran saat pengujian:
- Admin: `http://127.0.0.1:8000/switch-role/admin`
- Pemilik Stan: `http://127.0.0.1:8000/switch-role/stan`
- Pelanggan: `http://127.0.0.1:8000/switch-role/pelanggan`
