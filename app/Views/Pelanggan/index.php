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
                                <th>NamaPelanggan</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Paket</th>
                                <th>Status</th>
                                <th>TanggalDaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php if (!empty($Pelanggan)): ?>
                                <?php foreach ($Pelanggan as $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['nama_pelanggan'] ?></td>
                                        <td><?= $row['alamat'] ?> </td>
                                        <td><?= $row['telepon'] ?> </td>
                                        <td><?= $row['email'] ?> </td>
                                        <td><?= $row['nama_paket'] ?> </td>
                                        <td>
                                            <?php if ($row['status'] == 'Aktif'): ?>
                                                <span class="badge bg-success"><?= $row['status'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><?= $row['status'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $row['tanggal_daftar'] ?> </td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-sm" title="Edit Data" onclick="updateData('<?= $row['pelanggan_id'] ?>')">
                                                <i class="icon-md" data-feather="edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" title="Hapus Data" onclick="deleteData('<?= $row['pelanggan_id'] ?>')">
                                                <i class="icon-md" data-feather="trash-2"></i>
                                            </button>
                                            <?php if ($row['status'] == 'Aktif'): ?>
                                                <!-- Tombol Nonaktif -->
                                                <button type="button" class="btn btn-warning btn-sm"
                                                    title="Nonaktifkan Pelanggan"
                                                    onclick="changeStatus('<?= $row['pelanggan_id'] ?>', 'Nonaktif')">
                                                    Nonaktif
                                                </button>
                                            <?php else: ?>
                                                <!-- Tombol Aktif -->
                                                <button type="button" class="btn btn-success btn-sm"
                                                    title="Aktifkan Pelanggan"
                                                    onclick="changeStatus('<?= $row['pelanggan_id'] ?>', 'Aktif')">
                                                    Aktif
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
                        <input type="number" class="form-control" id="telepon" name="telepon">
                    </div>
                    <div class="mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" rows="3" name="alamat" id="alamat"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="email">email</label>
                        <input type="email" class="form-control" id="email" name="email">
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

                    <!-- Input Koordinat -->
                    <div class="mb-3">
                        <label for="latitude">Latitude</label>
                        <input type="text" class="form-control" id="latitude" name="latitude" required readonly>
                    </div>
                    <div class="mb-3">
                        <label for="longitude">Longitude</label>
                        <input type="text" class="form-control" id="longitude" name="longitude" required readonly>
                    </div>

                    <!-- Tombol Ambil Lokasi -->
                    <button type="button" class="btn btn-success mb-3" onclick="getLocation()">Ambil Lokasi Saya</button>

                    <!-- Peta -->
                    <div id="mapTambah" style="height: 300px; border-radius: 10px;"></div>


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
                <h5 class="modal-title" id="editModalLabel">Edit Data Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditData">
                    <input type="hidden" id="pelanggan_id" name="pelanggan_id">
                    <!-- Nama Field -->
                    <div class="mb-3">
                        <label for="edit_nama_pelanggan">Nama pelanggan</label>
                        <input type="text" class="form-control" id="edit_nama_pelanggan" name="nama_pelanggan" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_telepon">Telepon</label>
                        <input type="text" class="form-control" id="edit_telepon" name="telepon">
                    </div>
                    <div class="mb-3">
                        <label for="edit_alamat">Alamat</label>
                        <textarea class="form-control" rows="3" name="alamat" id="edit_alamat"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email">Email</label>
                        <input type="email" class="form-control" id="edit_email" name="email">
                    </div>

                    <div class="mb-3">
                        <label for="edit_paket_id">Paket</label>
                        <select class="form-control" id="edit_paket_id" name="paket_id">
                            <option value="">Pilih Paket</option>
                            <?php foreach ($Paket as $row): ?>
                                <option value="<?= $row['paket_id'] ?>"><?= $row['nama_paket'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_tanggal_daftar">Tanggal Daftar</label>
                        <div class="input-group flatpickr" id="flatpickr-date">
                            <input type="text" id="edit_tanggal_daftar" name="tanggal_daftar" class="form-control" placeholder="Select date" data-input>
                            <span class="input-group-text input-group-addon" data-toggle><i data-feather="calendar"></i></span>
                        </div>
                    </div>
                    <!-- Input Koordinat -->
                    <div class="mb-3">
                        <label for="latitude">Latitude</label>
                        <input type="text" class="form-control" id="edit_latitude" name="latitude" required readonly>
                    </div>
                    <div class="mb-3">
                        <label for="longitude">Longitude</label>
                        <input type="text" class="form-control" id="edit_longitude" name="longitude" required readonly>
                    </div>
                    <!-- Map -->
                    <div class="mb-3">
                        <label>Lokasi</label>
                        <div id="mapEdit" style="height: 300px;"></div>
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


<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- script untuk input peta -->
<script>
    let mapTambah, markerTambah, mapEdit, markerEdit = null;

    // Peta di modal Tambah
    document.getElementById('tambahModal').addEventListener('shown.bs.modal', function() {
        if (!mapTambah) {
            mapTambah = L.map('mapTambah').setView([-6.200000, 106.816666], 13); // Default Jakarta

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(mapTambah);

            mapTambah.on('click', function(e) {
                let lat = e.latlng.lat;
                let lng = e.latlng.lng;
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                if (markerTambah) {
                    mapTambah.removeLayer(markerTambah);
                }
                markerTambah = L.marker([lat, lng]).addTo(mapTambah)
                    .bindPopup("Lokasi yang dipilih").openPopup();
            });

        } else {
            setTimeout(() => {
                mapTambah.invalidateSize();
            }, 200);
        }
    });

    // Peta di modal Edit
    // Peta di modal Edit
    document.getElementById('editModal').addEventListener('shown.bs.modal', function() {
        if (!mapEdit) {
            mapEdit = L.map('mapEdit').setView([-6.200000, 106.816666], 13); // Default Jakarta

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(mapEdit);

            mapEdit.on('click', function(e) {
                let lat = e.latlng.lat;
                let lng = e.latlng.lng;
                document.getElementById('edit_latitude').value = lat;
                document.getElementById('edit_longitude').value = lng;

                // Hapus marker lama jika ada
                if (markerEdit) {
                    mapEdit.removeLayer(markerEdit);
                }

                // Tambah marker baru
                markerEdit = L.marker([lat, lng]).addTo(mapEdit)
                    .bindPopup("Lokasi yang dipilih").openPopup();
            });
        } else {
            setTimeout(() => {
                mapEdit.invalidateSize();
            }, 200);
        }

        // Pastikan data latitude dan longitude ada
        const latitude = document.getElementById('edit_latitude').value;
        const longitude = document.getElementById('edit_longitude').value;

        if (latitude && longitude) {
            // Set peta ke lokasi yang sudah ada
            mapEdit.setView([latitude, longitude], 15);
            if (markerEdit) {
                mapEdit.removeLayer(markerEdit);
            }
            // Tambahkan marker berdasarkan koordinat
            markerEdit = L.marker([latitude, longitude]).addTo(mapEdit)
                .bindPopup("Lokasi yang dipilih").openPopup();
        }
    });

    // Fungsi Ambil Lokasi Pengguna di Modal Tambah
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                let lat = position.coords.latitude;
                let lng = position.coords.longitude;

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                mapTambah.setView([lat, lng], 15);

                if (markerTambah) {
                    mapTambah.removeLayer(markerTambah);
                }
                markerTambah = L.marker([lat, lng]).addTo(mapTambah)
                    .bindPopup("Lokasi Saya").openPopup();
            }, function(error) {
                alert("Gagal mendapatkan lokasi: " + error.message);
            });
        } else {
            alert("Geolocation tidak didukung oleh browser Anda.");
        }
    }
