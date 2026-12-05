<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="margin-bottom: 1.5rem;">
  <div class="card-header">
    <h3>Status Langganan Saat Ini</h3>
  </div>
  <div class="card-body">
    <?php if ($activeSub): ?>
      <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
          <span class="badge badge-success">AKTIF</span>
          <h3 style="margin: 0.5rem 0 0.25rem 0;"><?= esc($activeSub['plan_name']) ?></h3>
          <p style="font-size: 0.85rem; color: var(--slate-500);">Berlaku hingga: <?= esc($activeSub['end_at']) ?></p>
        </div>
        <div style="font-size: 1.25rem; font-weight: 700; color: var(--primary-700);">
          Rp <?= number_format((float) $activeSub['price'], 0, ',', '.') ?> / <?= esc($activeSub['billing_period']) ?>
        </div>
      </div>
    <?php else: ?>
      <p style="color: var(--slate-500);">Anda belum memiliki langganan aktif. Pilih paket di bawah ini.</p>
    <?php endif; ?>
  </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem;">
  <?php foreach ($plans as $plan): ?>
    <div class="card">
      <div class="card-body">
        <h3 style="margin: 0 0 0.5rem 0;"><?= esc($plan['name']) ?></h3>
        <div style="font-size: 1.35rem; font-weight: 700; color: var(--primary-700); margin-bottom: 0.75rem;">
          Rp <?= number_format((float) $plan['price'], 0, ',', '.') ?>
          <span style="font-size: 0.8rem; font-weight: 400; color: var(--slate-500);">/ <?= esc($plan['billing_period']) ?></span>
        </div>
        <p style="font-size: 0.85rem; color: var(--slate-600); margin-bottom: 1.25rem;"><?= esc($plan['features']) ?></p>
        <form action="<?= base_url('petani/langganan/subscribe/' . $plan['id']) ?>" method="post">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Pilih Paket</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
