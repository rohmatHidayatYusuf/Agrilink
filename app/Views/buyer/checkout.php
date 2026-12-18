<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 1080px;">
  <form action="<?= base_url('buyer/checkout/process') ?>" method="post" id="buyerCheckoutForm">
    <?= csrf_field() ?>
    <div class="row g-4 align-items-start">
      <div class="col-lg-7 d-flex flex-column gap-4">
        <!-- Produk Dikelompokkan Per Penjual -->
        <div class="card border shadow-sm">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Ringkasan Produk Hasil Tani</h3>
          </div>
          <div class="card-body">
            <?php if ($sellerCount > 1): ?>
              <div class="alert alert-info small mb-3">
                Keranjang Anda berisi produk dari <strong><?= $sellerCount ?> petani</strong> berbeda. Pesanan akan otomatis dipisahkan per petani.
              </div>
            <?php endif; ?>

            <?php foreach ($groupedSellers as $group): ?>
              <div class="border rounded-3 p-3 mb-3">
                <div class="fw-bold text-primary mb-2">Petani: <?= esc($group['seller_name']) ?></div>
                <?php foreach ($group['items'] as $entry): ?>
                  <?php $l = $entry['listing']; ?>
                  <div class="d-flex justify-content-between align-items-center py-2 border-top small">
                    <div>
                      <div class="fw-semibold text-dark"><?= esc($l['title']) ?></div>
                      <div class="text-secondary">
                        <?= number_format((float) $entry['quantity'], 2, ',', '.') ?> <?= esc($l['unit']) ?> &times; Rp <?= number_format((float) $l['price_per_unit'], 0, ',', '.') ?>
                      </div>
                    </div>
                    <div class="fw-bold text-dark">Rp <?= number_format((float) $entry['line_total'], 0, ',', '.') ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Informasi Penerima & Pengiriman -->
        <div class="card border shadow-sm">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Informasi Penerima &amp; Pengiriman</h3>
          </div>
          <div class="card-body">
            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">Nama Penerima *</label>
                <input type="text" name="recipient_name" class="form-control" value="<?= esc(old('recipient_name', $buyerName)) ?>" required>
              </div>
              <div class="col-sm-6">
                <label class="form-label small fw-semibold">No. Telepon / WhatsApp *</label>
                <input type="text" name="recipient_phone" class="form-control" value="<?= esc(old('recipient_phone')) ?>" placeholder="08xxxxxxxxxx" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Metode Pengiriman *</label>
              <div class="row g-2">
                <div class="col-sm-6">
                  <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100 h-100" style="cursor: pointer;">
                    <input type="radio" name="delivery_method" value="delivery" class="form-check-input deliv-radio mt-0" checked>
                    <span class="small"><strong>Antar ke Alamat</strong> (Rp <?= number_format((float) $deliveryFee, 0, ',', '.') ?> / pesanan)</span>
                  </label>
                </div>
                <div class="col-sm-6">
                  <label class="border rounded-3 p-3 d-flex align-items-center gap-2 w-100 h-100" style="cursor: pointer;">
                    <input type="radio" name="delivery_method" value="pickup" class="form-check-input deliv-radio mt-0">
                    <span class="small"><strong>Ambil Sendiri (Pickup)</strong> (Gratis)</span>
                  </label>
                </div>
              </div>
            </div>

            <div class="mb-3" id="addressWrap">
              <label class="form-label small fw-semibold">Alamat Pengiriman *</label>
              <textarea name="delivery_address" id="addressInput" class="form-control" rows="2" placeholder="Jalan, Desa/Kelurahan, Kecamatan, Kabupaten/Kota..." required><?= esc(old('delivery_address')) ?></textarea>
            </div>

            <div>
              <label class="form-label small fw-semibold">Catatan Pesanan (Opsional)</label>
              <input type="text" name="notes" class="form-control" value="<?= esc(old('notes')) ?>" placeholder="Catatan untuk petani...">
            </div>
          </div>
        </div>

        <!-- Pembayaran Midtrans -->
        <div class="card border shadow-sm">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Metode Pembayaran</h3>
          </div>
          <div class="card-body">
            <div class="alert alert-info small mb-0">
              <strong>Midtrans Snap</strong> &mdash; QRIS, Virtual Account (BCA, BNI, BRI, Mandiri, Permata), GoPay, ShopeePay, dan Kartu Kredit/Debit.
            </div>
          </div>
        </div>
      </div>

      <!-- Ringkasan Total -->
      <div class="col-lg-5">
        <div class="card border shadow-sm sticky-top" style="top: 84px;">
          <div class="card-header bg-white py-3">
            <h3 class="h6 fw-bold mb-0">Ringkasan Pembayaran</h3>
          </div>
          <div class="card-body">
            <div class="d-flex justify-content-between mb-2 small text-secondary">
              <span>Subtotal Produk</span>
              <strong class="text-dark">Rp <?= number_format((float) $totalSubtotal, 0, ',', '.') ?></strong>
            </div>
            <div class="d-flex justify-content-between mb-2 small text-secondary">
              <span>Biaya Pengiriman (<?= $sellerCount ?> pesanan)</span>
              <strong class="text-dark" id="shippingDisplay">Rp <?= number_format((float) ($deliveryFee * $sellerCount), 0, ',', '.') ?></strong>
            </div>
            <hr>
            <div class="d-flex justify-content-between mb-3 fs-5 fw-bold text-primary">
              <span>Total Bayar</span>
              <span id="grandTotalDisplay">Rp <?= number_format((float) ($totalSubtotal + ($deliveryFee * $sellerCount)), 0, ',', '.') ?></span>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mb-2">
              Buat Pesanan &amp; Bayar
            </button>
            <a href="<?= base_url('buyer/keranjang') ?>" class="btn btn-outline-secondary w-100">
              Kembali ke Keranjang
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const subtotal = <?= (float) $totalSubtotal ?>;
  const feePerSeller = <?= (float) $deliveryFee ?>;
  const sellerCount = <?= (int) $sellerCount ?>;
  const addressInput = document.getElementById('addressInput');
  const shippingDisplay = document.getElementById('shippingDisplay');
  const grandTotalDisplay = document.getElementById('grandTotalDisplay');

  const formatRp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

  document.querySelectorAll('.deliv-radio').forEach((radio) => {
    radio.addEventListener('change', () => {
      const method = document.querySelector('.deliv-radio:checked').value;
      const ship = method === 'delivery' ? (feePerSeller * sellerCount) : 0;
      shippingDisplay.textContent = formatRp(ship);
      grandTotalDisplay.textContent = formatRp(subtotal + ship);
      addressInput.required = (method === 'delivery');
    });
  });
});
</script>
<?= $this->endSection() ?>
