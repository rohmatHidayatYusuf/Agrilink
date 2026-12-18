<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4 align-items-start">
  <div class="col-lg-6">
    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h3 class="h6 fw-bold mb-0">Rekening Bank Tujuan</h3>
      </div>
      <div class="card-body">
        <div class="table-responsive mb-4">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Bank</th>
                <th>No. Rekening</th>
                <th>Atas Nama</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($banks as $b): ?>
                <tr>
                  <td><strong><?= esc($b['bank_name']) ?></strong></td>
                  <td><?= esc($b['account_number']) ?></td>
                  <td><?= esc($b['account_holder']) ?></td>
                  <td>
                    <span class="badge <?= $b['is_active'] ? 'text-bg-success' : 'text-bg-secondary' ?>">
                      <?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                  </td>
                  <td>
                    <form action="<?= base_url('admin/rekening/bank/toggle/' . $b['id']) ?>" method="post">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-outline-secondary btn-sm"><?= $b['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <h4 class="h6 fw-bold mb-3">Tambah Rekening Baru</h4>
        <form action="<?= base_url('admin/rekening/bank') ?>" method="post">
          <?= csrf_field() ?>
          <input type="text" name="bank_name" class="form-control mb-2" placeholder="Nama Bank (mis. BRI)" required>
          <input type="text" name="account_number" class="form-control mb-2" placeholder="Nomor Rekening" required>
          <input type="text" name="account_holder" class="form-control mb-2" placeholder="Nama Pemilik Rekening" required>
          <input type="text" name="instructions" class="form-control mb-3" placeholder="Instruksi Transfer (opsional)">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Rekening
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6 d-flex flex-column gap-4">
    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h3 class="h6 fw-bold mb-0">Konfigurasi Pembayaran</h3>
      </div>
      <div class="card-body">
        <form action="<?= base_url('admin/rekening/config') ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Batas Waktu Transfer Bank (Menit)</label>
            <input type="number" name="payment_expiry_minutes" class="form-control" value="<?= esc($expiryMinutes) ?>" min="15">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Batas Waktu QRIS (Menit)</label>
            <input type="number" name="qris_expiry_minutes" class="form-control" value="<?= esc($qrisExpiry) ?>" min="5">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Mode QRIS</label>
            <select name="qris_mode" class="form-select">
              <option value="simulation" <?= $qrisMode === 'simulation' ? 'selected' : '' ?>>Simulation (Development)</option>
              <option value="midtrans" <?= $qrisMode === 'midtrans' ? 'selected' : '' ?>>Midtrans Core API</option>
            </select>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="useUniqueCode" name="use_unique_code" value="1" <?= $useUniqueCode === '1' ? 'checked' : '' ?>>
            <label class="form-check-label small" for="useUniqueCode">
              Gunakan Kode Unik 3 Digit untuk Transfer Bank
            </label>
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i> Simpan Konfigurasi
          </button>
        </form>
      </div>
    </div>

    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h3 class="h6 fw-bold mb-0">Tarif Pengiriman Kurir</h3>
      </div>
      <div class="card-body">
        <div class="table-responsive mb-3">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Kurir</th>
                <th>Layanan</th>
                <th>Estimasi</th>
                <th>Tarif</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rates as $r): ?>
                <tr>
                  <td><?= esc($r['courier_name']) ?></td>
                  <td><?= esc($r['service_name']) ?></td>
                  <td><?= esc($r['estimated_days']) ?></td>
                  <td>Rp <?= number_format((float) $r['base_cost'], 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <form action="<?= base_url('admin/rekening/shipping') ?>" method="post">
          <?= csrf_field() ?>
          <div class="row g-2 mb-2">
            <div class="col-sm-6">
              <input type="text" name="courier_name" class="form-control" placeholder="Nama Kurir" required>
            </div>
            <div class="col-sm-6">
              <input type="text" name="service_name" class="form-control" placeholder="Layanan (mis. REG)" required>
            </div>
            <div class="col-sm-6">
              <input type="text" name="estimated_days" class="form-control" placeholder="Estimasi (mis. 2-3 Hari)" required>
            </div>
            <div class="col-sm-6">
              <input type="number" name="base_cost" class="form-control" placeholder="Tarif (Rp)" required>
            </div>
          </div>
          <button type="submit" class="btn btn-outline-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tarif Kurir
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
