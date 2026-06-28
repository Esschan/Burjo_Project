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
  .btn-tambah { background: var(--burjo-green); color: white; border: none; border-radius: 8px; }
  .btn-tambah:hover { background: var(--burjo-green-dark); color: white; }
  .btn-edit { background: #f0ad4e; color: white; border: none; border-radius: 6px; font-size: 0.82rem; }
  .btn-edit:hover { background: #e09a3a; color: white; }
  .btn-hapus { background: var(--burjo-coral); color: white; border: none; border-radius: 6px; font-size: 0.82rem; }
  .btn-hapus:hover { background: #e85555; color: white; }
  .produk-img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Manajemen Produk</h5>
  <small class="text-muted"><?= count($products) ?> produk terdaftar</small>
</div>

<?php if (session()->getFlashData('success')): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1"></i><?= session()->getFlashData('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif ?>
<?php if (session()->getFlashData('failed')): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= session()->getFlashData('failed') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif ?>

<button type="button" class="btn btn-tambah mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
  <i class="bi bi-plus-circle me-1"></i>Tambah Produk
</button>
<a class="btn btn-success mb-3 ms-2" target="_blank" href="<?= base_url('produk/download') ?>">
  <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
</a>

<div class="card border-0 shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table datatable mb-0 align-middle">
        <thead style="background: var(--burjo-mint);">
          <tr>
            <th class="ps-3">No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th class="pe-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $index => $produk) : ?>
          <tr>
            <td class="ps-3"><?= $index + 1 ?></td>
            <td>
              <?php if (!empty($produk['foto']) && file_exists('img/' . $produk['foto'])): ?>
                <img src="<?= base_url('img/' . $produk['foto']) ?>" class="produk-img" alt="<?= esc($produk['nama']) ?>">
              <?php else: ?>
                <div class="produk-img bg-light d-flex align-items-center justify-content-center rounded">
                  <i class="bi bi-image text-secondary"></i>
                </div>
              <?php endif ?>
            </td>
            <td class="fw-semibold"><?= esc($produk['nama']) ?></td>
            <td class="fw-bold" style="color: var(--burjo-coral)">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
            <td><?= $produk['jumlah'] ?> pcs</td>
            <td class="pe-3">
              <button type="button" class="btn btn-edit btn-sm me-1"
                data-bs-toggle="modal" data-bs-target="#editModal-<?= $produk['id'] ?>">
                <i class="bi bi-pencil"></i> Ubah
              </button>
              <a href="<?= base_url('produk/delete/' . $produk['id']) ?>"
                class="btn btn-hapus btn-sm"
                onclick="return confirm('Yakin hapus produk ini?')">
                <i class="bi bi-trash"></i> Hapus
              </a>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->include('produk/modal_add') ?>
<?= $this->include('produk/modal_edit') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('[data-bs-toggle="modal"]');
      if (btn) {
        const target = btn.getAttribute('data-bs-target');
        const modalEl = document.querySelector(target);
        if (modalEl) {
          const modal = new bootstrap.Modal(modalEl);
          modal.show();
        }
      }
    });
  });
</script>
<?= $this->endSection() ?>
