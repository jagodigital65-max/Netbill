<?php

namespace App\Models;

use CodeIgniter\Model;


class ModelTagihan extends Model

{
    protected $table = 'tagihan'; // Nama tabel di database
    protected $primaryKey = 'tagihan_id '; // Primary key tabel
    protected $allowedFields = ['id_tenant', 'pelanggan_id', 'paket_id', 'total', 'tanggal_mulai', 'tanggal_akhir', 'jatuh_tempo', 'status_tagihan']; // Kolom yang dapat diisi

    /**
     * Fungsi untuk mendapatkan semua data produk
     *
     * @return array
     */
    public function getAllData()
    {
        return $this->select('
            tagihan.tagihan_id,
            tagihan.id_tenant,

            pelanggan.pelanggan_id,
            pelanggan.nama_pelanggan,
            pelanggan.alamat,
            pelanggan.telepon,
            pelanggan.email,

            paket_internet.nama_paket,
            paket_internet.kecepatan,
            paket_internet.harga,

            pelanggan.status AS status_pelanggan,

            tagihan.jatuh_tempo,
            tagihan.total,
            tagihan.status_tagihan,
            tagihan.created_at AS tanggal_tagihan,
            tagihan.tanggal_mulai,
            tagihan.tanggal_akhir
        ')
            ->join(
                'pelanggan',
                'tagihan.pelanggan_id = pelanggan.pelanggan_id',
                'left'
            )
            ->join(
                'paket_internet',
                'tagihan.paket_id = paket_internet.paket_id',
                'left'
            )

            /*
        |--------------------------------------------------------------------------
        | FILTER TENANT
        |--------------------------------------------------------------------------
        */

            ->where('tagihan.id_tenant', session('id_tenant'))

            /*
        |--------------------------------------------------------------------------
        | ORDER
        |--------------------------------------------------------------------------
        */

            ->orderBy('tagihan.jatuh_tempo', 'DESC')

            ->findAll();
    }

    public function getTagihanById($tagihan_id)
    {
        return $this->select('tagihan.*, pelanggan.nama_pelanggan, pelanggan.telepon, paket_internet.nama_paket')
            ->join('pelanggan', 'tagihan.pelanggan_id = pelanggan.pelanggan_id')
            ->join('paket_internet', 'tagihan.paket_id = paket_internet.paket_id')
            ->where('tagihan.tagihan_id', $tagihan_id)
            ->first();
    }

    /**
     * Fungsi untuk mendapatkan data produk berdasarkan pelanggan_id
     *
     * @param int $pelanggan_id
     * @return array|null
     */
    public function getDataById($pelanggan_id)
    {
        return $this->where('pelanggan_id', $pelanggan_id)->first();
    }

    public function getPelangganTanpaTagihanBelumLunas()
    {
        return $this->db->table('pelanggan')
            ->select('pelanggan.*, paket.nama_paket, paket.id as paket_id')
            ->join('paket', 'paket.id = pelanggan.paket_id')
            ->whereNotExists(function ($builder) {
                $builder->select('id')
                    ->from('tagihan')
                    ->where('tagihan.pelanggan_id = pelanggan.id')
                    ->where('tagihan.status', 'Belum Lunas');
            })
            ->get()->getResultArray();
    }

    /**
     * Fungsi untuk menambahkan data baru
     *
     * @param array $data
     * @return bool
     */
    public function tambahData($data)
    {
        return $this->insert($data);
    }

    /**
     * Fungsi untuk memperbarui data
     *
     * @param int $pelanggan_id
     * @param array $data
     * @return bool
     */
    public function updateData($pelanggan_id, $data)
    {
        return $this->update($pelanggan_id, $data);
    }

    /**
     * Fungsi untuk menghapus data
     *
     * @param int $pelanggan_id
     * @return bool
     */
    public function deleteData($pelanggan_id)
    {
        return $this->delete($pelanggan_id);
    }
}
