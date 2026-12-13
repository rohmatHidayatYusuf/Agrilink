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
        <?php endif; ?>
      </div>
      <?php if (! empty($tx['expires_at'])): ?>
        <?php
          $expiryDt = new \DateTime($tx['expires_at'], new \DateTimeZone('UTC'));
          $expiryDt->setTimezone(new \DateTimeZone('Asia/Jakarta'));
          $remainingSeconds = max(0, $expiryDt->getTimestamp() - time());
        ?>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#4b5563;">Batas Waktu Pembayaran</div>
          <div style="font-weight:700;color:#111827;" id="expiryText"><?= esc($expiryDt->format('Y-m-d H:i:s')) ?> WIB</div>
          <div style="font-size:12px;color:#dc2626;font-weight:600;" id="countdownTimer"></div>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($order['payment_method'] === 'midtrans'): ?>
      <div style="text-align:center;border:1px solid #e5e7eb;border-radius:10px;padding:24px;margin-bottom:20px;">
        <h4 style="margin:0 0 6px;">Pembayaran Online</h4>
        <div style="font-size:13px;color:#6b7280;margin-bottom:16px;">
          Order ID: <strong><?= esc($tx['midtrans_order_id'] ?? $tx['transaction_code'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($tx['snap_token'])): ?>
            <button type="button" id="pay-button" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;padding:12px 24px;font-size:15px;font-weight:600;">
              Bayar Sekarang
            </button>
          <?php endif; ?>

          <?php if (! empty($tx['redirect_url'])): ?>
            <div style="margin-top:12px;font-size:13px;">
              Atau buka halaman pembayaran langsung:
              <a href="<?= esc($tx['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:#1d4ed8;text-decoration:underline;">
                Buka Midtrans Snap
              </a>
            </div>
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
  let remainingSeconds = <?= (int) ($remainingSeconds ?? 0) ?>;
  const timerEl = document.getElementById('countdownTimer');
  if (timerEl && remainingSeconds > 0) {
    const updateTimer = () => {
      if (remainingSeconds <= 0) {
        timerEl.textContent = 'Kedaluwarsa';
        return;
      }
      const h = Math.floor(remainingSeconds / 3600);
      const m = Math.floor((remainingSeconds % 3600) / 60);
      const s = remainingSeconds % 60;
      timerEl.textContent = `Sisa waktu: ${h}j ${m}m ${s}d`;
      remainingSeconds--;
    };
    updateTimer();
    setInterval(updateTimer, 1000);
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
    const payBtn = document.getElementById('pay-button');
    if (!payBtn || typeof window.snap === 'undefined') return;

    payBtn.addEventListener('click', () => {
      window.snap.pay('<?= esc($tx['snap_token']) ?>', {
        onSuccess: function () {
          window.location.href = '<?= base_url('petani/payment/' . $order['id'] . '/confirmation') ?>';
        },
        onPending: function () {
          window.location.reload();
        },
        onError: function () {
          alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        },
        onClose: function () {
          // User closed the popup without finishing payment
        }
      });
    });
  });
  </script>
<?php endif; ?>
<?= $this->endSection() ?>
