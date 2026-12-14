<!-- resources/views/home/favorit.php -->
<section class="px-3 pt-3 pb-4" id="favorites-page">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
      <a href="<?= url('/') ?>" class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Kembali ke Menu">
        <i class="fa-solid fa-arrow-left" style="font-size: 12px;"></i>
      </a>
      <div>
        <h5 class="fw-bold mb-0 text-body d-flex align-items-center gap-2" style="font-size: 16px;">
          <span>Menu Favorit Saya</span>
          <i class="fa-solid fa-heart text-danger"></i>
        </h5>
        <small class="text-muted" style="font-size: 11px;">Daftar menu pilihan yang Anda sukai</small>
      </div>
    </div>

    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1" id="fav-page-count" style="font-size: 11px;">
      0 Menu
    </span>
  </div>

  <!-- Favorites Menu Grid -->
  <div class="row g-3" id="favorites-grid">
    <!-- Rendered dynamically via JS -->
  </div>

  <!-- Empty State -->
  <div id="favorites-empty-state" class="text-center py-5 px-3" style="display: none;">
    <div class="mb-3">
      <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width: 68px; height: 68px; font-size: 28px;">
        <i class="fa-regular fa-heart"></i>
      </span>
    </div>
    <h6 class="fw-bold text-body mb-1">Belum Ada Menu Favorit</h6>
    <p class="text-muted small mb-4">Tekan ikon hati ❤️ pada menu yang Anda suka agar muncul di halaman ini.</p>
    <a href="<?= url('/') ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">
      <i class="fa-solid fa-utensils me-2"></i> Jelajahi Menu Stand
    </a>
  </div>
</section>
