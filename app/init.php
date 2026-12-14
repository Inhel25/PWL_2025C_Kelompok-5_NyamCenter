<?php
// app/init.php - Inisialisasi Aplikasi MVC (Autoloading Class via Composer)

// 1. Muat Composer Autoloader (mengelola package eksternal & seluruh class aplikasi)
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($composerAutoload)) {
    die('Composer autoloader tidak ditemukan. Jalankan "composer install" atau "composer dump-autoload".');
}
require_once $composerAutoload;

// 2. Muat Environment Variables (.env) & Konfigurasi Global
Env::load(__DIR__ . '/../.env');
require_once __DIR__ . '/../config/config.php';

// 3. Inisialisasi session jika belum
Session::start();

// 4. Muat Definisi Routes Web
$routesFile = __DIR__ . '/../routes/web.php';
if (file_exists($routesFile)) {
    require_once $routesFile;
}
