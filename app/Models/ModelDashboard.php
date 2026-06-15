<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelDashboard extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'pelanggan'; // wajib ada
    protected $primaryKey = 'pelanggan_id';
    protected $returnType = 'array';
    // Method untuk mengambil statistik balita, ibu hamil, dan lansia secara umum
    public function getStatistics($table, $id_tenant = null)
    {
        $builder = $this->db->table($table);

        if (!empty($id_tenant)) {
            $builder->where('id_tenant', $id_tenant);
        }

        $total = $builder->countAllResults();

        return [
            'total' => $total
        ];
    }

    // Method untuk mengambil data per bulan berdasarkan created_at
    public function getMonthlyData($table, $id_tenant = null)
    {
        $builder = $this->db->table($table);

        $builder->select('MONTH(created_at) as month, COUNT(*) as total');

        if (!empty($id_tenant)) {
            $builder->where('id_tenant', $id_tenant);
        }

        $builder->groupBy('MONTH(created_at)');
        $builder->orderBy('MONTH(created_at)', 'ASC');

        return $builder->get()->getResultArray();
    }
}
