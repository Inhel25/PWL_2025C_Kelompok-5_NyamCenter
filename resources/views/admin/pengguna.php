<!-- resources/views/admin/pengguna.php - Modul Kelola Pengguna (Diagram 1.C & CLASS DIAGRAM User Entity) -->

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <div>
    <h5 class="fw-bold mb-1 text-body">
      <i class="fa-solid fa-users-gear text-info me-2"></i> Manajemen Hak Akses &amp; Pengguna
    </h5>
    <p class="text-muted small mb-0">
      Pengelolaan data akun seluruh entitas sistem: Administrator, Pemilik Stan (Tenant), dan Pelanggan Pujasera.
    </p>
  </div>
  <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" data-ui-toggle="modal" data-ui-target="#modalTambahUser">
    <i class="fa-solid fa-user-plus me-1"></i> Tambah Pengguna Baru
  </button>
</div>

<!-- Table Card List Pengguna -->
<div class="card border-secondary-subtle bg-body-tertiary shadow-sm">
  <div class="card-header bg-transparent border-secondary-subtle py-3 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <!-- Role Filter Pills -->
    <div class="d-flex gap-2" id="role-filter-pills">
      <button type="button" class="btn btn-sm btn-outline-primary rounded-pill active px-3" data-role="ALL">Semua (<?= count($users) ?>)</button>
      <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" data-role="ADMIN">Admin</button>
      <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" data-role="PEMILIK_STAN">Pemilik Stan</button>
      <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3" data-role="PELANGGAN">Pelanggan</button>
    </div>

    <!-- Search -->
    <div style="min-width: 220px;">
      <input type="text" id="user-search-input" class="form-control form-control-sm rounded-pill bg-body border shadow-none" placeholder="Cari nama, email, no telepon...">
    </div>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-custom align-middle mb-0" id="user-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Pengguna</th>
            <th>Email</th>
            <th>No Telepon</th>
            <th>Peran (Role)</th>
            <th>Tingkat Akses</th>
            <th>Status Akun</th>
            <th class="text-end">Aksi Admin</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr data-role="<?= $u['role'] ?>" data-search="<?= strtolower($u['nama'] . ' ' . $u['email'] . ' ' . ($u['no_telepon'] ?? '')) ?>">
              <td class="fw-bold text-muted">#<?= $u['id_user'] ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="rounded-circle bg-secondary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 11.5px;">
                    <?= strtoupper(substr($u['nama'], 0, 2)) ?>
                  </div>
                  <div>
                    <div class="fw-semibold text-body" style="font-size: 13px;"><?= htmlspecialchars($u['nama']) ?></div>
                    <small class="text-muted" style="font-size: 10.5px;">Terdaftar: <?= substr($u['created_at'] ?? date('Y-m-d'), 0, 10) ?></small>
                  </div>
                </div>
              </td>
              <td><span class="text-body" style="font-size: 12.5px;"><?= htmlspecialchars($u['email']) ?></span></td>
              <td><span class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($u['no_telepon'] ?? '-') ?></span></td>
              <td>
                <?php 
                  $r = $u['role'];
                  if ($r === 'ADMIN') echo '<span class="badge bg-warning text-dark rounded-pill px-2 py-1"><i class="fa-solid fa-shield-halved me-1"></i> ADMIN</span>';
                  elseif ($r === 'PEMILIK_STAN') echo '<span class="badge bg-success rounded-pill px-2 py-1"><i class="fa-solid fa-store me-1"></i> PEMILIK STAN</span>';
                  else echo '<span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1"><i class="fa-solid fa-user me-1"></i> PELANGGAN</span>';
                ?>
              </td>
              <td>
                <span class="text-muted" style="font-size: 12px;"><?= htmlspecialchars($u['tingkat_akses'] ?? 'Member Standard') ?></span>
              </td>
              <td>
                <?php if (($u['status_akun'] ?? 'AKTIF') === 'AKTIF'): ?>
                  <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">Aktif</span>
                <?php else: ?>
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a href="<?= url('admin/pengguna/toggle/' . $u['id_user']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1" style="font-size: 11px;" title="Ubah status akun (Aktif/Nonaktif)">
                  <i class="fa-solid fa-power-off me-1"></i> <?= ($u['status_akun'] ?? 'AKTIF') === 'AKTIF' ? 'Nonaktifkan' : 'Aktifkan' ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Pengguna Baru (CLASS DIAGRAM User Attributes) -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-secondary-subtle bg-body">
      <form action="<?= url('admin/pengguna/simpan') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="modal-header border-secondary-subtle">
          <h6 class="modal-title fw-bold" id="modalTambahUserLabel">
            <i class="fa-solid fa-user-plus text-primary me-2"></i> Tambah Pengguna Baru
          </h6>
          <button type="button" class="btn-close shadow-none" data-ui-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control form-control-sm bg-body-tertiary border" required placeholder="Contoh: Rian Pratama">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Alamat Email</label>
            <input type="email" name="email" class="form-control form-control-sm bg-body-tertiary border" required placeholder="nama@email.com">
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" name="password" class="form-control form-control-sm bg-body-tertiary border" required value="123456">
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
              <input type="text" name="no_telepon" class="form-control form-control-sm bg-body-tertiary border" placeholder="08xxxxxxxx">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-6">
              <label class="form-label small fw-semibold">Peran (Role)</label>
              <select name="role" class="form-select form-select-sm bg-body-tertiary border" required>
                <option value="PELANGGAN">PELANGGAN</option>
                <option value="PEMILIK_STAN">PEMILIK_STAN</option>
                <option value="ADMIN">ADMIN</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Tingkat Akses</label>
              <input type="text" name="tingkat_akses" class="form-control form-control-sm bg-body-tertiary border" placeholder="Contoh: Petugas / VIP">
            </div>
          </div>

        </div>
        <div class="modal-footer border-secondary-subtle">
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-ui-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold">Simpan Pengguna</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const pills = document.querySelectorAll('#role-filter-pills button');
    const searchInput = document.getElementById('user-search-input');
    const rows = document.querySelectorAll('#user-table tbody tr');
    let activeRole = 'ALL';

    function filterRows() {
      const q = searchInput.value.toLowerCase().trim();
      rows.forEach(r => {
        const rowRole = r.getAttribute('data-role');
        const rowSearch = r.getAttribute('data-search');

        const matchRole = (activeRole === 'ALL' || rowRole === activeRole);
        const matchSearch = (!q || rowSearch.includes(q));

        if (matchRole && matchSearch) {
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
        activeRole = p.getAttribute('data-role');
        filterRows();
      });
    });

    searchInput.addEventListener('input', filterRows);
  });
</script>
