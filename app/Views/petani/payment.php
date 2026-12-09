<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 820px; margin: 0 auto;">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:24px;background:#fff;">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f3f4f6;padding-bottom:14px;margin-bottom:18px;">
      <div>
        <h3 style="margin:0;font-size:20px;color:#111827;">Pembayaran Pesanan <?= esc($order['order_number']) ?></h3>
        <div style="font-size:13px;color:#6b7280;">Supplier: <?= esc($order['supplier_name']) ?></div>
      </div>
      <span style="padding:6px 12px;border-radius:999px;font-size:12px;font-weight:600;background:#fef3c7;color:#92400e;" id="payStatusBadge">
        <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
      </span>
    </div>

    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
      <div>
        <div style="font-size:13px;color:#166534;">Total yang Harus Dibayar</div>
        <div style="font-size:26px;font-weight:800;color:#15803d;">Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></div>
        <?php if (! empty($tx['unique_code'])): ?>
          <div style="font-size:12px;color:#166534;">Termasuk kode unik Rp <?= number_format((float) $tx['unique_code'], 0, ',', '.') ?></div>
        <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
      </div>
      <?php if (! empty($tx['expires_at'])): ?>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#166534;">Batas Waktu Pembayaran</div>
          <div style="font-weight:700;color:#111827;"><?= esc($tx['expires_at']) ?></div>
          <div id="countdownTimer" style="font-size:13px;font-weight:700;color:#b91c1c;"></div>
        </div>
      <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    </div>

    <?php if ($order['payment_method'] === 'bank_transfer' && $bank): ?>
      <div style="border:1px solid #e5e7eb;border-radius:10px;padding:16px;margin-bottom:20px;">
        <h4 style="margin:0 0 10px;font-size:16px;">Rekening Tujuan Transfer</h4>
        <div style="font-size:15px;"><strong><?= esc($bank['bank_name']) ?></strong> — <span style="font-family:monospace;font-size:17px;font-weight:700;"><?= esc($bank['account_number']) ?></span></div>
        <div style="font-size:14px;color:#4b5563;">Atas Nama: <strong><?= esc($bank['account_holder']) ?></strong></div>
        <?php if (! empty($bank['instructions'])): ?>
          <p style="font-size:13px;color:#6b7280;margin:8px 0 0;"><?= esc($bank['instructions']) ?></p>
        <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
      </div>

      <?php if (in_array($order['payment_status'], ['menunggu_pembayaran', 'ditolak'], true)): ?>
        <form action="<?= base_url('petani/payment/' . $order['id'] . '/proof') ?>" method="post" enctype="multipart/form-data" style="border:1px solid #e5e7eb;border-radius:10px;padding:16px;">
          <?= csrf_field() ?>
          <h4 style="margin:0 0 12px;font-size:16px;">Upload Bukti Transfer</h4>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
            <div>
              <label class="form-label">Nama Pengirim *</label>
              <input type="text" name="sender_name" class="form-control" required>
            </div>
            <div>
              <label class="form-label">Bank Asal *</label>
              <input type="text" name="bank_origin" class="form-control" required placeholder="Contoh: BRI / BCA">
            </div>
            <div>
              <label class="form-label">Nominal Transfer *</label>
              <input type="number" name="transfer_amount" class="form-control" required value="<?= (int) round((float) ($tx['total_payable'] ?? $order['total_amount'])) ?>">
            </div>
            <div>
              <label class="form-label">File Bukti (JPG/PNG/PDF, max 2MB) *</label>
              <input type="file" name="proof_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
          </div>
          <div style="margin-bottom:12px;">
            <label class="form-label">Catatan (Opsional)</label>
            <input type="text" name="notes" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Kirim Bukti Pembayaran</button>
        </form>
      <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php elseif ($order['payment_method'] === 'qris'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Scan QRIS untuk Membayar</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">Merchant: <strong>AgriLink Saprotan</strong></div>
        <?php if (! empty($tx['qris_url'])): ?>
          <img src="<?= esc($tx['qris_url']) ?>" alt="QRIS Code" style="width:240px;height:240px;border:1px solid #e5e7eb;border-radius:10px;padding:8px;background:#fff;">
        <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
        <div style="margin-top:14px;font-size:13px;color:#4b5563;">Status pembayaran diperbarui otomatis setelah transaksi berhasil.</div>

        <?php if (! empty($qrisSimulation) && $order['payment_status'] === 'menunggu_pembayaran'): ?>
          <form action="<?= base_url('petani/payment/' . $order['id'] . '/simulate-qris') ?>" method="post" style="margin-top:16px;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">
              Simulasikan Pembayaran QRIS Berhasil (Dev Mode)
            </button>
          </form>
        <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
      </div>
    <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div style="margin-top:18px;display:flex;justify-content:space-between;">
      <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-secondary">Kembali ke Pesanan Saya</a>
      <?php if ($order['payment_status'] === 'dibayar'): ?>
        <a href="<?= base_url('petani/payment/' . $order['id'] . '/confirmation') ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Lihat Halaman Konfirmasi</a>
      <?php elseif ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online Midtrans</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID Midtrans: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <div id="snap-container" style="max-width:480px;margin:0 auto;"></div>
          <?php elseif (! empty($tx['redirect_url'])): ?>
            <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">
              Buka Halaman Pembayaran Midtrans
            </a>
          <?php endif; ?>

          <div style="margin-top:14px;font-size:13px;color:#4b5563;">
            Status pembayaran akan diperbarui otomatis setelah transaksi selesai.
          </div>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div style="color:#15803d;font-weight:600;font-size:14px;">
            Pembayaran telah diterima!
          </div>
        <?php else: ?>
          <div style="color:#b91c1c;font-weight:600;font-size:14px;">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Remove ordered items from localStorage cart
  const orderedIds = <?= json_encode($orderedIds ?? []) ?>;
  if (Array.isArray(orderedIds) && orderedIds.length > 0) {
    try {
      const key = 'agrilink_saprotan_cart_v1';
      const cart = JSON.parse(localStorage.getItem(key) || '[]');
      const filtered = cart.filter((item) => !orderedIds.includes(Number(item.id)));
      localStorage.setItem(key, JSON.stringify(filtered));
    } catch (e) {}
  }

  // Countdown timer
  const expiresAt = <?= json_encode($tx['expires_at'] ?? null) ?>;
  const timerEl = document.getElementById('countdownTimer');
  if (expiresAt && timerEl) {
    const end = new Date(expiresAt.replace(' ', 'T')).getTime();
    setInterval(() => {
      const diff = end - Date.now();
      if (diff <= 0) {
        timerEl.textContent = 'Kedaluwarsa';
        return;
      }
      const h = Math.floor(diff / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      const s = Math.floor((diff % 60000) / 1000);
      timerEl.textContent = `Sisa waktu: ${h}j ${m}m ${s}d`;
    }, 1000);
  }

  // Poll QRIS / Midtrans status
  <?php if (in_array($order['payment_method'], ['qris', 'midtrans'], true) && $order['payment_status'] === 'menunggu_pembayaran'): ?>
  setInterval(async () => {
    try {
      const res = await fetch('<?= base_url('petani/payment/' . $order['id'] . '/status') ?>');
      const data = await res.json();
      if (data.payment_status === 'dibayar') {
        window.location.href = '<?= base_url('petani/payment/' . $order['id'] . '/confirmation') ?>';
      }
    } catch (e) {}
  }, 5000);
  <?php endif; ?>
});
</script>
<?php if ($order['payment_method'] === 'midtrans' && $order['payment_status'] === 'menunggu_pembayaran' && ! empty($tx['snap_token']) && ! empty($midtransClientKey)): ?>
  <?php
    $snapJsUrl = ! empty($midtransIsProduction)
      ? 'https://app.midtrans.com/snap/snap.js'
      : 'https://app.sandbox.midtrans.com/snap/snap.js';
  ?>
  <script src="<?= esc($snapJsUrl) ?>" data-client-key="<?= esc($midtransClientKey) ?>"></script>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const snapContainer = document.getElementById('snap-container');
    if (!snapContainer || typeof window.snap === 'undefined') return;

    window.snap.embed('<?= esc($tx['snap_token']) ?>', {
      embedId: 'snap-container',
      onSuccess: function () {
        window.location.href = '<?= base_url('petani/payment/' . $order['id'] . '/confirmation') ?>';
      },
      onPending: function () {
        window.location.reload();
      },
      onError: function () {
        alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
      }
    });
  });
  </script>
<?php endif; ?>
<?= $this->endSection() ?>
