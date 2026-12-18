<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 820px;">
  <div class="card border shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
      <div>
        <h3 class="h5 fw-bold mb-0">Pembayaran Pesanan <?= esc($order['order_number']) ?></h3>
        <div class="small text-secondary">Petani: <?= esc($order['seller_name']) ?></div>
      </div>
      <span class="badge text-bg-warning rounded-pill px-3 py-2">
        <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
      </span>
    </div>

    <div class="card-body p-4">
      <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <div class="small text-success-emphasis">Total yang Harus Dibayar</div>
          <div class="fs-3 fw-bold text-primary">Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></div>
        </div>
        <?php if (! empty($order['expires_at'])): ?>
          <?php
            $expiryDt = new \DateTime($order['expires_at'], new \DateTimeZone('UTC'));
            $expiryDt->setTimezone(new \DateTimeZone('Asia/Jakarta'));
            $remainingSeconds = max(0, $expiryDt->getTimestamp() - time());
          ?>
          <div class="text-sm-end">
            <div class="small text-secondary">Batas Waktu Pembayaran</div>
            <div class="fw-bold text-dark"><?= esc($expiryDt->format('Y-m-d H:i:s')) ?> WIB</div>
            <div class="small text-danger fw-semibold" id="countdownTimer"></div>
          </div>
        <?php endif; ?>
      </div>

      <div class="text-center border rounded-3 p-4 mb-4">
        <h4 class="h6 fw-bold mb-1">Pembayaran Online Midtrans</h4>
        <div class="small text-secondary mb-3">
          Order ID Midtrans: <strong><?= esc($order['midtrans_order_id'] ?? '-') ?></strong>
        </div>

        <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
          <?php if (! empty($order['snap_token'])): ?>
            <button type="button" id="pay-button" class="btn btn-primary btn-lg px-4 fw-semibold">
              <i class="bi bi-credit-card me-1"></i> Bayar Sekarang (Midtrans Snap)
            </button>
          <?php endif; ?>

          <?php if (! empty($order['redirect_url'])): ?>
            <div class="mt-3 small">
              Atau buka halaman pembayaran langsung:
              <a href="<?= esc($order['redirect_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-underline">
                Buka Midtrans Snap
              </a>
            </div>
          <?php endif; ?>
        <?php elseif ($order['payment_status'] === 'dibayar'): ?>
          <div class="text-success fw-semibold">Pembayaran telah diterima!</div>
        <?php else: ?>
          <div class="text-danger fw-semibold">
            Status pembayaran: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="d-flex justify-content-between flex-wrap gap-2">
        <a href="<?= base_url('buyer/pesanan') ?>" class="btn btn-outline-secondary">Kembali ke Pesanan Saya</a>
        <?php if ($order['payment_status'] === 'dibayar'): ?>
          <a href="<?= base_url('buyer/payment/' . $order['id'] . '/confirmation') ?>" class="btn btn-primary">Lihat Konfirmasi</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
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

  <?php if ($order['payment_status'] === 'menunggu_pembayaran'): ?>
  setInterval(async () => {
    try {
      const res = await fetch('<?= base_url('buyer/payment/' . $order['id'] . '/status') ?>');
      const data = await res.json();
      if (data.payment_status === 'dibayar') {
        window.location.href = '<?= base_url('buyer/payment/' . $order['id'] . '/confirmation') ?>';
      }
    } catch (e) {}
  }, 5000);
  <?php endif; ?>
});
</script>
<?php if ($order['payment_status'] === 'menunggu_pembayaran' && ! empty($order['snap_token']) && ! empty($midtransClientKey)): ?>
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
      window.snap.pay('<?= esc($order['snap_token']) ?>', {
        onSuccess: function () {
          window.location.href = '<?= base_url('buyer/payment/' . $order['id'] . '/confirmation') ?>';
        },
        onPending: function () {
          window.location.reload();
        },
        onError: function () {
          alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
        }
      });
    });
  });
  </script>
<?php endif; ?>
<?= $this->endSection() ?>
