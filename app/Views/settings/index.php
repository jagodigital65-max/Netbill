<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
    <div>
        <h4 class="mb-3 mb-md-0">Pengaturan Aplikasi</h4>
    </div>
</div>
<div class="row settings-body">
    <div class="col-md-6 grid-margin stretch-card">

        <div class="card">
            <div class="card-body">

                <h6 class="card-title">
                    Update Pengaturan
                </h6>

                <!-- <form id="settingsForm" enctype="multipart/form-data">

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nama Aplikasi
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="nama_aplikasi"
                                name="nama_aplikasi"
                                placeholder="Nama aplikasi">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Alamat
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="alamat"
                                name="alamat"
                                rows="3"
                                placeholder="Alamat"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Keterangan
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                placeholder="Keterangan"></textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Logo
                        </label>

                        <div class="col-sm-9">

                            <input type="file"
                                class="form-control"
                                id="logoSettings"
                                name="logoSettings"
                                accept="image/*">

                            <div class="mt-3">
                                <img id="logo"
                                    src="<?= base_url('assets/images/default-logo.png') ?>"
                                    class="img-thumbnail"
                                    width="150">
                            </div>

                        </div>
                    </div>

                    <button type="button"
                        class="btn btn-primary"
                        onclick="updateSettings()">

                        Update Pengaturan

                    </button>

                </form> -->

                <form id="settingsForm" enctype="multipart/form-data">

                    <!-- NAMA APLIKASI -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nama Aplikasi
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="nama_aplikasi"
                                name="nama_aplikasi"
                                placeholder="Nama aplikasi">
                        </div>
                    </div>

                    <!-- NAMA OWNER -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nama Owner
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="nama_owner"
                                name="nama_owner"
                                placeholder="Nama owner">
                        </div>
                    </div>

                    <!-- NOMOR HP -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            No WhatsApp
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="no_hp"
                                name="no_hp"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <!-- ALAMAT -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Alamat
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="alamat"
                                name="alamat"
                                rows="3"
                                placeholder="Alamat"></textarea>
                        </div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Keterangan
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                placeholder="Keterangan"></textarea>
                        </div>
                    </div>

                    <!-- PESAN TAGIHAN -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Pesan Tagihan
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="pesan_tagihan"
                                name="pesan_tagihan"
                                rows="3"
                                placeholder="Pesan tagihan"></textarea>
                        </div>
                    </div>

                    <!-- PPN -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            PPN (%)
                        </label>

                        <div class="col-sm-9">
                            <input type="number"
                                class="form-control"
                                id="ppn_persen"
                                name="ppn_persen"
                                placeholder="11">
                        </div>
                    </div>

                    <!-- REKENING BANK -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nama Bank
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="rekening_bank"
                                name="rekening_bank"
                                placeholder="BANK BRI">
                        </div>
                    </div>

                    <!-- NOMOR REKENING -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nomor Rekening
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="nomor_rekening"
                                name="nomor_rekening"
                                placeholder="1234567890">
                        </div>
                    </div>

                    <!-- ATAS NAMA REKENING -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Atas Nama
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="atas_nama_rekening"
                                name="atas_nama_rekening"
                                placeholder="Atas nama rekening">
                        </div>
                    </div>

                    <!-- EWALLET -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            E-Wallet
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="ewallet"
                                name="ewallet"
                                placeholder="DANA/GOPAY/OVO">
                        </div>
                    </div>

                    <!-- NOMOR EWALLET -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Nomor E-Wallet
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="nomor_ewallet"
                                name="nomor_ewallet"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <!-- ATAS NAMA EWALLET -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Atas Nama E-Wallet
                        </label>

                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control"
                                id="atas_nama_ewallet"
                                name="atas_nama_ewallet"
                                placeholder="Nama akun e-wallet">
                        </div>
                    </div>

                    <!-- PEMBAYARAN CASH -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Pembayaran Cash
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="alamat_pembayaran"
                                name="alamat_pembayaran"
                                rows="3"
                                placeholder="Alamat pembayaran cash"></textarea>
                        </div>
                    </div>

                    <!-- CATATAN -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Catatan Pembayaran
                        </label>

                        <div class="col-sm-9">
                            <textarea class="form-control"
                                id="catatan_pembayaran"
                                name="catatan_pembayaran"
                                rows="3"
                                placeholder="Catatan pembayaran"></textarea>
                        </div>
                    </div>

                    <!-- LOGO -->
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">
                            Logo
                        </label>

                        <div class="col-sm-9">

                            <input type="file"
                                class="form-control"
                                id="logoSettings"
                                name="logoSettings"
                                accept="image/*">

                            <div class="mt-3">
                                <img id="logo"
                                    src="<?= base_url('assets/images/default-logo.png') ?>"
                                    class="img-thumbnail"
                                    width="150">
                            </div>

                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="text-end">
                        <button type="button"
                            class="btn btn-primary"
                            onclick="updateSettings()">

                            <i class="ti ti-device-floppy me-1"></i>
                            Update Pengaturan

                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {

        loadSettings();

    });

    function loadSettings() {

        $.ajax({

            url: "<?= base_url('Settings/getSettings') ?>",
            type: "GET",
            dataType: "json",

            success: function(response) {

                if (response.success) {

                    let s = response.settings;

                    // =========================
                    // DATA UMUM
                    // =========================
                    $('#nama_aplikasi').val(s.nama_aplikasi);
                    $('#nama_owner').val(s.nama_owner);
                    $('#no_hp').val(s.no_hp);

                    $('#alamat').val(s.alamat);
                    $('#keterangan').val(s.keterangan);
                    $('#pesan_tagihan').val(s.pesan_tagihan);

                    // =========================
                    // PPN
                    // =========================
                    $('#ppn_persen').val(s.ppn_persen);

                    // =========================
                    // REKENING
                    // =========================
                    $('#rekening_bank').val(s.rekening_bank);
                    $('#nomor_rekening').val(s.nomor_rekening);
                    $('#atas_nama_rekening').val(s.atas_nama_rekening);

                    // =========================
                    // EWALLET
                    // =========================
                    $('#ewallet').val(s.ewallet);
                    $('#nomor_ewallet').val(s.nomor_ewallet);
                    $('#atas_nama_ewallet').val(s.atas_nama_ewallet);

                    // =========================
                    // PEMBAYARAN
                    // =========================
                    $('#alamat_pembayaran').val(s.alamat_pembayaran);
                    $('#catatan_pembayaran').val(s.catatan_pembayaran);

                    // =========================
                    // LOGO
                    // =========================
                    if (s.logo && s.logo !== '') {

                        $('#logo').attr(
                            'src',
                            "<?= base_url('uploads/logo/') ?>/" + s.logo
                        );

                    } else {

                        $('#logo').attr(
                            'src',
                            "<?= base_url('assets/images/default-logo.png') ?>"
                        );

                    }

                } else {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Tidak Ditemukan',
                        text: 'Data settings tidak ditemukan.',
                        confirmButtonColor: '#f59e0b'
                    });

                }

            },

            error: function(xhr, status, error) {

                console.log(error);

                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Terjadi kesalahan saat mengambil data settings.',
                    confirmButtonColor: '#dc3545'
                });

            }

        });

    }
</script>

<script>
    function updateSettings() {
        let formData = new FormData(
            $('#settingsForm')[0]
        );

        let nama_aplikasi = $('#nama_aplikasi').val();
        let alamat = $('#alamat').val();

        if (nama_aplikasi == '' || alamat == '') {
            Swal.fire({
                icon: 'warning',
                title: 'Validasi',
                text: 'Nama aplikasi dan alamat wajib diisi'
            });

            return;
        }

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Update pengaturan aplikasi?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "<?= base_url('settings/updateSettings') ?>",

                    type: "POST",

                    data: formData,

                    processData: false,

                    contentType: false,

                    dataType: 'json',

                    success: function(response) {

                        if (response.success) {

                            if (response.logo) {
                                $('#logo').attr(
                                    'src',
                                    response.logo_url + '?' + new Date().getTime()
                                );
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message
                            });

                        }

                    },

                    error: function() {

                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Terjadi kesalahan server'
                        });

                    }

                });

            }

        });
    }
</script>

<?= $this->endSection(); ?>