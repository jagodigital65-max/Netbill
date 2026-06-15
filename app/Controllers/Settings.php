<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class Settings extends BaseController
{
    protected $modelSettings;

    public function __construct()
    {

        // Memuat model pengguna
        $this->modelSettings = new SettingsModel();

        // Cek apakah pengguna sudah login
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url() . '/Home/index');  // Jika sudah login, redirect ke dashboard
        }
    }

    // Index method to display settings page
    public function index()
    {

        // Ambil ID level admin dari sesi
        $level = session()->get('level');  // Sesuaikan dengan data level_admin yang ada di sesi

        // Ambil pengaturan berdasarkan level admin
        $settings = $this->modelSettings->getSettingsByLevel($level);

        if ($settings) {
            return view('settings/index', ['settings' => $settings]);
        } else {
            return view('settings/index', ['message' => 'Pengaturan tidak ditemukan']);
        }
    }

    // ada di template.php dan sidebar
    // Get Settings by ID
    public function getSettings()
    {
        $id_tenant = session('id_tenant');

        $settings = $this->modelSettings
            ->where('id_tenant', $id_tenant)
            ->first();

        if ($settings) {

            return $this->response->setJSON([
                'success' => true,
                'settings' => $settings
            ]);
        }

        return $this->response->setJSON([
            'success' => false
        ]);
    }



    // Update Settings
    // public function updateSettings()
    // {
    //     $id_tenant = session('id_tenant');

    //     $settings = $this->modelSettings
    //         ->where('id_tenant', $id_tenant)
    //         ->first();

    //     $data = [
    //         'nama_aplikasi' => $this->request->getPost('nama_aplikasi'),
    //         'alamat'        => $this->request->getPost('alamat'),
    //         'keterangan'    => $this->request->getPost('keterangan'),
    //     ];

    //     // Upload logo
    //     $fileLogo = $this->request->getFile('logoSettings');

    //     if ($fileLogo && $fileLogo->isValid()) {
    //         $namaLogo = $fileLogo->getRandomName();

    //         $fileLogo->move(
    //             ROOTPATH . 'uploads/logo/',
    //             $namaLogo
    //         );

    //         $data['logo'] = $namaLogo;
    //     }

    //     // Update berdasarkan tenant
    //     $this->modelSettings
    //         ->where('id_tenant', $id_tenant)
    //         ->set($data)
    //         ->update();

    //     return $this->response->setJSON([
    //         'success'   => true,
    //         'message'   => 'Pengaturan berhasil diperbarui',
    //         'logo'      => $data['logo'] ?? null,
    //         'logo_url'  => base_url('uploads/logo/' . ($data['logo'] ?? ''))
    //     ]);
    // }

    public function updateSettings()
    {
        $id_tenant = session('id_tenant');

        $settings = $this->modelSettings
            ->where('id_tenant', $id_tenant)
            ->first();

        // DATA SETTINGS
        $data = [

            'nama_aplikasi'       => $this->request->getPost('nama_aplikasi'),
            'nama_owner'          => $this->request->getPost('nama_owner'),
            'no_hp'               => $this->request->getPost('no_hp'),

            'alamat'              => $this->request->getPost('alamat'),
            'keterangan'          => $this->request->getPost('keterangan'),
            'pesan_tagihan'       => $this->request->getPost('pesan_tagihan'),

            'ppn_persen'          => $this->request->getPost('ppn_persen'),

            'rekening_bank'       => $this->request->getPost('rekening_bank'),
            'nomor_rekening'      => $this->request->getPost('nomor_rekening'),
            'atas_nama_rekening'  => $this->request->getPost('atas_nama_rekening'),

            'ewallet'             => $this->request->getPost('ewallet'),
            'nomor_ewallet'       => $this->request->getPost('nomor_ewallet'),
            'atas_nama_ewallet'   => $this->request->getPost('atas_nama_ewallet'),

            'alamat_pembayaran'   => $this->request->getPost('alamat_pembayaran'),
            'catatan_pembayaran'  => $this->request->getPost('catatan_pembayaran'),

        ];

        // =========================
        // UPLOAD LOGO
        // =========================
        $fileLogo = $this->request->getFile('logoSettings');

        if ($fileLogo && $fileLogo->isValid() && !$fileLogo->hasMoved()) {

            // HAPUS LOGO LAMA
            if (!empty($settings['logo'])) {

                $oldLogo = ROOTPATH . 'uploads/logo/' . $settings['logo'];

                if (file_exists($oldLogo)) {

                    unlink($oldLogo);
                }
            }

            // GENERATE NAMA FILE
            $namaLogo = $fileLogo->getRandomName();

            // MOVE FILE
            $fileLogo->move(
                ROOTPATH . 'uploads/logo/',
                $namaLogo
            );

            $data['logo'] = $namaLogo;
        }

        // =========================
        // UPDATE SETTINGS
        // =========================
        $this->modelSettings
            ->where('id_tenant', $id_tenant)
            ->set($data)
            ->update();

        // GET DATA TERBARU
        $settingsBaru = $this->modelSettings
            ->where('id_tenant', $id_tenant)
            ->first();

        return $this->response->setJSON([

            'success'  => true,
            'message'  => 'Pengaturan berhasil diperbarui',

            'data'     => $settingsBaru,

            'logo'     => $settingsBaru['logo'] ?? null,

            'logo_url' => !empty($settingsBaru['logo'])
                ? base_url('uploads/logo/' . $settingsBaru['logo'])
                : base_url('assets/images/default-logo.png')

        ]);
    }

    public function getSettingstemplate()
    {
        $settings = $this->modelSettings
            ->where('id_tenant', session('id_tenant'))
            ->first();

        if ($settings) {
            return $this->response->setJSON([
                'success' => true,
                'settings' => $settings
            ]);
        }

        return $this->response->setJSON([
            'success' => false
        ]);
    }
}
