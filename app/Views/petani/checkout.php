<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 1140px; margin: 0 auto;">
  <!-- Stepper -->
  <div class="card mb-4" style="border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px 24px; background: #fff;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;font-size:14px;">
      <span style="color:#15803d;font-weight:600;">1. Keranjang</span>
      <span style="color:#9ca3af;">→</span>
      <span style="background:#15803d;color:#fff;padding:4px 12px;border-radius:999px;font-weight:600;">2. Checkout & Pengiriman</span>
      <span style="color:#9ca3af;">→</span>
      <span style="color:#6b7280;">3. Pembayaran</span>
      <span style="color:#9ca3af;">→</span>
      <span style="color:#6b7280;">4. Konfirmasi</span>
    </div>
  </div>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-4"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <form action="<?= base_url('petani/checkout/process') ?>" method="post" id="checkoutForm">
    <?= csrf_field() ?>
    <input type="hidden" name="is_direct_buy" value="<?= ! empty($isDirectBuy) ? '1' : '0' ?>">
    <div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">
      <!-- Left Column -->
      <div style="display:flex;flex-direction:column;gap:20px;">
        <!-- Informasi Penerima -->
        <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
          <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Informasi Penerima</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
            <div>
              <label class="form-label">Nama Penerima *</label>
              <input type="text" name="recipient_name" class="form-control" required value="<?= esc(old('recipient_name', $user['nama_lengkap'] ?? '')) ?>">
            </div>
            <div>
              <label class="form-label">Nomor Telepon *</label>
              <input type="text" name="recipient_phone" class="form-control" required value="<?= esc(old('recipient_phone', $user['telepon'] ?? '')) ?>">
            </div>
          </div>
          <div id="addressFieldsWrap" style="margin-top:14px;">
            <div style="margin-bottom:12px;">
              <label class="form-label">Alamat Lengkap <span class="addr-req">*</span></label>
              <textarea name="shipping_address" class="form-control" rows="2" placeholder="Nama jalan, RT/RW, patokan"><?= esc(old('shipping_address', $user['alamat'] ?? '')) ?></textarea>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div>
                <label class="form-label">Provinsi <span class="addr-req">*</span></label>
                <input type="text" name="province" class="form-control" value="<?= esc(old('province')) ?>" placeholder="Contoh: Jawa Barat">
              </div>
              <div>
                <label class="form-label">Kabupaten / Kota <span class="addr-req">*</span></label>
                <input type="text" name="city" class="form-control" value="<?= esc(old('city')) ?>" placeholder="Contoh: Kab. Sukabumi">
              </div>
              <div>
                <label class="form-label">Kecamatan</label>
                <input type="text" name="district" class="form-control" value="<?= esc(old('district')) ?>">
              </div>
              <div>
                <label class="form-label">Desa / Kelurahan</label>
                <input type="text" name="village" class="form-control" value="<?= esc(old('village')) ?>">
              </div>
              <div>
                <label class="form-label">Kode Pos</label>
                <input type="text" name="postal_code" class="form-control" value="<?= esc(old('postal_code')) ?>">
              </div>
            </div>
          </div>
          <div style="margin-top:12px;">
            <label class="form-label">Catatan Tambahan (Opsional)</label>
            <input type="text" name="notes" class="form-control" value="<?= esc(old('notes')) ?>" placeholder="Catatan untuk penjual atau kurir">
          </div>
        </div>

        <!-- Ringkasan Produk & Pilihan Pengiriman per Supplier -->
        <?php foreach ($supplierGroups as $group): $sid = $group['supplier_id']; ?>
          <div class="card supplier-group-card" data-supplier-id="<?= $sid ?>" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
            <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f3f4f6;padding-bottom:12px;margin-bottom:14px;">
              <div>
                <strong style="font-size:16px;color:#15803d;"><?= esc($group['supplier_name']) ?></strong>
                <div style="font-size:12px;color:#6b7280;"><?= esc($group['supplier_address']) ?></div>
              </div>
              <span style="font-size:13px;color:#374151;">Subtotal: <strong>Rp <?= number_format($group['subtotal'], 0, ',', '.') ?></strong></span>
            </div>

            <?php foreach ($group['items'] as $item): ?>
              <input type="hidden" name="items[<?= $sid ?>][<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>">
              <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px dashed #f3f4f6;">
                <div style="display:flex;align-items:center;gap:12px;">
                  <?php if (! empty($item['image'])): ?>
                    <img src="<?= str_starts_with($item['image'], 'http') ? esc($item['image']) : base_url($item['image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #e5e7eb;">
                  <?php else: ?>
                    <div style="width:48px;height:48px;border-radius:8px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;color:#15803d;font-weight:700;">S</div>
                  <?php endif; ?>
                  <div>
                    <div style="font-weight:600;color:#111827;"><?= esc($item['name']) ?></div>
                    <div style="font-size:13px;color:#6b7280;">
                      <?= rtrim(rtrim(number_format($item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?> × Rp <?= number_format($item['price'], 0, ',', '.') ?>
                    </div>
                  </div>
                </div>
                <div style="font-weight:600;color:#111827;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
              </div>
            <?php endforeach; ?>

            <!-- Pilihan Pengiriman -->
            <div style="margin-top:16px;">
              <label class="form-label" style="font-weight:600;">Metode Penerimaan Barang</label>
              <div style="display:flex;gap:12px;margin-bottom:12px;">
                <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="shipping_method[<?= $sid ?>]" value="courier" class="ship-method-radio" data-sid="<?= $sid ?>" checked>
                  <span><strong>Kurir Pengiriman</strong></span>
                </label>
                <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="radio" name="shipping_method[<?= $sid ?>]" value="pickup" class="ship-method-radio" data-sid="<?= $sid ?>">
                  <span><strong>Pick Up (Ambil Sendiri)</strong> — Rp 0</span>
                </label>
              </div>

              <div id="courierBox_<?= $sid ?>">
                <select name="shipping_rate_id[<?= $sid ?>]" class="form-control courier-select" data-sid="<?= $sid ?>">
                  <?php foreach ($shippingRates as $rate): ?>
                    <option value="<?= $rate['id'] ?>" data-cost="<?= (float) $rate['base_cost'] ?>">
                      <?= esc($rate['courier_name']) ?> - <?= esc($rate['service_name']) ?> (Est. <?= esc($rate['estimated_days']) ?>) — Rp <?= number_format($rate['base_cost'], 0, ',', '.') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div id="pickupBox_<?= $sid ?>" style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px;font-size:13px;color:#166534;">
                <div><strong>Lokasi Pengambilan:</strong> <?= esc($group['supplier_name']) ?></div>
                <div>Alamat: <?= esc($group['supplier_address']) ?> | Telp: <?= esc($group['supplier_phone']) ?></div>
                <div>Jadwal: Senin - Sabtu, 08:00 - 16:00 WIB</div>
                <div>Instruksi: Tunjukkan nomor pesanan kepada petugas supplier saat pengambilan barang.</div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

        <!-- Metode Pembayaran -->
        <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
          <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Metode Pembayaran</h3>
          <div style="display:flex;gap:12px;margin-bottom:16px;">
            <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
              <input type="radio" name="payment_method" value="bank_transfer" class="pay-method-radio" checked>
              <span><strong>Transfer Bank Manual</strong></span>
            </label>
            <label style="flex:1;border:1px solid #d1d5db;border-radius:8px;padding:12px;cursor:pointer;display:flex;align-items:center;gap:8px;">
              <input type="radio" name="payment_method" value="qris" class="pay-method-radio">
              <span><strong>QRIS</strong> <?= $qrisMode === 'simulation' ? '(Mode Simulasi)' : '' ?></span>
            </label>
          </div>

          <div id="bankListWrap">
            <label class="form-label">Pilih Bank Tujuan *</label>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <?php foreach ($bankAccounts as $idx => $bank): ?>
                <label style="border:1px solid #d1d5db;border-radius:8px;padding:10px 12px;cursor:pointer;display:flex;align-items:flex-start;gap:8px;">
                  <input type="radio" name="bank_account_id" value="<?= $bank['id'] ?>" <?= $idx === 0 ? 'checked' : '' ?> style="margin-top:4px;">
                  <div>
                    <div style="font-weight:700;color:#111827;"><?= esc($bank['bank_name']) ?></div>
                    <div style="font-size:12px;color:#4b5563;"><?= esc($bank['account_number']) ?></div>
                    <div style="font-size:11px;color:#6b7280;">a.n <?= esc($bank['account_holder']) ?></div>
                  </div>
                </label>
              <?php endforeach; ?>
            </div>
          </div>

          <div id="qrisInfoWrap" style="display:none;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px;font-size:13px;color:#166534;">
            QR Code dinamis akan dibuat otomatis setelah Anda menekan tombol <strong>Buat Pesanan & Bayar</strong>.
          </div>
        </div>
      </div>

      <!-- Right Column: Ringkasan Total -->
      <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;position:sticky;top:20px;">
        <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Ringkasan Pembayaran</h3>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;color:#4b5563;">
          <span>Total Harga Produk</span>
          <span id="summarySubtotal">Rp <?= number_format($grandSubtotal, 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;color:#4b5563;">
          <span>Biaya Pengiriman</span>
          <span id="summaryShipping">Rp 0</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;color:#4b5563;">
          <span>Biaya Tambahan</span>
          <span>Rp 0</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:14px;font-size:14px;color:#4b5563;">
          <span>Diskon</span>
          <span>Rp 0</span>
        </div>
        <hr style="border:none;border-top:1px solid #e5e7eb;margin:12px 0;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
          <strong style="font-size:16px;color:#111827;">Total Pembayaran</strong>
          <strong id="summaryTotal" style="font-size:20px;color:#15803d;">Rp <?= number_format($grandSubtotal, 0, ',', '.') ?></strong>
        </div>
        <?php if ($useUniqueCode): ?>
          <p style="font-size:12px;color:#6b7280;margin-bottom:16px;">* Untuk Transfer Bank manual, sistem akan menambahkan kode unik 3 digit pada halaman pembayaran.</p>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary w-100" style="width:100%;padding:12px;font-weight:700;background:#15803d;border-color:#15803d;border-radius:8px;">
          Buat Pesanan & Bayar
        </button>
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

  document.querySelectorAll('.pay-method-radio').forEach((el) => {
    el.addEventListener('change', () => {
      const isBank = document.querySelector('.pay-method-radio:checked').value === 'bank_transfer';
      document.getElementById('bankListWrap').style.display = isBank ? 'block' : 'none';
      document.getElementById('qrisInfoWrap').style.display = isBank ? 'none' : 'block';
    });
  });

  recalc();
});
</script>
<?= $this->endSection() ?>
