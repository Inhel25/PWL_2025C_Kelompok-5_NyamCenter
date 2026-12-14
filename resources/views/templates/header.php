<?php
/**
 * @var string|null $judul
 */
$judul = $judul ?? 'Aplikasi PHP MVC';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?? 'Aplikasi PHP MVC' ?> - NyamCenter</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?= vite(['resources/css/core.css', 'resources/js/vanilla-ui.js']) ?>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    
    <!-- Navbar MVC -->
    <nav class="navbar bg-dark shadow-sm sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="navbar-brand fw-bold" href="<?= BASEURL ?>home">
                <i class="fa-solid fa-box me-2 text-primary"></i>NyamCenter <span class="badge bg-primary">MVC</span>
            </a>
            <button class="navbar-toggler d-lg-none" type="button" data-ui-toggle="collapse" data-ui-target="#navMenu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= BASEURL ?>home">
                            <i class="fa-solid fa-shop me-1 text-warning"></i>Pujasera Kuliner
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= BASEURL ?>docs" target="_blank" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark shadow-sm">
                        <i class="fa-solid fa-book-open me-1"></i> Dokumentasi SPA
                    </a>
                    <a href="../../php-non-mvc/index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        &larr; Non-MVC
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4 grow">
        <?php foreach (['success', 'danger', 'warning', 'info'] as $alertType): ?>
            <?php if (Session::hasFlash($alertType)): ?>
                <div class="alert alert-<?= $alertType ?> alert-dismissible shadow-sm rounded-3" role="alert">
                    <?= Session::getFlash($alertType) ?>
                    <button type="button" class="btn-close" data-ui-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
