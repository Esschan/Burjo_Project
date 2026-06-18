<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\PelangganModel;

class TransaksiController extends BaseController
{
    protected $productModel;
    protected $pelangganModel;
    protected $session;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->pelangganModel = new PelangganModel();
        $this->session       = \Config\Services::session();
    }

    // Tampilkan isi keranjang
    public function index()
    {
        $keranjang = $this->session->get('keranjang') ?? [];
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['subtotal'];
        }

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

        $keranjang = $this->session->get('keranjang') ?? [];

        if (isset($keranjang[$id])) {
            if ($keranjang[$id]['qty'] < $produk['jumlah']) {
                $keranjang[$id]['qty']++;
                $keranjang[$id]['subtotal'] = $keranjang[$id]['qty'] * $produk['harga'];
            }
        } else {
            $keranjang[$id] = [
                'id'       => $produk['id'],
                'nama'     => $produk['nama'],
                'harga'    => $produk['harga'],
                'foto'     => $produk['foto'],
                'stok'     => $produk['jumlah'],
                'qty'      => 1,
                'subtotal' => $produk['harga'],
            ];
        }

        $this->session->set('keranjang', $keranjang);
        return redirect()->to('/')->with('success', $produk['nama'] . ' ditambahkan ke keranjang.');
    }

    // Kurangi qty produk di keranjang
    public function kurang($id)
    {
        $keranjang = $this->session->get('keranjang') ?? [];

        if (isset($keranjang[$id])) {
            if ($keranjang[$id]['qty'] > 1) {
                $keranjang[$id]['qty']--;
                $keranjang[$id]['subtotal'] = $keranjang[$id]['qty'] * $keranjang[$id]['harga'];
            } else {
                unset($keranjang[$id]);
            }
            $this->session->set('keranjang', $keranjang);
        }

        return redirect()->to('keranjang');
    }

    // Hapus produk dari keranjang
    public function hapus($id)
    {
        $keranjang = $this->session->get('keranjang') ?? [];
        unset($keranjang[$id]);
        $this->session->set('keranjang', $keranjang);
        return redirect()->to('keranjang');
    }

    // Kosongkan seluruh keranjang
    public function kosongkan()
    {
        $this->session->remove('keranjang');
        return redirect()->to('keranjang');
    }

    // Checkout (simpan ke DB)
    public function checkout()
    {
        $keranjang = $this->session->get('keranjang') ?? [];
        if (empty($keranjang)) {
            return redirect()->to('keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $tipe_order  = $this->request->getPost('tipe_order');
        $nomor_meja  = $this->request->getPost('nomor_meja');
        $atas_nama   = $this->request->getPost('atas_nama');

        // Validasi
        if ($tipe_order === 'makan_sini' && empty($nomor_meja)) {
            return redirect()->to('keranjang')->with('error', 'Nomor meja wajib diisi untuk makan di sini.');
        }
        if ($tipe_order === 'bungkus' && empty($atas_nama)) {
            return redirect()->to('keranjang')->with('error', 'Nama pemesan wajib diisi untuk bungkus.');
        }

        $db    = \Config\Database::connect();
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['subtotal'];
        }

        // Simpan transaksi
        $db->table('transaction')->insert([
            'username'    => $this->session->get('username'),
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
            // Kurangi stok produk
            $this->productModel
                ->set('jumlah', "jumlah - {$item['qty']}", false)
                ->where('id', $item['id'])
                ->update();
        }

        // Simpan/update data pelanggan (bungkus = atas_nama, makan_sini = username)
        $namaPelanggan = $tipe_order === 'bungkus' ? $atas_nama : $this->session->get('username');
        $existing = $this->pelangganModel->where('username', $this->session->get('username'))->first();
        if (!$existing) {
            $this->pelangganModel->insert([
                'nama'     => $namaPelanggan,
                'username' => $this->session->get('username'),
            ]);
        }

        $this->session->remove('keranjang');

        $pesan = $tipe_order === 'makan_sini'
            ? "Pesanan untuk Meja $nomor_meja berhasil dibuat!"
            : "Pesanan bungkus atas nama $atas_nama berhasil dibuat!";

        return redirect()->to('/')->with('success', $pesan);
    }
}
