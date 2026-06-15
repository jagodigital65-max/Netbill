<?php

namespace App\Controllers;


use App\Models\ModelPaket;

class Paket extends BaseController
{
    protected $ModelPaket;

    public function __construct()
    {
        // Cek apakah pengguna sudah login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login'); // Arahkan ke halaman login jika belum login
        }
        $this->ModelPaket = new ModelPaket();
        // untuk helper format rupiah
        helper('currency_helper');
    }

    public function index()
    {
        // Cek login
        if (!session()->get('isLoggedIn')) {

            return redirect()->to(base_url('login'));
        }

        // Ambil data paket berdasarkan tenant login
        $dataPaket = $this->ModelPaket
            ->where('id_tenant', session('id_tenant'))
            ->findAll();

        $data = [
            'Breadcumb' => 'Paket',
            'Paket'     => $dataPaket
        ];

        return view('Paket/index', $data);
    }

    public function getData($paket_id)
    {
        if ($this->request->isAJAX()) {
            $model = new \App\Models\ModelPaket();
            $data = $model->find($paket_id); // Ambil data berdasarkan ID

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
            $hargaInput                  = $this->request->getVar('harga');
            // Hapus "Rp" dan titik pemisah ribuan
            $hargaBersih = str_replace(['Rp', '.', ' '], '', $hargaInput);
            // Pastikan hargaBersih adalah angka
            $hargaDecimal = is_numeric($hargaBersih) ? (float)$hargaBersih : 0;

            $nama_paket            = $this->request->getVar('nama_paket');
            $kecepatan   = $this->request->getVar('kecepatan');
            $harga   = $this->request->getVar('harga');
            $deskripsi          = $this->request->getVar('deskripsi');

            // Validasi data (misalnya, pastikan semua field diisi)
            if (
                empty($nama_paket) || empty($harga) || empty($kecepatan) || empty($deskripsi)
            ) {
                $msg = ['status' => 'error', 'message' => 'Field harus diisi semua'];
                echo json_encode($msg);
                return;
            }

            // Memuat model
            $model = new ModelPaket();

            // Siapkan data untuk disimpan
            $data = [
                'id_tenant'   => session('id_tenant'),
                'nama_paket'    => $nama_paket,
                'kecepatan'     => $kecepatan,
                'harga'         => $hargaDecimal,
                'deskripsi'          => $deskripsi,
            ];

            // Memanggil method tambahData() dari model untuk insert data
            if ($model->tambahData($data)) {
                $msg = ['status' => 'success', 'message' => 'Data Paket berhasil ditambahkan'];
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
            $paket_id = $this->request->getVar('paket_id');

            // Ambil data dari request POST
            $hargaInput                  = $this->request->getVar('harga');
            // Hapus "Rp" dan titik pemisah ribuan
            $hargaBersih = str_replace(['Rp', '.', ' '], '', $hargaInput);
            // Pastikan hargaBersih adalah angka
            $hargaDecimal = is_numeric($hargaBersih) ? (float)$hargaBersih : 0;

            $nama_paket = $this->request->getVar('nama_paket');
            $kecepatan = $this->request->getVar('kecepatan');
            $deskripsi = $this->request->getVar('deskripsi');


            // Validasi data (misalnya, pastikan semua field diisi)
            if (empty($nama_paket) || empty($kecepatan) || empty($deskripsi)) {
                $msg = ['status' => 'error', 'message' => 'Semua Kolom harus di isi'];
                echo json_encode($msg);
                return;
            }

            // Cek paket berdasarkan tenant
            $paket = $this->ModelPaket
                ->where('paket_id', $paket_id)
                ->where('id_tenant', session('id_tenant'))
                ->first();

            if (!$paket) {

                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Data paket tidak ditemukan'
                ]);
            }

            // Data update
            $data = [

                'nama_paket' => $nama_paket,

                'kecepatan'  => $kecepatan,

                'harga'      => $hargaDecimal,

                'deskripsi'  => $deskripsi,

                'updated_at' => date('Y-m-d H:i:s')

            ];

            // Update data
            $update = $this->ModelPaket
                ->where('paket_id', $paket_id)
                ->where('id_tenant', session('id_tenant'))
                ->set($data)
                ->update();

            if ($update) {

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Data paket berhasil diupdate'
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal mengupdate data'
            ]);
        }
    }

    public function deletePaket()
    {
        if ($this->request->isAJAX()) {
            // Ambil data dari request
            $id = $this->request->getVar('id');

            // Validasi apakah ID ada
            if (!$id) {
                return $this->response->setJSON(['error' => 'Terjadi kesalahan saat Hapus data']);
            }

            // Inisialisasi model
            $model = new \App\Models\ModelPaket();

            // Cari data berdasarkan ID
            $PaketData = $model->find($id);
            if (!$PaketData) {
                return $this->response->setJSON(
                    [
                        'error' => "Data Paket dengan ID $id tidak ditemukan"
                    ]
                );
            }

            // Ambil nama untuk pesan sukses
            $nama = $PaketData['nama'] ?? 'Tidak Diketahui';

            // Proses penghapusan data
            if ($model->delete($id)) {
                return $this->response->setJSON(['status' => 'success', 'message' => 'Data Paket berhasil dihapus']);
            } else {
                return $this->response->setJSON([
                    'error' => "Terjadi kesalahan saat menghapus data Paket"
                ]);
            }
        }

        // Jika bukan permintaan AJAX, tampilkan error
        return $this->response->setJSON([
            'error' => "Akses tidak valid"
        ]);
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
                $data = $spreadsheet->getActiveSheet()->toArray();

                // Validasi dan simpan data
                $PaketModel = new ModelPaket();
                $rows = [];
                $duplicates = [];
                $errors = [];

                foreach ($data as $index => $row) {
                    if ($index === 0) continue; // Lewati header

                    // Pengecekan duplikasi berdasarkan NIK
                    $existing = $PaketModel->where('nik', $row[1])->first();
                    if ($existing) {
                        $duplicates[] = $row[1]; // Simpan NIK yang duplikat
                        continue; // Skip data ini
                    }

                    $rows[] = [
                        'nama' => $row[0],
                        'nik' => $row[1],
                        'tanggal_lahir' => $row[2],
                        'jenis_kelamin' => $row[3],
                        'alamat' => $row[4],
                        'nama_ibu' => $row[5],
                        'nama_ayah' => $row[6],
                        'status_imunisasi' => $row[7],
                        'berat_badan' => $row[8],
                        'tinggi_badan' => $row[9],
                    ];
                }

                if (!empty($rows)) {
                    $PaketModel->insertBatch($rows);
                    $message = 'Data berhasil diimport.';
                }

                // Jika ada duplikasi, tambahkan pesan
                if (!empty($duplicates)) {
                    $message = 'Data dengan NIK berikut sudah ada: ' . implode(', ', $duplicates) . '. ';
                }

                // Jika tidak ada data untuk diimport
                if (empty($rows) && empty($duplicates)) {
                    $message = 'Tidak ada data yang diimport.';
                }

                // Mengembalikan response
                if ($message) {
                    return $this->response->setJSON(['status' => 'success', 'message' => $message]);
                }
            }

            return $this->response->setJSON(['status' => 'error', 'message' => 'Format file tidak valid.']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'File tidak valid.']);
    }

    public function changeStatus()
    {
        $paket_id = $this->request->getPost('paket_id');
        $status = $this->request->getPost('status');

        $ModelPaket = new \App\Models\ModelPaket();

        if ($ModelPaket->update($paket_id, ['is_active' => $status])) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Status Paket berhasil diubah.'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengubah status Produk.'
            ]);
        }
    }
}
