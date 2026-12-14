<!-- resources/views/stan/profil.php - Profil Stan & Info Rekening (CLASS DIAGRAM Stan & PemilikStan) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-store text-success me-2"></i> Profil Stan &amp; Rekening Pencairan
    </h5>
    <p class="text-muted small mb-0">
      Pengaturan data entitas Stan dan rekening perbankan Pemilik Stan sesuai rancangan CLASS DIAGRAM.md.
    </p>
  </div>
</div>

<div class="row g-4">
  <div class="col-12 col-lg-8">
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
      <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
        <h6 class="fw-bold mb-0 text-body">
          <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Perbarui Informasi Operasional &amp; Keuangan
        </h6>
        <small class="text-muted" style="font-size: 11px;">Data ini akan tampil pada katalog stan dan nota transaksi pelanggan</small>
      </div>

      <div class="card-body p-4">
        <form action="<?= url('stan/profil/simpan') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Stan Kuliner</label>
            <input type="text" name="nama_stan" class="form-control bg-body border" value="<?= htmlspecialchars($stan['nama_stan'] ?? '') ?>" required>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6">
              <label class="form-label small fw-semibold">Nomor Lokasi / Booth</label>
              <input type="text" name="nomor_lokasi" class="form-control bg-body border" value="<?= htmlspecialchars($stan['nomor_lokasi'] ?? '') ?>" required placeholder="Contoh: Booth A-01 (Zona Barat)">
            </div>
            <div class="col-6 col-sm-3">
              <label class="form-label small fw-semibold">Jam Buka</label>
              <input type="text" name="jam_buka" class="form-control bg-body border" value="<?= htmlspecialchars($stan['jam_buka'] ?? '09:00') ?>" required placeholder="09:00">
            </div>
            <div class="col-6 col-sm-3">
              <label class="form-label small fw-semibold">Jam Tutup</label>
              <input type="text" name="jam_tutup" class="form-control bg-body border" value="<?= htmlspecialchars($stan['jam_tutup'] ?? '22:00') ?>" required placeholder="22:00">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-semibold">Deskripsi Stan</label>
            <textarea name="deskripsi" class="form-control bg-body border" rows="3"><?= htmlspecialchars($stan['deskripsi'] ?? '') ?></textarea>
          </div>

          <!-- Section Rekening Bank (CLASS DIAGRAM PemilikStan: no_rekening, nama_bank) -->
          <div class="p-3 rounded-3 bg-body border border-secondary-subtle mb-4">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="fs-5 text-success"><i class="fa-solid fa-building-columns"></i></span>
              <div>
                <div class="fw-bold text-body" style="font-size: 13px;">Rekening Bank Pencairan Dana (Pemilik Stan)</div>
                <small class="text-muted" style="font-size: 11px;">Nomor rekening tujuan transfer hasil penjualan dari pengelola pujasera</small>
              </div>
            </div>

            <div class="row g-2 mt-1">
              <div class="col-12 col-sm-4">
                <label class="form-label small fw-semibold">Nama Bank</label>
                <input type="text" name="nama_bank" class="form-control form-control-sm bg-body-tertiary border" value="<?= htmlspecialchars($stan['nama_bank'] ?? 'BCA') ?>" placeholder="Contoh: BCA / Mandiri / BRI">
              </div>
              <div class="col-12 col-sm-8">
                <label class="form-label small fw-semibold">Nomor Rekening</label>
                <input type="text" name="no_rekening" class="form-control form-control-sm bg-body-tertiary border" value="<?= htmlspecialchars($stan['no_rekening'] ?? '') ?>" placeholder="Contoh: 1400019283741">
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
              <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan Profil
            </button>
          </div>

        </form>
      </div>
    </div>
  </div>

  <!-- Right: Status Buka Stan & Info Entitas -->
  <div class="col-12 col-lg-4">
    <div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
      <div class="card-header bg-transparent border-secondary-subtle py-3 px-3">
        <h6 class="fw-bold mb-0 text-body">
          <i class="fa-solid fa-power-off text-warning me-1"></i> Status Operasional Stan
        </h6>
        <small class="text-muted" style="font-size: 11px;">CLASS DIAGRAM Method: bukaStan() / tutupStan()</small>
      </div>
      <div class="card-body p-3 text-center">
        <?php if (($stan['status'] ?? '') === 'AKTIF'): ?>
          <div class="alert alert-success py-2 mb-3">
            <i class="fa-solid fa-circle-check fs-4 mb-1 d-block"></i>
            <div class="fw-bold">Status: BUKA &amp; AKTIF</div>
            <small>Stan dapat menerima pesanan baru dari aplikasi pelanggan.</small>
          </div>
          <a href="<?= url('stan/toggle-status') ?>" class="btn btn-outline-warning rounded-pill w-100 fw-semibold">
            <i class="fa-solid fa-door-closed me-1"></i> Tutup Stan Sementara
          </a>
        <?php else: ?>
          <div class="alert alert-secondary py-2 mb-3">
            <i class="fa-solid fa-door-closed fs-4 mb-1 d-block"></i>
            <div class="fw-bold">Status: TUTUP (<?= $stan['status'] ?? 'TUTUP' ?>)</div>
            <small>Stan sedang tidak menerima pesanan baru.</small>
          </div>
          <a href="<?= url('stan/toggle-status') ?>" class="btn btn-success rounded-pill w-100 fw-semibold">
            <i class="fa-solid fa-door-open me-1"></i> Buka Stan Sekarang
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
