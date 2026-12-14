<!-- resources/views/admin/laporan.php - Modul Laporan Penjualan (Diagram 1.C & CLASS DIAGRAM Laporan Entity) -->

<!-- Print-Only Header (Hanya muncul saat cetak PDF / Print) -->
<div class="d-none d-print-block text-center pb-3 mb-4 border-bottom">
  <h4 class="fw-bold mb-1">NYAMCENTER SENTRA KULINER PUJASERA</h4>
  <p class="mb-1" style="font-size: 12px;">Laporan Rekapitulasi Penjualan &amp; Pendapatan Platform</p>
  <small class="text-muted">Periode: <?= htmlspecialchars($periode_mulai) ?> s/d <?= htmlspecialchars($periode_selesai) ?> | Dicetak pada: <?= date('d F Y, H:i') ?> WIB</small>
</div>

<!-- Header Controls (Disembunyikan saat print) -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 d-print-none">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i> Laporan Penjualan &amp; Platform
    </h5>
    <p class="text-muted small mb-0">
      Kompilasi laporan keuangan transaksi, omset stan kuliner, fee platform, dan rekapitulasi performa.
    </p>
  </div>
  <div class="d-flex gap-2">
    <!-- Export PDF / Cetak -->
    <button class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold" onclick="window.print()">
      <i class="fa-solid fa-file-pdf me-1"></i> Cetak / Export PDF
    </button>
    <!-- Export Excel / CSV -->
    <button class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" id="btn-export-csv">
      <i class="fa-solid fa-file-excel me-1"></i> Export Excel (CSV)
    </button>
  </div>
</div>

<!-- Filter Periode Form (CLASS DIAGRAM: Laporan periode_mulai, periode_selesai) -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4 d-print-none">
  <div class="card-body p-3">
    <form method="GET" action="<?= url('admin/laporan') ?>" class="row g-2 align-items-end">
      <div class="col-12 col-sm-4">
        <label class="form-label small fw-semibold text-muted mb-1">Periode Mulai (Tanggal Awal)</label>
        <input type="date" name="periode_mulai" class="form-control form-control-sm bg-body border" value="<?= htmlspecialchars($periode_mulai) ?>">
      </div>
      <div class="col-12 col-sm-4">
        <label class="form-label small fw-semibold text-muted mb-1">Periode Selesai (Tanggal Akhir)</label>
        <input type="date" name="periode_selesai" class="form-control form-control-sm bg-body border" value="<?= htmlspecialchars($periode_selesai) ?>">
      </div>
      <div class="col-12 col-sm-4 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 flex-grow-1 fw-semibold">
          <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
        </button>
        <a href="<?= url('admin/laporan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Reset filter">
          <i class="fa-solid fa-rotate-left"></i>
        </a>
      </div>
    </form>
  </div>
</div>

<!-- KPI Summary Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <small class="text-muted fw-bold" style="font-size: 11px;">TOTAL TRANSAKSI</small>
      <div class="fs-3 fw-bold text-body mt-1"><?= count($filteredOrders) ?> Pesanan</div>
      <small class="text-muted" style="font-size: 11px;">Dalam periode terpilih</small>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <small class="text-muted fw-bold" style="font-size: 11px;">TOTAL OMSET KOTOR</small>
      <div class="fs-3 fw-bold text-primary mt-1">
        Rp <?= number_format(array_sum(array_column($filteredOrders, 'total_bayar')), 0, ',', '.') ?>
      </div>
      <small class="text-muted" style="font-size: 11px;">Termasuk biaya layanan</small>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <small class="text-muted fw-bold" style="font-size: 11px;">BIAYA LAYANAN PLATFORM</small>
      <div class="fs-3 fw-bold text-warning mt-1">
        Rp <?= number_format(array_sum(array_column($filteredOrders, 'biaya_layanan')), 0, ',', '.') ?>
      </div>
      <small class="text-muted" style="font-size: 11px;">Pendapatan bersih pengelola</small>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <small class="text-muted fw-bold" style="font-size: 11px;">PENDAPATAN MITRA STAN</small>
      <div class="fs-3 fw-bold text-success mt-1">
        Rp <?= number_format(array_sum(array_column($filteredOrders, 'subtotal')), 0, ',', '.') ?>
      </div>
      <small class="text-muted" style="font-size: 11px;">Siap dicairkan ke stan</small>
    </div>
  </div>
