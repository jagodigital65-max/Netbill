<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<!-- Breadcrumb -->
<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><i class="icon-md" data-feather="file-text"></i> <?= $Breadcumb ?></li>
        <li class="breadcrumb-item active" aria-current="page">Data <?= $Breadcumb ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <!-- Tombol Aksi -->
                <div class="row mb-3">
                    <div class="col-md-6 d-flex flex-wrap gap-2">
                        <!-- <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="icon-md" data-feather="plus"></i> Tambah Tagihan
                        </button> -->
                        <!-- <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                            <i class="icon-md" data-feather="upload"></i> Import Data
                        </button> -->
                    </div>

                    <!-- Pencarian dan Filter -->
                    <div class="col-md-6 d-flex flex-wrap gap-2 justify-content-md-end">
                        <!-- <select class="form-select w-auto" id="filterStatus">
                            <option value="">Semua Status</option>
                            <option value="Lunas">Lunas</option>
                            <option value="Belum Lunas">Belum Lunas</option>
                        </select> -->
                        <!-- <select class="form-select w-auto" id="filterTahun"></select>
                        <select class="form-select w-auto" id="filterBulan"></select> -->
                    </div>
                </div>

                <h6 class="card-title">Data <?= $Breadcumb ?></h6>

                <!-- Tombol Export -->
                <div class="d-flex justify-content-end  ms-auto mb-3">
                    <!-- Tombol Export PDF -->
                    <button type="button" class="btn btn-danger btn-sm me-2" title="Export PDF" onclick="cetakTagihanSemua()">
                        <i class="icon-md" data-feather="file"></i> Cetak Semua Tagihan
                    </button>
                </div>

                <!-- Tabel Data Tagihan -->
                <div class="table-responsive">
                    <table id="dataTableExample" class="table table-bordered table-hover table no-wrap">
                        <thead class="table-info text-dark">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>NamaPelanggan</th>
                                <th>PilihanPaket</th>
                                <th>TanggalMulai</th>
                                <th>TanggalAkhir</th>
                                <th>JatuhTempo</th>
                                <th>StatusTagihan</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php if (!empty($Tagihan)): ?>
                                <?php foreach ($Tagihan as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['nama_pelanggan'] ?></td>
                                        <td><?= $row['nama_paket'] ?> </td>
                                        <td><?= date('d-m-Y', strtotime($row['tanggal_mulai'])) ?> </td>
                                        <td><?= date('d-m-Y', strtotime($row['tanggal_akhir']))  ?> </td>
                                        <td><?= date('d-m-Y', strtotime($row['jatuh_tempo'])) ?> </td>
                                        <td>
                                            <?php if ($row['status_tagihan'] == 'Lunas'): ?>
                                                <span class="badge bg-success"><?= $row['status_tagihan'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><?= $row['status_tagihan'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- <button type="button" class="btn btn-warning btn-sm" title="Edit Data" onclick="updateData('<?= $row['tagihan_id'] ?>')">
                                                <i class="icon-md" data-feather="edit"></i>
                                            </button> -->

                                            <button type="button" class="btn btn-info btn-sm" title="Kirim Tagihan Whatsapp" onclick="getTagihanWhatsapp('<?= $row['tagihan_id'] ?>')">
                                                <i class=" icon-md" data-feather="phone"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" title="Hapus Data" onclick="deleteData('<?= $row['tagihan_id'] ?>')">
                                                <i class="icon-md" data-feather="trash-2"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-sm" title="Edit Tanggal Jatuh Tempo" onclick="updateData('<?= $row['tagihan_id'] ?>', 'Lunas')" style="background-color:rgb(215, 122, 238); border-color: #ff4500; color: white;">
                                                <i class="icon-md" data-feather="edit"></i>

                                            </button>
                                            <?php if ($row['status_tagihan'] == 'Belum Lunas'): ?>
                                                <!-- Tombol Belum Lunas -->
                                                <button type="button" class="btn btn-warning btn-sm"
                                                    title="Bayar"
                                                    onclick="changeStatus('<?= $row['tagihan_id'] ?>', 'Lunas')">
                                                    Bayar
                                                </button>
                                            <?php else: ?>
                                                <!-- Tombol Lunas -->
                                                <button type="button" class="btn btn-success btn-sm"
                                                    title="Batal Bayar"
                                                    onclick="changeStatus('<?= $row['tagihan_id'] ?>', 'Belum Lunas')">
                                                    Batal Bayar
                                                </button>
                                            <?php endif; ?>
                                            <!-- tombol cetak tagihan -->
                                            <?php if ($row['status_tagihan'] == 'Lunas'): ?>
                                                <button type="button" class="btn btn-primary btn-sm" title="Cetak Tagihan" onclick="cetakTagihan('<?= $row['tagihan_id'] ?>')">
                                                    <i class="icon-md" data-feather="printer"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-warning btn-sm" title="Invoice Belum Lunas" onclick="swal.fire('Tagihan Belum Lunas', 'Silakan lunasi tagihan terlebih dahulu.', 'warning')">
                                                    <i class="icon-md" data-feather="printer"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="12" class="text-center" style="background-color: #f9f9f9; color: #888; font-style: italic; padding: 20px;">
                                        <i class="fas fa-folder-open" style="font-size: 24px; color: #ccc;"></i>
                                        <br>
                                        <span style="font-size: 16px; font-weight: bold;">Tidak ada data yang tersedia.</span>
                                        <br>
                                        <span style="font-size: 14px;">Silakan tambahkan data baru untuk mengisi tabel ini.</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>



<!-- Modal Tambah Data -->
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data pelanggan</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahData">
                    <div class="mb-3">
                        <label for="nama_pelanggan">Nama pelanggan</label>
                        <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
                    </div>
                    <div class="mb-3">
                        <label for="telepon">Telepon</label>
                        <input type="number" class="form-control" id="telepon" name="telepon" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" rows="3" name="alamat" id="alamat"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="email">email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="paket">Paket</label>
                        <select class="form-control" id="paket" name="paket">
                            <option value="" disabled selected>Pilih Paket</option>
                            <?php foreach ($Paket as $row): ?>
                                <option value="<?= $row['paket_id'] ?>"><?= $row['nama_paket'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_daftar">Tanggal Daftar</label>
                        <div class="input-group flatpickr" id="flatpickr-date">
                            <input type="text" name="tanggal_daftar" class="form-control" placeholder="Select date" data-input required>
                            <span class="input-group-text input-group-addon" data-toggle><i data-feather="calendar"></i></span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Tanggal Jatuh Tempo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditData">
                    <input type="hidden" id="tagihan_id" name="tagihan_id">
                    <!-- Nama Field -->
                    <div class="mb-3 d-flex align-items-center">
                        <label class="col-form-label me-3" style="width: 150px;">Nama Pelanggan</label>
                        <label class="form-control-plaintext flex-grow-1" id="edit_nama_pelanggan"></label>
                    </div>

                    <div class="mb-3 d-flex align-items-center">
                        <label class="col-form-label me-3" style="width: 150px;">Pilihan Paket</label>
                        <label class="form-control-plaintext flex-grow-1" id="edit_nama_paket"></label>
                    </div>

                    <div class="mb-3 d-flex align-items-center">
                        <label class="col-form-label me-3" style="width: 150px;">Tanggal Mulai</label>
                        <label class="form-control-plaintext flex-grow-1" id="edit_tanggal_mulai"></label>
                    </div>

                    <div class="mb-3 d-flex align-items-center">
                        <label class="col-form-label me-3" style="width: 150px;">Tanggal Akhir</label>
                        <label class="form-control-plaintext flex-grow-1" id="edit_tanggal_akhir"></label>
                    </div>

                    <div class="mb-3 d-flex align-items-center">
                        <label class="col-form-label me-3" style="width: 150px;">Tanggal Jatuh Tempo</label>
                        <div class="input-group flatpickr" id="flatpickr-date">
                            <input type="text" id="edit_jatuh_tempo" name="jatuh_tempo" class="form-control" placeholder="Select date" data-input>
                            <span class="input-group-text input-group-addon" data-toggle><i data-feather="calendar"></i></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal Import Data -->
<div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="importForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="fileImport" class="form-label">Pilih File Excel</label>
                        <input type="file" class="form-control" id="fileImport" name="fileImport" accept=".xlsx, .xls, .csv" required>
                    </div>
                    <div class="alert alert-info" role="alert">
                        Format file harus sesuai dengan kolom berikut: <b>Nama, NIK, Tanggal Lahir, Jenis Kelamin, Alamat, Nama Ibu, Nama Ayah, Status Imunisasi, Berat Badan, Tinggi Badan</b>.
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- untuk script untuk select2 -->
<script>
    $(document).ready(function() {
        // Ketika modal ditampilkan
        $('#tambahModal').on('shown.bs.modal', function() {
            // Inisialisasi Select2
            $('#paket').select2({
                dropdownParent: $('#tambahModal'), // Memastikan dropdown muncul di dalam modal
                placeholder: "Pilih Paket",
                allowClear: true
            });
        });

        // Inisialisasi Select2 untuk modal edit
        $('#editModal').on('shown.bs.modal', function() {
            // Inisialisasi Select2
            $('#edit_paket_id').select2({
                dropdownParent: $('#editModal'), // Memastikan dropdown muncul di dalam modal
                placeholder: "Pilih Paket",
                allowClear: true
            });
        });
    });
</script>

<!-- script import form -->
<script>
    $(document).ready(function() {
        $('#importForm').submit(function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: '<?= base_url('pelanggan/importData') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Jika berhasil import
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Menutup modal dan reset form
                                $('#importModal').modal('hide');
                                $('#formImportData')[0].reset();
                                // Lakukan refresh atau tindakan lain yang diperlukan
                            }
                        });
                    } else {
                        // Jika gagal import atau ada duplikasi
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'Tutup'
                        });
                    }
                },
                error: function() {
                    // Menangani error saat AJAX gagal
                    Swal.fire({
                        title: 'Terjadi Kesalahan!',
                        text: 'Silakan coba lagi.',
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            });
        });
    });
