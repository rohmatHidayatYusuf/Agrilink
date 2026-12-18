<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPanen">
    <i class="bi bi-plus-lg me-1"></i> Catat Hasil Panen
  </button>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Riwayat Hasil Panen</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($records)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada catatan panen.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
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
                <td><span class="badge text-bg-primary"><?= esc($rec['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal fade" id="modalTambahPanen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title h6 fw-bold">Catat Hasil Panen</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= base_url('petani/panen/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Rencana Penanaman</label>
            <select name="farm_plan_id" class="form-select" required>
              <?php foreach ($plans as $plan): ?>
                <option value="<?= esc($plan['id']) ?>"><?= esc($plan['farm_name']) ?> — <?= esc($plan['commodity']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Komoditas</label>
            <input type="text" name="commodity" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Tanggal Panen</label>
            <input type="date" name="harvest_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-8">
              <label class="form-label small fw-semibold">Jumlah Panen</label>
              <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-semibold">Satuan</label>
              <input type="text" name="unit" class="form-control" value="kg" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Catatan Kualitas</label>
            <input type="text" name="quality_notes" class="form-control" placeholder="contoh: Grade A, kadar air 14%">
          </div>
          <div>
            <label class="form-label small fw-semibold">Lokasi Penyimpanan</label>
            <input type="text" name="storage_location" class="form-control" placeholder="contoh: Gudang Desa">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Panen</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
