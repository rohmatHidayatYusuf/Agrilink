<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 1080px; margin: 0 auto;">
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <form action="<?= base_url('buyer/checkout/process') ?>" method="post" id="buyerCheckoutForm">
    <?= csrf_field() ?>
    <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:20px;align-items:start;">
      <div style="display:grid;gap:20px;">
        <!-- Produk Dikelompokkan Per Penjual -->
        <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
          <h3 style="margin:0 0 14px;font-size:18px;color:#111827;">Ringkasan Produk Hasil Tani</h3>
          <?php if ($sellerCount > 1): ?>
            <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:10px 12px;font-size:12px;color:#1e40af;margin-bottom:14px;">
              Keranjang Anda berisi produk dari <strong><?= $sellerCount ?> petani</strong> berbeda. Pesanan akan otomatis dipisahkan per petani.
            </div>
          <?php endif; ?>

          <?php foreach ($groupedSellers as $group): ?>
            <div style="border:1px solid #e5e7eb;border-radius:10px;padding:14px;margin-bottom:12px;">
              <div style="font-weight:700;color:#15803d;margin-bottom:10px;">Petani: <?= esc($group['seller_name']) ?></div>
              <?php foreach ($group['items'] as $entry): ?>
                <?php $l = $entry['listing']; ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-top:1px solid #f3f4f6;font-size:14px;">
                  <div>
                    <div style="font-weight:600;color:#111827;"><?= esc($l['title']) ?></div>
                    <div style="font-size:12px;color:#6b7280;">
                      <?= number_format((float) $entry['quantity'], 2, ',', '.') ?> <?= esc($l['unit']) ?> &times; Rp <?= number_format((float) $l['price_per_unit'], 0, ',', '.') ?>
                    </div>
                  </div>
                  <div style="font-weight:700;color:#111827;">Rp <?= number_format((float) $entry['line_total'], 0, ',', '.') ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Informasi Penerima & Pengiriman -->
        <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
          <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Informasi Penerima &amp; Pengiriman</h3>
          <div style="display:grid;gap:14px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div class="form-group">
                <label class="form-label">Nama Penerima *</label>
                <input type="text" name="recipient_name" class="form-control" value="<?= esc(old('recipient_name', $buyerName)) ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">No. Telepon / WhatsApp *</label>
                <input type="text" name="recipient_phone" class="form-control" value="<?= esc(old('recipient_phone')) ?>" placeholder="08xxxxxxxxxx" required>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Metode Pengiriman *</label>
              <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="delivery_method" value="delivery" class="deliv-radio" checked>
                  <span><strong>Antar ke Alamat</strong> (Rp <?= number_format((float) $deliveryFee, 0, ',', '.') ?> / pesanan)</span>
                </label>
                <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="delivery_method" value="pickup" class="deliv-radio">
                  <span><strong>Ambil Sendiri (Pickup)</strong> (Gratis)</span>
                </label>
              </div>
            </div>

            <div class="form-group" id="addressWrap">
              <label class="form-label">Alamat Pengiriman *</label>
              <textarea name="delivery_address" id="addressInput" class="form-control" rows="2" placeholder="Jalan, Desa/Kelurahan, Kecamatan, Kabupaten/Kota..." required><?= esc(old('delivery_address')) ?></textarea>
            </div>

            <div class="form-group">
              <label class="form-label">Catatan Pesanan (Opsional)</label>
              <input type="text" name="notes" class="form-control" value="<?= esc(old('notes')) ?>" placeholder="Catatan untuk petani...">
            </div>
          </div>
        </div>

        <!-- Pembayaran Midtrans -->
        <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
          <h3 style="margin:0 0 12px;font-size:18px;color:#111827;">Metode Pembayaran</h3>
          <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:14px;font-size:13px;color:#1e40af;">
            <strong>Midtrans Snap</strong> &mdash; QRIS, Virtual Account (BCA, BNI, BRI, Mandiri, Permata), GoPay, ShopeePay, dan Kartu Kredit/Debit.
          </div>
        </div>
      </div>

      <!-- Ringkasan Total -->
      <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;position:sticky;top:20px;">
        <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Ringkasan Pembayaran</h3>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;color:#4b5563;">
          <span>Subtotal Produk</span>
          <strong>Rp <?= number_format((float) $totalSubtotal, 0, ',', '.') ?></strong>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;color:#4b5563;">
          <span>Biaya Pengiriman (<?= $sellerCount ?> pesanan)</span>
          <strong id="shippingDisplay">Rp <?= number_format((float) ($deliveryFee * $sellerCount), 0, ',', '.') ?></strong>
        </div>
        <hr style="border:none;border-top:1px solid #e5e7eb;margin:14px 0;">
        <div style="display:flex;justify-content:space-between;margin-bottom:18px;font-size:18px;font-weight:800;color:#15803d;">
          <span>Total Bayar</span>
          <span id="grandTotalDisplay">Rp <?= number_format((float) ($totalSubtotal + ($deliveryFee * $sellerCount)), 0, ',', '.') ?></span>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;background:#15803d;border-color:#15803d;padding:12px;font-size:15px;font-weight:600;">
          Buat Pesanan &amp; Bayar
        </button>
        <a href="<?= base_url('buyer/keranjang') ?>" class="btn btn-secondary" style="width:100%;margin-top:10px;text-align:center;">
          Kembali ke Keranjang
        </a>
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
