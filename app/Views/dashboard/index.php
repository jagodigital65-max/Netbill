<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>


<script src="<?= base_url(); ?>/public/assets/vendors/chartjs/Chart.min.js"></script>
<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Welcome to Dashboard</h4>
    </div>

</div>

<div class="row">
    <div class="col-12 col-xl-12 stretch-card">
        <div class="row flex-grow-1">
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">Data Pelanggan</h6>
                            <div class="dropdown mb-2">
                                <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">View</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 col-md-12 col-xl-5">
                                <h3 class="mb-2" id="totalpelanggan">0</h3>
                                <!-- <div class="d-flex align-items-baseline">
                                    <p class="text-success">
                                        <span id="presentasetotalpelanggan"></span>
                                        <i data-feather="arrow-up" class="icon-sm mb-1"></i>
                                    </p>
                                </div> -->
                            </div>
                            <div class="col-6 col-md-12 col-xl-7">
                                <div id="customersChart" class="mt-md-3 mt-xl-0"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">Data Paket Internet</h6>
                            <div class="dropdown mb-2">
                                <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">View</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 col-md-12 col-xl-5">
                                <h3 class="mb-2" id="totalpaketinternet">0</h3>
                            </div>
                            <div class="col-6 col-md-12 col-xl-7">
                                <div id="ordersChart" class="mt-md-3 mt-xl-0"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h6 class="card-title mb-0">Data Tagihan</h6>
                            <div class="dropdown mb-2">
                                <a type="button" id="dropdownMenuButton2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-lg text-muted pb-3px" data-feather="more-horizontal"></i>
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton2">
                                    <a class="dropdown-item d-flex align-items-center" href="javascript:;"><i data-feather="eye" class="icon-sm me-2"></i> <span class="">View</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 col-md-12 col-xl-5">
                                <h3 class="mb-2" id="totaltagihan">0</h3>
                            </div>
                            <div class="col-6 col-md-12 col-xl-7">
                                <div id="growthChart" class="mt-md-3 mt-xl-0"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <!-- row -->

<div class="row">
    <div class="col-lg-12 col-xl-12 stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Grafik Data Tagihan Internet</h6>
                <canvas id="myChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
</div> <!-- row -->
<script>
    // Ambil Data dari Backend dan Tampilkan di Elemen
    function fetchDashboardTotals() {
        $.ajax({
            url: '<?= base_url('/Dashboard/getDashboardData') ?>', // URL Controller
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update langsung ke elemen HTML
                    $('#totaltagihan').text(response.data.tagihan.total || 0);
                    $('#totalpelanggan').text(response.data.pelanggan.total || 0);
                    $('#totalpaketinternet').text(response.data.paketinternet.total || 0);
                } else {
                    console.error('Gagal mengambil data dashboard');
                }
            },
            error: function() {
                console.error('Kesalahan server saat mengambil data dashboard');
            }
        });
    }

    // Panggil fungsi saat halaman dimuat
    $(document).ready(function() {
        fetchDashboardTotals();
    });
</script>

<script>
    // Fungsi untuk mengambil data dan menggambar chart
    function fetchDashboardChart() {
        $.ajax({
            url: '<?= base_url('/Dashboard/getDashboardData') ?>', // URL ke controller
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Ambil data untuk chart
                    const pelangganData = response.data.monthlypelanggan;
                    const paketinternetData = response.data.monthlypaketinternet;
                    const tagihanData = response.data.monthlytagihan;

                    // Persiapkan label bulan
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                    // Persiapkan data untuk chart
                    const pelangganTotals = new Array(12).fill(0);
                    const paketinternetTotals = new Array(12).fill(0);
                    const tagihanTotals = new Array(12).fill(0);

                    // Isi data berdasarkan bulan
                    pelangganData.forEach(item => {
                        const monthIndex = item.month - 1; // 1 = January, 2 = February, dll.
                        pelangganTotals[monthIndex] = item.total;
                    });
                    paketinternetData.forEach(item => {
                        const monthIndex = item.month - 1; // 1 = January, 2 = February, dll.
                        paketinternetTotals[monthIndex] = item.total;
                    });
                    tagihanData.forEach(item => {
                        const monthIndex = item.month - 1; // 1 = January, 2 = February, dll.
                        tagihanTotals[monthIndex] = item.total;
                    });

                    // Membuat chart
                    createBarChart(months, pelangganTotals, paketinternetTotals, tagihanTotals);
                } else {
                    console.error('Gagal mengambil data');
                }
            },
            error: function() {
                console.error('Kesalahan server saat mengambil data');
            }
        });
    }

    // Fungsi untuk menggambar chart
    function createBarChart(labels, pelangganData, paketinternetData, tagihanData) {
        var ctx = document.getElementById('myChart').getContext('2d');

        // if (myChart) {
        //     myChart.destroy(); // Hancurkan chart lama jika ada
        // }

        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels, // Bulan
                datasets: [{
                        label: 'Jumlah pelanggan',
                        data: pelangganData, // Data pelanggan per bulan
                        backgroundColor: 'rgba(54, 162, 235, 0.2)', // Warna bar pelanggan
                        borderColor: 'rgba(54, 162, 235, 1)', // Warna border pelanggan
                        borderWidth: 1
                    },
                    {
                        label: 'Jumlah Paket Internet',
                        data: paketinternetData, // Data ibu hamil per bulan
                        backgroundColor: 'rgba(255, 99, 132, 0.2)', // Warna bar Ibu Hamil
                        borderColor: 'rgba(255, 99, 132, 1)', // Warna border Ibu Hamil
                        borderWidth: 1
                    },
                    {
                        label: 'Jumlah tagihan',
                        data: tagihanData, // Data tagihan per bulan
                        backgroundColor: 'rgba(224, 222, 63, 0.2)', // Warna bar tagihan
                        borderColor: 'rgb(228, 215, 34)', // Warna border tagihan
                        borderWidth: 1
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                responsive: true
            }
        });
    }

    // Ambil data dan buat chart saat halaman dimuat
    fetchDashboardChart();
</script>

<?= $this->endSection(); ?>