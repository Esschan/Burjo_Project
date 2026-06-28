<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Produk</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
    h1 { text-align: center; color: #2e8b1f; margin-bottom: 4px; }
    .subtitle { text-align: center; font-size: 11px; color: #888; margin-bottom: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th { background-color: #2e8b1f; color: white; padding: 8px 6px; text-align: center; }
    td { padding: 7px 6px; border: 1px solid #ddd; vertical-align: middle; }
    tr:nth-child(even) td { background-color: #f0faf0; }
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .footer { margin-top: 16px; font-size: 10px; color: #aaa; text-align: right; }
  </style>
</head>
<body>

  <h1>MY BURJO</h1>
  <p class="subtitle">Laporan Data Produk</p>

  <table border="1" width="100%" cellpadding="5">
    <thead>
      <tr>
        <th width="5%">No</th>
        <th width="30%">Nama</th>
        <th width="20%">Harga</th>
        <th width="10%">Stok</th>
        <th width="15%">Foto</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $index => $produk) : ?>
        <?php
          $path   = FCPATH . 'img/' . $produk['foto'];
          $base64 = '';
          if (!empty($produk['foto']) && file_exists($path)) {
              $type   = pathinfo($path, PATHINFO_EXTENSION);
              $data   = file_get_contents($path);
              $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
          }
        ?>
        <tr>
          <td class="text-center"><?= $index + 1 ?></td>
          <td><?= esc($produk['nama']) ?></td>
          <td class="text-right">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
          <td class="text-center"><?= $produk['jumlah'] ?> pcs</td>
          <td class="text-center">
            <?php if ($base64) : ?>
              <img src="<?= $base64 ?>" width="50" height="50" style="object-fit:cover; border-radius:4px;">
            <?php else : ?>
              <em style="color:#aaa;">Tidak ada gambar</em>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p class="footer">Downloaded on <?= date('Y-m-d H:i:s') ?></p>

</body>
</html>