</script>

<!-- script untuk harga ada koma pada modal tambah -->
<script>
    $(document).ready(function() {
        // Fungsi untuk format harga
        $('#harga').on('input', function() {
            var harga = $(this).val();

            // Hapus semua selain angka
            harga = harga.replace(/[^0-9]/g, '');

            // Format angka dengan titik sebagai pemisah ribuan
            var formatted = harga.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Tambahkan "Rp" di depan dan update input value
            $(this).val("Rp " + formatted);
        });
    });

    // Fungsi untuk format harga di modal Edit
    $('#edit_harga').on('input', function() {
        let harga = $(this).val();

        // Hapus semua selain angka
        harga = harga.replace(/[^0-9]/g, '');

        // Format angka dengan titik sebagai pemisah ribuan
        const formatted = harga.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

        // Tambahkan "Rp" di depan dan update input value
        $(this).val("Rp " + formatted);
    });
</script>

<!-- untuk form tambah data -->
<script>
    $(document).ready(function() {
        // Ketika form tambah data disubmit
        $('#formTambahData').submit(function(e) {
            e.preventDefault(); // Mencegah form untuk submit biasa

            var formData = $(this).serialize(); // Mengambil data form

            $.ajax({
                url: "<?= base_url('pelanggan/tambahData') ?>", // Ganti dengan URL controller untuk tambah data
                type: "POST",
                data: formData,
                dataType: "json", // Menyatakan bahwa response yang diharapkan adalah JSON
                success: function(response) {
                    // Jika berhasil menambahkan data
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Menutup modal form
                                $('#tambahModal').modal('hide');

                                // Menyegarkan tabel data tanpa reload
                                location.reload(); // Atau panggil fungsi khusus untuk refresh tabel
                            }
                        });
                    } else if (response.status === 'error') {
                        // Jika terjadi kesalahan
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'Tutup'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Jika terjadi error pada request
                    Swal.fire({
                        title: 'Kesalahan!',
                        text: 'Terjadi kesalahan dalam proses. Silakan coba lagi.',
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            });
        });
    });
