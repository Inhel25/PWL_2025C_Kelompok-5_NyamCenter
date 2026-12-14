<!-- resources/views/admin/stan.php - Modul Kelola Stan (Diagram 1.C & CLASS DIAGRAM Admin) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-store text-warning me-2"></i> Manajemen Kemitraan Stan Pujasera
    </h5>
    <p class="text-muted small mb-0">
      Verifikasi pendaftaran stan baru, kelola status operasional, suspend pelanggaran, dan monitoring performa stan.
    </p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="window.location.reload()">
      <i class="fa-solid fa-rotate me-1"></i> Refresh Data
    </button>
  </div>
</div>

<!-- Filter Tabs Status Stan (CLASS DIAGRAM Enum StatusStan: PENDING, AKTIF, SUSPENDED, TUTUP) -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm mb-4">
  <div class="card-body p-3">
    <div class="d-flex gap-2 flex-wrap align-items-center justify-content-between">
      
      <!-- Filter Buttons -->
      <div class="d-flex gap-2 flex-wrap" id="status-filter-pills">
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill active px-3" data-filter="ALL">
          Semua Stan (<?= count($stans) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" data-filter="AKTIF">
          <i class="fa-solid fa-circle-check me-1"></i> Aktif (<?= count(array_filter($stans, fn($s)=>$s['status']==='AKTIF')) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" data-filter="PENDING">
          <i class="fa-solid fa-clock me-1"></i> Menunggu Verifikasi (<?= count(array_filter($stans, fn($s)=>$s['status']==='PENDING')) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" data-filter="SUSPENDED">
          <i class="fa-solid fa-ban me-1"></i> Ditangguhkan / Suspend (<?= count(array_filter($stans, fn($s)=>$s['status']==='SUSPENDED')) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-filter="TUTUP">
          <i class="fa-solid fa-door-closed me-1"></i> Tutup (<?= count(array_filter($stans, fn($s)=>$s['status']==='TUTUP')) ?>)
        </button>
      </div>

      <!-- Search Input -->
      <div style="min-width: 240px;">
        <input type="text" id="stan-search-input" class="form-control form-control-sm rounded-pill bg-body border shadow-none" placeholder="Cari stan, pemilik, nomor lokasi...">
      </div>

    </div>
  </div>
</div>

<!-- Table List Stan -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0" id="stan-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Stan &amp; Foto</th>
            <th>Pemilik / Tenant</th>
            <th>Nomor Lokasi</th>
            <th>Jam Operasional</th>
            <th>Rating</th>
            <th>Status Stan</th>
            <th class="text-end">Aksi Modul Admin</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($stans as $s): ?>
            <tr data-status="<?= $s['status'] ?>" data-search="<?= strtolower($s['nama_stan'] . ' ' . ($s['nama_pemilik'] ?? '') . ' ' . $s['nomor_lokasi']) ?>">
              <td class="fw-bold text-muted">#<?= $s['id_stan'] ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= htmlspecialchars($s['foto_stan'] ?? 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=100') ?>" alt="<?= htmlspecialchars($s['nama_stan']) ?>" class="rounded-3 object-fit-cover border" style="width: 44px; height: 44px;">
                  <div>
                    <div class="fw-bold text-body" style="font-size: 13px;"><?= htmlspecialchars($s['nama_stan']) ?></div>
                    <small class="text-muted d-block text-truncate" style="max-width: 220px; font-size: 11px;">
                      <?= htmlspecialchars($s['deskripsi'] ?? 'Kuliner pujasera') ?>
                    </small>
                  </div>
                </div>
              </td>
              <td>
                <div class="fw-semibold text-body" style="font-size: 12.5px;"><?= htmlspecialchars($s['nama_pemilik'] ?? 'Belum terhubung') ?></div>
                <small class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($s['no_telp_pemilik'] ?? '-') ?></small>
              </td>
              <td>
                <span class="badge bg-body-tertiary border text-body" style="font-size: 11.5px;">
                  <i class="fa-solid fa-location-dot text-danger me-1"></i> <?= htmlspecialchars($s['nomor_lokasi']) ?>
                </span>
              </td>
              <td>
                <span class="text-body" style="font-size: 12px;"><?= htmlspecialchars($s['jam_buka']) ?> - <?= htmlspecialchars($s['jam_tutup']) ?> WIB</span>
              </td>
              <td>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1" style="font-size: 11px;">
                  <i class="fa-solid fa-star text-warning me-1"></i> <?= number_format($s['rating_rata_rata'] ?? 5.0, 1) ?>
                </span>
              </td>
              <td>
                <?php 
                  $st = $s['status'];
                  if ($st === 'AKTIF') {
                    echo '<span class="badge bg-success rounded-pill px-2 py-1"><i class="fa-solid fa-circle-check me-1"></i> AKTIF</span>';
                  } elseif ($st === 'PENDING') {
                    echo '<span class="badge bg-warning text-dark rounded-pill px-2 py-1"><i class="fa-solid fa-clock me-1"></i> PENDING</span>';
                  } elseif ($st === 'SUSPENDED') {
                    echo '<span class="badge bg-danger rounded-pill px-2 py-1"><i class="fa-solid fa-ban me-1"></i> SUSPENDED</span>';
                  } else {
                    echo '<span class="badge bg-secondary rounded-pill px-2 py-1"><i class="fa-solid fa-door-closed me-1"></i> TUTUP</span>';
                  }
                ?>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  
                  <!-- Verifikasi Stan (Admin +verifikasiStan) -->
                  <?php if ($s['status'] === 'PENDING'): ?>
                    <a href="<?= url('admin/stan/verifikasi/' . $s['id_stan']) ?>" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;" title="Verifikasi dan aktifkan stan">
                      <i class="fa-solid fa-check me-1"></i> Verifikasi
                    </a>
                  <?php endif; ?>

                  <!-- Suspend Stan (Admin +suspendStan) -->
                  <?php if ($s['status'] === 'SUSPENDED'): ?>
                    <a href="<?= url('admin/stan/suspend/' . $s['id_stan']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-2 py-1" style="font-size: 11px;" title="Cabut status suspend">
                      <i class="fa-solid fa-rotate-left me-1"></i> Pulihkan
                    </a>
                  <?php else: ?>
                    <a href="<?= url('admin/stan/suspend/' . $s['id_stan']) ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" style="font-size: 11px;" title="Suspend stan" onclick="return confirm('Apakah Anda yakin ingin menangguhkan (suspend) stan ini?')">
                      <i class="fa-solid fa-ban me-1"></i> Suspend
                    </a>
                  <?php endif; ?>

                  <!-- Buka Dashboard Stan Ini -->
                  <a href="<?= url('stan?stan_id=' . $s['id_stan']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1" style="font-size: 11px;" title="Buka panel dapur stan ini">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  // Filter logic for status pills and search bar
  document.addEventListener('DOMContentLoaded', () => {
    const pills = document.querySelectorAll('#status-filter-pills button');
    const searchInput = document.getElementById('stan-search-input');
    const rows = document.querySelectorAll('#stan-table tbody tr');
    let activeFilter = 'ALL';

    function filterRows() {
      const q = searchInput.value.toLowerCase().trim();
      rows.forEach(r => {
        const rowStatus = r.getAttribute('data-status');
        const rowSearch = r.getAttribute('data-search');
        
        const matchStatus = (activeFilter === 'ALL' || rowStatus === activeFilter);
        const matchSearch = (!q || rowSearch.includes(q));

        if (matchStatus && matchSearch) {
          r.style.display = '';
        } else {
          r.style.display = 'none';
        }
      });
    }

    pills.forEach(p => {
      p.addEventListener('click', () => {
        pills.forEach(b => b.classList.remove('active'));
        p.classList.add('active');
        activeFilter = p.getAttribute('data-filter');
        filterRows();
      });
    });

    searchInput.addEventListener('input', filterRows);
  });
</script>
