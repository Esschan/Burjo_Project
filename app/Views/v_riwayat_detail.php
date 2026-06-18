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
  .badge-pending  { background: #fff3cd; color: #856404; }
  .badge-proses   { background: #cff4fc; color: #055160; }
  .badge-selesai  { background: #d1e7dd; color: #0a3622; }
  .badge-batal    { background: #f8d7da; color: #842029; }
  .badge-status   { font-size: 0.85rem; padding: 5px 14px; border-radius: 20px; }
  .item-img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; }
  .info-box { background: var(--burjo-mint); border-radius: 12px; padding: 16px 20px; }
  .summary-box {
    background: linear-gradient(135deg, var(--burjo-green), var(--burjo-green-dark));
    color: white; border-radius: 12px; padding: 20px;
  }
</style>

<?php
  $statusLabel = ['Pending', 'Diproses', 'Selesai', 'Batal'];
  $statusClass = ['badge-pending', 'badge-proses', 'badge-selesai', 'badge-batal'];
  $s = (int)$pesanan['status'];
?>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Detail Pesanan #<?= str_pad($pesanan['id'], 4, '0', STR_PAD_LEFT) ?></h5>
  <small class="text-muted"><?= date('d M Y, H:i', strtotime($pesanan['created_at'])) ?></small>
</div>

<a href="<?= base_url('riwayat') ?>" class="btn btn-sm btn-outline-secondary mb-3">
  <i class="bi bi-arrow-left me-1"></i>Kembali
</a>

<div class="row g-4">
  <!-- Info Pesanan -->
  <div class="col-lg-8">
    <div class="info-box mb-3">
      <div class="row g-2">
        <div class="col-6">
          <small class="text-muted d-block">Jenis</small>
          <strong><?= $pesanan['tipe_order'] === 'makan_sini'
            ? '<i class="bi bi-shop me-1"></i>Makan Sini'
            : '<i class="bi bi-bag me-1"></i>Bungkus' ?></strong>
        </div>
        <div class="col-6">
          <?php if ($pesanan['tipe_order'] === 'makan_sini'): ?>
            <small class="text-muted d-block">Nomor Meja</small>
            <strong><?= esc($pesanan['nomor_meja']) ?></strong>
          <?php else: ?>
            <small class="text-muted d-block">Atas Nama</small>
            <strong><?= esc($pesanan['atas_nama']) ?></strong>
          <?php endif; ?>
        </div>
        <div class="col-6">
          <small class="text-muted d-block">Status</small>
          <span class="badge-status <?= $statusClass[$s] ?>"><?= $statusLabel[$s] ?></span>
        </div>
        <div class="col-6">
          <small class="text-muted d-block">Waktu Pesan</small>
          <strong><?= date('d M Y, H:i', strtotime($pesanan['created_at'])) ?></strong>
        </div>
      </div>
    </div>

    <!-- Item List -->
    <div class="card border-0 shadow-sm">
      <div class="card-body p-0">
        <table class="table mb-0 align-middle">
          <thead style="background: var(--burjo-mint);">
            <tr>
              <th class="ps-3" style="width:70px"></th>
              <th>Menu</th>
              <th class="text-center">Qty</th>
              <th class="text-end pe-3">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($detail as $item): ?>
            <tr>
              <td class="ps-3">
                <?php if (!empty($item['foto'])): ?>
                  <img src="<?= base_url('img/' . $item['foto']) ?>" class="item-img" alt="<?= esc($item['nama']) ?>">
                <?php else: ?>
                  <div class="item-img bg-light d-flex align-items-center justify-content-center rounded">
                    <i class="bi bi-image text-secondary"></i>
                  </div>
                <?php endif; ?>
              </td>
              <td>
                <div class="fw-semibold"><?= esc($item['nama']) ?></div>
                <small class="text-muted">Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
              </td>
              <td class="text-center"><?= $item['jumlah'] ?>x</td>
              <td class="text-end pe-3 fw-semibold">
                Rp <?= number_format($item['subtotal_harga'], 0, ',', '.') ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Ringkasan Total -->
  <div class="col-lg-4">
    <div class="summary-box">
      <h6 class="fw-bold mb-3">Ringkasan Pembayaran</h6>
      <div class="d-flex justify-content-between mb-2">
        <span><?= count($detail) ?> item</span>
        <span>Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></span>
      </div>
      <div class="d-flex justify-content-between mb-3">
        <span>Ongkir</span>
        <span>Gratis</span>
      </div>
      <hr class="border-white opacity-50">
      <div class="d-flex justify-content-between fw-bold fs-5">
        <span>Total</span>
        <span>Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></span>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