</script>

<!-- Ambil Data untuk nilai Update -->
<script>
    // Fungsi untuk memuat data ke modal edit
    function updateData(tagihan_id) {
        $.ajax({
            url: "<?= base_url('Tagihan/getData') ?>/" + tagihan_id, // URL untuk mendapatkan data berdasarkan ID
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response) {
                    $('#tagihan_id').val(response.tagihan_id);
                    $('#edit_nama_pelanggan').text(response.nama_pelanggan);
                    $('#edit_nama_paket').text(response.nama_paket);
                    $('#edit_tanggal_mulai').text(formatTanggal(response.tanggal_mulai));
                    $('#edit_tanggal_akhir').text(formatTanggal(response.tanggal_akhir));
                    $('#edit_jatuh_tempo').val(response.jatuh_tempo);
                    $('#editModal').modal('show'); // Tampilkan modal
                } else {
                    alert('Data tidak ditemukan!');
                }
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        });
    }
</script>

<!-- untuk format tanggal indonesia -->
<script>
    function formatTanggal(tanggal) {
        if (!tanggal) return ''; // Jika tanggal kosong, kembalikan string kosong
        let date = new Date(tanggal);
        let day = String(date.getDate()).padStart(2, '0');
        let month = String(date.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0
        let year = date.getFullYear();
        return `${day}-${month}-${year}`;
    }
</script>

<!--  Fungsi untuk submit form update data -->
<script>
    $('#formEditData').submit(function(e) {
        e.preventDefault(); // Mencegah submit biasa

        var formData = $(this).serialize(); // Ambil data form

        $.ajax({
            url: "<?= base_url('Tagihan/updateData') ?>", // URL untuk update data
            type: "POST",
            data: formData,
            dataType: "json",
            success: function(response) {
                // Jika berhasil menambahkan data
                if (response.status === 'success') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Menutup modal form
                            $('#tambahModal').modal('hide');

                            // Menyegarkan tabel data tanpa reload
                            location.reload(); // Atau panggil fungsi khusus untuk refresh tabel
                        }
                    });
                } else if (response.status === 'error') {
                    // Jika terjadi kesalahan
                    Swal.fire({
                        title: 'Gagal!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            },
            error: function(xhr, status, error) {
                // Jika terjadi error pada request
                Swal.fire({
                    title: 'Kesalahan!',
                    text: 'Terjadi kesalahan dalam proses. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonText: 'Tutup'
                });
            }
        });
    });
</script>

<!-- Untuk delete -->
<script>
    function deleteData(tagihan_id) {
        // Konfirmasi untuk menghapus data
        Swal.fire({
            title: 'Apakah Anda yakin ingin menghapus data ini?',
            text: "Data yang dihapus tidak dapat dikembalikan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Iya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('tagihan/deletetagihan') ?>", // Ganti dengan URL endpoint controller Anda
                    type: "POST", // Menggunakan POST karena ini adalah penghapusan data
                    data: {
                        tagihan_id: tagihan_id, // Mengirimkan ID ke server
                        // Anda bisa menambahkan parameter lain jika diperlukan
                    },
                    dataType: "json", // Menentukan format data yang diterima (JSON)
                    success: function(response) {
                        // Jika berhasil menambahkan data
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Menutup modal form
                                    $('#tambahModal').modal('hide');

                                    // Menyegarkan tabel data tanpa reload
                                    location.reload(); // Atau panggil fungsi khusus untuk refresh tabel
                                }
                            });
                        } else if (response.status === 'error') {
                            // Jika terjadi kesalahan
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Jika terjadi error pada request
                        Swal.fire({
                            title: 'Kesalahan!',
                            text: 'Terjadi kesalahan dalam proses. Silakan coba lagi.',
                            icon: 'error',
                            confirmButtonText: 'Tutup'
                        });
                    }
                });
            }
        });
    }
