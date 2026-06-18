<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
  :root {
    --burjo-green:      #2e8b1f;
    --burjo-green-dark: #236616;
    --burjo-mint:       #f0faf0;
    --burjo-pink:       #ffb3ba;
    --burjo-coral:      #ff6b6b;
    --burjo-coral-dark: #e85555;
  }
  .product-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: transform 0.2s, box-shadow 0.2s;
    overflow: hidden;
    height: 100%;
    background: #fff;
  }
  .product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(46,139,31,0.18);
  }
  .product-img-wrap {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: var(--burjo-mint);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
  }
  .product-card:hover .product-img-wrap img {
    transform: scale(1.05);
  }
  .product-name {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .product-price {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--burjo-coral);
  }
  .product-stock {
    font-size: 0.8rem;
    color: #888;
  }
  .btn-keranjang {
    background: linear-gradient(135deg, var(--burjo-green), var(--burjo-green-dark));
    border: none;
    color: white;
    border-radius: 8px;
    font-size: 0.85rem;
    padding: 6px 14px;
    transition: opacity 0.2s;
  }
  .btn-keranjang:hover {
    opacity: 0.85;
    color: white;
  }
  .section-title-bar {
    border-left: 4px solid var(--burjo-green);
    padding-left: 10px;
    margin-bottom: 20px;
  }
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
  }
  .empty-state i {
    font-size: 4rem;
    margin-bottom: 16px;
    display: block;
    color: var(--burjo-pink);
  }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Menu Tersedia</h5>
  <small class="text-muted"><?= count($products) ?> produk ditemukan</small>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if (empty($products)) : ?>
  <div class="empty-state">
    <i class="bi bi-bag-x"></i>
    <p>Belum ada produk tersedia.</p>
  </div>
<?php else : ?>
  <div class="row g-3">
    <?php foreach ($products as $item) : ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card product-card">
          <div class="product-img-wrap">
            <?php if (!empty($item['foto'])) : ?>
              <img src="<?= base_url('img/' . $item['foto']) ?>" alt="<?= esc($item['nama']) ?>">
            <?php else : ?>
              <i class="bi bi-image text-secondary" style="font-size:3rem;"></i>
            <?php endif; ?>
          </div>
          <div class="card-body p-3">
            <p class="product-name" title="<?= esc($item['nama']) ?>"><?= esc($item['nama']) ?></p>
            <p class="product-price mb-1">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
            <p class="product-stock mb-2">
              <i class="bi bi-box-seam me-1"></i>Stok: <?= $item['jumlah'] ?>
            </p>
            <a href="<?= base_url('keranjang/tambah/' . $item['id']) ?>" class="btn btn-keranjang w-100">
              <i class="bi bi-cart-plus me-1"></i>Tambah
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
