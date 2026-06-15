<?php

namespace App\Controllers;

use App\Models\ModelPelanggan;
use App\Models\ModelPaket;

class Pelanggan extends BaseController
{
    protected $modelPelanggan;
    protected $modelPaket;

    public function __construct()
    {
        // Cek apakah pengguna sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login'); // Arahkan ke halaman login jika belum login
        }
        $this->modelPelanggan = new ModelPelanggan();
        $this->modelPaket = new ModelPaket();
    }

    public function index()
    {
        return redirect()->to(base_url('pelanggan/datapelanggan'));
    }
    public function datapelanggan()
    {

        $id_tenant = session('id_tenant');

        $dataPelanggan = $this->modelPelanggan
            ->getAllData($id_tenant);

        $dataPaket = $this->modelPaket
            ->where('id_tenant', $id_tenant)
            ->findAll();




        $data = [
            'Breadcumb' => 'Pelanggan',
            'Pelanggan' => $dataPelanggan,
            'Paket'     => $dataPaket,
        ];

        return view('Pelanggan/index', $data);
    }

    public function getData($id)
    {
        if ($this->request->isAJAX()) {
            $data = $this->modelPelanggan->find($id); // Ambil data berdasarkan ID

            if ($data) {
                echo json_encode($data); // Kirim data ke frontend
            } else {
                echo json_encode(null);
            }
        }
    }

    public function tambahData()
    {
        if ($this->request->isAJAX()) {
            // Ambil data dari request POST
            $nama_pelanggan              = $this->request->getVar('nama_pelanggan');
            $telepon           = $this->request->getVar('telepon');
            $alamat            = $this->request->getVar('alamat');
            $email             = $this->request->getVar('email');
            $paket             = $this->request->getVar('paket');
            $tanggal_daftar             = $this->request->getVar('tanggal_daftar');
            $latitude             = $this->request->getVar('latitude');
            $longitude             = $this->request->getVar('longitude');

            // Validasi data (misalnya, pastikan semua field diisi)
            $errors = [];

            if (empty($nama_pelanggan)) {
                $errors['nama_pelanggan'] = 'Nama pelanggan wajib diisi';
            }

            // if (empty($telepon)) {
            //     $errors['telepon'] = 'No telepon wajib diisi';
            // }

            if (empty($alamat)) {
                $errors['alamat'] = 'Alamat wajib diisi';
            }

            // if (empty($email)) {
            //     $errors['email'] = 'Email wajib diisi';
            // }

            if (empty($paket)) {
                $errors['paket'] = 'Paket wajib dipilih';
            }

            if (empty($tanggal_daftar)) {
                $errors['tanggal_daftar'] = 'Tanggal daftar wajib diisi';
            }

            if (empty($latitude)) {
                $errors['latitude'] = 'Latitude wajib diisi';
            }

            if (empty($longitude)) {
                $errors['longitude'] = 'Longitude wajib diisi';
            }

            if (!empty($errors)) {

                $msg = [

                    'status' => 'error',

                    'errors' => $errors

                ];

                echo json_encode($msg);

                return;
            }


            // Siapkan data untuk disimpan
            $data = [
                'id_tenant'       => session('id_tenant'),
                'nama_pelanggan'    => $nama_pelanggan,
                'alamat'            => $alamat,
                'telepon'            => $telepon,
                'email'            => $email,
                'paket_id'            => $paket,
                'tanggal_daftar'            => $tanggal_daftar,
                'latitude'            => $latitude,
                'longitude'            => $longitude,
                'map_url'            => "https://www.google.com/maps?q={$latitude},{$longitude}" // Buat URL Map otomatis
            ];

            // Memanggil method tambahData() dari model untuk insert data
            if ($this->modelPelanggan->tambahData($data)) {
                $msg = ['status' => 'success', 'message' => 'Data Pelanggan berhasil ditambahkan'];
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
            $pelanggan_id = $this->request->getVar('pelanggan_id');
            $nama_pelanggan              = $this->request->getVar('nama_pelanggan');
            $telepon           = $this->request->getVar('telepon');
            $alamat            = $this->request->getVar('alamat');
            $email             = $this->request->getVar('email');
            $paket_id             = $this->request->getVar('paket_id');
            $tanggal_daftar             = $this->request->getVar('tanggal_daftar');
            $latitude             = $this->request->getVar('latitude');
            $longitude             = $this->request->getVar('longitude');

            $errors = [];

            if (empty($nama_pelanggan)) {
                $errors['nama_pelanggan'] = 'Nama pelanggan wajib diisi';
            }

            // if (empty($telepon)) {
            //     $errors['telepon'] = 'Telepon wajib diisi';
            // }

            if (empty($alamat)) {
                $errors['alamat'] = 'Alamat wajib diisi';
            }

            // if (empty($email)) {
            //     $errors['email'] = 'Email wajib diisi';
            // }

            if (empty($paket_id)) {
                $errors['paket_id'] = 'Paket wajib dipilih';
            }

            if (empty($tanggal_daftar)) {
                $errors['tanggal_daftar'] = 'Tanggal daftar wajib diisi';
            }

            if (empty($latitude)) {
                $errors['latitude'] = 'Latitude wajib diisi';
            }

            if (empty($longitude)) {
                $errors['longitude'] = 'Longitude wajib diisi';
            }

            /*
        |--------------------------------------------------------------------------
        | JIKA VALIDASI GAGAL
        |--------------------------------------------------------------------------
        */

            if (!empty($errors)) {

                $msg = [

                    'status' => 'error',

                    'errors' => $errors

                ];

                echo json_encode($msg);

                return;
            }


            $cekData = $this->modelPelanggan
                ->where('pelanggan_id', $pelanggan_id)
                ->where('id_tenant', session('id_tenant'))
                ->first();

            if (!$cekData) {

                $msg = [

                    'status' => 'error',

                    'message' => 'Data pelanggan tidak ditemukan'

                ];

                echo json_encode($msg);

                return;
            }

            $data = [
                'nama_pelanggan'    => $nama_pelanggan,
                'alamat'            => $alamat,
                'telepon'            => $telepon,
                'email'            => $email,
                'paket_id'            => $paket_id,
                'tanggal_daftar'            => $tanggal_daftar,
                'latitude'            => $latitude,
                'longitude'            => $longitude,
                'map_url'            => "https://www.google.com/maps?q={$latitude},{$longitude}" // Buat URL Map otomatis
            ];

            // Memanggil method updateData() dari model untuk insert data
            $update = $this->modelPelanggan
                ->where('pelanggan_id', $pelanggan_id)
                ->where('id_tenant', session('id_tenant'))
                ->set($data)
                ->update();

            if ($update) {

                $msg = [

                    'status'  => 'success',

                    'message' => 'Data pelanggan berhasil diupdate'

                ];
            } else {

                $msg = [

                    'status'  => 'error',

                    'message' => 'Data pelanggan gagal diupdate'

                ];
            }

            echo json_encode($msg);
        }
    }

    public function deletepelanggan()
    {
        if ($this->request->isAJAX()) {

            $pelanggan_id = $this->request->getPost('pelanggan_id');

            $cek = $this->modelPelanggan
                ->where('pelanggan_id', $pelanggan_id)
                ->where('id_tenant', session('id_tenant'))
                ->first();

            if (!$cek) {

                return $this->response->setJSON([

                    'status'  => 'error',

                    'message' => 'Data pelanggan tidak ditemukan'

                ]);
            }

            $delete = $this->modelPelanggan
                ->where('pelanggan_id', $pelanggan_id)
                ->where('id_tenant', session('id_tenant'))
                ->delete();

            if ($delete) {

                return $this->response->setJSON([

                    'status'  => 'success',

                    'message' => 'Data pelanggan berhasil dihapus'

                ]);
            }

            return $this->response->setJSON([

                'status'  => 'error',

                'message' => 'Data pelanggan gagal dihapus'

            ]);
        }
    }

    public function changeStatus()
    {
        $pelanggan_id = $this->request->getPost('pelanggan_id');
        $status = $this->request->getPost('status');


        if ($this->modelPelanggan->update($pelanggan_id, ['status' => $status])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Status Pelanggan berhasil diubah.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengubah status Pelanggan.'
            ]);
        }
    }

    public function importData()
    {
        $file = $this->request->getFile('fileImport');

        if ($file->isValid() && !$file->hasMoved()) {
            $ext = $file->getClientExtension();
            $validExtensions = ['xls', 'xlsx', 'csv'];

            if (in_array($ext, $validExtensions)) {
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader(ucfirst($ext));
                $spreadsheet = $reader->load($file->getTempName());

                // Ambil data dari sheet aktif dalam bentuk array
                $data = $spreadsheet->getActiveSheet()->toArray();

                // Model untuk tabel Pelanggan
                $PelangganModel = new ModelPelanggan();

                $rows = [];
                $duplicates = [];
                $errors = [];

                foreach ($data as $index => $row) {
                    if ($index === 0) continue; // Lewati header

                    $nama = trim($row[0]); // Kolom Nama Pelanggan
                    $alamat = trim($row[1]);        // Kolom Alamat
                    $telepon = trim($row[2]);       // Kolom Telepon
                    $email = trim($row[3]);         // Kolom Email

                    // Validasi Nama Pelanggan
                    if (empty($nama)) {
                        $errors[] = "Nama Pelanggan kosong di baris $index.";
                        continue;
                    }

                    // Validasi Alamat
                    if (empty($alamat)) {
                        $errors[] = "Alamat kosong di baris $index.";
                        continue;
                    }

                    // Validasi Telepon (contoh: minimal 10 digit)
                    if (empty($telepon) || strlen($telepon) < 10) {
                        $errors[] = "Telepon tidak valid di baris $index.";
                        continue;
                    }

                    // Validasi Email (format email)
                    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Email tidak valid di baris $index.";
                        continue;
                    }

                    // Cek duplikasi berdasarkan nama atau email
                    $existing = $PelangganModel->where('email', $email)->orWhere('nama', $nama)->first();
                    if ($existing) {
                        $duplicates[] = $nama;
                        continue;
                    }

                    // Siapkan data untuk disimpan
                    $rows[] = [
                        'nama' => $nama,
                        'alamat' => $alamat,
                        'telepon' => $telepon,
                        'email' => $email,
                        // 'created_at' => date('Y-m-d H:i:s'),
                        // 'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }

                $message = '';

                if (!empty($rows)) {
                    // Simpan data Pelanggan
                    $PelangganModel->insertBatch($rows);
                    $message = 'Data Pelanggan berhasil diimport.';
                }

                // Tambahkan pesan jika ada duplikasi
                if (!empty($duplicates)) {
                    $message .= ' Pelanggan berikut sudah ada: ' . implode(', ', $duplicates) . '. ';
                }

                // Tambahkan pesan jika ada kesalahan
                if (!empty($errors)) {
                    $message .= ' Kesalahan pada baris berikut: ' . implode(', ', $errors) . '.';
                }

                // Jika tidak ada data untuk diimport
                if (empty($rows) && empty($duplicates) && empty($errors)) {
                    $message = 'Tidak ada data Pelanggan yang diimport.';
                }

                // Mengembalikan response
                if (!empty($errors) || !empty($duplicates)) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $message]);
                }

                return $this->response->setJSON(['status' => 'success', 'message' => $message]);
            }

            return $this->response->setJSON(['status' => 'error', 'message' => 'Format file tidak valid.']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'File tidak valid.']);
    }

    public function petaPelanggan()
    {
        $dataPelanggan = $this->modelPelanggan->getAllData();
        $dataBreadcumb = 'Peta Pelanggan';



        $data = [
            'Breadcumb' => $dataBreadcumb,
            'Pelanggan' => $dataPelanggan,
        ];

        return view('Pelanggan/petapelanggan', $data);
    }

    public function getDataMapPelanggan()
    {
        $pelanggan = $this->modelPelanggan->getAllData();
        return $this->response->setJSON($pelanggan);
    }
}