</script>

<!-- untuk tombol status Tagihan -->
<script>
    function changeStatus(tagihan_id, status_tagihan) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin ingin mengubah Status Tagihan ini?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Ubah!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                // Kirim permintaan AJAX ke server
                $.ajax({
                    url: '<?= base_url('tagihan/changeStatus') ?>', // Sesuaikan dengan route aplikasi Anda
                    type: 'POST',
                    data: {
                        tagihan_id: tagihan_id,
                        status_tagihan: status_tagihan
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: "Berhasil!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK"
                            }).then(() => {
                                location.reload(); // Reload halaman setelah berhasil
                            });
                        } else if (response.status === 'error') {
                            Swal.fire({
                                title: "Gagal!",
                                text: response.message,
                                icon: "error",
                                confirmButtonText: "OK"
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: "Kesalahan!",
                            text: "Terjadi kesalahan pada server. Silakan coba lagi nanti.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });
    }
</script>

<!-- untuk tagihan whatsapp -->
<!-- GET TAGIHAN -->
<script>
    function getTagihanWhatsapp(tagihan_id) {

        fetch(`<?= base_url('Tagihan/getTagihanWhatsapp') ?>/${tagihan_id}`)

            .then(response => response.json())

            .then(response => {

                if (response.success) {

                    kirimWhatsapp(response.data);

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Data Tidak Ditemukan',
                        text: response.message,
                        confirmButtonColor: '#dc3545'
                    });

                }

            })

            .catch(error => {

                console.log(error);

                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Terjadi kesalahan saat mengambil data.',
                    confirmButtonColor: '#dc3545'
                });

            });

    }
