<!-- resources/views/admin/transaksi.php - Monitoring Transaksi & Fee Layanan (Diagram 1.C & CLASS DIAGRAM Admin) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-receipt text-success me-2"></i> Monitoring Transaksi &amp; Biaya Layanan
    </h5>
    <p class="text-muted small mb-0">
      Pantau seluruh alur transaksi pesanan real-time pujasera dan konfigurasi nominal biaya layanan platform.
    </p>
  </div>
  <button class="btn btn-sm btn-warning rounded-pill px-3 fw-semibold text-dark" data-ui-toggle="modal" data-ui-target="#modalAturFee">
    <i class="fa-solid fa-sliders me-1"></i> Konfigurasi Biaya Layanan
  </button>
</div>

<!-- Fee Settings & Metrics Cards -->
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-muted fw-bold" style="font-size: 11px;">BIAYA LAYANAN SAAT INI</small>
        <span class="badge bg-warning text-dark"><i class="fa-solid fa-tag"></i> Platform Fee</span>
      </div>
      <div class="fs-3 fw-bold text-warning mb-1">Rp <?= number_format($biayaLayanan, 0, ',', '.') ?></div>
      <small class="text-muted" style="font-size: 11px;">Dikenakan ke pelanggan per setiap transaksi</small>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-muted fw-bold" style="font-size: 11px;">TOTAL FEE TERKUMPUL</small>
        <span class="badge bg-success"><i class="fa-solid fa-coins"></i> Pendapatan</span>
      </div>
      <div class="fs-3 fw-bold text-success mb-1">Rp <?= number_format($rekap['total_biaya_layanan'] ?? 0, 0, ',', '.') ?></div>
      <small class="text-muted" style="font-size: 11px;">Akumulasi kas pemeliharaan sistem pujasera</small>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="stat-card">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <small class="text-muted fw-bold" style="font-size: 11px;">PERPUTARAN OMSET STAN</small>
        <span class="badge bg-info text-dark"><i class="fa-solid fa-chart-pie"></i> Mitra Stan</span>
      </div>
      <div class="fs-3 fw-bold text-info mb-1">Rp <?= number_format($rekap['total_pendapatan_stan'] ?? 0, 0, ',', '.') ?></div>
      <small class="text-muted" style="font-size: 11px;">Pendapatan kotor stan sebelum komisi</small>
    </div>
  </div>
</div>

