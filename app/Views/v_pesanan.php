<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
  :root {
    --burjo-green: #2e8b1f;
    --burjo-green-dark: #236616;
    --burjo-mint: #f0faf0;
    --burjo-coral: #ff6b6b;
  }
  .section-title-bar { border-left: 4px solid var(--burjo-green); padding-left: 10px; margin-bottom: 20px; }
  .badge-status { font-size: 0.78rem; padding: 4px 10px; border-radius: 20px; font-weight: 600; }
  .badge-pending  { background: #fff3cd; color: #856404; }
  .badge-proses   { background: #cff4fc; color: #055160; }
  .badge-selesai  { background: #d1e7dd; color: #0a3622; }
  .badge-batal    { background: #f8d7da; color: #842029; }
  .tipe-badge { font-size: 0.75rem; padding: 3px 8px; border-radius: 20px; font-weight: 600; }
  .tipe-makan  { background: var(--burjo-mint); color: var(--burjo-green-dark); }
  .tipe-bungkus { background: #fff0f0; color: #c0392b; }
  .btn-detail {
    background: var(--burjo-green); color: white;
    border: none; border-radius: 6px; font-size: 0.8rem;
  }
  .btn-detail:hover { background: var(--burjo-green-dark); color: white; }
  .stat-card {
    border: none; border-radius: 12px;
    padding: 16px 20px;
    color: white;
    font-weight: 600;
  }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Manajemen Pesanan</h5>
  <small class="text-muted">Total <?= count($pesanan) ?> pesanan</small>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- Statistik -->
<?php
  $cnt = [0,0,0,0];
  foreach ($pesanan as $p) $cnt[(int)$p['status']]++;
?>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:#f0ad4e;">
      <div style="font-size:1.6rem;"><?= $cnt[0] ?></div>
      <small>Pending</small>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:#5bc0de;">
      <div style="font-size:1.6rem;"><?= $cnt[1] ?></div>
      <small>Diproses</small>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:var(--burjo-green);">
      <div style="font-size:1.6rem;"><?= $cnt[2] ?></div>
      <small>Selesai</small>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card" style="background:var(--burjo-coral);">
      <div style="font-size:1.6rem;"><?= $cnt[3] ?></div>
      <small>Batal</small>
    </div>
  </div>
</div>

<!-- Tabel Pesanan -->
<?php if (empty($pesanan)): ?>
  <div class="text-center py-5 text-muted">
    <i class="bi bi-x-circle" style="font-size:4rem; color: var(--burjo-coral);"></i>
    <p class="mt-3">Belum ada pesanan masuk.</p>
  </div>
<?php else: ?>
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0 align-middle">
          <thead style="background: var(--burjo-mint);">
            <tr>
              <th class="ps-3">#</th>
              <th>Pelanggan</th>
              <th>Jenis</th>
              <th>Total</th>
              <th>Waktu</th>
              <th>Status</th>
              <th class="pe-3"></th>
            </tr>
          </thead>
          <tbody>
            <?php
              $statusLabel = ['Pending', 'Diproses', 'Selesai', 'Batal'];
              $statusClass = ['badge-pending', 'badge-proses', 'badge-selesai', 'badge-batal'];
            ?>
            <?php foreach ($pesanan as $p): ?>
            <?php $s = (int)$p['status']; ?>
            <tr>
              <td class="ps-3 fw-semibold"><?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></td>
              <td><?= esc($p['username']) ?></td>
              <td>
                <span class="tipe-badge <?= $p['tipe_order'] === 'makan_sini' ? 'tipe-makan' : 'tipe-bungkus' ?>">
                  <?= $p['tipe_order'] === 'makan_sini'
                      ? '🍽 Meja ' . esc($p['nomor_meja'])
                      : '🛍 ' . esc($p['atas_nama']) ?>
                </span>
              </td>
              <td class="fw-semibold text-danger">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
              <td><small><?= date('d M, H:i', strtotime($p['created_at'])) ?></small></td>
              <td><span class="badge-status <?= $statusClass[$s] ?>"><?= $statusLabel[$s] ?></span></td>
              <td class="pe-3">
                <a href="<?= base_url('pesanan/detail/' . $p['id']) ?>" class="btn btn-detail btn-sm">
                  <i class="bi bi-eye"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
