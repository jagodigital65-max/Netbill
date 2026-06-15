<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPelanggan extends Model

{
    protected $table = 'pelanggan'; // Nama tabel di database
    protected $primaryKey = 'pelanggan_id '; // Primary key tabel
    protected $allowedFields = ['id_tenant', 'nama_pelanggan', 'alamat', 'telepon', 'email', 'paket_id', 'status', 'tanggal_daftar', 'status', 'created_at', 'latitude', 'longitude', 'map_url']; // Kolom yang dapat diisi

    /**
     * Fungsi untuk mendapatkan semua data produk
     *
     * @return array
     */
    public function getAllData($id_tenant = null)
    {
        $builder = $this->select('
            pelanggan.pelanggan_id,
            pelanggan.id_tenant,
            pelanggan.nama_pelanggan,
            pelanggan.alamat,
            pelanggan.telepon,
            pelanggan.email,
            pelanggan.latitude,
            pelanggan.longitude,
            pelanggan.map_url,
            pelanggan.status,
            pelanggan.tanggal_daftar,
            pelanggan.created_at,

            paket_internet.nama_paket,
            paket_internet.kecepatan,
            paket_internet.harga
        ')
            ->join(
                'paket_internet',
                'pelanggan.paket_id = paket_internet.paket_id',
                'left'
            );

        /*
    |--------------------------------------------------------------------------
    | FILTER TENANT
    |--------------------------------------------------------------------------
    */

        if ($id_tenant != null) {

            $builder->where('pelanggan.id_tenant', $id_tenant);
        }

        return $builder
            ->orderBy('pelanggan.pelanggan_id', 'DESC')
            ->findAll();
    }

    // public function findAll()
    // {
    //     return $this->orderBy('id', 'DESC')->findAll();
    // }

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
        // Ambil daftar pelanggan yang memiliki tagihan belum lunas
        $subquery = $this->db->table('tagihan')
            ->select('pelanggan_id')
            ->where('status_tagihan', 'Belum Lunas')
            ->get()
            ->getResultArray();

        // Ubah hasil subquery menjadi array nilai pelanggan_id
        $pelangganIds = array_column($subquery, 'pelanggan_id');

        $query = $this->db->table('pelanggan')
            ->select('pelanggan.*, paket_internet.nama_paket, paket_internet.paket_id as paket_id')
            ->join('paket_internet', 'paket_internet.paket_id = pelanggan.paket_id');

        // Jika ada pelanggan yang memiliki tagihan belum lunas, gunakan whereNotIn()
        if (!empty($pelangganIds)) {
            $query->whereNotIn('pelanggan.pelanggan_id', $pelangganIds);
        }

        return $query->get()->getResultArray();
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
