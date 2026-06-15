<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" id="brand" class="sidebar-brand">
            <span id="brandName" style="font-size: 18px; font-weight: bold;"></span>
        </a>
        <div class=" sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
                <a href="<?= base_url('Home/index') ?>" class="nav-link">
                    <i class="link-icon" data-feather="home"></i>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#datamaster" role="button" aria-expanded="false" aria-controls="datamaster">
                    <i class="link-icon" data-feather="hard-drive"></i>
                    <span class="link-title">Data Master</span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="datamaster">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?= base_url('Paket'); ?>" class="nav-link">Data Paket</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('Pelanggan/datapelanggan'); ?>" class="nav-link">Data Pelanggan</a>
                        </li>

                        <!-- <?php if (session()->get('level') === 'admin') : ?>
                            <li class="nav-item">
                                <a href="<?= base_url('Users'); ?>" class="nav-link">Data User</a>
                            </li>
                        <?php endif; ?> -->

                        <li class="nav-item">
                            <a href="<?= base_url('Pelanggan/petapelanggan'); ?>" class="nav-link">Peta Pelanggan</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#tagihan" role="button" aria-expanded="false" aria-controls="tagihan">
                    <i class="link-icon" data-feather="file-text"></i>
                    <span class="link-title">Tagihan</span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="tagihan">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?= base_url('tagihan/create'); ?>" class="nav-link">Buat Tagihan</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('Tagihan'); ?>" class="nav-link">Riwayat Tagihan</a>
                        </li>


                    </ul>
            </li>


            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#laporan" role="button" aria-expanded="false" aria-controls="settings">
                    <i class="link-icon" data-feather="paperclip"></i>
                    <span class="link-title">Laporan </span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="laporan">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?= base_url('/laporan/laporankastagihan') ?>" class="nav-link">Laporan Data Kas Tagihan</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#settings" role="button" aria-expanded="false" aria-controls="settings">
                    <i class="link-icon" data-feather="settings"></i>
                    <span class="link-title">Settings </span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="settings">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="<?= base_url('/Settings') ?>" class="nav-link">Data Settings</a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- KHUSUS OWNER -->
            <?php if (session()->get('level') == 'owner') : ?>

                <li class="nav-item">
                    <a class="nav-link"
                        data-bs-toggle="collapse"
                        href="#management"
                        role="button">

                        <i class="link-icon" data-feather="users"></i>

                        <span class="link-title">
                            Manajemen
                        </span>

                        <i class="link-arrow" data-feather="chevron-down"></i>
                    </a>

                    <div class="collapse" id="management">
                        <ul class="nav sub-menu">

                            <li class="nav-item">
                                <a href="<?= base_url('Users'); ?>" class="nav-link">
                                    Manajemen User
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="<?= base_url('Tenant'); ?>" class="nav-link">
                                    Manajemen Tenant
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

            <?php endif; ?>

        </ul>
    </div>
</nav>

<script>
    $(document).ready(function() {
        var level = "<?= session()->get('level'); ?>"; // Ambil level admin dari sesi

        $.ajax({
            url: "<?= base_url('/settings/getSettings') ?>/" + level,
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response.success && response.settings && response.settings.nama_aplikasi) {
                    // Update nama_aplikasi merek
                    $('#brandName').text(response.settings.nama_aplikasi + "");
                } else {
                    console.error("Pengaturan tidak ditemukan!");
                }
            },
            error: function() {
                console.error("Failed to fetch settings data!");
            }
        });
    });
</script>