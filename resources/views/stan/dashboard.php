<!-- resources/views/stan/dashboard.php - Dashboard Pemilik Stan Sesuai CLASS DIAGRAM, DIAGRAMS.md (1.B), dan APALAH -->

<!-- Top Stan Identity & Metrics -->
<div class="row g-3 mb-4">
  
  <!-- Omset Hari Ini -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Omset Hari Ini</small>
        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">
          <i class="fa-solid fa-rupiah-sign"></i>
        </span>
      </div>
      <div class="fs-2 fw-bold text-success mb-1">Rp <?= number_format($omsetToday, 0, ',', '.') ?></div>
      <div class="text-muted" style="font-size: 11px;">
        Pendapatan kotor penjualan hari ini
      </div>
    </div>
  </div>

  <!-- Pesanan Menunggu Konfirmasi -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Menunggu Konfirmasi</small>
        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2">
          <i class="fa-solid fa-bell"></i>
        </span>
      </div>
      <div class="fs-2 fw-bold text-warning mb-1"><?= $pendingOrders ?> Pesanan</div>
      <div class="d-flex justify-content-between align-items-center" style="font-size: 11px;">
        <span class="text-muted">Butuh konfirmasi segera</span>
        <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=WAITING_ACCEPTANCE') ?>" class="text-warning fw-semibold text-decoration-none">Buka Dapur &rarr;</a>
      </div>
    </div>
  </div>

  <!-- Sedang Dimasak / Siap -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Sedang Dimasak</small>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2">
          <i class="fa-solid fa-fire-burner"></i>
        </span>
      </div>
      <div class="fs-2 fw-bold text-primary mb-1"><?= $inProcessOrders ?> Pesanan</div>
      <div class="text-muted" style="font-size: 11px;">
        Sedang diracik di area masak
      </div>
    </div>
  </div>

  <!-- Rating Rata-rata & Total Menu -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Rating Stan</small>
        <span class="badge bg-warning text-dark rounded-pill px-2">
          <i class="fa-solid fa-star"></i> <?= number_format($stan['rating_rata_rata'] ?? 5.0, 1) ?>
        </span>
      </div>
      <div class="fs-2 fw-bold text-body mb-1"><?= $totalMenu ?> Menu Aktif</div>
      <div class="d-flex justify-content-between align-items-center" style="font-size: 11px;">
        <span class="text-muted">Katalog menu terdaftar</span>
        <a href="<?= url('stan/menu?stan_id=' . $stanId) ?>" class="text-primary fw-semibold text-decoration-none">Kelola Menu &rarr;</a>
      </div>
    </div>
  </div>

</div>

