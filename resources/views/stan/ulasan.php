<!-- resources/views/stan/ulasan.php - Rating & Ulasan Pembeli (Sequence Diagram D di APALAH) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-star text-warning me-2"></i> Ulasan &amp; Kepuasan Pelanggan Stan
    </h5>
    <p class="text-muted small mb-0">
      Implementasi Sequence Diagram D: Tinjau umpan balik, rating bintang 1-5, dan ulasan langsung dari pembeli menu Anda.
    </p>
  </div>
  <div>
    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="window.location.reload()">
      <i class="fa-solid fa-rotate me-1"></i> Refresh Ulasan
    </button>
  </div>
</div>

<!-- Rating Score Summary Box -->
<div class="row g-3 mb-4">
  
  <div class="col-12 col-md-4">
    <div class="stat-card text-center h-100 d-flex flex-column justify-content-center">
      <small class="text-uppercase text-muted fw-bold" style="font-size: 11px;">Skor Rating Stan</small>
      <div class="display-4 fw-bold text-warning my-1">
        <?= number_format($avgScore, 1) ?>
      </div>
      <div class="text-warning mb-2" style="font-size: 14px;">
        <?php for($i=1;$i<=5;$i++): ?>
          <i class="fa-solid fa-star <?= $i <= round($avgScore) ? 'text-warning' : 'text-secondary opacity-50' ?>"></i>
        <?php endfor; ?>
      </div>
      <div class="text-muted" style="font-size: 11.5px;">
        Berdasarkan <?= $totalReview ?> total ulasan pelanggan
      </div>
    </div>
  </div>

  <div class="col-12 col-md-8">
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm h-100 p-3">
      <h6 class="fw-bold text-body mb-3" style="font-size: 13px;">Distribusi Rating Kepuasan</h6>
      
      <?php 
        $distribution = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($ulasans as $u) {
            $r = (int)$u['rating'];
            if (isset($distribution[$r])) $distribution[$r]++;
        }
      ?>

      <div class="d-flex flex-column gap-2">
        <?php for($star=5; $star>=1; $star--): ?>
          <?php 
            $count = $distribution[$star];
            $pct = $totalReview > 0 ? round(($count / $totalReview) * 100) : 0;
          ?>
          <div class="d-flex align-items-center gap-2" style="font-size: 12px;">
            <span style="width: 50px;" class="fw-semibold text-body"><?= $star ?> Bintang</span>
            <div class="progress flex-grow-1" style="height: 8px;">
              <div class="progress-bar bg-warning" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <span style="width: 45px;" class="text-end text-muted"><?= $count ?> review</span>
          </div>
        <?php endfor; ?>
      </div>
    </div>
  </div>

</div>

<!-- List of Reviews -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
  <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
    <h6 class="fw-bold mb-0 text-body">
      <i class="fa-solid fa-comments text-primary me-2"></i> Riwayat Testimoni &amp; Komentar Pembeli
    </h6>
    <small class="text-muted" style="font-size: 11px;">Semua ulasan yang dikirimkan pelanggan setelah pesanan diselesaikan</small>
  </div>
  
  <div class="card-body p-0">
    <?php if (empty($ulasans)): ?>
      <div class="text-center py-5 text-muted">
        <i class="fa-solid fa-star-half-stroke fs-1 mb-2 opacity-50"></i>
        <h6>Belum Ada Ulasan Pembeli</h6>
        <p class="small">Ulasan akan otomatis bertambah setelah pelanggan menyelesaikan santapannya.</p>
      </div>
    <?php else: ?>
      <div class="list-group list-group-flush">
        <?php foreach ($ulasans as $ul): ?>
          <div class="list-group-item bg-transparent border-secondary-subtle p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-secondary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 11px;">
                  <?= strtoupper(substr($ul['nama_pelanggan'] ?? 'P', 0, 2)) ?>
                </div>
                <div>
                  <div class="fw-semibold text-body" style="font-size: 13px;"><?= htmlspecialchars($ul['nama_pelanggan'] ?? 'Pelanggan') ?></div>
                  <small class="text-muted" style="font-size: 11px;">Tanggal: <?= htmlspecialchars($ul['tanggal_ulasan']) ?></small>
                </div>
              </div>

              <div class="d-flex align-items-center gap-1 text-warning" style="font-size: 12px;">
                <?php for($s=1;$s<=5;$s++): ?>
                  <i class="fa-solid fa-star <?= $s <= $ul['rating'] ? 'text-warning' : 'text-secondary opacity-50' ?>"></i>
                <?php endfor; ?>
                <span class="badge bg-warning-subtle text-warning-emphasis ms-1"><?= $ul['rating'] ?>.0</span>
              </div>
            </div>

            <p class="text-body mb-0 bg-body p-2 rounded-2 border border-secondary-subtle" style="font-size: 12.5px;">
              <i class="fa-solid fa-quote-left text-muted me-1 opacity-50"></i>
              <?= htmlspecialchars($ul['komentar'] ?? 'Tidak ada komentar tertulis.') ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
