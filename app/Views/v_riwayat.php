<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
  :root {
    --burjo-green: #2e8b1f;
    --burjo-green-dark: #236616;
    --burjo-mint: #f0faf0;
    --burjo-coral: #ff6b6b;
  }
  .section-title-bar {
    border-left: 4px solid var(--burjo-green);
    padding-left: 10px;
    margin-bottom: 20px;
  }
  .badge-status { font-size: 0.8rem; padding: 5px 10px; border-radius: 20px; }
  .badge-pending  { background: #fff3cd; color: #856404; }
  .badge-proses   { background: #cff4fc; color: #055160; }
  .badge-selesai  { background: #d1e7dd; color: #0a3622; }
  .badge-batal    { background: #f8d7da; color: #842029; }
  .order-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.07);
    transition: transform 0.15s;
    margin-bottom: 12px;
  }
  .order-card:hover { transform: translateY(-2px); }
  .tipe-makan { background: var(--burjo-mint); color: var(--burjo-green-dark); }
  .tipe-bungkus { background: #fff0f0; color: #c0392b; }
  .tipe-badge { font-size: 0.78rem; padding: 3px 10px; border-radius: 20px; font-weight: 600; }
  .btn-detail {
    background: var(--burjo-green);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.85rem;
  }
  .btn-detail:hover { background: var(--burjo-green-dark); color: white; }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold"><?= session()->get('role') === 'admin' ? 'Riwayat' : 'Pesanan Saya Hari Ini' ?></h5>
  <small class="text-muted"><?= count($pesanan) ?> pesanan</small>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<?php if (empty($pesanan)): ?>
  <div class="text-center py-5 text-muted">
    <i class="bi bi-receipt" style="font-size:4rem; color: var(--burjo-coral);"></i>
    <p class="mt-3">Belum ada pesanan. Yuk pesan sekarang!</p>
    <a href="<?= base_url('/') ?>" class="btn btn-detail px-4">Lihat Menu</a>
  </div>
<?php else: ?>
  <?php foreach ($pesanan as $p): ?>
    <?php
      $statusLabel = ['pending', 'diproses', 'selesai', 'batal'];
      $statusClass = ['badge-pending', 'badge-proses', 'badge-selesai', 'badge-batal'];
      $s = (int)$p['status'];
    ?>
    <div class="card order-card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
          <div>
            <div class="fw-bold mb-1">
              #<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?>
              <span class="tipe-badge <?= $p['tipe_order'] === 'makan_sini' ? 'tipe-makan' : 'tipe-bungkus' ?> ms-2">
                <?= $p['tipe_order'] === 'makan_sini'
                    ? '<i class="bi bi-shop me-1"></i>Meja ' . esc($p['nomor_meja'])
                    : '<i class="bi bi-bag me-1"></i>Bungkus — ' . esc($p['atas_nama']) ?>
              </span>
            </div>
            <small class="text-muted">
              <i class="bi bi-calendar3 me-1"></i><?= date('d M Y, H:i', strtotime($p['created_at'])) ?>
            </small>
          </div>
          <div class="text-end">
            <div class="fw-bold text-danger mb-1">Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></div>
            <span class="badge-status <?= $statusClass[$s] ?>"><?= ucfirst($statusLabel[$s]) ?></span>
          </div>
        </div>
        <div class="mt-3">
          <a href="<?= base_url('riwayat/detail/' . $p['id']) ?>" class="btn btn-detail btn-sm">
            <i class="bi bi-eye me-1"></i>Lihat Detail
          </a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