</div>

<!-- Rekapitulasi Per Stan Kuliner -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
  <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
    <h6 class="fw-bold mb-0 text-body">
      <i class="fa-solid fa-chart-column text-primary me-2"></i> Rekapitulasi Penjualan Per Stan Kuliner
    </h6>
    <small class="text-muted" style="font-size: 11px;">Performa omset dan kontribusi masing-masing tenant pujasera</small>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0" id="table-rekap-stan">
        <thead>
          <tr>
            <th>Stan Kuliner</th>
            <th>Lokasi Booth</th>
            <th class="text-center">Jumlah Transaksi</th>
            <th>Omset Penjualan</th>
            <th>Kontribusi Fee Platform</th>
            <th class="text-end">Pencairan Mitra</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rekapStan as $rs): ?>
            <tr>
              <td class="fw-bold text-body"><?= htmlspecialchars($rs['nama_stan']) ?></td>
              <td><span class="badge bg-body-tertiary border text-body"><?= htmlspecialchars($rs['nomor_lokasi']) ?></span></td>
              <td class="text-center fw-semibold"><?= $rs['total_trx'] ?> pesanan</td>
              <td class="fw-semibold text-primary">Rp <?= number_format($rs['total_omset'], 0, ',', '.') ?></td>
              <td class="text-warning">Rp <?= number_format($rs['share_fee'], 0, ',', '.') ?></td>
              <td class="text-end fw-bold text-success">Rp <?= number_format($rs['total_omset'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Detail Semua Transaksi dalam Periode -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
  <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
    <h6 class="fw-bold mb-0 text-body">
      <i class="fa-solid fa-list text-info me-2"></i> Rincian Seluruh Transaksi Periode Ini
    </h6>
    <small class="text-muted" style="font-size: 11px;">Daftar transaksi valid yang diperhitungkan ke dalam laporan</small>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0" id="table-detail-trx">
        <thead>
          <tr>
            <th>No Pesanan</th>
            <th>Tanggal Order</th>
            <th>Stan Tujuan</th>
            <th>Pelanggan</th>
            <th>Subtotal</th>
            <th>Fee Platform</th>
            <th>Total Bayar</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($filteredOrders)): ?>
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">Tidak ada transaksi pada periode yang dipilih.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($filteredOrders as $fo): ?>
              <tr>
                <td class="fw-semibold text-body"><?= htmlspecialchars($fo['nomor_pesanan']) ?></td>
                <td><small class="text-muted"><?= htmlspecialchars($fo['tanggal_order']) ?></small></td>
                <td><?= htmlspecialchars($fo['nama_stan']) ?></td>
                <td><?= htmlspecialchars($fo['nama_pelanggan'] ?? 'Pelanggan') ?></td>
                <td>Rp <?= number_format($fo['subtotal'], 0, ',', '.') ?></td>
                <td class="text-warning">Rp <?= number_format($fo['biaya_layanan'], 0, ',', '.') ?></td>
                <td class="fw-bold text-primary">Rp <?= number_format($fo['total_bayar'], 0, ',', '.') ?></td>
                <td>
                  <span class="badge bg-secondary rounded-pill"><?= $fo['status'] ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  // CSV Export Engine
  document.getElementById('btn-export-csv')?.addEventListener('click', () => {
    const table = document.getElementById('table-detail-trx');
    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
      const cols = row.querySelectorAll('th, td');
      let rowData = [];
      cols.forEach(col => {
        let text = col.innerText.replace(/"/g, '""').trim();
        rowData.push('"' + text + '"');
      });
      csv.push(rowData.join(','));
    });

    const csvContent = 'data:text/csv;charset=utf-8,\uFEFF' + encodeURIComponent(csv.join('\n'));
    const link = document.createElement('a');
    link.setAttribute('href', csvContent);
    link.setAttribute('download', 'Laporan_NyamCenter_' + '<?= $periode_mulai ?>_sd_<?= $periode_selesai ?>' + '.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  });
</script>
