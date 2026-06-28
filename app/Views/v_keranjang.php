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
  .keranjang-img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
  }
  .qty-badge {
    font-size: 1rem;
    font-weight: 600;
    min-width: 32px;
    text-align: center;
    display: inline-block;
  }
  .btn-qty {
    width: 28px;
    height: 28px;
    padding: 0;
    font-size: 1rem;
    line-height: 1;
    border-radius: 6px;
    border-color: var(--burjo-green);
    color: var(--burjo-green);
  }
  .btn-qty:hover {
    background: var(--burjo-green);
    color: white;
    border-color: var(--burjo-green);
  }
  .total-box {
    background: linear-gradient(135deg, var(--burjo-green), var(--burjo-green-dark));
    color: white;
    border-radius: 16px;
    padding: 24px;
  }
  .total-box textarea {
    border: none;
    border-radius: 8px;
    background: rgba(255,255,255,0.15);
    color: white;
  }
  .total-box textarea::placeholder { color: rgba(255,255,255,0.65); }
  .total-box textarea:focus {
    background: rgba(255,255,255,0.25);
    color: white;
    box-shadow: none;
    border: 1px solid rgba(255,255,255,0.4);
  }
  .btn-checkout {
    background: var(--burjo-coral);
    border: none;
    color: white;
    border-radius: 8px;
    font-weight: 700;
    transition: background 0.2s;
  }
  .btn-checkout:hover {
    background: var(--burjo-coral-dark);
    color: white;
  }
  .section-title-bar {
    border-left: 4px solid var(--burjo-green);
    padding-left: 10px;
    margin-bottom: 20px;
  }
  .table thead th {
    background: var(--burjo-mint);
    color: var(--burjo-green-dark);
  }
  .btn-lihat-menu {
    background: var(--burjo-green);
    color: white;
    border: none;
    border-radius: 8px;
  }
  .btn-lihat-menu:hover {
    background: var(--burjo-green-dark);
    color: white;
  }
  .bi-cart-x { color: var(--burjo-pink); }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Keranjang Belanja</h5>
  <small class="text-muted"><?= count($keranjang) ?> item</small>
</div>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<?php if (empty($keranjang)): ?>
  <div class="text-center py-5 text-muted">
    <i class="bi bi-cart-x" style="font-size:4rem;"></i>
    <p class="mt-3">Keranjang kamu masih kosong.</p>
    <a href="<?= base_url('/') ?>" class="btn btn-lihat-menu">Lihat Menu</a>
  </div>
<?php else: ?>
  <div class="row g-4">
    <!-- Daftar item -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
          <table class="table mb-0 align-middle">
            <thead class="table-light">
              <tr>
                <th style="width:70px"></th>
                <th>Produk</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($keranjang as $rowid => $item): ?>
              <tr>
                <td class="ps-3">
                  <?php $foto = $item['options']['foto'] ?? ''; ?>
                  <?php if (!empty($foto)): ?>
                    <img src="<?= base_url('img/' . $foto) ?>" class="keranjang-img" alt="<?= esc($item['name']) ?>">
                  <?php else: ?>
                    <div class="keranjang-img bg-light d-flex align-items-center justify-content-center rounded">
                      <i class="bi bi-image text-secondary"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <div class="fw-semibold"><?= esc($item['name']) ?></div>
                  <small class="text-muted">Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                </td>
                <td class="text-center">
                  <a href="<?= base_url('keranjang/kurang/' . $rowid) ?>" class="btn btn-outline-secondary btn-qty">−</a>
                  <span class="qty-badge"><?= $item['qty'] ?></span>
                  <a href="<?= base_url('keranjang/tambahqty/' . $rowid) ?>" class="btn btn-outline-secondary btn-qty">+</a>
                </td>
                <td class="text-end fw-semibold">
                  Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                </td>
                <td class="pe-3 text-end">
                  <a href="<?= base_url('keranjang/hapus/' . $rowid) ?>" class="btn btn-sm btn-outline-danger" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="mt-2">
        <a href="<?= base_url('keranjang/kosongkan') ?>" class="btn btn-sm btn-outline-danger"
           onclick="return confirm('Kosongkan semua keranjang?')">
          <i class="bi bi-trash me-1"></i>Kosongkan Keranjang
        </a>
        <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-secondary ms-2">
          <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
        </a>
      </div>
    </div>

    <!-- Ringkasan & Checkout -->
    <div class="col-lg-4">
      <div class="total-box">
        <h6 class="mb-3 fw-bold">Ringkasan Pesanan</h6>
        <div class="d-flex justify-content-between mb-2">
          <span>Subtotal (<?= count($keranjang) ?> item)</span>
          <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>
        <div class="d-flex justify-content-between mb-3">
          <span>Ongkir</span>
          <span>Gratis</span>
        </div>
        <hr class="border-white opacity-50">
        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
          <span>Total</span>
          <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>

        <form action="<?= base_url('keranjang/checkout') ?>" method="post">
          <?= csrf_field() ?>

          <!-- Pilihan tipe order -->
          <div class="mb-3">
            <label class="form-label small fw-semibold">Jenis Pesanan</label>
            <div class="d-flex gap-2">
              <input type="radio" class="btn-check" name="tipe_order" id="makan_sini" value="makan_sini" checked>
              <label class="btn btn-outline-light flex-fill text-center" for="makan_sini">
                <i class="bi bi-shop me-1"></i>Makan Sini
              </label>

              <input type="radio" class="btn-check" name="tipe_order" id="bungkus" value="bungkus">
              <label class="btn btn-outline-light flex-fill text-center" for="bungkus">
                <i class="bi bi-bag me-1"></i>Bungkus
              </label>
            </div>
          </div>

          <!-- Input Nomor Meja (makan sini) -->
          <div class="mb-3" id="field_meja">
            <label class="form-label small fw-semibold">Nomor Meja</label>
            <input type="text" name="nomor_meja" class="form-control"
                   placeholder="Contoh: 5" maxlength="10">
          </div>

          <!-- Input Atas Nama (bungkus) -->
          <div class="mb-3 d-none" id="field_atasnama">
            <label class="form-label small fw-semibold">Atas Nama</label>
            <input type="text" name="atas_nama" class="form-control"
                   placeholder="Nama pemesan..." maxlength="100">
          </div>

          <button type="submit" class="btn btn-checkout w-100">
            <i class="bi bi-bag-check me-1"></i>Pesan Sekarang
          </button>
        </form>
      </div>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Toggle field meja vs atas nama
  document.querySelectorAll('input[name="tipe_order"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
      var isMakan = this.value === 'makan_sini';
      document.getElementById('field_meja').classList.toggle('d-none', !isMakan);
      document.getElementById('field_atasnama').classList.toggle('d-none', isMakan);

      // reset values
      document.querySelector('[name="nomor_meja"]').value = '';
      document.querySelector('[name="atas_nama"]').value  = '';
    });
  });
</script>
<?= $this->endSection() ?>
