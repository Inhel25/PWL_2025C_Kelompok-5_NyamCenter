<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($judul ?? 'Autentikasi - NyamCenter') ?></title>
  
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Font Awesome 6.5.2 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

  <!-- Modular Vanilla CSS & JS -->
  <?= vite(['resources/css/core.css', 'resources/js/vanilla-ui.js']) ?>

  <style>
    :root {
      --primary: #3b82f6;
      --primary-hover: #2563eb;
      --bg-dark: #090d16;
      --card-bg: rgba(17, 24, 39, 0.85);
      --border-color: rgba(255, 255, 255, 0.08);
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: radial-gradient(circle at 10% 20%, #0d1527 0%, #070a12 90%);
      color: #f3f4f6;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      margin: 0;
    }

    .auth-container {
      width: 100%;
      max-width: 520px;
    }

    .auth-card {
      background: var(--card-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.05);
      overflow: hidden;
    }

    .brand-glow {
      background: linear-gradient(135deg, #3b82f6, #8b5cf6);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .auth-nav-tabs {
      background: rgba(0, 0, 0, 0.25);
      border-radius: 12px;
      padding: 4px;
      display: flex;
      gap: 4px;
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .auth-tab-btn {
      flex: 1;
      border: none;
      background: transparent;
      color: #94a3b8;
      font-weight: 600;
      font-size: 13px;
      padding: 10px 14px;
      border-radius: 8px;
      transition: all 0.2s ease;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .auth-tab-btn.active {
      background: #1e293b;
      color: #ffffff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .form-control-custom {
      background: rgba(15, 23, 42, 0.7);
      border: 1px solid rgba(255, 255, 255, 0.12);
      color: #f8fafc;
      border-radius: 10px;
      padding: 10px 14px;
      font-size: 13.5px;
      transition: all 0.2s ease;
    }

    .form-control-custom:focus {
      background: rgba(15, 23, 42, 0.95);
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
      color: #ffffff;
    }

    .input-icon-group {
      position: relative;
    }

    .input-icon-group i.input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      font-size: 13px;
      pointer-events: none;
    }

    .input-icon-group .form-control-custom {
      padding-left: 38px;
    }

    .btn-submit-auth {
      background: linear-gradient(135deg, #2563eb, #3b82f6);
      border: none;
      color: white;
      font-weight: 600;
      font-size: 14px;
      padding: 12px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
      transition: all 0.2s ease;
    }

    .btn-submit-auth:hover {
      background: linear-gradient(135deg, #1d4ed8, #2563eb);
      box-shadow: 0 6px 18px rgba(37, 99, 235, 0.55);
      transform: translateY(-1px);
    }

    .demo-card {
      background: rgba(15, 23, 42, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 10px;
      padding: 10px 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      text-align: left;
    }

    .demo-card:hover {
      background: rgba(30, 41, 59, 0.85);
      border-color: #3b82f6;
      transform: translateY(-1.5px);
    }
  </style>
</head>
<body>

  <div class="auth-container">
    
    <!-- Brand Header -->
    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-primary-subtle border border-primary-subtle mb-3" style="width: 58px; height: 58px;">
        <i class="fa-solid fa-bowl-food fs-3 text-primary"></i>
      </div>
      <h3 class="fw-bold mb-1">
        NyamCenter<span class="text-primary">.</span>
      </h3>
      <p class="text-muted small mb-0">Sistem Informasi Sentra Kuliner Pujasera Modern</p>
    </div>

    <!-- Flash Alert Messages -->
    <?php if (Session::hasFlash('danger')): ?>
      <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3" style="font-size: 13px;" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2"></i>
        <?= Session::getFlash('danger') ?>
        <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (Session::hasFlash('warning')): ?>
      <div class="alert alert-warning alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3 text-dark" style="font-size: 13px;" role="alert">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>
        <?= Session::getFlash('warning') ?>
        <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (Session::hasFlash('success')): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3" style="font-size: 13px;" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>
        <?= Session::getFlash('success') ?>
        <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if (Session::hasFlash('info')): ?>
      <div class="alert alert-info alert-dismissible fade show border-0 rounded-3 shadow-sm mb-3" style="font-size: 13px;" role="alert">
        <i class="fa-solid fa-circle-info me-2"></i>
        <?= Session::getFlash('info') ?>
        <button type="button" class="btn-close shadow-none" data-ui-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Main Auth Card -->
    <div class="auth-card p-4">
      
      <!-- Tab Navigation Switcher -->
      <div class="auth-nav-tabs mb-4">
        <button type="button" class="auth-tab-btn <?= ($activeTab ?? 'login') === 'login' ? 'active' : '' ?>" id="tab-login-btn" onclick="switchAuthTab('login')">
          <i class="fa-solid fa-right-to-bracket"></i> Masuk (Login)
        </button>
        <button type="button" class="auth-tab-btn <?= ($activeTab ?? 'login') === 'register' ? 'active' : '' ?>" id="tab-register-btn" onclick="switchAuthTab('register')">
          <i class="fa-solid fa-user-plus"></i> Daftar Pelanggan
        </button>
      </div>

      <!-- ================= 1. FORM LOGIN ================= -->
      <div id="auth-login-pane" class="<?= ($activeTab ?? 'login') === 'login' ? '' : 'd-none' ?>">
        <div class="mb-3 text-center">
          <h5 class="fw-bold mb-1 text-white">Masuk ke Akun Anda</h5>
          <small class="text-muted">Akses untuk Administrator, Pemilik Stan, atau Pelanggan.</small>
        </div>

        <form action="<?= url('login') ?>" method="POST" id="form-login">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
            <div class="input-icon-group">
              <i class="fa-solid fa-envelope input-icon"></i>
              <input type="email" name="email" id="login-email" class="form-control form-control-custom" placeholder="nama@domain.com" required autofocus>
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label small fw-semibold text-secondary mb-0">Kata Sandi</label>
              <button type="button" class="btn btn-link p-0 text-decoration-none text-muted small" style="font-size: 11px;" onclick="togglePasswordVisibility('login-password', this)">
                <i class="fa-solid fa-eye me-1"></i> Tampilkan
              </button>
            </div>
            <div class="input-icon-group">
              <i class="fa-solid fa-lock input-icon"></i>
              <input type="password" name="password" id="login-password" class="form-control form-control-custom" placeholder="Masukkan kata sandi..." required>
            </div>
          </div>

          <button type="submit" class="btn btn-submit-auth w-100 mt-2 mb-4">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Akun
          </button>
        </form>

        <!-- Quick Demo Accounts Helper -->
        <div class="pt-3 border-top border-secondary-subtle">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.6px;">
              <i class="fa-solid fa-bolt text-warning me-1"></i> Klik Cepat Akun Demo (Evaluasi UAS)
            </small>
          </div>

          <div class="d-flex flex-column gap-2">
            <!-- Demo Admin -->
            <div class="demo-card d-flex align-items-center justify-content-between" onclick="fillAndSubmitDemo('admin@nyamcenter.id', 'admin123')">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark px-2 py-1"><i class="fa-solid fa-shield-halved"></i> Admin</span>
                <div>
                  <div class="fw-semibold text-white" style="font-size: 12px;">admin@nyamcenter.id</div>
                  <small class="text-muted" style="font-size: 10px;">Super Administrator</small>
                </div>
              </div>
              <span class="text-primary small fw-semibold" style="font-size: 11px;">Pilih &rarr;</span>
            </div>

            <!-- Demo Pemilik Stan -->
            <div class="demo-card d-flex align-items-center justify-content-between" onclick="fillAndSubmitDemo('mboksri@nyamcenter.id', 'stan123')">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success px-2 py-1"><i class="fa-solid fa-store"></i> Pemilik Stan</span>
                <div>
                  <div class="fw-semibold text-white" style="font-size: 12px;">mboksri@nyamcenter.id</div>
                  <small class="text-muted" style="font-size: 10px;">Stand 01 • Mbok Sri</small>
                </div>
              </div>
              <span class="text-primary small fw-semibold" style="font-size: 11px;">Pilih &rarr;</span>
            </div>

            <!-- Demo Pelanggan -->
            <div class="demo-card d-flex align-items-center justify-content-between" onclick="fillAndSubmitDemo('kristina@gmail.com', 'user123')">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary px-2 py-1"><i class="fa-solid fa-user"></i> Pelanggan</span>
                <div>
                  <div class="fw-semibold text-white" style="font-size: 12px;">kristina@gmail.com</div>
                  <small class="text-muted" style="font-size: 10px;">Kristina Ina Helan</small>
                </div>
              </div>
              <span class="text-primary small fw-semibold" style="font-size: 11px;">Pilih &rarr;</span>
            </div>
          </div>
        </div>

      </div>

      <!-- ================= 2. FORM REGISTER PELANGGAN ================= -->
      <div id="auth-register-pane" class="<?= ($activeTab ?? 'login') === 'register' ? '' : 'd-none' ?>">
        <div class="mb-3 text-center">
          <h5 class="fw-bold mb-1 text-white">Daftar Akun Pelanggan</h5>
          <small class="text-muted">Pesan menu makanan &amp; minuman favorit tanpa perlu antre.</small>
        </div>

        <form action="<?= url('register') ?>" method="POST" id="form-register">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
            <div class="input-icon-group">
              <i class="fa-solid fa-id-card input-icon"></i>
              <input type="text" name="nama" class="form-control form-control-custom" placeholder="Masukkan nama lengkap Anda..." required>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
              <div class="input-icon-group">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control form-control-custom" placeholder="email@anda.com" required>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold text-secondary">Nomor WhatsApp / HP</label>
              <div class="input-icon-group">
                <i class="fa-solid fa-phone input-icon"></i>
                <input type="tel" name="no_telepon" class="form-control form-control-custom" placeholder="081234567890">
              </div>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Nomor Meja / Alamat Pengantaran</label>
            <div class="input-icon-group">
              <i class="fa-solid fa-location-dot input-icon"></i>
              <input type="text" name="alamat_pengantaran" class="form-control form-control-custom" placeholder="Contoh: Meja 12 Lantai 1 / Takeaway">
            </div>
          </div>

          <div class="row g-2 mb-4">
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold text-secondary">Kata Sandi</label>
              <div class="input-icon-group">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" id="reg-password" class="form-control form-control-custom" placeholder="Min. 4 karakter" required>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label small fw-semibold text-secondary">Ulangi Kata Sandi</label>
              <div class="input-icon-group">
                <i class="fa-solid fa-lock-open input-icon"></i>
                <input type="password" name="password_confirmation" id="reg-password-confirm" class="form-control form-control-custom" placeholder="Ulangi sandi" required>
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-submit-auth w-100">
            <i class="fa-solid fa-user-plus me-2"></i> Daftar Sebagai Pelanggan
          </button>
        </form>

        <div class="text-center mt-3">
          <small class="text-muted" style="font-size: 11.5px;">
            Sudah memiliki akun? 
            <a href="javascript:void(0)" onclick="switchAuthTab('login')" class="text-primary text-decoration-none fw-semibold">Masuk di sini</a>
          </small>
        </div>
      </div>

    </div>

    <!-- Back to Public Menu -->
    <div class="text-center mt-3">
      <a href="<?= url('/') ?>" class="text-muted text-decoration-none small">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Menu Kuliner Pujasera
      </a>
    </div>

  </div>

  <script>
    function switchAuthTab(tab) {
      const loginPane = document.getElementById('auth-login-pane');
      const registerPane = document.getElementById('auth-register-pane');
      const tabLoginBtn = document.getElementById('tab-login-btn');
      const tabRegisterBtn = document.getElementById('tab-register-btn');

      if (tab === 'login') {
        loginPane.classList.remove('d-none');
        registerPane.classList.add('d-none');
        tabLoginBtn.classList.add('active');
        tabRegisterBtn.classList.remove('active');
      } else {
        loginPane.classList.add('d-none');
        registerPane.classList.remove('d-none');
        tabLoginBtn.classList.remove('active');
        tabRegisterBtn.classList.add('active');
      }
    }

    function togglePasswordVisibility(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<i class="fa-solid fa-eye-slash me-1"></i> Sembunyikan';
      } else {
        input.type = 'password';
        btn.innerHTML = '<i class="fa-solid fa-eye me-1"></i> Tampilkan';
      }
    }

    function fillAndSubmitDemo(email, password) {
      document.getElementById('login-email').value = email;
      document.getElementById('login-password').value = password;
      document.getElementById('form-login').submit();
    }
  </script>
</body>
</html>
