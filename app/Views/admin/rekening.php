<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">
  <div class="card" style="padding:20px;">
    <h3 style="margin:0 0 14px;">Rekening Bank Tujuan</h3>
    <table class="data-table" style="margin-bottom:16px;">
      <thead><tr><th>Bank</th><th>No. Rekening</th><th>Atas Nama</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($banks as $b): ?>
          <tr>
            <td><strong><?= esc($b['bank_name']) ?></strong></td>
            <td><?= esc($b['account_number']) ?></td>
            <td><?= esc($b['account_holder']) ?></td>
            <td><?= $b['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>
            <td>
              <form action="<?= base_url('admin/rekening/bank/toggle/' . $b['id']) ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= $b['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h4>Tambah Rekening Baru</h4>
    <form action="<?= base_url('admin/rekening/bank') ?>" method="post">
      <?= csrf_field() ?>
      <input type="text" name="bank_name" class="form-control mb-2" placeholder="Nama Bank (mis. BRI)" required>
      <input type="text" name="account_number" class="form-control mb-2" placeholder="Nomor Rekening" required>
      <input type="text" name="account_holder" class="form-control mb-2" placeholder="Nama Pemilik Rekening" required>
      <input type="text" name="instructions" class="form-control mb-2" placeholder="Instruksi Transfer (opsional)">
      <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Tambah Rekening</button>
    </form>
  </div>

  <div style="display:flex;flex-direction:column;gap:20px;">
    <div class="card" style="padding:20px;">
      <h3 style="margin:0 0 14px;">Konfigurasi Pembayaran</h3>
      <form action="<?= base_url('admin/rekening/config') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-2">
          <label class="form-label">Batas Waktu Transfer Bank (Menit)</label>
          <input type="number" name="payment_expiry_minutes" class="form-control" value="<?= esc($expiryMinutes) ?>" min="15">
        </div>
        <div class="mb-2">
          <label class="form-label">Batas Waktu QRIS (Menit)</label>
          <input type="number" name="qris_expiry_minutes" class="form-control" value="<?= esc($qrisExpiry) ?>" min="5">
        </div>
        <div class="mb-2">
          <label class="form-label">Mode QRIS</label>
          <select name="qris_mode" class="form-control">
            <option value="simulation" <?= $qrisMode === 'simulation' ? 'selected' : '' ?>>Simulation (Development)</option>
            <option value="midtrans" <?= $qrisMode === 'midtrans' ? 'selected' : '' ?>>Midtrans Core API</option>
          </select>
        </div>
        <label style="display:flex;align-items:center;gap:8px;margin:10px 0;">
          <input type="checkbox" name="use_unique_code" value="1" <?= $useUniqueCode === '1' ? 'checked' : '' ?>>
          <span>Gunakan Kode Unik 3 Digit untuk Transfer Bank</span>
        </label>
        <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Simpan Konfigurasi</button>
      </form>
    </div>

    <div class="card" style="padding:20px;">
      <h3 style="margin:0 0 14px;">Tarif Pengiriman Kurir</h3>
      <table class="data-table" style="margin-bottom:14px;">
        <thead><tr><th>Kurir</th><th>Layanan</th><th>Estimasi</th><th>Tarif</th></tr></thead>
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
      <form action="<?= base_url('admin/rekening/shipping') ?>" method="post">
        <?= csrf_field() ?>
        <input type="text" name="courier_name" class="form-control mb-2" placeholder="Nama Kurir" required>
        <input type="text" name="service_name" class="form-control mb-2" placeholder="Layanan (mis. REG)" required>
        <input type="text" name="estimated_days" class="form-control mb-2" placeholder="Estimasi (mis. 2-3 Hari)" required>
        <input type="number" name="base_cost" class="form-control mb-2" placeholder="Tarif (Rp)" required>
        <button type="submit" class="btn btn-outline">Tambah Tarif Kurir</button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
