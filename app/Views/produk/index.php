<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<!-- Table with stripped rows -->
<?php if (session()->getFlashData('success')): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif ?>

<?php if (session()->getFlashData('failed')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('failed') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif ?>

<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
    Tambah Data
</button>

<table class="table datatable">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $index => $produk) : ?>
        <tr>
            <td><?= $index + 1 ?></td>
            <td><?= esc($produk['nama']) ?></td>
            <td><?= esc($produk['harga']) ?></td>
            <td><?= esc($produk['jumlah']) ?></td>
            <td>
                <?php if ($produk['foto'] != '' && file_exists('img/' . $produk['foto'])) : ?>
                    <img src="<?php echo base_url('img/' . $produk['foto']) ?>" width="100">
                <?php endif ?>
            </td>
            <td>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editModal-<?= $produk['id'] ?>">
                    Ubah
                </button>
                <a href="<?= base_url('produk/delete/' . $produk['id']) ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus data ini ?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach ?>
    </tbody>
</table>
<!-- End Table with stripped rows -->

<?= $this->include('produk/modal_add') ?>
<?= $this->include('produk/modal_edit') ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Fix: Simple DataTables breaks Bootstrap modal triggers
    // Re-attach modal events after DataTable initializes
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
