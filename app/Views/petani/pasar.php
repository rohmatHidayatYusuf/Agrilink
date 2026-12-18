<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
  <a href="<?= base_url('petani/pasar/tambah') ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Tambah Penawaran
  </a>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Penawaran Saya di Pasar Hasil Tani</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($listings)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada penawaran hasil panen yang dipublikasikan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Judul Penawaran</th>
              <th>Komoditas</th>
              <th>Harga / Satuan</th>
              <th>Stok Tersedia</th>
              <th>Min. Order</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($listings as $item): ?>
              <tr>
                <td><strong><?= esc($item['title']) ?></strong></td>
                <td><?= esc($item['commodity']) ?></td>
                <td>Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?> / <?= esc($item['unit']) ?></td>
                <td><?= esc($item['quantity_available']) ?> <?= esc($item['unit']) ?></td>
                <td><?= esc($item['min_order']) ?> <?= esc($item['unit']) ?></td>
                <td><span class="badge text-bg-success"><?= esc($item['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal fade" id="modalTambahListing" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title h6 fw-bold">Publikasikan Hasil Panen</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= base_url('petani/pasar/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Pilih Catatan Panen</label>
            <select name="harvest_record_id" class="form-select" required>
              <?php foreach ($records as $rec): ?>
                <?php $rem = (float) $rec['quantity'] - (float) $rec['quantity_sold']; ?>
                <option value="<?= esc($rec['id']) ?>"><?= esc($rec['commodity']) ?> (Sisa: <?= $rem ?> <?= esc($rec['unit']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Judul Penawaran</label>
            <input type="text" name="title" class="form-control" placeholder="contoh: Beras Ciherang Segar Panen Baru" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Harga per Satuan (Rp)</label>
              <input type="number" step="1" min="100" name="price_per_unit" class="form-control" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Kuantitas Ditawarkan</label>
              <input type="number" step="0.01" min="0.01" name="quantity_available" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Minimal Order</label>
            <input type="number" step="0.01" min="1" name="min_order" class="form-control" value="1" required>
          </div>
          <div>
            <label class="form-label small fw-semibold">Deskripsi</label>
            <textarea name="description" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Publikasikan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
