<!-- resources/views/stan/menu.php - Manajemen Menu & Stok (Diagram 1.B & Sequence Diagram C di APALAH) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-bowl-food text-warning me-2"></i> Manajemen Katalog &amp; Stok Menu Stan
    </h5>
    <p class="text-muted small mb-0">
      Implementasi Sequence Diagram C &amp; Diagram 1.B: Tambah menu baru, edit rincian harga, hapus, dan toggle stok ketersediaan real-time.
    </p>
  </div>
  <div>
    <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" data-ui-toggle="modal" data-ui-target="#modalTambahMenu">
      <i class="fa-solid fa-plus me-1"></i> Tambah Menu Baru
    </button>
  </div>
</div>

<!-- Category Stats Pill Bar -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
  <div class="card-body p-3">
    <div class="d-flex gap-2 flex-wrap align-items-center justify-content-between">
      <div class="d-flex gap-2 flex-wrap" id="menu-cat-filter">
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill active px-3" data-cat="ALL">
          Semua Menu (<?= count($menus) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" data-stok="1">
          <i class="fa-solid fa-circle-check me-1"></i> Stok Tersedia (<?= count(array_filter($menus, fn($m)=>$m['is_tersedia']==1)) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-stok="0">
          <i class="fa-solid fa-circle-xmark me-1"></i> Stok Habis (<?= count(array_filter($menus, fn($m)=>$m['is_tersedia']==0)) ?>)
        </button>
      </div>

      <div style="min-width: 220px;">
        <input type="text" id="menu-search-input" class="form-control form-control-sm rounded-pill bg-body border shadow-none" placeholder="Cari nama menu, deskripsi...">
      </div>
    </div>
  </div>
</div>

<!-- Grid Cards of Menus -->
<div class="row g-3" id="menu-cards-container">
  <?php if (empty($menus)): ?>
    <div class="col-12">
      <div class="card border-secondary-subtle bg-body-tertiary text-center py-5 shadow-sm">
        <div class="card-body">
          <i class="fa-solid fa-utensils text-muted fs-1 mb-2 opacity-50"></i>
          <h6 class="fw-bold text-body">Katalog Menu Masih Kosong</h6>
          <p class="text-muted small mb-3">Tambahkan menu pertama stan Anda untuk mulai menerima pesanan.</p>
          <button class="btn btn-sm btn-primary rounded-pill px-4" data-ui-toggle="modal" data-ui-target="#modalTambahMenu">
            <i class="fa-solid fa-plus me-1"></i> Tambah Menu
          </button>
        </div>
      </div>
    </div>
  <?php else: ?>
    <?php foreach ($menus as $m): ?>
      <div class="col-12 col-md-6 col-xl-4 menu-item-card" data-cat="<?= $m['id_kategori'] ?>" data-stok="<?= $m['is_tersedia'] ?>" data-name="<?= strtolower($m['nama_menu'] . ' ' . $m['deskripsi']) ?>">
        <div class="card border-secondary-subtle bg-body-tertiary shadow-sm h-100 d-flex flex-column">
          
          <div class="position-relative">
            <img src="<?= htmlspecialchars($m['foto_menu'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500') ?>" alt="<?= htmlspecialchars($m['nama_menu']) ?>" class="card-img-top object-fit-cover border-bottom" style="height: 160px;">
            
            <!-- Category Badge -->
            <span class="position-absolute top-0 start-0 m-2 badge bg-dark bg-opacity-75 backdrop-blur rounded-pill px-2 py-1" style="font-size: 10px;">
              <?= htmlspecialchars($m['nama_kategori'] ?? 'Kategori') ?>
            </span>

            <!-- Status Stock Badge -->
            <div class="position-absolute top-0 end-0 m-2">
              <?php if ($m['is_tersedia'] == 1): ?>
                <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 10px;">
                  <i class="fa-solid fa-circle-check me-1"></i> Tersedia
                </span>
              <?php else: ?>
                <span class="badge bg-danger rounded-pill px-2 py-1" style="font-size: 10px;">
                  <i class="fa-solid fa-ban me-1"></i> Habis
                </span>
              <?php endif; ?>
            </div>
          </div>

          <div class="card-body p-3 flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-1">
              <h6 class="fw-bold text-body mb-0"><?= htmlspecialchars($m['nama_menu']) ?></h6>
            </div>
            
            <div class="fw-bold text-primary fs-5 mb-2">
              Rp <?= number_format($m['harga'], 0, ',', '.') ?>
            </div>

            <p class="text-muted small mb-0 line-clamp-2" style="font-size: 12px;">
              <?= htmlspecialchars($m['deskripsi'] ?? 'Pilihan hidangan lezat dan segar.') ?>
            </p>
          </div>

          <!-- Footer Actions (Toggle Stock, Edit, Delete) -->
          <div class="card-footer bg-transparent border-secondary-subtle p-3 pt-2">
            
            <!-- Sequence C di APALAH: Toggle Status Stok (Tersedia / Habis) -->
            <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-2 bg-body border border-secondary-subtle">
              <span class="small fw-semibold text-body" style="font-size: 11.5px;">Ketersediaan Stok:</span>
              <form action="<?= url('stan/menu/toggle-stok') ?>" method="POST" class="m-0 d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">
                <?php if ($m['is_tersedia'] == 1): ?>
                  <input type="hidden" name="is_tersedia" value="0">
                  <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0.5" style="font-size: 11px;" title="Ubah status menjadi Habis">
                    <i class="fa-solid fa-toggle-on text-success me-1"></i> Set Habis
                  </button>
                <?php else: ?>
                  <input type="hidden" name="is_tersedia" value="1">
                  <button type="submit" class="btn btn-sm btn-success rounded-pill px-2 py-0.5" style="font-size: 11px;" title="Ubah status menjadi Tersedia">
                    <i class="fa-solid fa-toggle-off me-1"></i> Buka Stok
                  </button>
                <?php endif; ?>
              </form>
            </div>

            <!-- Edit & Delete Buttons (Diagram 1.B) -->
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-outline-secondary rounded-pill flex-grow-1" style="font-size: 12px;" data-ui-toggle="modal" data-ui-target="#modalEditMenu<?= $m['id_menu'] ?>">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Menu
              </button>
              <a href="<?= url('stan/menu/hapus/' . $m['id_menu']) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" style="font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin menghapus menu [<?= htmlspecialchars($m['nama_menu']) ?>] ini?')" title="Hapus menu">
                <i class="fa-solid fa-trash-can"></i>
              </a>
            </div>

          </div>

        </div>
      </div>

      <!-- Modal Edit Menu -->
      <div class="modal fade" id="modalEditMenu<?= $m['id_menu'] ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-secondary-subtle bg-body">
            <form action="<?= url('stan/menu/simpan') ?>" method="POST">
              <?= csrf_field() ?>
              <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">

              <div class="modal-header border-secondary-subtle">
                <h6 class="modal-title fw-bold">
                  <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Edit Detail Menu
                </h6>
                <button type="button" class="btn-close shadow-none" data-ui-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Nama Menu</label>
                  <input type="text" name="nama_menu" class="form-control form-control-sm bg-body-tertiary border" value="<?= htmlspecialchars($m['nama_menu']) ?>" required>
                </div>

                <div class="row g-2 mb-3">
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Kategori Menu</label>
                    <select name="id_kategori" class="form-select form-select-sm bg-body-tertiary border">
                      <?php foreach ($kategoris as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= $kat['id_kategori'] == $m['id_kategori'] ? 'selected' : '' ?>>
                          <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Harga Jual (Rp)</label>
                    <input type="number" name="harga" class="form-control form-control-sm bg-body-tertiary border" value="<?= (int)$m['harga'] ?>" required min="1000" step="500">
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">URL Foto Menu</label>
                  <input type="url" name="foto_menu" class="form-control form-control-sm bg-body-tertiary border" value="<?= htmlspecialchars($m['foto_menu'] ?? '') ?>">
                </div>

                <div class="mb-2">
                  <label class="form-label small fw-semibold">Deskripsi Hidangan</label>
                  <textarea name="deskripsi" class="form-control form-control-sm bg-body-tertiary border" rows="3"><?= htmlspecialchars($m['deskripsi'] ?? '') ?></textarea>
                </div>
              </div>

              <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-ui-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Modal Tambah Menu Baru (Sequence C di APALAH & Diagram 1.B) -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-labelledby="modalTambahMenuLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-secondary-subtle bg-body">
      <form action="<?= url('stan/menu/simpan') ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="modal-header border-secondary-subtle">
          <h6 class="modal-title fw-bold" id="modalTambahMenuLabel">
            <i class="fa-solid fa-plus-circle text-primary me-2"></i> Tambah Menu Baru ke Katalog Stan
          </h6>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Menu Makanan / Minuman</label>
            <input type="text" name="nama_menu" class="form-control form-control-sm bg-body-tertiary border" placeholder="Contoh: Nasi Goreng Spesial Telur" required>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Kategori Menu</label>
              <select name="id_kategori" class="form-select form-select-sm bg-body-tertiary border" required>
                <?php foreach ($kategoris as $kat): ?>
                  <option value="<?= $kat['id_kategori'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Harga Jual (Rp)</label>
              <input type="number" name="harga" class="form-control form-control-sm bg-body-tertiary border" placeholder="30000" required min="1000" step="500">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">URL Foto Gambar Menu (Opsional)</label>
            <input type="url" name="foto_menu" class="form-control form-control-sm bg-body-tertiary border" placeholder="https://images.unsplash.com/...">
            <small class="text-muted" style="font-size: 10.5px;">Jika dikosongkan akan memakai gambar makanan standar.</small>
          </div>

          <div class="mb-2">
            <label class="form-label small fw-semibold">Deskripsi Menu &amp; Kelezatan</label>
            <textarea name="deskripsi" class="form-control form-control-sm bg-body-tertiary border" rows="3" placeholder="Jelaskan cita rasa hidangan, bahan utama, dll..."></textarea>
          </div>
        </div>

        <div class="modal-footer border-secondary-subtle">
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-ui-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">Publikasikan Menu Baru</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('menu-search-input');
    const items = document.querySelectorAll('.menu-item-card');

    searchInput?.addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase().trim();
      items.forEach(it => {
        const text = it.getAttribute('data-name');
        it.style.display = (!q || text.includes(q)) ? '' : 'none';
      });
    });
  });
</script>
