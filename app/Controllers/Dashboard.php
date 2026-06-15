<?php

namespace App\Controllers;

use App\Models\ModelDashboard;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $ModelDashboard;

    public function __construct()
    {
        $this->ModelDashboard = new ModelDashboard();
    }

    public function index()
    {
        return view('dashboard');
    }

    // Endpoint untuk mengambil data dashboard secara lengkap
    public function getDashboardData()
    {
        $level = session()->get('level');
        $idTenant = session()->get('id_tenant');

        if ($level == 'owner') {

            $monthlypelangganData = $this->ModelDashboard->getMonthlyData('pelanggan');
            $monthlypaketinternetData = $this->ModelDashboard->getMonthlyData('paket_internet');
            $monthlytagihanData = $this->ModelDashboard->getMonthlyData('tagihan');

            $pelangganData = $this->ModelDashboard->getStatistics('pelanggan');
            $paketinternetData = $this->ModelDashboard->getStatistics('paket_internet');
            $tagihanData = $this->ModelDashboard->getStatistics('tagihan');
        } else {

            $monthlypelangganData = $this->ModelDashboard->getMonthlyData('pelanggan', $idTenant);
            $monthlypaketinternetData = $this->ModelDashboard->getMonthlyData('paket_internet', $idTenant);
            $monthlytagihanData = $this->ModelDashboard->getMonthlyData('tagihan', $idTenant);

            $pelangganData = $this->ModelDashboard->getStatistics('pelanggan', $idTenant);
            $paketinternetData = $this->ModelDashboard->getStatistics('paket_internet', $idTenant);
            $tagihanData = $this->ModelDashboard->getStatistics('tagihan', $idTenant);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'pelanggan' => $pelangganData,
                'paketinternet' => $paketinternetData,
                'tagihan' => $tagihanData,
                'monthlypelanggan' => $monthlypelangganData,
                'monthlypaketinternet' => $monthlypaketinternetData,
                'monthlytagihan' => $monthlytagihanData
            ]
        ]);
    }
}
