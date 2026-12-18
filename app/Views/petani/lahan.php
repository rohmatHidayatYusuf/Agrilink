<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex gap-2 mb-3 flex-wrap">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahLahan">
    <i class="bi bi-plus-lg me-1"></i> Tambah Profil Lahan
  </button>
  <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahRencana">
    <i class="bi bi-calendar-plus me-1"></i> Buat Rencana Tanam
  </button>
</div>

<div class="card border shadow-sm mb-4">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Profil Lahan</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($farms)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada profil lahan. Tambahkan lahan pertama Anda.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Nama Lahan</th>
              <th>Lokasi</th>
              <th>Luas</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($farms as $farm): ?>
              <tr>
                <td><strong><?= esc($farm['name']) ?></strong></td>
                <td><?= esc($farm['location']) ?></td>
                <td><?= esc($farm['area_size']) ?> <?= esc($farm['area_unit']) ?></td>
                <td>
                  <span class="badge <?= $farm['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= esc($farm['status']) ?>
                  </span>
                </td>
                <td>
                  <?php if ($farm['status'] === 'active'): ?>
                    <form action="<?= base_url('petani/lahan/archive/' . $farm['id']) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Arsipkan lahan ini?')">Arsipkan</button>
                    </form>
                  <?php else: ?>
                    <span class="small text-secondary">Diarsipkan</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Rencana Penanaman</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($plans)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada rencana penanaman.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Lahan</th>
              <th>Komoditas</th>
              <th>Luas Rencana</th>
              <th>Mulai Tanam</th>
              <th>Perkiraan Panen</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($plans as $plan): ?>
              <tr>
                <td><?= esc($plan['farm_name']) ?></td>
                <td><strong><?= esc($plan['commodity']) ?></strong></td>
                <td><?= esc($plan['planned_area']) ?> <?= esc($plan['area_unit']) ?></td>
                <td><?= esc($plan['start_date']) ?></td>
                <td><?= esc($plan['expected_harvest_date']) ?></td>
                <td><span class="badge text-bg-primary"><?= esc($plan['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Tambah Lahan -->
<div class="modal fade" id="modalTambahLahan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title h6 fw-bold">Tambah Profil Lahan</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= base_url('petani/lahan/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lahan</label>
            <input type="text" name="name" class="form-control" placeholder="contoh: Sawah Blok A" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Lokasi</label>
            <input type="text" name="location" class="form-control" placeholder="Desa / Kecamatan" required>
          </div>
          <div class="row g-2">
            <div class="col-8">
              <label class="form-label small fw-semibold">Luas Lahan</label>
              <input type="number" step="0.01" min="0.01" name="area_size" class="form-control" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-semibold">Satuan</label>
              <select name="area_unit" class="form-select">
                <option value="Ha">Ha</option>
                <option value="m2">m2</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Lahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Rencana -->
<div class="modal fade" id="modalTambahRencana" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title h6 fw-bold">Buat Rencana Penanaman</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= base_url('petani/rencana/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Pilih Lahan</label>
            <select name="farm_id" class="form-select" required>
              <?php foreach ($farms as $farm): ?>
                <?php if ($farm['status'] === 'active'): ?>
                  <option value="<?= esc($farm['id']) ?>"><?= esc($farm['name']) ?> (<?= esc($farm['area_size']) ?> <?= esc($farm['area_unit']) ?>)</option>
                <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Komoditas</label>
            <input type="text" name="commodity" class="form-control" placeholder="contoh: Padi Ciherang" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Luas Rencana</label>
            <input type="number" step="0.01" min="0.01" name="planned_area" class="form-control" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label small fw-semibold">Tanggal Mulai</label>
              <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Perkiraan Panen</label>
              <input type="date" name="expected_harvest_date" class="form-control" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Rencana</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