</script>

<script>
    function kirimWhatsapp(tagihan) {

        // =========================
        // VALIDASI NOMOR
        // =========================
        if (!tagihan.telepon || tagihan.telepon.trim() === '') {

            Swal.fire({
                icon: 'warning',
                title: 'Nomor WhatsApp Tidak Ada',
                text: 'Pelanggan belum memiliki nomor WhatsApp.',
                confirmButtonColor: '#f59e0b'
            });

            return;
        }

        // =========================
        // FORMAT NOMOR
        // =========================
        let telepon = tagihan.telepon
            .replace(/\D/g, '')
            .replace(/^0/, '62');

        // =========================
        // FORMAT ANGKA
        // =========================
        let total = parseInt(tagihan.total || 0);

        let ppnPersen = parseFloat(tagihan.ppn_persen || 0);

        // HITUNG PPN
        let ppn = Math.round(
            (total * ppnPersen) / 100
        );

        // DISKON
        let diskonPersen = 11;

        let diskon = Math.round(
            (total * diskonPersen) / 100
        );

        // GRAND TOTAL
        let grandTotal = total + ppn - diskon;

        // FORMAT RUPIAH
        let rupiah = angka =>
            new Intl.NumberFormat('id-ID').format(angka);

        // =========================
        // FORMAT TANGGAL
        // =========================
        let jatuhTempo = '-';

        if (tagihan.jatuh_tempo) {

            jatuhTempo = new Date(tagihan.jatuh_tempo)
                .toLocaleDateString('id-ID', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                });

        }

        // =========================
        // DEFAULT VALUE
        // =========================
        let namaApp = tagihan.nama_aplikasi || '-';
        let namaPelanggan = tagihan.nama_pelanggan || '-';
        let namaPaket = tagihan.nama_paket || '-';
        let status = tagihan.status_tagihan || '-';

        let owner = tagihan.nama_owner || '-';
        let noHp = tagihan.no_hp || '-';

        let bank = tagihan.rekening_bank || '-';
        let norek = tagihan.nomor_rekening || '-';
        let anRek = tagihan.atas_nama_rekening || '-';

        let ewallet = tagihan.ewallet || '-';
        let noEwallet = tagihan.nomor_ewallet || '-';
        let anEwallet = tagihan.atas_nama_ewallet || '-';

        let alamatBayar = tagihan.alamat_pembayaran || '-';
        let catatan = tagihan.catatan_pembayaran || '';

        let alamat = tagihan.alamat || '';

        // =========================
        // TEMPLATE PESAN
        // =========================
        let pesan = '';

        // =========================
        // STATUS LUNAS
        // =========================
        if (status.toLowerCase() === 'lunas') {

            pesan = `${namaApp}

Yth Bapak / Ibu *${namaPelanggan}*

*PEMBAYARAN BERHASIL*

━━━━━━━━━━━━━━━━━━

Paket
${namaPaket}

Status
${status}

Total Pembayaran
Rp ${rupiah(grandTotal)}

━━━━━━━━━━━━━━━━━━

Terima kasih telah melakukan pembayaran tepat waktu 🙏

${alamat}

Customer Service
${owner}
${noHp}`;

        } else {

            // =========================
            // BELUM LUNAS
            // =========================
            pesan = `${namaApp}

Yth Bapak / Ibu *${namaPelanggan}*

*PEMBERITAHUAN PAKET BULANAN WIFI*

━━━━━━━━━━━━━━━━━━

Paket
${namaPaket}

Jatuh Tempo
${jatuhTempo}

Status
${status}

━━━━━━━━━━━━━━━━━━
RINCIAN TAGIHAN
━━━━━━━━━━━━━━━━━━

Biaya Paket
Rp ${rupiah(total)}

PPN ${ppnPersen}%
Rp ${rupiah(ppn)}

Diskon ${diskonPersen}%
Rp ${rupiah(diskon)}

━━━━━━━━━━━━━━━━━━

TOTAL PEMBAYARAN
Rp ${rupiah(grandTotal)}

━━━━━━━━━━━━━━━━━━
INFO PEMBAYARAN
━━━━━━━━━━━━━━━━━━

${bank}
${norek}
a/n ${anRek}

${ewallet}
${noEwallet}
a/n ${anEwallet}

Pembayaran Cash
${alamatBayar}

${catatan}

━━━━━━━━━━━━━━━━━━

Mohon konfirmasi apabila telah melakukan pembayaran 

Customer Service
${owner}
${noHp}`;

        }

        // =========================
        // URL WHATSAPP
        // =========================
        let url =
            `https://wa.me/${telepon}?text=${encodeURIComponent(pesan)}`;

        // =========================
        // KONFIRMASI
        // =========================
        Swal.fire({

            title: 'Kirim WhatsApp?',
            text: `Kirim tagihan kepada ${namaPelanggan}?`,
            icon: 'question',

            showCancelButton: true,

            confirmButtonColor: '#25D366',
            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Kirim Sekarang',
            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                window.open(url, '_blank');

            }

        });

    }
</script>

<!-- Cetak Tagihan -->
<script>
    function cetakTagihan(tagihanId) {
        Swal.fire({
            title: 'Konfirmasi Cetak',
            text: 'Apakah Anda yakin ingin mencetak tagihan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Cetak!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open("<?= base_url('Tagihan/cetak') ?>" + '/' + tagihanId, '_blank');
            }
        });
    }
</script>

<!-- Cetak Tagihan Semua-->
<script>
    function cetakTagihanSemua() {
        Swal.fire({
            title: 'Konfirmasi Cetak',
            text: 'Apakah Anda yakin ingin mencetak semua tagihan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Cetak!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.open("<?= base_url('Tagihan/cetakTagihanSemua') ?>", '_blank');
            }
        });
    }
</script>


<?= $this->endSection(); ?>