</script>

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
    function updateData(pelanggan_id) {
        $.ajax({
            url: "<?= base_url('pelanggan/getData') ?>/" + pelanggan_id, // URL untuk mendapatkan data berdasarkan ID
            type: "GET",
            dataType: "json",
            success: function(response) {
                if (response) {
                    $('#pelanggan_id').val(response.pelanggan_id);
                    $('#edit_nama_pelanggan').val(response.nama_pelanggan);
                    $('#edit_alamat').val(response.alamat);
                    $('#edit_telepon').val(response.telepon);
                    $('#edit_email').val(response.email);
                    $('#edit_paket_id').val(response.paket_id).change();
                    $('#edit_tanggal_daftar').val(response.tanggal_daftar);
                    $('#edit_latitude').val(response.latitude);
                    $('#edit_longitude').val(response.longitude);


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


<!-- // Fungsi untuk submit form update data -->
<script>
    $('#formEditData').submit(function(e) {
        e.preventDefault(); // Mencegah submit biasa

        var formData = $(this).serialize(); // Ambil data form

        $.ajax({
            url: "<?= base_url('pelanggan/updateData') ?>", // URL untuk update data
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
    function deleteData(pelanggan_id) {

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pelanggan akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({

                    url: "<?= base_url('pelanggan/deletepelanggan') ?>",

                    type: "POST",

                    data: {
                        pelanggan_id: pelanggan_id
                    },

                    dataType: "json",

                    beforeSend: function() {

                        Swal.fire({
                            title: 'Loading...',
                            text: 'Sedang menghapus data',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                    },

                    success: function(response) {

                        Swal.close();

                        /*
                        |--------------------------------------------------------------------------
                        | SUCCESS
                        |--------------------------------------------------------------------------
                        */

                        if (response.status == 'success') {

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            setTimeout(function() {
                                location.reload();
                            }, 1500);

                        }

                        /*
                        |--------------------------------------------------------------------------
                        | ERROR
                        |--------------------------------------------------------------------------
                        */
                        else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: response.message,
                            });

                        }
                    },

                    error: function(xhr, status, error) {

                        Swal.close();

                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Terjadi kesalahan pada server'
                        });

                        console.log(xhr.responseText);

                    }

                });

            }

        });

    }
</script>

<!-- untuk tombol status Pelanggan -->
<script>
    function changeStatus(pelanggan_id, status) {
        Swal.fire({
            title: "Konfirmasi",
            text: "Apakah Anda yakin ingin mengubah status Pelanggan ini?",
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
                    url: '<?= base_url('pelanggan/changeStatus') ?>', // Sesuaikan dengan route aplikasi Anda
                    type: 'POST',
                    data: {
                        pelanggan_id: pelanggan_id,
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


<?= $this->endSection(); ?>