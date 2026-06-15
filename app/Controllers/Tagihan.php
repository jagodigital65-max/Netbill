<?php

namespace App\Controllers;

use App\Models\ModelTagihan;
use App\Models\ModelPelanggan;
use App\Models\ModelPaket;
use App\Models\SettingsModel;


use DateTime; // Menambahkan use DateTime

class Tagihan extends BaseController
{
    protected $ModelTagihan;
    protected $ModelPelanggan;
    protected $ModelPaket;

    public function __construct()
    {
        // Cek apakah pengguna sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login'); // Arahkan ke halaman login jika belum login
        }
        $this->ModelTagihan = new ModelTagihan();
        $this->ModelPelanggan = new ModelPelanggan();
        $this->ModelPaket = new ModelPaket();
    }

    public function index()
    {

        $id_tenant = session('id_tenant');

        $dataTagihan = $this->ModelTagihan->getAllData($id_tenant);
        $dataPelanggan = $this->ModelPelanggan->findAll();
        $dataPaket = $this->ModelPaket->findAll();



        $data = [
            'Breadcumb' => 'Tagihan',
            'Tagihan' => $dataTagihan,
            'Pelanggan' => $dataPelanggan,
            'Paket'     => $dataPaket,
        ];

        return view('Tagihan/index', $data);
    }

    public function create()
    {
        $id_tenant = session('id_tenant');


        $dataPelanggan = $this->ModelPelanggan
            ->where('id_tenant', $id_tenant)
            ->where('status', 'aktif')
            ->findAll();

        $data = [

            'Pelanggan' => $dataPelanggan,

            'siklus' => [

                [
                    'jumlah_bulan' => 1,
                    'nama_siklus'  => 'Bulanan'
                ],

                [
                    'jumlah_bulan' => 3,
                    'nama_siklus'  => 'Triwulan'
                ],

                [
                    'jumlah_bulan' => 6,
                    'nama_siklus'  => 'Semester'
                ],

                [
                    'jumlah_bulan' => 12,
                    'nama_siklus'  => 'Tahunan'
                ]

            ]

        ];

        return view('Tagihan/create', $data);
    }

    public function getHargaPaket($paket_id)
    {
        $paket = $this->ModelPaket
            ->where('paket_id', $paket_id)
            ->where('id_tenant', session('id_tenant'))
            ->first();

        if (!$paket) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Paket tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'nama_paket' => $paket['nama_paket'],
                'harga' => (float)$paket['harga']
            ]
        ]);
    }

    public function getData($tagihan_id)
    {
        if ($this->request->isAJAX()) {
            $model = new \App\Models\ModelTagihan();
            $data = $model->getTagihanById($tagihan_id); // Ambil data berdasarkan ID

            if ($data) {
                echo json_encode($data); // Kirim data ke frontend
            } else {
                echo json_encode(null);
            }
        }
    }

    public function simpanTagihan()
    {
        $tagihanModel = new \App\Models\ModelTagihan();
        $pelangganModel = new \App\Models\ModelPelanggan();

        $data = $this->request->getJSON(true);

        // kalau frontend pakai wrapper {data: [...]}
        if (isset($data['data'])) {
            $data = $data['data'];
        }

        if (!is_array($data)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format data tidak valid'
            ]);
        }

        $id_tenant = session('id_tenant');

        foreach ($data as $tagihan) {

            // VALIDASI PELANGGAN
            $pelanggan = $pelangganModel
                ->where('pelanggan_id', $tagihan['pelanggan'])
                ->where('id_tenant', $id_tenant)
                ->first();

            if (!$pelanggan) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Pelanggan tidak ditemukan'
                ]);
            }

            // VALIDASI PERIODE
            if (empty($tagihan['periode']) || strpos($tagihan['periode'], ' - ') === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Periode tidak valid'
                ]);
            }

            $periode = explode(" - ", $tagihan['periode']);

            $mulaiObj = DateTime::createFromFormat('d/m/Y', trim($periode[0]));
            $akhirObj = DateTime::createFromFormat('d/m/Y', trim($periode[1]));
            $tempoObj = DateTime::createFromFormat('d/m/Y', $tagihan['jatuhTempo']);

            if (!$mulaiObj || !$akhirObj || !$tempoObj) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Format tanggal harus d/m/Y'
                ]);
            }

            $insert = $tagihanModel->insert([
                'id_tenant'      => $id_tenant, // 🔥 WAJIB MULTI TENANT
                'pelanggan_id'   => $tagihan['pelanggan'],
                'paket_id'       => $tagihan['paket'],
                'total'          => $tagihan['total'],
                'tanggal_mulai'  => $mulaiObj->format('Y-m-d'),
                'tanggal_akhir'  => $akhirObj->format('Y-m-d'),
                'jatuh_tempo'    => $tempoObj->format('Y-m-d'),
                'status_tagihan' => 'Belum Lunas'
            ]);

            // CEK INSERT GAGAL
            if (!$insert) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal insert tagihan',
                    'error'   => $tagihanModel->errors()
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Tagihan berhasil disimpan'
        ]);
    }

    public function tambahData()
    {
        if ($this->request->isAJAX()) {
            // Ambil data dari request POST
            $nama_Tagihan              = $this->request->getVar('nama_Tagihan');
            $telepon           = $this->request->getVar('telepon');
            $alamat            = $this->request->getVar('alamat');
            $email             = $this->request->getVar('email');
            $paket             = $this->request->getVar('paket');
            $tanggal_daftar             = $this->request->getVar('tanggal_daftar');

            // Validasi data (misalnya, pastikan semua field diisi)
            if (
                empty($nama_Tagihan)
            ) {
                $msg =  ['status' => 'error', 'message' => 'Field harus diisi semua'];
                echo json_encode($msg);
                return;
            }

            // Memuat model
            $model = new ModelTagihan();

            // Siapkan data untuk disimpan
            $data = [
                'nama_Tagihan'    => $nama_Tagihan,
                'alamat'            => $alamat,
                'telepon'            => $telepon,
                'email'            => $email,
                'paket_id'            => $paket,
                'tanggal_daftar'            => $tanggal_daftar,
            ];

            // Memanggil method tambahData() dari model untuk insert data
            if ($model->tambahData($data)) {
                $msg = ['status' => 'success', 'message' => 'Data Tagihan berhasil ditambahkan'];
                echo json_encode($msg);
            } else {
                $msg = ['status' => 'error', 'message' => 'Terjadi kesalahan saat menambahkan data'];
                echo json_encode($msg);
            }
        }
    }

    public function updateData()
    {
        if ($this->request->isAJAX()) {
            $tagihan_id = $this->request->getVar('tagihan_id');
            $jatuh_tempo             = $this->request->getVar('jatuh_tempo');

            // Validasi data (misalnya, pastikan semua field diisi)
            if (empty($jatuh_tempo)) {
                $msg = ['status' => 'error', 'message' => 'semua kolom harus diisi'];
                echo json_encode($msg);
                return;
            }

            $model = new \App\Models\ModelTagihan();

            $data = [
                'jatuh_tempo'            => $jatuh_tempo,
            ];

            // Memanggil method updateData() dari model untuk insert data
            if ($model->updateData($tagihan_id, $data)) {
                $msg = ['status' => 'success', 'message' => 'Data Tanggal Jatuh Tempo berhasil di update'];
            } else {
                $msg = ['status' => 'error', 'message' => 'Terjadi kesalahan saat menambahkan data'];
            }

            echo json_encode($msg);
        }
    }

    public function deleteTagihan()
    {
        if ($this->request->isAJAX()) {
            // Ambil data dari request
            $Tagihan_id = $this->request->getVar('tagihan_id');

            // Validasi apakah ID ada
            if (!$Tagihan_id) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'ID tidak ditemukan'

                ]);
            }

            // Inisialisasi model
            $model = new \App\Models\ModelTagihan();

            // Cari data berdasarkan ID
            $TagihanData = $model->find($Tagihan_id);
            if (!$TagihanData) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => "Data Tagihan dengan ID $Tagihan_id tidak ditemukan"
                ]);
            }

            // Ambil nama untuk pesan sukses
            $nama_Tagihan = $TagihanData['nama_pelanggan'] ?? 'Tidak Diketahui';

            // Proses penghapusan data
            if ($model->delete($Tagihan_id)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    // 'message' => "Data Tagihan dengan Nama: $nama_Tagihan berhasil dihapus"
                    'message' => "Data Tagihan berhasil dihapus"
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => "Terjadi kesalahan saat menghapus data Tagihan"
                ]);
            }
        }

        // Jika bukan permintaan AJAX, tampilkan error
        return $this->response->setJSON([
            'status' => 'error',
            'message' => "Akses tidak valid"
        ]);
    }

    public function changeStatus()
    {
        $tagihan_id     = $this->request->getPost('tagihan_id');
        $status_tagihan = $this->request->getPost('status_tagihan');

        $ModelTagihan = new \App\Models\ModelTagihan();

        if ($ModelTagihan->update($tagihan_id, ['status_tagihan' => $status_tagihan])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Status Tagihan berhasil diubah.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengubah status Tagihan.'
            ]);
        }
    }

    public function cetak($tagihan_id)
    {
        $modelTagihan = new ModelTagihan();
        $modelSettings = new SettingsModel();

        $idTenant = session()->get('id_tenant');
        $level = session()->get('level');

        // Ambil data tagihan berdasarkan tagihan_id
        $builder  = $modelTagihan->where('tagihan.tagihan_id', $tagihan_id)
            ->join('pelanggan', 'tagihan.pelanggan_id = pelanggan.pelanggan_id', 'left')
            ->join('paket_internet', 'pelanggan.paket_id = paket_internet.paket_id', 'left')
            ->where('tagihan.tagihan_id', $tagihan_id);

        // Jika bukan owner → filter tenant
        if ($level != 'owner') {
            $builder->where('tagihan.id_tenant', $idTenant);
        }

        // Ambil data
        $tagihan = $builder->first();

        // Ambil settings
        if ($level == 'owner') {

            $settings = $modelSettings->first();
        } else {

            $settings = $modelSettings
                ->where('id_tenant', $idTenant)
                ->first();
        }
        // Pastikan tagihan ditemukan
        if (!$tagihan) {
            return redirect()->to(base_url('Tagihan'))->with('error', 'Tagihan tidak ditemukan.');
        }

        // Kirim data ke view cetak
        return view('Tagihan/cetak', [
            'tagihan' => $tagihan,
            'settings' => $settings,
        ]);
    }

    public function cetakTagihanSemua()
    {
        $modelTagihan = new ModelTagihan();
        $modelSettings = new SettingsModel();

        $idTenant = session()->get('id_tenant');
        $level = session()->get('level');

        // Query builder
        $builder = $modelTagihan
            ->select('
            tagihan.*,
            pelanggan.nama_pelanggan,
            pelanggan.alamat,
            pelanggan.telepon,
            paket_internet.nama_paket,
            paket_internet.kecepatan
        ')
            ->join('pelanggan', 'tagihan.pelanggan_id = pelanggan.pelanggan_id', 'left')
            ->join('paket_internet', 'pelanggan.paket_id = paket_internet.paket_id', 'left');

        // Filter tenant jika bukan owner
        if ($level != 'owner') {
            $builder->where('tagihan.id_tenant', $idTenant);
        }

        // Ambil data
        $tagihan = $builder
            ->orderBy('tagihan.tagihan_id', 'DESC')
            ->findAll();

        // Settings
        if ($level == 'owner') {

            $settings = $modelSettings->first();
        } else {

            $settings = $modelSettings
                ->where('id_tenant', $idTenant)
                ->first();
        }

        // Validasi data kosong
        if (empty($tagihan)) {
            return redirect()->to(base_url('Tagihan'))
                ->with('error', 'Tidak ada tagihan untuk dicetak.');
        }

        return view('Tagihan/cetaksemua', [
            'tagihan' => $tagihan,
            'settings' => $settings,
        ]);
    }



    public function getTagihanWhatsapp($id_tagihan)
    {
        $db = \Config\Database::connect();

        $id_tenant = session()->get('id_tenant');

        $tagihan = $db->table('tagihan')
            ->select('
             tagihan.*,
                pelanggan.nama_pelanggan,
                pelanggan.telepon,
                paket_internet.nama_paket,

                settings.nama_aplikasi,
                settings.nama_owner,
                settings.no_hp,
                settings.alamat,
                settings.keterangan,

                settings.ppn_persen,

                settings.rekening_bank,
                settings.nomor_rekening,
                settings.atas_nama_rekening,

                settings.ewallet,
                settings.nomor_ewallet,
                settings.atas_nama_ewallet,

                settings.alamat_pembayaran,
                settings.catatan_pembayaran
                    ')

            ->join(
                'pelanggan',
                'pelanggan.pelanggan_id = tagihan.pelanggan_id
            AND pelanggan.id_tenant = tagihan.id_tenant',
                'left'
            )

            ->join(
                'paket_internet',
                'paket_internet.paket_id = tagihan.paket_id
            AND paket_internet.id_tenant = tagihan.id_tenant',
                'left'
            )

            ->join(
                'settings',
                'settings.id_tenant = tagihan.id_tenant',
                'left'
            )

            ->where('tagihan.tagihan_id', $id_tagihan)
            ->where('tagihan.id_tenant', $id_tenant)

            ->get()
            ->getRowArray();

        if (!$tagihan) {

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tagihan tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $tagihan
        ]);
    }
}
