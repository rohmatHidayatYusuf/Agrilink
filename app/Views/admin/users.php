<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header">
    <h3>Daftar Pengguna AgriLink</h3>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Peran</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><strong><?= esc($u['nama_lengkap']) ?></strong></td>
              <td><?= esc($u['username']) ?></td>
              <td><?= esc($u['email']) ?></td>
              <td><span class="badge badge-primary"><?= esc(strtoupper($u['role'])) ?></span></td>
              <td>
                <span class="badge <?= $u['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>">
                  <?= esc($u['status']) ?>
                </span>
              </td>
              <td>
                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                  <form action="<?= base_url('admin/users/toggle/' . $u['id']) ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">
                      <?= $u['status'] === 'active' ? 'Tangguhkan' : 'Aktifkan' ?>
                    </button>
                  </form>
                <?php else: ?>
                  <span style="font-size: 0.8rem; color: var(--slate-400);">Akun Anda</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
