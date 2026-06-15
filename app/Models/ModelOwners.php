<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelOwners extends Model
{
    protected $table = 'owners'; // Nama tabel di database
    protected $primaryKey = 'owner_id'; // Primary key
    protected $allowedFields = ['nama_owner', 'email', 'password', 'no_hp', 'domain', 'database_name', 'created_at']; // Kolom yang bisa diisi

    // Hash password sebelum insert/update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