<!-- Table Card Transaksi Real-time -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
  <div class="card-header bg-transparent border-secondary-subtle py-3 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h6 class="fw-bold mb-0 text-body">
        <i class="fa-solid fa-list-check me-1 text-primary"></i> Log Transaksi Pesanan Real-Time
      </h6>
      <small class="text-muted" style="font-size: 11px;">Rekap rincian nota pesanan, metode bayar, dan biaya layanan</small>
    </div>
    
    <div style="min-width: 240px;">
      <input type="text" id="trx-search" class="form-control form-control-sm rounded-pill bg-body border shadow-none" placeholder="Cari no order, stan, pemesan...">
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0" id="trx-table">
        <thead>
          <tr>
            <th>No Pesanan</th>
            <th>Waktu</th>
            <th>Stan Kuliner</th>
            <th>Pelanggan</th>
            <th>Rincian Item</th>
            <th>Subtotal</th>
            <th>Biaya Layanan</th>
            <th>Total Bayar</th>
            <th>Metode &amp; Status</th>
            <th>Status Order</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($orders)): ?>
            <tr>
              <td colspan="10" class="text-center py-4 text-muted">Belum ada riwayat transaksi.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td>
                  <span class="fw-bold text-body" style="font-size: 12px;"><?= htmlspecialchars($o['nomor_pesanan']) ?></span>
                </td>
                <td>
                  <small class="text-muted" style="font-size: 11px;"><?= substr($o['tanggal_order'], 0, 16) ?></small>
                </td>
                <td>
                  <div class="fw-semibold text-truncate text-body" style="max-width: 140px; font-size: 12px;"><?= htmlspecialchars($o['nama_stan']) ?></div>
                  <small class="text-muted" style="font-size: 10px;"><?= htmlspecialchars($o['nomor_lokasi']) ?></small>
                </td>
                <td>
                  <span class="text-body" style="font-size: 12px;"><?= htmlspecialchars($o['nama_pelanggan'] ?? 'Pelanggan') ?></span>
                </td>
                <td>
                  <div style="font-size: 11px; max-width: 200px;">
                    <?php if (!empty($o['items'])): ?>
                      <?php foreach ($o['items'] as $it): ?>
                        <div class="text-truncate">• <?= $it['jumlah'] ?>x <?= htmlspecialchars($it['nama_menu_snapshot']) ?></div>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </div>
                </td>
                <td>
                  <span class="text-body" style="font-size: 12px;">Rp <?= number_format($o['subtotal'], 0, ',', '.') ?></span>
                </td>
                <td>
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">
                    Rp <?= number_format($o['biaya_layanan'], 0, ',', '.') ?>
                  </span>
                </td>
                <td>
                  <span class="fw-bold text-primary" style="font-size: 12.5px;">Rp <?= number_format($o['total_bayar'], 0, ',', '.') ?></span>
                </td>
                <td>
                  <span class="badge bg-body-tertiary border text-body" style="font-size: 10px;"><?= $o['metode_pembayaran'] ?? 'QRIS' ?></span>
                  <div class="text-success fw-bold" style="font-size: 10px;"><i class="fa-solid fa-check"></i> <?= $o['status_pembayaran'] ?? 'SUCCESS' ?></div>
                </td>
                <td>
                  <?php 
                    $badgeClass = 'bg-secondary';
                    if ($o['status'] === 'WAITING_ACCEPTANCE') $badgeClass = 'bg-warning text-dark';
                    elseif ($o['status'] === 'IN_PROCESS') $badgeClass = 'bg-primary';
                    elseif ($o['status'] === 'READY') $badgeClass = 'bg-info text-dark';
                    elseif ($o['status'] === 'COMPLETED') $badgeClass = 'bg-success';
                  ?>
                  <span class="badge <?= $badgeClass ?> rounded-pill px-2 py-1" style="font-size: 10px;">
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

<!-- Modal Konfigurasi Biaya Layanan (CLASS DIAGRAM Admin +aturBiayaLayanan) -->
<div class="modal fade" id="modalAturFee" tabindex="-1" aria-labelledby="modalAturFeeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-secondary-subtle bg-body">
      <form action="<?= url('admin/transaksi/fee') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="modal-header border-secondary-subtle">
          <h6 class="modal-title fw-bold" id="modalAturFeeLabel">
            <i class="fa-solid fa-sliders text-warning me-2"></i> Atur Biaya Layanan Platform
          </h6>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="text-muted small">
            Biaya layanan platform (Platform Service Fee) adalah biaya administrasi sistem yang dibebankan kepada pelanggan per setiap nomor pesanan/transaksi.
          </p>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Nominal Biaya Layanan (Rupiah)</label>
            <div class="input-group">
              <span class="input-group-text bg-body-tertiary border">Rp</span>
              <input type="number" name="biaya_layanan" class="form-control bg-body-tertiary border" required value="<?= (int)$biayaLayanan ?>" min="0" step="500">
            </div>
            <small class="text-muted" style="font-size: 11px;">Rekomendasi standar pujasera: Rp 1.000 s/d Rp 3.000</small>
          </div>

          <div class="p-2 rounded-3 bg-body-tertiary border" style="font-size: 11.5px;">
            <i class="fa-solid fa-circle-info text-primary me-1"></i>
            Perubahan nominal akan langsung berlaku pada seluruh kalkulasi pesanan checkout baru.
          </div>
        </div>
        <div class="modal-footer border-secondary-subtle">
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-ui-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-warning text-dark rounded-pill px-4 fw-semibold">Simpan Biaya Layanan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.getElementById('trx-search')?.addEventListener('input', function(e) {
    const q = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#trx-table tbody tr');
    rows.forEach(r => {
      r.style.display = (!q || r.innerText.toLowerCase().includes(q)) ? '' : 'none';
    });
  });
</script>
