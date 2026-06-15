<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPaket extends Model

{
    protected $table = 'paket_internet'; // Nama tabel di database
    protected $primaryKey = 'paket_id'; // Primary key tabel
    protected $allowedFields = ['id_tenant', 'nama_paket', 'kecepatan', 'harga', 'deskripsi', 'is_active']; // Kolom yang dapat diisi

    /**
     * Fungsi untuk mendapatkan semua data lansia
     *
     * @return array
     */
    public function getAllData()
    {
        return $this->orderBy('paket_id', 'DESC')->findAll();
    }

    /**
     * Fungsi untuk mendapatkan data lansia berdasarkan paket_id
     *
     * @param int $paket_id
     * @return array|null
     */
    public function getDataById($paket_id)
    {
        return $this->where('paket_id', $paket_id)->first();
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
     * @param int $paket_id
     * @param array $data
     * @return bool
     */
    public function updateData($paket_id, $data)
    {
        return $this->update($paket_id, $data);
    }

    /**
     * Fungsi untuk menghapus data
     *
     * @param int $id
     * @return bool
     */
    public function deleteData($id)
    {
        return $this->delete($id);
    }
}
