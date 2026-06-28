<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\PelangganModel;
use CodeIgniterCart\Cart;

class TransaksiController extends BaseController
{
    protected $productModel;
    protected $pelangganModel;
    protected $cart;

    public function __construct()
    {
        $this->productModel   = new ProductModel();
        $this->pelangganModel = new PelangganModel();
        $this->cart           = new Cart();
    }

    // Tampilkan isi keranjang
    public function index()
    {
        $keranjang = $this->cart->contents();
        $total     = $this->cart->total();

        return view('v_keranjang', [
            'keranjang' => $keranjang,
            'total'     => $total,
        ]);
    }

    // Tambah produk ke keranjang
    public function tambah($id)
    {
        $produk = $this->productModel->find($id);
        if (!$produk) {
            return redirect()->to('/')->with('error', 'Produk tidak ditemukan.');
        }

        if ($produk['jumlah'] < 1) {
            return redirect()->to('/')->with('error', 'Stok ' . $produk['nama'] . ' habis.');
        }

        $this->cart->insert([
            'id'      => $produk['id'],
            'name'    => $produk['nama'],
            'price'   => $produk['harga'],
            'qty'     => 1,
            'options' => [
                'foto' => $produk['foto'],
                'stok' => $produk['jumlah'],
            ],
        ]);

        return redirect()->to('/')->with('success', $produk['nama'] . ' ditambahkan ke keranjang.');
    }

    // Tambah qty dari halaman keranjang
    public function tambahQty($rowid)
    {
        $item = $this->cart->getItem($rowid);
        if ($item) {
            $produk = $this->productModel->find($item['id']);
            if ($produk && $item['qty'] + 1 > $produk['jumlah']) {
                return redirect()->to('keranjang')->with('error', 'Stok ' . $produk['nama'] . ' tidak mencukupi.');
            }

            $this->cart->update([
                'rowid' => $rowid,
                'qty'   => $item['qty'] + 1,
            ]);
        }
        return redirect()->to('keranjang');
    }

    // Kurangi qty produk di keranjang
    public function kurang($rowid)
    {
        $item = $this->cart->getItem($rowid);
        if ($item) {
            $newQty = $item['qty'] - 1;
            if ($newQty <= 0) {
                $this->cart->remove($rowid);
            } else {
                $this->cart->update([
                    'rowid' => $rowid,
                    'qty'   => $newQty,
                ]);
            }
        }
        return redirect()->to('keranjang');
    }

    // Hapus produk dari keranjang
    public function hapus($rowid)
    {
        $this->cart->remove($rowid);
        return redirect()->to('keranjang');
    }

    // Kosongkan seluruh keranjang
    public function kosongkan()
    {
        $this->cart->destroy();
        return redirect()->to('keranjang');
    }

    // Checkout (simpan ke DB)
    public function checkout()
    {
        $keranjang = $this->cart->contents();
        if (empty($keranjang)) {
            return redirect()->to('keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $tipe_order = $this->request->getPost('tipe_order');
        $nomor_meja = $this->request->getPost('nomor_meja');
        $atas_nama  = $this->request->getPost('atas_nama');

        if ($tipe_order === 'makan_sini' && empty($nomor_meja)) {
            return redirect()->to('keranjang')->with('error', 'Nomor meja wajib diisi untuk makan di sini.');
        }
        if ($tipe_order === 'bungkus' && empty($atas_nama)) {
            return redirect()->to('keranjang')->with('error', 'Nama pemesan wajib diisi untuk bungkus.');
        }

        $db    = \Config\Database::connect();
        $total = $this->cart->total();

        // Validasi stok terakhir sebelum transaksi
        foreach ($keranjang as $item) {
            $produk = $this->productModel->find($item['id']);
            if (!$produk || $item['qty'] > $produk['jumlah']) {
                return redirect()->to('keranjang')->with('error', 'Stok ' . $item['name'] . ' tidak mencukupi. Sisa stok: ' . ($produk ? $produk['jumlah'] : 0));
            }
        }

        $db->transStart();

        // Simpan transaksi
        $db->table('transaction')->insert([
            'username'    => session()->get('username'),
            'total_harga' => $total,
            'tipe_order'  => $tipe_order,
            'nomor_meja'  => $tipe_order === 'makan_sini' ? $nomor_meja : null,
            'atas_nama'   => $tipe_order === 'bungkus' ? $atas_nama : null,
            'ongkir'      => 0,
            'status'      => 0,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        $transactionId = $db->insertID();

        // Simpan detail & kurangi stok
        foreach ($keranjang as $item) {
            $db->table('transaction_detail')->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => $item['subtotal'],
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
            $this->productModel
                ->set('jumlah', "jumlah - {$item['qty']}", false)
                ->where('id', $item['id'])
                ->update();
        }

        // Simpan pelanggan baru jika belum ada
        $namaPelanggan = $tipe_order === 'bungkus' ? $atas_nama : session()->get('username');
        $existing = $this->pelangganModel->where('username', session()->get('username'))->first();
        if (!$existing) {
            $this->pelangganModel->insert([
                'nama'     => $namaPelanggan,
                'username' => session()->get('username'),
            ]);
        }
        
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('keranjang')->with('error', 'Terjadi kesalahan saat memproses pesanan.');
        }

        $this->cart->destroy();

        $pesan = $tipe_order === 'makan_sini'
            ? "Pesanan untuk Meja $nomor_meja berhasil dibuat!"
            : "Pesanan bungkus atas nama $atas_nama berhasil dibuat!";

        return redirect()->to('/')->with('success', $pesan);
    }
}
