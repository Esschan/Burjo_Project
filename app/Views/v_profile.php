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
  .avatar-wrap {
    position: relative; width: 120px; height: 120px; margin: 0 auto 16px;
  }
  .avatar-wrap img {
    width: 120px; height: 120px; object-fit: cover;
    border-radius: 50%; border: 4px solid var(--burjo-green);
  }
  .avatar-wrap .avatar-placeholder {
    width: 120px; height: 120px; border-radius: 50%;
    background: var(--burjo-mint); border: 4px solid var(--burjo-green);
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem; color: var(--burjo-green);
  }
  .btn-save {
    background: var(--burjo-green); color: white;
    border: none; border-radius: 8px; font-weight: 600;
  }
  .btn-save:hover { background: var(--burjo-green-dark); color: white; }
</style>

<div class="section-title-bar">
  <h5 class="mb-0 fw-bold">Profil Saya</h5>
  <small class="text-muted">Administrator</small>
</div>

<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<div class="row g-4 justify-content-center">
  <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">

        <!-- Avatar -->
        <div class="text-center mb-4">
          <div class="avatar-wrap">
            <?php
              $fotoPath = !empty($user['foto'])
                ? base_url('img/profile/' . $user['foto'])
                : base_url('img/fotoadmin.jpg');
            ?>
            <img src="<?= $fotoPath ?>" alt="Foto Profil" id="previewImg"
                 style="width:120px;height:120px;object-fit:cover;border-radius:50%;border:4px solid var(--burjo-green);">
          </div>
          <h5 class="fw-bold mb-0"><?= esc($user['username']) ?></h5>
          <small class="text-muted"><?= esc($user['email']) ?></small>
        </div>

        <form action="<?= base_url('profile/update') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>

          <!-- Ganti Foto -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Ganti Foto Profil</label>
            <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, WEBP. Maks 2MB.</small>
          </div>

          <hr>

          <!-- Ganti Password -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Password Lama</label>
            <input type="password" name="password_lama" class="form-control" placeholder="Kosongkan jika tidak ganti password">
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold">Password Baru</label>
            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 7 karakter">
          </div>

          <button type="submit" class="btn btn-save w-100">
            <i class="bi bi-save me-1"></i>Simpan Perubahan
          </button>
        </form>

      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  // Preview foto sebelum upload
  document.getElementById('fotoInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
      const img = document.getElementById('previewImg');
      const placeholder = document.getElementById('previewPlaceholder');
      img.src = e.target.result;
      img.classList.remove('d-none');
      if (placeholder) placeholder.classList.add('d-none');
    };
    reader.readAsDataURL(file);
  });
</script>
<?= $this->endSection() ?>
