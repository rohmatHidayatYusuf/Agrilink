<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 1140px;">
  <!-- Stepper -->
  <div class="card border shadow-sm mb-4">
    <div class="card-body py-3 px-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 small">
        <span class="text-primary fw-semibold">1. Keranjang</span>
        <i class="bi bi-arrow-right text-secondary"></i>
        <span class="badge text-bg-primary rounded-pill px-3 py-2">2. Checkout &amp; Pengiriman</span>
        <i class="bi bi-arrow-right text-secondary"></i>
        <span class="text-secondary">3. Pembayaran</span>
        <i class="bi bi-arrow-right text-secondary"></i>
        <span class="text-secondary">4. Konfirmasi</span>
      </div>
    </div>
  </div>

  <form action="<?= base_url('petani/checkout/process') ?>" method="post" id="checkoutForm">
    <?= csrf_field() ?>
    <input type="hidden" name="is_direct_buy" value="<?= ! empty($isDirectBuy) ? '1' : '0' ?>">
    <div class="row g-4 align-items-start">
      <!-- Left Column -->
      <div class="col-lg-8 d-flex flex-column gap-4">
        <!-- Informasi Penerima -->
        <div class="card border shadow-sm">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Informasi Penerima</h3>
          </div>
          <div class="card-body">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">Nama Penerima *</label>
                <input type="text" name="recipient_name" class="form-control" required value="<?= esc(old('recipient_name', $user['nama_lengkap'] ?? '')) ?>">
              </div>
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">Nomor Telepon *</label>
                <input type="text" name="recipient_phone" class="form-control" required value="<?= esc(old('recipient_phone', $user['telepon'] ?? '')) ?>">
              </div>
            </div>

            <div id="addressFieldsWrap">
              <div class="mb-3">
                <label class="form-label small fw-semibold">Alamat Lengkap <span class="addr-req text-danger">*</span></label>
                <textarea name="shipping_address" class="form-control" rows="2" placeholder="Nama jalan, RT/RW, patokan"><?= esc(old('shipping_address', $user['alamat'] ?? '')) ?></textarea>
              </div>
              <div class="row g-3 mb-3">
                <div class="col-sm-6">
                  <label class="form-label small fw-semibold">Provinsi <span class="addr-req text-danger">*</span></label>
                  <input type="text" name="province" class="form-control" value="<?= esc(old('province')) ?>" placeholder="Contoh: Jawa Barat">
                </div>
                <div class="col-sm-6">
                  <label class="form-label small fw-semibold">Kabupaten / Kota <span class="addr-req text-danger">*</span></label>
                  <input type="text" name="city" class="form-control" value="<?= esc(old('city')) ?>" placeholder="Contoh: Kab. Sukabumi">
                </div>
                <div class="col-sm-4">
                  <label class="form-label small fw-semibold">Kecamatan</label>
                  <input type="text" name="district" class="form-control" value="<?= esc(old('district')) ?>">
                </div>
                <div class="col-sm-4">
                  <label class="form-label small fw-semibold">Desa / Kelurahan</label>
                  <input type="text" name="village" class="form-control" value="<?= esc(old('village')) ?>">
                </div>
                <div class="col-sm-4">
                  <label class="form-label small fw-semibold">Kode Pos</label>
                  <input type="text" name="postal_code" class="form-control" value="<?= esc(old('postal_code')) ?>">
                </div>
              </div>
            </div>

            <div>
              <label class="form-label small fw-semibold">Catatan Tambahan (Opsional)</label>
              <input type="text" name="notes" class="form-control" value="<?= esc(old('notes')) ?>" placeholder="Catatan untuk penjual atau kurir">
            </div>
          </div>
        </div>

        <!-- Ringkasan Produk & Pilihan Pengiriman per Supplier -->
        <?php foreach ($supplierGroups as $group): $sid = $group['supplier_id']; ?>
          <div class="card border shadow-sm supplier-group-card" data-supplier-id="<?= $sid ?>">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
              <div>
                <strong class="text-primary"><?= esc($group['supplier_name']) ?></strong>
                <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($group['supplier_address']) ?></div>
              </div>
              <span class="small text-secondary">Subtotal: <strong class="text-dark">Rp <?= number_format($group['subtotal'], 0, ',', '.') ?></strong></span>
            </div>
            <div class="card-body">
              <?php foreach ($group['items'] as $item): ?>
                <input type="hidden" name="items[<?= $sid ?>][<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                  <div class="d-flex align-items-center gap-3">
                    <?php if (! empty($item['image'])): ?>
                      <img src="<?= str_starts_with($item['image'], 'http') ? esc($item['image']) : base_url($item['image']) ?>" alt="" class="rounded border object-fit-cover" style="width: 48px; height: 48px;">
                    <?php else: ?>
                      <div class="rounded bg-success-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">S</div>
                    <?php endif; ?>
                    <div>
                      <div class="fw-semibold text-dark small"><?= esc($item['name']) ?></div>
                      <div class="text-secondary" style="font-size: 0.78rem;">
                        <?= rtrim(rtrim(number_format($item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?> &times; Rp <?= number_format($item['price'], 0, ',', '.') ?>
                      </div>
                    </div>
                  </div>
                  <div class="fw-semibold text-dark small">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                </div>
              <?php endforeach; ?>

              <!-- Pilihan Pengiriman -->
              <div class="mt-3">
                <label class="form-label small fw-semibold">Metode Penerimaan Barang</label>
                <div class="row g-2 mb-2">
                  <div class="col-sm-6">
                    <label class="border rounded-3 p-2 px-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                      <input type="radio" name="shipping_method[<?= $sid ?>]" value="courier" class="form-check-input ship-method-radio mt-0" data-sid="<?= $sid ?>" checked>
                      <span class="small fw-semibold">Kurir Pengiriman</span>
                    </label>
                  </div>
                  <div class="col-sm-6">
                    <label class="border rounded-3 p-2 px-3 d-flex align-items-center gap-2 w-100" style="cursor: pointer;">
                      <input type="radio" name="shipping_method[<?= $sid ?>]" value="pickup" class="form-check-input ship-method-radio mt-0" data-sid="<?= $sid ?>">
                      <span class="small"><strong>Pick Up (Ambil Sendiri)</strong> — Rp 0</span>
                    </label>
                  </div>
                </div>

                <div id="courierBox_<?= $sid ?>">
                  <select name="shipping_rate_id[<?= $sid ?>]" class="form-select courier-select" data-sid="<?= $sid ?>">
                    <?php foreach ($shippingRates as $rate): ?>
                      <option value="<?= $rate['id'] ?>" data-cost="<?= (float) $rate['base_cost'] ?>">
                        <?= esc($rate['courier_name']) ?> - <?= esc($rate['service_name']) ?> (Est. <?= esc($rate['estimated_days']) ?>) — Rp <?= number_format($rate['base_cost'], 0, ',', '.') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div id="pickupBox_<?= $sid ?>" class="alert alert-success small mb-0" style="display:none;">
                  <div><strong>Lokasi Pengambilan:</strong> <?= esc($group['supplier_name']) ?></div>
                  <div>Alamat: <?= esc($group['supplier_address']) ?> | Telp: <?= esc($group['supplier_phone']) ?></div>
                  <div>Jadwal: Senin - Sabtu, 08:00 - 16:00 WIB</div>
                  <div>Instruksi: Tunjukkan nomor pesanan kepada petugas supplier saat pengambilan barang.</div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Right Column: Ringkasan Total -->
      <div class="col-lg-4">
        <div class="card border shadow-sm sticky-top" style="top: 84px;">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Ringkasan Pembayaran</h3>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2 small text-secondary">
              <span>Total Harga Produk</span>
              <span id="summarySubtotal">Rp <?= number_format($grandSubtotal, 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2 small text-secondary">
              <span>Biaya Pengiriman</span>
              <span id="summaryShipping">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-2 small text-secondary">
              <span>Biaya Tambahan</span>
              <span>Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-3 small text-secondary">
              <span>Diskon</span>
              <span>Rp 0</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <strong class="text-dark">Total Pembayaran</strong>
              <strong id="summaryTotal" class="fs-5 text-primary">Rp <?= number_format($grandSubtotal, 0, ',', '.') ?></strong>
            </div>
            <?php if ($useUniqueCode): ?>
              <p class="text-secondary mb-3" style="font-size: 0.75rem;">* Untuk Transfer Bank manual, sistem akan menambahkan kode unik 3 digit pada halaman pembayaran.</p>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
              Buat Pesanan &amp; Bayar
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const baseSubtotal = <?= json_encode((float) $grandSubtotal) ?>;
  const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

  function recalc() {
    let shippingTotal = 0;
    let anyCourier = false;
    document.querySelectorAll('.supplier-group-card').forEach((card) => {
      const sid = card.dataset.supplierId;
      const checked = card.querySelector('.ship-method-radio:checked');
      const method = checked ? checked.value : 'courier';
      const courierBox = document.getElementById('courierBox_' + sid);
      const pickupBox = document.getElementById('pickupBox_' + sid);

      if (method === 'courier') {
        anyCourier = true;
        courierBox.style.display = 'block';
        pickupBox.style.display = 'none';
        const sel = card.querySelector('.courier-select');
        if (sel && sel.selectedOptions[0]) {
          shippingTotal += parseFloat(sel.selectedOptions[0].dataset.cost || '0');
        }
      } else {
        courierBox.style.display = 'none';
        pickupBox.style.display = 'block';
      }
    });

    document.querySelectorAll('.addr-req').forEach((el) => {
      el.style.display = anyCourier ? 'inline' : 'none';
    });

    document.getElementById('summaryShipping').textContent = fmt(shippingTotal);
    document.getElementById('summaryTotal').textContent = fmt(baseSubtotal + shippingTotal);
  }

  document.querySelectorAll('.ship-method-radio, .courier-select').forEach((el) => {
    el.addEventListener('change', recalc);
  });

  recalc();
});
</script>
<?= $this->endSection() ?>
