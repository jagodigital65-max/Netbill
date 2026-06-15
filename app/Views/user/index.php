<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $Breadcumb ?></li>
        <li class="breadcrumb-item active" aria-current="page">Data <?= $Breadcumb ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <div class="col-md-2 grid-margin stretch-card">
                    <a class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Data</a>

                    <!-- <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal"> Import Data</a> -->
                </div>

                <h6 class="card-title">Data <?= $Breadcumb ?></h6>

                <div class="table-responsive">
                    <table id="dataTableExample" class="table table-bordered table-hover table no-wrap">
                        <thead class="table-info text-dark">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>Nama User</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Level</th>
                                <th>Foto</th>
                                <th>Status</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php if (!empty($User)): ?>
                                <?php foreach ($User as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['firstname'] ?></td>
                                        <td><?= $row['nohape'] ?> </td>
                                        <td><?= $row['email'] ?> </td>
                                        <td><?= $row['password_decrypt'] ?> </td>
                                        <td><?= $row['level'] ?> </td>
                                        <td><?= $row['foto'] ?> </td>
                                        <td>
                                            <?php if ($row['status'] == 'aktif'): ?>
                                                <span class="badge bg-success"><?= $row['status'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><?= $row['status'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $session_user_id = $_SESSION['user_id']; // Ambil user_id dari sesi login
                                            ?>
                                            <button type="button" class="btn btn-info btn-sm" title="Reset Password" onclick="resetPassword('<?= $row['user_id'] ?>')">
                                                <i class="icon-md" data-feather="key"></i>
                                            </button>

                                            <button type="button" class="btn btn-warning btn-sm" title="Edit Data" onclick="updateData('<?= $row['user_id'] ?>')">
                                                <i class="icon-md" data-feather="edit"></i>
                                            </button>
                                            <?php if ($row['user_id'] != $session_user_id): ?>
                                                <button type="button" class="btn btn-danger btn-sm" title="Hapus Data" onclick="deleteData('<?= $row['user_id'] ?>')">
                                                    <i class="icon-md" data-feather="trash-2"></i>
                                                </button>



                                                <?php if ($row['status'] == 'aktif'): ?>
                                                    <!-- Tombol Nonaktif -->
                                                    <button type="button" class="btn btn-warning btn-sm"
                                                        title="Nonaktifkan user"
                                                        onclick="changeStatus('<?= $row['user_id'] ?>', 'nonaktif')">
                                                        Nonaktif
                                                    </button>
                                                <?php else: ?>
                                                    <!-- Tombol Aktif -->
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        title="Aktifkan user"
                                                        onclick="changeStatus('<?= $row['user_id'] ?>', 'aktif')">
                                                        Aktif
                                                    </button>
                                                <?php endif; ?>

                                            <?php else: ?>
                                                <!-- Tombol View Profil (Hanya Muncul Jika user_id == session_user_id) -->
                                                <a href="<?= base_url('profil/index/' . $row['user_id']) ?>" class="btn btn-info btn-sm" title="Lihat Profil">
                                                    View Profil
                                                </a>
                                            <?php endif ?>
                                            <button type="button" class="btn btn-success btn-sm" title="Kirim WhatsApp"
                                                onclick="kirimWa('<?= $row['user_id'] ?>')">
                                                <i class="icon-md" data-feather="message-circle"></i>
                                            </button>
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
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data user</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahData">

                    <div class="mb-3">
                        <label for="firstname">Nama</label>
                        <input type="text" class="form-control" id="firstname" name="firstname" required>
                    </div>

                    <div class="mb-3">
                        <label for="nohape">No Hape</label>
                        <input type="number" class="form-control" id="nohape" name="nohape" required>
                    </div>

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3"> <label for="level">Level</label>
                        <select class="form-control" id="level" name="level">
                            <option value="" disabled>Pilih Level</option>
                            <option value="client" selected>Client</option>
                            <option value="operator">Operator</option>
                            <option value="admin">Admin</option>
                            <option value="owner">Owner</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="status">Status</label>

                        <select class="form-control" id="status" name="status" required>
                            <option value="" disabled selected>Pilih Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit"
                            class="btn btn-primary">
                            Tambah
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<!-- MODAL EDIT -->
<div class="modal fade"
    id="editModal"
    tabindex="-1"
    aria-labelledby="editModalLabel"
    aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">
                    Edit Data User
                </h5>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body">

                <form id="formEditData">

                    <input type="hidden"
                        id="edit_user_id"
                        name="user_id">

                    <div class="mb-3">
                        <label>Nama</label>

                        <input type="text"
                            class="form-control"
                            id="edit_firstname"
                            name="firstname"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>No Hape</label>

                        <input type="number"
                            class="form-control"
                            id="edit_nohape"
                            name="nohape"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>

                        <input type="email"
                            class="form-control"
                            id="edit_email"
                            name="email"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Level</label>

                        <select class="form-control"
                            id="edit_level"
                            name="level">

                            <option value="client">Client</option>
                            <option value="operator">Operator</option>
                            <option value="admin">Admin</option>
                            <option value="owner">Owner</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>

                        <select class="form-control"
                            id="edit_status"
                            name="status">

                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="modal-footer">

                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                            Close
                        </button>

                        <button type="submit"
                            class="btn btn-primary">

                            Update
                        </button>

                    </div>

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

<!-- untuk reset password -->
<script>
    function resetPassword(user_id) {

        Swal.fire({
            title: "Reset Password?",
            text: "Password user akan direset menjadi default: admin123",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Reset!",
            cancelButtonText: "Batal"
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: '<?= base_url('Users/resetPassword') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        user_id: user_id
                    },

                    success: function(response) {

                        if (response.status === 'success') {

                            Swal.fire({
                                title: "Berhasil!",
                                text: response.message,
                                icon: "success",
                                confirmButtonText: "OK"
                            });

                        } else {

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
                            title: "Error!",
                            text: "Terjadi kesalahan server",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                });
            }
        });
    }
</script>

<!-- untuk form tambah data -->
<script>
    $(document).ready(function() {
        // Ketika form tambah data disubmit
        $('#formTambahData').submit(function(e) {
            e.preventDefault(); // Mencegah form untuk submit biasa

            var formData = $(this).serialize(); // Mengambil data form

            $.ajax({
                url: "<?= base_url('Users/tambahData') ?>", // Ganti dengan URL controller untuk tambah data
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
    function updateData(user_id) {

        $.ajax({

            url: "<?= base_url('Users/getData') ?>/" + user_id,
            type: "GET",
            dataType: "json",

            success: function(response) {

                if (response.status == 'success') {

                    $('#edit_user_id').val(response.data.user_id);
                    $('#edit_firstname').val(response.data.firstname);
                    $('#edit_nohape').val(response.data.nohape);
                    $('#edit_email').val(response.data.email);
                    $('#edit_level').val(response.data.level);
                    $('#edit_status').val(response.data.status);

                    $('#editModal').modal('show');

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
                    title: 'Error',
                    text: 'Gagal mengambil data'
                });
            }
        });
    }
</script>


<!--  Fungsi untuk submit form update data -->
<script>
    $('#formEditData').submit(function(e) {
        e.preventDefault(); // Mencegah submit biasa

        var formData = $(this).serialize(); // Ambil data form

        $.ajax({
            url: "<?= base_url('users/updateData') ?>", // URL untuk update data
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
    function deleteData(user_id) {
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
                    url: "<?= base_url('users/deleteUser') ?>", // Ganti dengan URL endpoint controller Anda
                    type: "POST", // Menggunakan POST karena ini adalah penghapusan data
                    data: {
                        user_id: user_id, // Mengirimkan ID ke server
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

<!-- untuk tombol status user -->
<script>
    function changeStatus(user_id, status) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin ingin mengubah status user ini?",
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
                    url: '<?= base_url('users/changeStatus') ?>', // Sesuaikan dengan route aplikasi Anda
                    type: 'POST',
                    data: {
                        user_id: user_id,
                        status: status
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


<!-- kirim WhatsApp -->
<script>
    function kirimWa(user_id) {

        $.ajax({
            url: "<?= base_url('users/kirimWa') ?>",
            type: "POST",
            dataType: "json",
            data: {
                user_id: user_id
            },

            success: function(response) {

                if (response.status) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.pesan,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // AUTO OPEN WHATSAPP
                    setTimeout(() => {
                        window.open(response.url, '_blank');
                    }, 800);

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.pesan
                    });
                }
            },

            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan pada server'
                });

                console.log(xhr.responseText);
            }
        });

    }
</script>

<?= $this->endSection(); ?>