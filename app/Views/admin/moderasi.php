<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm mb-4">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Moderasi Produk Saprotan</h3>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Produk</th>
            <th>Supplier</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td><strong><?= esc($p['name']) ?></strong></td>
              <td><?= esc($p['supplier_name']) ?></td>
              <td>Rp <?= number_format((float) $p['price'], 0, ',', '.') ?></td>
              <td><span class="badge <?= $p['status'] === 'active' ? 'text-bg-success' : 'text-bg-danger' ?>"><?= esc($p['status']) ?></span></td>
              <td>
                <form action="<?= base_url('admin/moderasi/product/' . $p['id']) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $p['status'] === 'active' ? 'moderated' : 'active' ?>">
                  <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <?= $p['status'] === 'active' ? 'Moderasi' : 'Pulihkan' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Moderasi Penawaran Hasil Tani</h3>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Judul</th>
            <th>Petani</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($listings as $l): ?>
            <tr>
              <td><strong><?= esc($l['title']) ?></strong></td>
              <td><?= esc($l['seller_name']) ?></td>
              <td>Rp <?= number_format((float) $l['price_per_unit'], 0, ',', '.') ?></td>
              <td><span class="badge <?= $l['status'] === 'active' ? 'text-bg-success' : 'text-bg-danger' ?>"><?= esc($l['status']) ?></span></td>
              <td>
                <form action="<?= base_url('admin/moderasi/listing/' . $l['id']) ?>" method="post" class="d-inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $l['status'] === 'active' ? 'moderated' : 'active' ?>">
                  <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <?= $l['status'] === 'active' ? 'Moderasi' : 'Pulihkan' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
