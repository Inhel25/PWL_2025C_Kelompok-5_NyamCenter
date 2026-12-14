<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $judul ?? 'Administrator - NyamCenter Sentra Kuliner' ?></title>
  <meta name="description" content="Panel Kontrol Administrator Pujasera NyamCenter sesuai CLASS DIAGRAM & Activity Diagram.">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6.5.1 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220%200%2032%2032%22><text y=%2226%22 font-size=%2226%22>🛡️</text></svg>">

  <!-- Modular Vanilla CSS & JS -->
  <?= vite(['resources/css/core.css', 'resources/js/vanilla-ui.js']) ?>

  <style>
    :root {
      --primary-accent: #f97316;
      --primary-hover: #ea580c;
      --admin-navy: #0f172a;
      --admin-sidebar-bg: #090e17;
      --font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    html, body {
      height: 100vh;
      margin: 0;
      padding: 0;
      font-family: var(--font-family);
      background-color: #0b0f19;
      color: #f1f5f9;
      overflow: hidden;
    }

    body {
      display: flex;
      width: 100vw;
    }

    [data-theme="light"] body {
      background-color: #f1f5f9;
      color: #0f172a;
    }

    /* Sidebar Styling - Locked to 100vh */
    .admin-sidebar {
      width: 250px;
      height: 100vh;
      max-height: 100vh;
      background: var(--admin-sidebar-bg);
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      z-index: 1020;
      overflow: hidden;
    }

    [data-theme="light"] .admin-sidebar {
      background: #ffffff;
      border-right: 1px solid rgba(0, 0, 0, 0.08);
    }

    .sidebar-brand {
      padding: 0.85rem 1rem 0.65rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    [data-theme="light"] .sidebar-brand {
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    }

    .nav-item-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0.5rem 0.85rem;
      color: #94a3b8;
      text-decoration: none;
      font-weight: 500;
      font-size: 12.5px;
      border-radius: 8px;
      margin: 2px 8px;
      transition: all 0.2s ease;
    }

    .nav-item-link:hover {
      color: #ffffff;
      background: rgba(249, 115, 22, 0.1);
      transform: translateX(2px);
    }

    [data-theme="light"] .nav-item-link:hover {
      color: #0f172a;
      background: rgba(249, 115, 22, 0.1);
    }

    .nav-item-link.active {
      color: #ffffff;
      background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
    }

    /* Main Content Area */
    .admin-main {
      flex: 1;
      height: 100vh;
      display: flex;
      flex-direction: column;
      min-width: 0;
      overflow-y: auto;
    }

    .admin-topbar {
      height: 48px;
      min-height: 48px;
      background: rgba(15, 23, 42, 0.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      z-index: 1010;
      padding: 0 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-shrink: 0;
      position: sticky;
      top: 0;
    }

    [data-theme="light"] .admin-topbar {
      background: rgba(255, 255, 255, 0.9);
      border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    }

    .role-switcher-group {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 50rem;
      padding: 3px 5px;
      display: flex;
      align-items: center;
      gap: 3px;
    }

    [data-theme="light"] .role-switcher-group {
      background: #f1f5f9;
      border: 1px solid rgba(0, 0, 0, 0.08);
    }

    .role-pill {
      font-size: 11px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 50rem;
      text-decoration: none;
      color: #94a3b8;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .role-pill:hover {
      color: #f97316;
    }

    .role-pill.active {
      background: #f97316;
      color: #ffffff !important;
      box-shadow: 0 2px 8px rgba(249, 115, 22, 0.3);
    }

    /* Content Wrapper - Fits comfortably on full screen */
    .admin-content {
      padding: 0.85rem 1.25rem 0.5rem;
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .stat-card {
      background: #111827;
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 12px;
      padding: 0.65rem 0.9rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    [data-theme="light"] .stat-card {
      background: #ffffff;
      border: 1px solid rgba(0, 0, 0, 0.06);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .stat-card:hover {
      transform: translateY(-2px);
      border-color: rgba(249, 115, 22, 0.3);
    }

    .table-custom {
      --bs-table-bg: transparent;
      --bs-table-border-color: rgba(255, 255, 255, 0.06);
      font-size: 12px;
    }

    [data-theme="light"] .table-custom {
      --bs-table-border-color: rgba(0, 0, 0, 0.06);
    }

    .table-custom th {
      font-weight: 700;
      text-transform: uppercase;
      font-size: 10.5px;
      letter-spacing: 0.5px;
      color: #94a3b8;
      padding: 8px 10px;
    }

    .table-custom td {
      padding: 8px 10px;
      vertical-align: middle;
    }
  </style>
</head>
<body>

  <!-- ================= SIDEBAR ================= -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="fs-4 text-warning"><i class="fa-solid fa-shield-halved"></i></span>
        <div>
          <h6 class="fw-bold mb-0 text-body">NyamCenter<span class="text-warning">.</span></h6>
          <small class="text-warning fw-semibold" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Master Admin</small>
        </div>
      </div>
      <small class="text-muted d-block" style="font-size: 11px;">Sentra Kuliner Pujasera Modern</small>
    </div>

    <!-- Navigation List -->
    <div class="py-3 flex-grow-1 overflow-y-auto">
      <div class="px-3 mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.8px;">Menu Utama</small>
      </div>

      <nav class="nav flex-column">
        <a href="<?= url('admin') ?>" class="nav-item-link <?= ($halaman ?? '') === 'dashboard' ? 'active' : '' ?>">
          <i class="fa-solid fa-chart-pie"></i>
          <span>Dashboard Utama</span>
        </a>

        <a href="<?= url('admin/stan') ?>" class="nav-item-link <?= ($halaman ?? '') === 'stan' ? 'active' : '' ?>">
          <i class="fa-solid fa-store"></i>
          <span>Kelola Stan</span>
          <?php if (!empty($stanPending) && $stanPending > 0): ?>
            <span class="badge bg-warning text-dark ms-auto" style="font-size: 10px;"><?= $stanPending ?> Pending</span>
          <?php endif; ?>
        </a>

        <a href="<?= url('admin/pengguna') ?>" class="nav-item-link <?= ($halaman ?? '') === 'pengguna' ? 'active' : '' ?>">
          <i class="fa-solid fa-users-gear"></i>
          <span>Kelola Pengguna</span>
        </a>

        <a href="<?= url('admin/transaksi') ?>" class="nav-item-link <?= ($halaman ?? '') === 'transaksi' ? 'active' : '' ?>">
          <i class="fa-solid fa-receipt"></i>
          <span>Monitoring Transaksi</span>
        </a>

        <a href="<?= url('admin/laporan') ?>" class="nav-item-link <?= ($halaman ?? '') === 'laporan' ? 'active' : '' ?>">
          <i class="fa-solid fa-file-invoice-dollar"></i>
          <span>Laporan Penjualan</span>
        </a>
      </nav>

    </div>

    <!-- Sidebar Footer / User Profile -->
    <div class="p-3 border-top border-secondary-subtle">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 13px;">
            AD
          </div>
          <div class="leading-tight">
            <div class="fw-bold text-body" style="font-size: 12px;">Admin Utama</div>
            <small class="text-muted" style="font-size: 10px;">Super Administrator</small>
          </div>
        </div>
        <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Keluar (Logout)" style="width: 30px; height: 30px; padding: 0; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-right-from-bracket" style="font-size: 12px;"></i>
        </a>
      </div>
    </div>
  </aside>

  <!-- ================= MAIN CONTENT ================= -->
  <main class="admin-main">
    
    <!-- Topbar Navigation -->
    <header class="admin-topbar">
      <!-- Left: Mobile Menu Toggle & Title -->
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-ui-toggle="offcanvas" data-ui-target="#adminSidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div>
          <h6 class="fw-bold mb-0 text-body"><?= $judul ?? 'Dashboard Administrator' ?></h6>
          <small class="text-muted" style="font-size: 11px;">Sistem Terpadu Pengelolaan Sentra Kuliner Pujasera</small>
        </div>
      </div>

      <!-- Right: Role Switcher Pill Bar & Theme Switcher -->
      <div class="d-flex align-items-center gap-3">
        
        <!-- Info Akun Login & Tombol Logout -->
        <div class="d-flex align-items-center gap-2">
          <div class="d-none d-sm-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-body-tertiary border border-secondary-subtle">
            <i class="fa-solid fa-shield-halved text-warning"></i>
            <span class="fw-semibold text-body small"><?= htmlspecialchars(Session::get('user')['nama'] ?? 'Admin') ?></span>
            <span class="badge bg-warning text-dark rounded-pill ms-1" style="font-size: 10px;">ADMIN</span>
          </div>

          <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold" style="font-size: 12px;" title="Keluar dari Akun">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
          </a>
        </div>

        <!-- Theme Toggle -->
        <button class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0" id="theme-toggle-btn" style="width: 34px; height: 34px;" title="Ganti Tema">
          <i class="fa-solid fa-sun text-warning" id="theme-icon"></i>
        </button>
      </div>
    </header>

    <!-- Main Body Container -->
    <div class="admin-content">
      
      <!-- Flash Alert Banner -->
      <?php if (Session::has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fa-solid fa-circle-check fs-5"></i>
          <div><?= Session::getFlash('success') ?></div>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (Session::has('info')): ?>
        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fa-solid fa-circle-info fs-5"></i>
          <div><?= Session::getFlash('info') ?></div>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (Session::has('warning')): ?>
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fa-solid fa-triangle-exclamation fs-5"></i>
          <div><?= Session::getFlash('warning') ?></div>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if (Session::has('danger')): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="fa-solid fa-circle-xmark fs-5"></i>
          <div><?= Session::getFlash('danger') ?></div>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Dynamic Page Slot Content -->
      <?= $slot ?? '' ?>

    </div>

    <!-- Admin Footer (Ultra-Compact) -->
    <footer class="py-1 px-3 border-top border-secondary-subtle bg-body-tertiary d-flex justify-content-between align-items-center shrink-0 text-muted" style="font-size: 10.5px; height: 24px;">
      <div><strong>NyamCenter Administrator</strong> • UAS Pemrograman Web</div>
      <div>Modul: <code>CLASS DIAGRAM.md</code> &amp; <code>DIAGRAMS.md (1.C)</code></div>
    </footer>

  </main>

  <script>
    // Theme Switcher Logic
    const themeBtn = document.getElementById('theme-toggle-btn');
    const themeIcon = document.getElementById('theme-icon');
    const html = document.documentElement;

    function applyTheme(theme) {
      html.setAttribute('data-theme', theme);
      localStorage.setItem('nyamcenter_theme', theme);
      if (theme === 'dark') {
        themeIcon.className = 'fa-solid fa-sun text-warning';
      } else {
        themeIcon.className = 'fa-solid fa-moon text-info';
      }
    }

    const savedTheme = localStorage.getItem('nyamcenter_theme') || 'dark';
    applyTheme(savedTheme);

    themeBtn.addEventListener('click', () => {
      const current = html.getAttribute('data-theme');
      applyTheme(current === 'dark' ? 'light' : 'dark');
    });
  </script>

</body>
</html>
