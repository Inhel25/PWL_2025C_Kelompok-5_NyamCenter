<!-- resources/views/admin/dashboard.php - Compact Single-Screen Dashboard Sesuai CLASS DIAGRAM & Diagram 1.C -->

<!-- Top Stats Grid (Compact Row) -->
<div class="row g-2 mb-2 flex-shrink-0">
  
  <!-- Total Stan -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card py-2 px-3">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Kemitraan Stan</small>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-1.5 py-0.5" style="font-size: 10px;">
          <i class="fa-solid fa-store"></i>
        </span>
      </div>
      <div class="d-flex align-items-baseline gap-2 mb-0.5">
        <span class="fs-4 fw-bold text-body lh-1"><?= $totalStan ?> Stan</span>
        <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0.5" style="font-size: 9.5px;">
          <?= $stanAktif ?> Aktif
        </span>
      </div>
      <div class="d-flex gap-2 text-muted" style="font-size: 10px;">
        <?php if ($stanPending > 0): ?>
          <span class="text-warning fw-semibold"><i class="fa-solid fa-clock"></i> <?= $stanPending ?> Pending</span>
        <?php endif; ?>
        <?php if ($stanSuspended > 0): ?>
          <span class="text-danger"><i class="fa-solid fa-ban"></i> <?= $stanSuspended ?> Suspend</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Total Transaksi -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card py-2 px-3">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Total Transaksi</small>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-1.5 py-0.5" style="font-size: 10px;">
          <i class="fa-solid fa-receipt"></i>
        </span>
      </div>
      <div class="fs-4 fw-bold text-body lh-1 mb-0.5"><?= $totalTransaksi ?> Pesanan</div>
      <div class="text-muted text-truncate" style="font-size: 10px;">
        Tercatat di sistem pujasera
      </div>
    </div>
  </div>

  <!-- Total Omset Platform -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card py-2 px-3">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Total Omset Pujasera</small>
        <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-1.5 py-0.5" style="font-size: 10px;">
          <i class="fa-solid fa-money-bill-wave"></i>
        </span>
      </div>
      <div class="fs-4 fw-bold text-body lh-1 mb-0.5">Rp <?= number_format($totalOmset, 0, ',', '.') ?></div>
      <div class="text-muted text-truncate" style="font-size: 10px;">
        Akumulasi transaksi stan
      </div>
    </div>
  </div>

  <!-- Fee Platform Layanan -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card py-2 px-3">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Fee Platform (Pendapatan)</small>
        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-1.5 py-0.5" style="font-size: 10px;">
          <i class="fa-solid fa-hand-holding-dollar"></i>
        </span>
      </div>
      <div class="d-flex align-items-baseline justify-content-between mb-0.5">
        <span class="fs-4 fw-bold text-warning lh-1">Rp <?= number_format($totalBiayaLayanan, 0, ',', '.') ?></span>
        <a href="<?= url('admin/transaksi') ?>" class="text-primary text-decoration-none fw-semibold" style="font-size: 10px;">Ubah Tarif &rarr;</a>
      </div>
      <div class="text-muted" style="font-size: 10px;">
        Tarif: Rp <?= number_format($biayaLayanan, 0, ',', '.') ?> / transaksi
      </div>
    </div>
  </div>

</div>

<!-- Sleek Inline Banner for Pending Verification (saves ~100px vertical space!) -->
<?php 
  $pendingList = array_filter($stans, fn($s) => $s['status'] === 'PENDING');
?>
<?php if (!empty($pendingList)): ?>
  <?php $firstPending = reset($pendingList); ?>
  <div class="alert alert-warning py-1.5 px-3 mb-2 flex-shrink-0 d-flex justify-content-between align-items-center rounded-3 border-warning shadow-sm" style="font-size: 11.5px;">
    <div class="d-flex align-items-center gap-2 text-truncate">
      <i class="fa-solid fa-triangle-exclamation text-warning fs-6"></i>
      <span class="text-truncate">
        <strong><?= count($pendingList) ?> Stan Menunggu Verifikasi:</strong> 
        #<?= $firstPending['id_stan'] ?> <?= htmlspecialchars($firstPending['nama_stan']) ?> (<?= htmlspecialchars($firstPending['nomor_lokasi']) ?>)
      </span>
    </div>
    <div class="d-flex gap-1.5 flex-shrink-0">
      <a href="<?= url('admin/stan/verifikasi/' . $firstPending['id_stan']) ?>" class="btn btn-sm btn-success rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 11px;">
        <i class="fa-solid fa-circle-check me-1"></i> Setujui &amp; Verifikasi
      </a>
      <a href="<?= url('admin/stan') ?>" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 11px;">
        Buka Stan &rarr;
      </a>
    </div>
  </div>
