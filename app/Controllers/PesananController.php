<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class PesananController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();

        // Hanya admin yang boleh akses
        if (session()->get('role') !== 'admin') {
            redirect()->to('/')->send();
            exit;
        }
    }

    // Semua pesanan masuk (admin)
    public function index()
    {
        $pesanan = $this->db->table('transaction')
            ->where('deleted_at IS NULL')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('v_pesanan', [
            'pesanan' => $pesanan,
        ]);
    }

    // Detail pesanan (admin)
    public function detail($id)
    {
        $pesanan = $this->db->table('transaction')
            ->where('id', $id)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (!$pesanan) {
            return redirect()->to('pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $detail = $this->db->table('transaction_detail td')
            ->select('td.*, p.nama, p.foto, p.harga')
            ->join('product p', 'p.id = td.product_id')
            ->where('td.transaction_id', $id)
            ->get()
            ->getResultArray();

        return view('v_pesanan_detail', [
            'pesanan' => $pesanan,
            'detail'  => $detail,
        ]);
    }

    // Update status pesanan: 0=pending, 1=diproses, 2=selesai, 3=batal
    public function updateStatus($id, $status)
    {
        $allowed = [0, 1, 2, 3];
        if (!in_array((int)$status, $allowed)) {
            return redirect()->to('pesanan')->with('error', 'Status tidak valid.');
        }

        $this->db->table('transaction')
            ->where('id', $id)
            ->update([
                'status'     => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return redirect()->to('pesanan/detail/' . $id)->with('success', 'Status pesanan diperbarui.');
    }
}
