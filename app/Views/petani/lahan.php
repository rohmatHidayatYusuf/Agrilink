<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="display: flex; gap: 0.75rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahLahan">+ Tambah Profil Lahan</button>
  <button type="button" class="btn btn-outline" data-modal-open="modalTambahRencana">+ Buat Rencana Tanam</button>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
  <div class="card-header">
    <h3>Daftar Profil Lahan</h3>
  </div>
  <div class="card-body">
    <?php if (empty($farms)): ?>
      <p style="color: var(--slate-500);">Belum ada profil lahan. Tambahkan lahan pertama Anda.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                  <span class="badge <?= $farm['status'] === 'active' ? 'badge-success' : 'badge-secondary' ?>">
                    <?= esc($farm['status']) ?>
                  </span>
                </td>
                <td>
                  <?php if ($farm['status'] === 'active'): ?>
                    <form action="<?= base_url('petani/lahan/archive/' . $farm['id']) ?>" method="post" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Arsipkan lahan ini?')">Arsipkan</button>
                    </form>
                  <?php else: ?>
                    <span style="color: var(--slate-400); font-size: 0.8rem;">Diarsipkan</span>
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

<div class="card">
  <div class="card-header">
    <h3>Rencana Penanaman</h3>
  </div>
  <div class="card-body">
    <?php if (empty($plans)): ?>
      <p style="color: var(--slate-500);">Belum ada rencana penanaman.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                <td><span class="badge badge-primary"><?= esc($plan['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal Tambah Lahan -->
<div class="modal-overlay" id="modalTambahLahan">
  <div class="modal-content">
    <div class="modal-header">
      <h3 class="modal-title">Tambah Profil Lahan</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('petani/lahan/store') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Nama Lahan</label>
          <input type="text" name="name" class="form-control" placeholder="contoh: Sawah Blok A" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Lokasi</label>
          <input type="text" name="location" class="form-control" placeholder="Desa / Kecamatan" required>
        </div>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 0.75rem;">
          <div class="form-group">
            <label class="form-label">Luas Lahan</label>
            <input type="number" step="0.01" min="0.01" name="area_size" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Satuan</label>
            <select name="area_unit" class="form-control">
              <option value="Ha">Ha</option>
              <option value="m2">m2</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Lahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Tambah Rencana -->
<div class="modal-overlay" id="modalTambahRencana">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Buat Rencana Penanaman</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('petani/rencana/store') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Pilih Lahan</label>
          <select name="farm_id" class="form-control" required>
            <?php foreach ($farms as $farm): ?>
              <?php if ($farm['status'] === 'active'): ?>
                <option value="<?= esc($farm['id']) ?>"><?= esc($farm['name']) ?> (<?= esc($farm['area_size']) ?> <?= esc($farm['area_unit']) ?>)</option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Komoditas</label>
          <input type="text" name="commodity" class="form-control" placeholder="contoh: Padi Ciherang" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Luas Rencana</label>
          <input type="number" step="0.01" min="0.01" name="planned_area" class="form-control" required>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
          <div class="form-group">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Perkiraan Panen</label>
            <input type="date" name="expected_harvest_date" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Rencana</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
