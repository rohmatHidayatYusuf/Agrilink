<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="margin-bottom: 1.25rem;">
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahPanen">+ Catat Hasil Panen</button>
</div>

<div class="card">
  <div class="card-header">
    <h3>Riwayat Hasil Panen</h3>
  </div>
  <div class="card-body">
    <?php if (empty($records)): ?>
      <p style="color: var(--slate-500);">Belum ada catatan panen.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Lahan</th>
              <th>Komoditas</th>
              <th>Total Panen</th>
              <th>Terjual</th>
              <th>Sisa Stok</th>
              <th>Kualitas</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($records as $rec): ?>
              <?php $remaining = (float) $rec['quantity'] - (float) $rec['quantity_sold']; ?>
              <tr>
                <td><?= esc($rec['harvest_date']) ?></td>
                <td><?= esc($rec['farm_name']) ?></td>
                <td><strong><?= esc($rec['commodity']) ?></strong></td>
                <td><?= esc($rec['quantity']) ?> <?= esc($rec['unit']) ?></td>
                <td><?= esc($rec['quantity_sold']) ?> <?= esc($rec['unit']) ?></td>
                <td><strong><?= number_format($remaining, 2) ?> <?= esc($rec['unit']) ?></strong></td>
                <td><?= esc($rec['quality_notes'] ?: '-') ?></td>
                <td><span class="badge badge-primary"><?= esc($rec['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal-overlay" id="modalTambahPanen">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Catat Hasil Panen</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('petani/panen/store') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Rencana Penanaman</label>
          <select name="farm_plan_id" class="form-control" required>
            <?php foreach ($plans as $plan): ?>
              <option value="<?= esc($plan['id']) ?>"><?= esc($plan['farm_name']) ?> — <?= esc($plan['commodity']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Komoditas</label>
          <input type="text" name="commodity" class="form-control" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Tanggal Panen</label>
          <input type="date" name="harvest_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Jumlah Panen</label>
            <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Satuan</label>
            <input type="text" name="unit" class="form-control" value="kg" required>
          </div>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Catatan Kualitas</label>
          <input type="text" name="quality_notes" class="form-control" placeholder="contoh: Grade A, kadar air 14%">
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi Penyimpanan</label>
          <input type="text" name="storage_location" class="form-control" placeholder="contoh: Gudang Desa">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Panen</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
