<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();

        // Hanya admin
        if (session()->get('role') !== 'admin') {
            redirect()->to('/')->send();
            exit;
        }
    }

    public function index()
    {
        $user = $this->userModel->where('username', session()->get('username'))->first();
        return view('v_profile', ['user' => $user]);
    }

    public function update()
    {
        $user    = $this->userModel->where('username', session()->get('username'))->first();
        $dataUpdate = [];

        // Ganti foto profil
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            // Hapus foto lama kalau bukan default
            if (!empty($user['foto']) && file_exists(FCPATH . 'img/profile/' . $user['foto'])) {
                unlink(FCPATH . 'img/profile/' . $user['foto']);
            }
            $namaFile = $foto->getRandomName();
            $foto->move(FCPATH . 'img/profile/', $namaFile);
            $dataUpdate['foto'] = $namaFile;

            // Simpan ke session juga
            session()->set('foto', $namaFile);
        }

        // Ganti password (opsional)
        $passwordBaru = $this->request->getPost('password_baru');
        $passwordLama = $this->request->getPost('password_lama');
        if (!empty($passwordBaru)) {
            if (!password_verify($passwordLama, $user['password'])) {
                return redirect()->to('profile')->with('error', 'Password lama tidak sesuai.');
            }
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        if (!empty($dataUpdate)) {
            $this->userModel->update($user['id'], $dataUpdate);
        }

        return redirect()->to('profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
