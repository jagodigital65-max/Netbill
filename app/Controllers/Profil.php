<?php

namespace App\Controllers;

use App\Models\ModelUser;


class Profil extends BaseController
{
    public function __construct()
    {

        // Memuat model pengguna
        $this->ModelUser = new ModelUser();

        // Cek apakah pengguna sudah login
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url() . '/Home/index');  // Jika sudah login, redirect ke dashboard
        }
    }

    // Mengambil data profil pengguna berdasarkan ID

    public function index()
    {
        $user_id = session()->get('user_id');  // Ambil user_id pengguna dari session
        return view('profil/index', ['user_id' => $user_id]);
    }



    public function edit()
    {
        $model = new ModelUser();
        $userId = session()->get('user_id');
        $data['profile'] = $model->find($userId);

        return view('profile/edit', $data);
    }

    // Memperbarui data profil pengguna
    public function updateProfile()
    {
        $user_id = $this->request->getPost('user_id');
        $data = [
            'firstname'     => $this->request->getPost('firstnameProfil'),
            'nohape'        => $this->request->getPost('nohapeProfil'),
            'email'         => $this->request->getPost('emailProfil'),
        ];

        // Validasi Password dan Konfirmasi Password
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        if (!empty($password)) {
            if ($password !== $confirmPassword) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Password dan Konfirmasi Password tidak sama'
                ]);
            }
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        // Cek apakah ada foto yang diunggah
        $file = $this->request->getFile('profile_image');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . '/public/assets/images/faces/', $newName);
            $data['foto'] = $newName;
        }

        // Perbarui data profil
        $updated = $this->ModelUser->updateProfil($user_id, $data);

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Profil berhasil diperbarui',
                'foto'    => $newName ?? null // Kirim foto baru jika diperbarui
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memperbarui data'
            ]);
        }
    }

    public function getProfil()
    {
        $user = $this->ModelUser
            ->where('user_id', session('user_id'))
            ->where('id_tenant', session('id_tenant'))
            ->first();

        if ($user) {
            return $this->response->setJSON([
                'success' => true,
                'profil'  => $user
            ]);
        }

        return $this->response->setJSON([
            'success' => false
        ]);
    }
}
