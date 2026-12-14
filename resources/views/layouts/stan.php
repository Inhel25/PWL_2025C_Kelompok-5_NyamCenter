<?php
$stanId = $stanId ?? ($stan['id_stan'] ?? 1);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $judul ?? 'Pemilik Stan - NyamCenter Sentra Kuliner' ?></title>
  <meta name="description" content="Dashboard Pengelolaan Dapur dan Stan Kuliner NyamCenter sesuai Sequence Diagram APALAH & Activity Diagram.">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6.5.1 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220%200%2032%2032%22><text y=%2226%22 font-size=%2226%22>🏪</text></svg>">

  <!-- Modular Vanilla CSS & JS -->
  <?= vite(['resources/css/core.css', 'resources/js/vanilla-ui.js']) ?>

  <style>
    :root {
      --stan-primary: #10b981;
      --stan-primary-hover: #059669;
      --font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    html, body {
      height: 100vh;
      margin: 0;
      padding: 0;
      font-family: var(--font-family);
      background-color: #090e17;
      color: #f1f5f9;
      overflow: hidden;
    }

    body {
      display: flex;
      width: 100vw;
    }

    [data-theme="light"] body {
      background-color: #f8fafc;
      color: #0f172a;
    }

    /* Sidebar Styling - Locked to 100vh */
    .stan-sidebar {
      width: 250px;
      height: 100vh;
      max-height: 100vh;
      background: #0d131f;
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      z-index: 1020;
      overflow: hidden;
    }

    [data-theme="light"] .stan-sidebar {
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
      background: rgba(16, 185, 129, 0.1);
      transform: translateX(2px);
    }

    [data-theme="light"] .nav-item-link:hover {
      color: #0f172a;
      background: rgba(16, 185, 129, 0.1);
    }

    .nav-item-link.active {
      color: #ffffff;
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
    }

    /* Main Content Area */
    .stan-main {
      flex: 1;
      height: 100vh;
      display: flex;
      flex-direction: column;
      min-width: 0;
      overflow-y: auto;
    }

    .stan-topbar {
      height: 48px;
      min-height: 48px;
      background: rgba(13, 19, 31, 0.85);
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

    [data-theme="light"] .stan-topbar {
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
      color: #10b981;
    }

    .role-pill.active {
      background: #10b981;
      color: #ffffff !important;
      box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
    }

    /* Content Wrapper - Fits comfortably on full screen */
    .stan-content {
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
      border-color: rgba(16, 185, 129, 0.3);
    }

    .pulse-online {
      display: inline-block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #10b981;
      box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
      animation: pulse 1.6s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
      70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
      100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
  </style>
</head>
<body>

  <!-- ================= SIDEBAR ================= -->
  <aside class="stan-sidebar" id="stanSidebar">
    <div class="sidebar-brand">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="fs-4 text-success"><i class="fa-solid fa-store"></i></span>
        <div>
          <h6 class="fw-bold mb-0 text-body">NyamCenter<span class="text-success">.</span></h6>
          <small class="text-success fw-semibold" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">Panel Pemilik Stan</small>
        </div>
      </div>
      <div class="d-flex align-items-center gap-1 mt-2 text-truncate">
        <span class="badge bg-body-tertiary border text-body text-truncate" style="font-size: 11px; max-width: 230px;">
          <i class="fa-solid fa-utensils text-success me-1"></i> <?= htmlspecialchars($stan['nama_stan'] ?? 'Stan Pujasera') ?>
        </span>
      </div>
    </div>

    <!-- Navigation List -->
    <div class="py-3 grow overflow-y-auto">
      <div class="px-3 mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.8px;">Operasional Stan</small>
      </div>

      <nav class="nav flex-column">
        <a href="<?= url('stan?stan_id=' . $stanId) ?>" class="nav-item-link <?= ($halaman ?? '') === 'dashboard' ? 'active' : '' ?>">
          <i class="fa-solid fa-chart-line"></i>
          <span>Dashboard Stan</span>
        </a>

        <a href="<?= url('stan/pesanan?stan_id=' . $stanId) ?>" class="nav-item-link <?= ($halaman ?? '') === 'pesanan' ? 'active' : '' ?>">
          <i class="fa-solid fa-bell-concierge"></i>
          <span>Pesanan Dapur</span>
          <?php if (!empty($pendingOrders) && $pendingOrders > 0): ?>
            <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 10px;"><?= $pendingOrders ?> Baru</span>
          <?php endif; ?>
        </a>

        <a href="<?= url('stan/menu?stan_id=' . $stanId) ?>" class="nav-item-link <?= ($halaman ?? '') === 'menu' ? 'active' : '' ?>">
          <i class="fa-solid fa-bowl-food"></i>
          <span>Katalog &amp; Stok Menu</span>
        </a>

        <a href="<?= url('stan/ulasan?stan_id=' . $stanId) ?>" class="nav-item-link <?= ($halaman ?? '') === 'ulasan' ? 'active' : '' ?>">
          <i class="fa-solid fa-star"></i>
          <span>Rating &amp; Ulasan</span>
        </a>

        <a href="<?= url('stan/profil?stan_id=' . $stanId) ?>" class="nav-item-link <?= ($halaman ?? '') === 'profil' ? 'active' : '' ?>">
          <i class="fa-solid fa-store"></i>
          <span>Profil &amp; Rekening</span>
        </a>
      </nav>

      <div class="px-3 mt-4 mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.8px;">Pilih Stan Lain (Demo)</small>
      </div>
      <div class="px-3">
        <select class="form-select form-select-sm bg-body-tertiary border text-body" onchange="window.location.href='<?= url('stan?stan_id=') ?>' + this.value" style="font-size: 11.5px;">
          <?php if (!empty($allStans)): ?>
            <?php foreach ($allStans as $s): ?>
              <option value="<?= $s['id_stan'] ?>" <?= $s['id_stan'] == $stanId ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['nama_stan']) ?> (<?= $s['status'] ?>)
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <small class="text-muted d-block mt-1" style="font-size: 10px;">Ganti tenant untuk simulasi pesanan &amp; menu berbeda.</small>
      </div>

    </div>

    <!-- Sidebar Footer / Merchant Profile -->
    <div class="p-3 border-top border-secondary-subtle">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
          <div class="rounded-circle bg-success text-white fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 13px;">
            <?= strtoupper(substr($stan['nama_pemilik'] ?? 'ST', 0, 2)) ?>
          </div>
          <div class="leading-tight text-truncate" style="max-width: 140px;">
            <div class="fw-bold text-body text-truncate" style="font-size: 12px;"><?= htmlspecialchars($stan['nama_pemilik'] ?? 'Pemilik Stan') ?></div>
            <small class="text-muted" style="font-size: 10px;"><?= htmlspecialchars($stan['nomor_lokasi'] ?? 'Booth Pujasera') ?></small>
          </div>
        </div>
        <a href="<?= url('logout') ?>" class="btn btn-sm btn-outline-danger border-0 rounded-circle" title="Keluar (Logout)" style="width: 30px; height: 30px; padding: 0; display: flex; align-items: center; justify-content: center;">
          <i class="fa-solid fa-right-from-bracket" style="font-size: 12px;"></i>
        </a>
      </div>
    </div>
  </aside>

  <!-- ================= MAIN CONTENT ================= -->
  <main class="stan-main">
    
    <!-- Topbar Navigation -->
    <header class="stan-topbar">
      <!-- Left: Stan Status Toggle Button (Buka/Tutup Stan) -->
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-ui-toggle="offcanvas" data-ui-target="#stanSidebar">
          <i class="fa-solid fa-bars"></i>
        </button>

        <div class="d-flex align-items-center gap-2">
          <!-- Live Status Indicator & Toggle -->
          <?php if (($stan['status'] ?? '') === 'AKTIF'): ?>
            <div class="d-flex align-items-center gap-2 px-3 py-1 bg-success-subtle border border-success rounded-pill">
              <span class="pulse-online"></span>
              <span class="fw-bold text-success" style="font-size: 12px;">STAN BUKA</span>
            </div>
            <a href="<?= url('stan/toggle-status') ?>" class="btn btn-sm btn-outline-warning rounded-pill px-2 py-0.5" style="font-size: 11px;" title="Klik untuk menutup stan (status -> TUTUP)">
              <i class="fa-solid fa-power-off me-1"></i> Tutup Stan
            </a>
          <?php else: ?>
            <div class="d-flex align-items-center gap-2 px-3 py-1 bg-secondary-subtle border border-secondary rounded-pill">
              <span class="rounded-circle bg-secondary" style="width: 8px; height: 8px;"></span>
              <span class="fw-bold text-secondary" style="font-size: 12px;">STAN TUTUP (<?= $stan['status'] ?? 'TUTUP' ?>)</span>
            </div>
            <a href="<?= url('stan/toggle-status') ?>" class="btn btn-sm btn-success rounded-pill px-2 py-0.5" style="font-size: 11px;" title="Klik untuk membuka stan (status -> AKTIF)">
              <i class="fa-solid fa-door-open me-1"></i> Buka Stan Sekarang
            </a>
          <?php endif; ?>

          <span class="text-muted d-none d-md-inline" style="font-size: 12px;">
            <i class="fa-solid fa-clock me-1 text-primary"></i> <?= htmlspecialchars($stan['jam_buka'] ?? '09:00') ?> - <?= htmlspecialchars($stan['jam_tutup'] ?? '22:00') ?> WIB
          </span>
        </div>
      </div>

      <!-- Right: Role Switcher Pill Bar & Theme Switcher -->
      <div class="d-flex align-items-center gap-3">
        
        <!-- Info Akun Login Stan & Tombol Logout -->
        <div class="d-flex align-items-center gap-2">
          <div class="d-none d-sm-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-body-tertiary border border-secondary-subtle">
            <i class="fa-solid fa-store text-success"></i>
            <span class="fw-semibold text-body small"><?= htmlspecialchars(Session::get('user')['nama'] ?? 'Pemilik Stan') ?></span>
            <span class="badge bg-success rounded-pill ms-1" style="font-size: 10px;">STAN</span>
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
    <div class="stan-content">
      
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

    <!-- Stan Footer (Ultra-Compact) -->
    <footer class="py-1 px-3 border-top border-secondary-subtle bg-body-tertiary d-flex justify-content-between align-items-center shrink-0 text-muted" style="font-size: 10.5px; height: 24px;">
      <div><strong><?= htmlspecialchars($stan['nama_stan'] ?? 'Stan Kuliner') ?></strong> • NyamCenter Pujasera Hub</div>
      <div>Modul: <code>CLASS DIAGRAM.md</code> &amp; <code>APALAH (B, C, D)</code></div>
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
