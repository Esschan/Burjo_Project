<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class RiwayatController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Daftar semua pesanan milik user yang login
    public function index()
    {
        $username = session()->get('username');

        $pesanan = $this->db->table('transaction')
            ->where('username', $username)
            ->where('deleted_at IS NULL')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('v_riwayat', [
            'pesanan' => $pesanan,
        ]);
    }

    // Detail satu pesanan beserta item-itemnya
    public function detail($id)
    {
        $username = session()->get('username');

        $pesanan = $this->db->table('transaction')
            ->where('id', $id)
            ->where('username', $username)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (!$pesanan) {
            return redirect()->to('riwayat')->with('error', 'Pesanan tidak ditemukan.');
        }

        $detail = $this->db->table('transaction_detail td')
            ->select('td.*, p.nama, p.foto, p.harga')
            ->join('product p', 'p.id = td.product_id')
            ->where('td.transaction_id', $id)
            ->get()
            ->getResultArray();

        return view('v_riwayat_detail', [
            'pesanan' => $pesanan,
            'detail'  => $detail,
        ]);
    }
}
