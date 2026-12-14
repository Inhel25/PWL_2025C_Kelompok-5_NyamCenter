<!-- resources/views/stan/pesanan.php - Kitchen Display & Pemrosesan Pesanan (Sequence Diagram B di APALAH) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-bell-concierge text-success me-2"></i> Kitchen Display &amp; Pemrosesan Pesanan
    </h5>
    <p class="text-muted small mb-0">
      Implementasi Sequence Diagram B: Terima Pesanan &rarr; Masak (IN_PROCESS) &rarr; Siap (READY) &rarr; Selesai (COMPLETED).
    </p>
  </div>
  <div>
    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="window.location.reload()">
      <i class="fa-solid fa-rotate me-1"></i> Refresh Pesanan
    </button>
  </div>
</div>

<!-- Filter Tabs Pesanan Berdasarkan Status Machine (CLASS DIAGRAM StatusPesanan) -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
  <div class="card-body p-3">
    <div class="d-flex gap-2 flex-wrap">
      <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=ALL') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= $activeFilter === 'ALL' ? 'active' : '' ?>">
        Semua Pesanan
      </a>
      <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=WAITING_ACCEPTANCE') ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 <?= $activeFilter === 'WAITING_ACCEPTANCE' ? 'active' : '' ?>">
        <i class="fa-solid fa-clock me-1"></i> Menunggu Konfirmasi
      </a>
      <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=IN_PROCESS') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 <?= $activeFilter === 'IN_PROCESS' ? 'active' : '' ?>">
        <i class="fa-solid fa-fire-burner me-1"></i> Sedang Dimasak
      </a>
      <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=READY') ?>" class="btn btn-sm btn-outline-info rounded-pill px-3 <?= $activeFilter === 'READY' ? 'active' : '' ?>">
        <i class="fa-solid fa-bell me-1"></i> Siap Diambil / Diantar
      </a>
      <a href="<?= url('stan/pesanan?stan_id=' . $stanId . '&filter=COMPLETED') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 <?= $activeFilter === 'COMPLETED' ? 'active' : '' ?>">
        <i class="fa-solid fa-circle-check me-1"></i> Selesai
      </a>
    </div>
  </div>
</div>

