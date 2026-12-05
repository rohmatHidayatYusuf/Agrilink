<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="margin-bottom: 1.5rem;">
  <div class="card-header">
    <h3>Moderasi Produk Saprotan</h3>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="data-table">
        <thead>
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
              <td><span class="badge <?= $p['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= esc($p['status']) ?></span></td>
              <td>
                <form action="<?= base_url('admin/moderasi/product/' . $p['id']) ?>" method="post" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $p['status'] === 'active' ? 'moderated' : 'active' ?>">
                  <button type="submit" class="btn btn-outline btn-sm">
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

<div class="card">
  <div class="card-header">
    <h3>Moderasi Penawaran Hasil Tani</h3>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="data-table">
        <thead>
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
              <td><span class="badge <?= $l['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>"><?= esc($l['status']) ?></span></td>
              <td>
                <form action="<?= base_url('admin/moderasi/listing/' . $l['id']) ?>" method="post" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="status" value="<?= $l['status'] === 'active' ? 'moderated' : 'active' ?>">
                  <button type="submit" class="btn btn-outline btn-sm">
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
