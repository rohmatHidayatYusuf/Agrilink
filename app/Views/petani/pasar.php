<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="margin-bottom: 1.25rem;">
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahListing">+ Buat Penawaran Hasil Tani</button>
</div>

<div class="card">
  <div class="card-header">
    <h3>Daftar Penawaran Saya di Pasar Hasil Tani</h3>
  </div>
  <div class="card-body">
    <?php if (empty($listings)): ?>
      <p style="color: var(--slate-500);">Belum ada penawaran hasil panen yang dipublikasikan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                <td><span class="badge badge-success"><?= esc($item['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal-overlay" id="modalTambahListing">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Publikasikan Hasil Panen</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('petani/pasar/store') ?>" method="post">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Pilih Catatan Panen</label>
          <select name="harvest_record_id" class="form-control" required>
            <?php foreach ($records as $rec): ?>
              <?php $rem = (float) $rec['quantity'] - (float) $rec['quantity_sold']; ?>
              <option value="<?= esc($rec['id']) ?>"><?= esc($rec['commodity']) ?> (Sisa: <?= $rem ?> <?= esc($rec['unit']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Judul Penawaran</label>
          <input type="text" name="title" class="form-control" placeholder="contoh: Beras Ciherang Segar Panen Baru" required>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Harga per Satuan (Rp)</label>
            <input type="number" step="100" min="100" name="price_per_unit" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kuantitas Ditawarkan</label>
            <input type="number" step="0.01" min="0.01" name="quantity_available" class="form-control" required>
          </div>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Minimal Order</label>
          <input type="number" step="0.01" min="1" name="min_order" class="form-control" value="1" required>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Publikasikan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