<?php endif; ?>

<!-- Main 2-Column Split (Flex Grow to Fill 100% Remaining Screen Height) -->
<div class="row g-2 flex-grow-1 min-vh-0 overflow-hidden mb-0" style="flex: 1; min-height: 0;">
  
  <!-- Left Column: Transaksi Pesanan Terkini (Table with Internal Scroll) -->
  <div class="col-12 col-xl-8 h-100 d-flex flex-column min-vh-0">
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm h-100 d-flex flex-column overflow-hidden">
      
      <!-- Card Header -->
      <div class="card-header bg-transparent border-secondary-subtle py-1.5 px-3 d-flex justify-content-between align-items-center flex-shrink-0">
        <div class="d-flex align-items-center gap-2">
          <i class="fa-solid fa-bolt text-warning" style="font-size: 12px;"></i>
          <span class="fw-bold text-body" style="font-size: 12.5px;">Transaksi Pesanan Terkini</span>
          <small class="text-muted d-none d-md-inline" style="font-size: 10.5px;">(Aktivitas real-time lintas stan)</small>
        </div>
        <a href="<?= url('admin/transaksi') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0 fw-semibold" style="font-size: 10.5px;">
          Lihat Semua Transaksi &rarr;
        </a>
      </div>

      <!-- Card Body: Scrollable Table Container -->
      <div class="card-body p-0 flex-grow-1 overflow-y-auto">
        <table class="table table-custom align-middle mb-0">
          <thead class="sticky-top bg-body-tertiary">
            <tr>
              <th style="padding: 6px 10px;">No Pesanan</th>
              <th style="padding: 6px 10px;">Stan</th>
              <th style="padding: 6px 10px;">Pelanggan</th>
              <th style="padding: 6px 10px;">Total</th>
              <th style="padding: 6px 10px;">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($orders)): ?>
              <tr>
                <td colspan="5" class="text-center py-3 text-muted" style="font-size: 11px;">Belum ada data transaksi.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td style="padding: 6px 10px;">
                    <div class="fw-semibold text-body" style="font-size: 11.5px;"><?= htmlspecialchars($o['nomor_pesanan']) ?></div>
                    <small class="text-muted" style="font-size: 9.5px;"><?= substr($o['tanggal_order'], 11, 5) ?> WIB</small>
                  </td>
                  <td style="padding: 6px 10px;">
                    <div class="fw-semibold text-truncate" style="max-width: 150px; font-size: 11.5px;"><?= htmlspecialchars($o['nama_stan']) ?></div>
                  </td>
                  <td style="padding: 6px 10px;">
                    <span class="text-body" style="font-size: 11.5px;"><?= htmlspecialchars($o['nama_pelanggan'] ?? 'Pelanggan') ?></span>
                  </td>
                  <td style="padding: 6px 10px;">
                    <div class="fw-bold text-primary" style="font-size: 11.5px;">Rp <?= number_format($o['total_bayar'], 0, ',', '.') ?></div>
                    <small class="text-muted" style="font-size: 9px;">Fee: Rp <?= number_format($o['biaya_layanan'], 0, ',', '.') ?></small>
                  </td>
                  <td style="padding: 6px 10px;">
                    <?php 
                      $badgeClass = 'bg-secondary';
                      if ($o['status'] === 'WAITING_ACCEPTANCE') $badgeClass = 'bg-warning text-dark';
                      elseif ($o['status'] === 'IN_PROCESS') $badgeClass = 'bg-primary';
                      elseif ($o['status'] === 'READY') $badgeClass = 'bg-info text-dark';
                      elseif ($o['status'] === 'COMPLETED') $badgeClass = 'bg-success';
                    ?>
                    <span class="badge <?= $badgeClass ?> rounded-pill px-1.5 py-0.5" style="font-size: 9.5px;">
                      <?= $o['status'] ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <!-- Right Column: Quick Modules & Entitas Pengguna -->
  <div class="col-12 col-xl-4 h-100 d-flex flex-column gap-2 min-vh-0">
    
    <!-- Modul Pintasan Admin (Compact 2x2 Grid) -->
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm flex-shrink-0">
      <div class="card-header bg-transparent border-secondary-subtle py-1.5 px-3">
        <div class="fw-bold text-body" style="font-size: 12px;">
          <i class="fa-solid fa-cubes text-primary me-1"></i> Modul Sistem Administrator
        </div>
      </div>
      <div class="card-body p-2">
        <div class="row g-1.5">
          <div class="col-6">
            <a href="<?= url('admin/stan') ?>" class="btn btn-outline-secondary w-100 text-start p-1.5 rounded-2 d-flex align-items-center gap-1.5 text-decoration-none">
              <span class="badge bg-warning text-dark p-1.5 rounded-2"><i class="fa-solid fa-store" style="font-size: 11px;"></i></span>
              <div class="text-truncate">
                <div class="fw-semibold text-body text-truncate" style="font-size: 11px;">Kelola Stan</div>
                <small class="text-muted d-block text-truncate" style="font-size: 9px;">Verifikasi &amp; suspend</small>
              </div>
            </a>
          </div>

          <div class="col-6">
            <a href="<?= url('admin/pengguna') ?>" class="btn btn-outline-secondary w-100 text-start p-1.5 rounded-2 d-flex align-items-center gap-1.5 text-decoration-none">
              <span class="badge bg-info text-dark p-1.5 rounded-2"><i class="fa-solid fa-users" style="font-size: 11px;"></i></span>
              <div class="text-truncate">
                <div class="fw-semibold text-body text-truncate" style="font-size: 11px;">Kelola User</div>
                <small class="text-muted d-block text-truncate" style="font-size: 9px;">Hak akses &amp; akun</small>
              </div>
            </a>
          </div>

          <div class="col-6">
            <a href="<?= url('admin/transaksi') ?>" class="btn btn-outline-secondary w-100 text-start p-1.5 rounded-2 d-flex align-items-center gap-1.5 text-decoration-none">
              <span class="badge bg-success p-1.5 rounded-2"><i class="fa-solid fa-receipt" style="font-size: 11px;"></i></span>
              <div class="text-truncate">
                <div class="fw-semibold text-body text-truncate" style="font-size: 11px;">Transaksi &amp; Fee</div>
                <small class="text-muted d-block text-truncate" style="font-size: 9px;">Pantau kas &amp; fee</small>
              </div>
            </a>
          </div>

          <div class="col-6">
            <a href="<?= url('admin/laporan') ?>" class="btn btn-outline-secondary w-100 text-start p-1.5 rounded-2 d-flex align-items-center gap-1.5 text-decoration-none">
              <span class="badge bg-primary p-1.5 rounded-2"><i class="fa-solid fa-chart-line" style="font-size: 11px;"></i></span>
              <div class="text-truncate">
                <div class="fw-semibold text-body text-truncate" style="font-size: 11px;">Laporan Penjualan</div>
                <small class="text-muted d-block text-truncate" style="font-size: 9px;">PDF &amp; file Excel</small>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Distribusi Entitas Pengguna (Compact Card, fills rest of right column) -->
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm flex-grow-1 d-flex flex-column overflow-hidden">
      <div class="card-header bg-transparent border-secondary-subtle py-1.5 px-3 flex-shrink-0">
        <div class="fw-bold text-body" style="font-size: 12px;">
          <i class="fa-solid fa-address-book text-info me-1"></i> Distribusi Entitas Pengguna
        </div>
      </div>
      <div class="card-body p-2.5 d-flex flex-column justify-content-around flex-grow-1">
        <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-secondary-subtle">
          <span class="text-body" style="font-size: 11.5px;"><i class="fa-solid fa-user-shield text-warning me-1.5"></i> Administrator</span>
          <span class="badge bg-warning text-dark rounded-pill px-2 py-0.5" style="font-size: 10px;">1 User</span>
        </div>
        <div class="d-flex justify-content-between align-items-center py-1 border-bottom border-secondary-subtle">
          <span class="text-body" style="font-size: 11.5px;"><i class="fa-solid fa-user-tie text-success me-1.5"></i> Pemilik Stan (Tenant)</span>
          <span class="badge bg-success rounded-pill px-2 py-0.5" style="font-size: 10px;"><?= $totalPemilikStan ?> User</span>
        </div>
        <div class="d-flex justify-content-between align-items-center py-1">
          <span class="text-body" style="font-size: 11.5px;"><i class="fa-solid fa-user text-primary me-1.5"></i> Pelanggan (Customer)</span>
          <span class="badge bg-primary rounded-pill px-2 py-0.5" style="font-size: 10px;"><?= $totalPelanggan ?> User</span>
        </div>
      </div>
    </div>

  </div>

</div>
