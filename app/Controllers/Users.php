<?php

namespace App\Controllers;

use App\Models\ModelUser;
use Config\Services;
use cinfig\Databse;


class Users extends BaseController
{


    protected $modelUser; // Properti untuk model
    protected $db; // Properti untuk database

    public function __construct()
    {

        // Cek apakah pengguna sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login'); // Arahkan ke halaman login jika belum login
        }
        $this->modelUser = new ModelUser();
        $this->db = \Config\Database::connect();
    }


    public function index()
    {


        $dataUser = $this->modelUser->getAllData();
        $encrypter = Services::encrypter();

        foreach ($dataUser as &$user) {

            try {

                $user['password_decrypt'] = $encrypter->decrypt(
                    base64_decode($user['password'])
                );
            } catch (\Throwable $e) {

                $user['password_decrypt'] = 'Decrypt Failed';
            }
        }

        $data = [
            'Breadcumb' => 'User',
            'User' => $dataUser,
        ];

        return view('user/index', $data);
    }


    public function getData($id)
    {
        if ($this->request->isAJAX()) {

            $model = new \App\Models\ModelUser();

            $data = $model->find($id);

            if ($data) {

                return $this->response->setJSON([
                    'status' => 'success',
                    'data'   => $data
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }

    public function tambahData()
    {
        if ($this->request->isAJAX()) {

            $firstname = $this->request->getVar('firstname');
            $nohape    = $this->request->getVar('nohape');
            $email     = $this->request->getVar('email');
            $level     = $this->request->getVar('level');
            $status    = $this->request->getVar('status');

            // VALIDASI
            if (
                empty($firstname) ||
                empty($email) ||
                empty($level)
            ) {

                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Field wajib diisi'
                ]);
            }

            // LOAD MODEL
            $modelUser     = new \App\Models\ModelUser();
            $modelSettings = new \App\Models\SettingsModel();

            // CEK EMAIL
            $cekEmail = $modelUser
                ->where('email', $email)
                ->first();

            if ($cekEmail) {

                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Email sudah digunakan'
                ]);
            }

            // =========================
            // GENERATE ID TENANT
            // =========================

            $lastTenant = $modelUser
                ->selectMax('id_tenant')
                ->first();

            $idTenant = 1;

            if ($lastTenant && $lastTenant['id_tenant']) {

                $idTenant = $lastTenant['id_tenant'] + 1;
            }

            // PASSWORD DEFAULT
            $passwordDefault = password_hash('admin', PASSWORD_DEFAULT);

            // =========================
            // INSERT USER
            // =========================

            $dataUser = [

                'id_tenant' => $idTenant,
                'firstname' => $firstname,
                'nohape'    => $nohape,
                'email'     => $email,
                'password'  => $passwordDefault,
                'level'     => $level,
                'status'    => $status,
            ];

            $insertUser = $modelUser->insert($dataUser);

            // =========================
            // INSERT SETTINGS
            // =========================

            $dataSettings = [

                'id_tenant'      => $idTenant,
                'nama_aplikasi'  => 'NETBILL',
                'alamat'         => '-',
                'keterangan'     => '-',
                'logo'           => 'default.png',
            ];

            $modelSettings->insert($dataSettings);

            // =========================
            // RESPONSE
            // =========================

            if ($insertUser) {

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Data user berhasil ditambahkan',
                    'password_default' => 'admin',
                    'id_tenant' => $idTenant
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menambahkan data'
            ]);
        }
    }

    public function resetPassword()
    {
        if ($this->request->isAJAX()) {

            $user_id = $this->request->getPost('user_id');

            $modelUser = new \App\Models\ModelUser();

            // Cek user
            $user = $modelUser
                ->where('user_id', $user_id)
                ->first();

            if (!$user) {

                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'User tidak ditemukan'
                ]);
            }

            // PASSWORD DEFAULT
            $passwordDefault = password_hash('admin', PASSWORD_DEFAULT);

            // UPDATE PASSWORD
            $update = $modelUser->update($user_id, [
                'password' => $passwordDefault
            ]);

            if ($update) {

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Password berhasil direset menjadi: admin'
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal reset password'
            ]);
        }
    }

    public function updateData()
    {
        if ($this->request->isAJAX()) {

            $user_id   = $this->request->getPost('user_id');
            $firstname = $this->request->getPost('firstname');
            $nohape    = $this->request->getPost('nohape');
            $email     = $this->request->getPost('email');
            $level     = $this->request->getPost('level');
            $status    = $this->request->getPost('status');

            $model = new \App\Models\ModelUser();

            $update = $model->update($user_id, [

                'firstname' => $firstname,
                'nohape'    => $nohape,
                'email'     => $email,
                'level'     => $level,
                'status'    => $status,

            ]);

            if ($update) {

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Data berhasil diupdate'
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal update data'
            ]);
        }
    }

    public function changeStatus()
    {
        $user_id = $this->request->getPost('user_id');
        $status = $this->request->getPost('status');

        $ModelUser = new \App\Models\ModelUser();

        if ($ModelUser->update($user_id, ['status' => $status])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Status User berhasil diubah.'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengubah status Produk.'
            ]);
        }
    }

    public function deleteUser()
    {
        if ($this->request->isAJAX()) {
            // Ambil data dari request
            $user_id = $this->request->getVar('user_id');

            // Valuser_idasi apakah user_id ada
            if (!$user_id) {
                return $this->response->setJSON(['error' => 'Terjadi kesalahan saat Hapus data']);
            }

            // Inisialisasi model
            $model = new \App\Models\ModelUser();

            // Cari data berdasarkan user_id
            $UserData = $model->find($user_id);
            if (!$UserData) {
                return $this->response->setJSON(
                    [
                        'error' => "Data User dengan user_id $user_id user_id ditemukan"
                    ]
                );
            }

            // Ambil nama untuk pesan sukses
            $nama = $UserData['firstname'] ?? 'Firstname Diketahui';

            // Proses penghapusan data
            if ($model->delete($user_id)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data User berhasil dihapus']);
            } else {
                return $this->response->setJSON([
                    'error' => "Terjadi kesalahan saat menghapus data User"
                ]);
            }
        }

        // Jika bukan permintaan AJAX, tampilkan error
        return $this->response->setJSON([
            'error' => "Akses tuser_idak valid"
        ]);
    }
    public function kirimWa()
    {
        $user_id = $this->request->getPost('user_id');

        $settingModel = new \App\Models\SettingsModel();

        $user = $this->db
            ->table('users')
            ->where('user_id', $user_id)
            ->get()
            ->getRowArray();

        $setting = $settingModel->first();

        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'pesan' => 'User tidak ditemukan'
            ]);
        }

        $message = "Terima kasih telah bergabung dan menggunakan {$setting['nama_aplikasi']}.\n\n";
        $message .= "Akun Kakak telah berhasil dibuat dan siap digunakan.\n\n";
        $message .= "Informasi Login\n";
        $message .= "Email : {$user['email']}\n";
        $message .= "Password : admin\n\n";
        $message .= "Akses Aplikasi\n";
        $message .= base_url() . "\n\n";
        $message .= "Silakan login menggunakan akun di atas dan segera ubah password setelah berhasil masuk untuk menjaga keamanan akun.\n\n";
        $message .= "Apabila mengalami kendala saat penggunaan aplikasi, tim kami siap membantu.\n\n";
        $message .= "Terima kasih atas kepercayaan Kakak menggunakan {$setting['nama_aplikasi']}.\n\n";
        $message .= "Salam sukses,\n";
        $message .= "Tim Support {$setting['nama_aplikasi']}";

        $nohp = preg_replace('/[^0-9]/', '', $user['nohape']);

        $wa_url = "https://wa.me/{$nohp}?text=" . urlencode($message);

        return $this->response->setJSON([
            'status' => true,
            'url' => $wa_url
        ]);
    }
}
