<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == '') ? '' : 'collapsed' ?>" href="/">
        <i class="bi bi-grid"></i>
        <span>Home</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?= (uri_string() == 'keranjang') ? '' : 'collapsed' ?>" href="<?= base_url('keranjang') ?>">
        <i class="bi bi-cart-check"></i>
        <span>Keranjang</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link <?= (str_starts_with(uri_string(), 'riwayat')) ? '' : 'collapsed' ?>" href="<?= base_url('riwayat') ?>">
        <i class="bi bi-clock-history"></i>
        <span><?= session()->get('role') === 'admin' ? 'Riwayat' : 'Pesanan Saya' ?></span>
      </a>
    </li>

    <?php if (session()->get('role') === 'admin'): ?>

      <li class="nav-heading" style="padding: 10px 15px 4px; font-size:0.7rem; color:#999; text-transform:uppercase; letter-spacing:1px;">
        Admin
      </li>

      <li class="nav-item">
        <a class="nav-link <?= (str_starts_with(uri_string(), 'pesanan')) ? '' : 'collapsed' ?>" href="<?= base_url('pesanan') ?>">
          <i class="bi bi-bag-check"></i>
          <span>Pesanan Masuk</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link <?= (str_starts_with(uri_string(), 'produk')) ? '' : 'collapsed' ?>" href="<?= base_url('produk') ?>">
          <i class="bi bi-receipt"></i>
          <span>Produk</span>
        </a>
      </li>

    <?php endif; ?>

  </ul>

</aside><!-- End Sidebar -->