<!-- Quick Banner Status & Kitchen Queue Row -->
<div class="row g-4">
  
  <!-- Left Column: Antrean Pesanan Masuk (Kitchen Display System) -->
  <div class="col-12 col-xl-8">
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
      <div class="card-header bg-transparent border-secondary-subtle py-3 px-3 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="fw-bold mb-0 text-body">
            <i class="fa-solid fa-bell-concierge text-success me-1"></i> Antrean Dapur &amp; Pesanan Masuk
          </h6>
          <small class="text-muted" style="font-size: 11px;">Alur pemrosesan pesanan sesuai Sequence Diagram B di APALAH</small>
        </div>
        <a href="<?= url('stan/pesanan?stan_id=' . $stanId) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" style="font-size: 11px;">
          Buka Kitchen Display Lengkap &rarr;
        </a>
      </div>

      <div class="card-body p-0">
        <?php if (empty($orders)): ?>
          <div class="text-center py-5 text-muted">
            <i class="fa-solid fa-utensils fs-1 mb-2 opacity-50"></i>
            <h6>Belum Ada Pesanan Aktif</h6>
            <p class="small">Pesanan baru yang masuk dari pelanggan akan otomatis muncul di sini.</p>
          </div>
        <?php else: ?>
          <div class="list-group list-group-flush">
            <?php foreach ($orders as $o): ?>
              <div class="list-group-item bg-transparent border-secondary-subtle p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <div>
                    <span class="fw-bold text-body" style="font-size: 13.5px;"><?= htmlspecialchars($o['nomor_pesanan']) ?></span>
                    <span class="text-muted mx-1">•</span>
                    <small class="text-muted"><?= substr($o['tanggal_order'], 11, 5) ?> WIB</small>
                    <span class="badge bg-body-tertiary border text-body ms-2" style="font-size: 11px;">
                      <i class="fa-solid fa-user me-1 text-primary"></i> <?= htmlspecialchars($o['nama_pelanggan'] ?? 'Pelanggan') ?>
                    </span>
                  </div>

                  <div>
                    <?php 
                      $badgeClass = 'bg-secondary';
                      if ($o['status'] === 'WAITING_ACCEPTANCE') $badgeClass = 'bg-warning text-dark';
                      elseif ($o['status'] === 'IN_PROCESS') $badgeClass = 'bg-primary';
                      elseif ($o['status'] === 'READY') $badgeClass = 'bg-info text-dark';
                      elseif ($o['status'] === 'COMPLETED') $badgeClass = 'bg-success';
                    ?>
                    <span class="badge <?= $badgeClass ?> rounded-pill px-2 py-1" style="font-size: 11px;">
                      <?= $o['status'] ?>
                    </span>
                  </div>
                </div>

                <!-- Item Rincian -->
                <div class="mb-2 p-2 rounded-2 bg-body border border-secondary-subtle" style="font-size: 12px;">
                  <?php if (!empty($o['items'])): ?>
                    <?php foreach ($o['items'] as $it): ?>
                      <div class="d-flex justify-content-between align-items-center py-0.5">
                        <span><strong><?= $it['jumlah'] ?>x</strong> <?= htmlspecialchars($it['nama_menu_snapshot']) ?></span>
                        <span class="text-muted">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></span>
                      </div>
                    <?php endforeach; ?>
                  <?php endif; ?>

                  <?php if (!empty($o['catatan_pemesan'])): ?>
                    <div class="mt-1 pt-1 border-top border-secondary-subtle text-warning-emphasis" style="font-size: 11.5px;">
                      <i class="fa-solid fa-note-sticky me-1"></i> <strong>Catatan:</strong> "<?= htmlspecialchars($o['catatan_pemesan']) ?>"
                    </div>
                  <?php endif; ?>
                </div>

                <!-- Aksi State Machine Sequence B -->
                <div class="d-flex justify-content-between align-items-center">
                  <div class="fw-bold text-success" style="font-size: 13px;">
                    Total: Rp <?= number_format($o['subtotal'], 0, ',', '.') ?>
                  </div>

                  <form action="<?= url('stan/pesanan/update') ?>" method="POST" class="d-flex gap-1 m-0">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_order" value="<?= $o['id_order'] ?>">

                    <?php if ($o['status'] === 'WAITING_ACCEPTANCE'): ?>
                      <button type="submit" name="status" value="IN_PROCESS" class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 11.5px;">
                        <i class="fa-solid fa-check me-1"></i> Terima Pesanan (Masak)
                      </button>
                    <?php elseif ($o['status'] === 'IN_PROCESS'): ?>
                      <button type="submit" name="status" value="READY" class="btn btn-sm btn-info text-dark rounded-pill px-3 py-1 fw-semibold" style="font-size: 11.5px;">
                        <i class="fa-solid fa-bell me-1"></i> Siap Diambil / Diantar
                      </button>
                    <?php elseif ($o['status'] === 'READY'): ?>
                      <button type="submit" name="status" value="COMPLETED" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold" style="font-size: 11.5px;">
                        <i class="fa-solid fa-circle-check me-1"></i> Selesaikan Pesanan
                      </button>
                    <?php endif; ?>
                  </form>
                </div>

              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Right Column: Informasi Warung & Ulasan Terbaru -->
  <div class="col-12 col-xl-4">
    
    <!-- Profil Stan Box -->
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
      <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
        <h6 class="fw-bold mb-0 text-body">
          <i class="fa-solid fa-shop text-primary me-1"></i> Informasi Stan Kuliner
        </h6>
        <small class="text-muted" style="font-size: 11px;">Entitas Stan sesuai CLASS DIAGRAM.md</small>
      </div>
      <div class="card-body p-3">
        <div class="text-center mb-3">
          <img src="<?= htmlspecialchars($stan['foto_stan'] ?? 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=300') ?>" alt="<?= htmlspecialchars($stan['nama_stan']) ?>" class="rounded-3 border mb-2 w-100 object-fit-cover" style="height: 120px;">
          <h6 class="fw-bold text-body mb-0"><?= htmlspecialchars($stan['nama_stan']) ?></h6>
          <small class="text-muted"><?= htmlspecialchars($stan['deskripsi'] ?? 'Pujasera Sentra Kuliner') ?></small>
        </div>

        <div class="border-top border-secondary-subtle pt-2" style="font-size: 12px;">
          <div class="d-flex justify-content-between py-1">
            <span class="text-muted">Nomor Lokasi:</span>
            <span class="fw-semibold text-body"><?= htmlspecialchars($stan['nomor_lokasi']) ?></span>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span class="text-muted">Jam Operasional:</span>
            <span class="fw-semibold text-body"><?= htmlspecialchars($stan['jam_buka']) ?> - <?= htmlspecialchars($stan['jam_tutup']) ?> WIB</span>
          </div>
          <div class="d-flex justify-content-between py-1">
            <span class="text-muted">Rekening Pencairan:</span>
            <span class="fw-semibold text-body"><?= htmlspecialchars($stan['nama_bank'] ?? 'BCA') ?> • <?= htmlspecialchars($stan['no_rekening'] ?? '-') ?></span>
          </div>
        </div>

        <div class="mt-3">
          <a href="<?= url('stan/profil?stan_id=' . $stanId) ?>" class="btn btn-sm btn-outline-secondary w-100 rounded-pill" style="font-size: 12px;">
            <i class="fa-solid fa-pen-to-square me-1"></i> Perbarui Info Stan &amp; Rekening
          </a>
        </div>
      </div>
    </div>

    <!-- Ulasan Terbaru Pelanggan (Sequence D) -->
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
      <div class="card-header bg-transparent border-secondary-subtle py-3 px-3 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="fw-bold mb-0 text-body">
            <i class="fa-solid fa-star text-warning me-1"></i> Ulasan Pembeli
          </h6>
          <small class="text-muted" style="font-size: 11px;">Kepuasan pelanggan stan</small>
        </div>
        <a href="<?= url('stan/ulasan?stan_id=' . $stanId) ?>" class="text-primary text-decoration-none fw-semibold" style="font-size: 11px;">Semua &rarr;</a>
      </div>
      <div class="card-body p-3">
        <?php if (empty($ulasans)): ?>
          <p class="text-muted small text-center my-3">Belum ada ulasan untuk stan ini.</p>
        <?php else: ?>
          <?php foreach ($ulasans as $ul): ?>
            <div class="mb-2 pb-2 border-bottom border-secondary-subtle">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="fw-semibold text-body" style="font-size: 12px;"><?= htmlspecialchars($ul['nama_pelanggan'] ?? 'Pelanggan') ?></span>
                <div class="text-warning" style="font-size: 10px;">
                  <?php for($b=1;$b<=5;$b++): ?>
                    <i class="fa-solid fa-star <?= $b <= $ul['rating'] ? 'text-warning' : 'text-secondary opacity-50' ?>"></i>
                  <?php endfor; ?>
                </div>
              </div>
              <p class="text-muted mb-0" style="font-size: 11.5px; font-style: italic;">
                "<?= htmlspecialchars($ul['komentar']) ?>"
              </p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div>