<!-- List of Order Cards -->
<div class="row g-3">
  <?php if (empty($orders)): ?>
    <div class="col-12">
      <div class="card border-secondary-subtle bg-body-tertiary shadow-sm text-center py-5">
        <div class="card-body">
          <i class="fa-solid fa-clipboard-check text-muted fs-1 mb-2 opacity-50"></i>
          <h6 class="fw-bold text-body">Tidak Ada Pesanan</h6>
          <p class="text-muted small mb-0">Tidak ada pesanan pada kategori filter ini saat ini.</p>
        </div>
      </div>
    </div>
  <?php else: ?>
    <?php foreach ($orders as $o): ?>
      <div class="col-12 col-lg-6 col-xl-4">
        <div class="card border-secondary-subtle bg-body-tertiary shadow-sm h-100 d-flex flex-column">
          
          <!-- Card Header: Order No & Status Badge -->
          <div class="card-header bg-transparent border-secondary-subtle py-3 px-3 d-flex justify-content-between align-items-center">
            <div>
              <span class="fw-bold text-body" style="font-size: 13.5px;"><?= htmlspecialchars($o['nomor_pesanan']) ?></span>
              <div class="text-muted" style="font-size: 11px;">
                <i class="fa-solid fa-clock me-1"></i> <?= substr($o['tanggal_order'], 11, 5) ?> WIB
              </div>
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

          <!-- Card Body: Customer Info & Items List -->
          <div class="card-body p-3 flex-grow-1">
            <div class="d-flex align-items-center gap-2 mb-2 pb-2 border-bottom border-secondary-subtle" style="font-size: 12px;">
              <div class="rounded-circle bg-secondary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 11px;">
                <i class="fa-solid fa-user"></i>
              </div>
              <div>
                <div class="fw-semibold text-body"><?= htmlspecialchars($o['nama_pelanggan'] ?? 'Pelanggan') ?></div>
                <small class="text-muted"><?= htmlspecialchars($o['alamat_pengantaran'] ?? 'Meja Pelanggan') ?></small>
              </div>
            </div>

            <!-- Items -->
            <div class="mb-3">
              <small class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Daftar Pesanan:</small>
              <div class="mt-1 d-flex flex-column gap-1">
                <?php if (!empty($o['items'])): ?>
                  <?php foreach ($o['items'] as $it): ?>
                    <div class="p-2 rounded bg-body border border-secondary-subtle d-flex justify-content-between align-items-start" style="font-size: 12px;">
                      <div>
                        <strong><?= $it['jumlah'] ?>x</strong> <?= htmlspecialchars($it['nama_menu_snapshot']) ?>
                        <?php if (!empty($it['catatan'])): ?>
                          <div class="text-warning-emphasis small"><i class="fa-solid fa-comment-dots me-1"></i> <?= htmlspecialchars($it['catatan']) ?></div>
                        <?php endif; ?>
                      </div>
                      <span class="text-body fw-semibold">Rp <?= number_format($it['subtotal'], 0, ',', '.') ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>

            <!-- Catatan Pemesan Keseluruhan -->
            <?php if (!empty($o['catatan_pemesan'])): ?>
              <div class="alert alert-warning py-1 px-2 mb-0" style="font-size: 11.5px;">
                <i class="fa-solid fa-note-sticky me-1"></i> <strong>Instruksi Dapur:</strong> <?= htmlspecialchars($o['catatan_pemesan']) ?>
              </div>
            <?php endif; ?>

          </div>

          <!-- Card Footer: Total Price & Interactive Action Flow -->
          <div class="card-footer bg-transparent border-secondary-subtle p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted" style="font-size: 12px;">Total Pendapatan Stan:</span>
              <span class="fw-bold text-success fs-5">Rp <?= number_format($o['subtotal'], 0, ',', '.') ?></span>
            </div>

            <!-- Step Sequence Workflow Action Buttons -->
            <form action="<?= url('stan/pesanan/update') ?>" method="POST" class="d-grid gap-2">
              <?= csrf_field() ?>
              <input type="hidden" name="id_order" value="<?= $o['id_order'] ?>">

              <!-- 1. State: WAITING_ACCEPTANCE -> Terima Pesanan & Mulai Masak (IN_PROCESS) -->
              <?php if ($o['status'] === 'WAITING_ACCEPTANCE'): ?>
                <button type="submit" name="status" value="IN_PROCESS" class="btn btn-primary rounded-pill w-100 fw-semibold" style="font-size: 12.5px;">
                  <i class="fa-solid fa-check me-1"></i> Terima Pesanan &amp; Mulai Masak
                </button>

              <!-- 2. State: IN_PROCESS -> Siap Diambil (READY) -->
              <?php elseif ($o['status'] === 'IN_PROCESS'): ?>
                <button type="submit" name="status" value="READY" class="btn btn-info text-dark rounded-pill w-100 fw-semibold" style="font-size: 12.5px;">
                  <i class="fa-solid fa-bell me-1"></i> Masakan Siap Diambil / Diantar
                </button>

              <!-- 3. State: READY -> Selesai (COMPLETED) -->
              <?php elseif ($o['status'] === 'READY'): ?>
                <button type="submit" name="status" value="COMPLETED" class="btn btn-success rounded-pill w-100 fw-semibold" style="font-size: 12.5px;">
                  <i class="fa-solid fa-circle-check me-1"></i> Konfirmasi Pesanan Selesai
                </button>

              <!-- 4. Selesai -->
              <?php elseif ($o['status'] === 'COMPLETED'): ?>
                <button type="button" class="btn btn-sm btn-outline-success rounded-pill w-100 disabled" style="font-size: 12px;">
                  <i class="fa-solid fa-check-double me-1"></i> Transaksi Telah Selesai
                </button>
              <?php endif; ?>
            </form>

          </div>

        </div>
      </div>

    <?php endforeach; ?>
  <?php endif; ?>
</div>
