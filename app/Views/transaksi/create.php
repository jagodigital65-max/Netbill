<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>



<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Transaksi</li>
        <li class="breadcrumb-item active" aria-current="page">Data Transaksi</li>
    </ol>
</nav>

<div class="container">
    <h2>Transaksi Penjualan Pupuk</h2>
    <form id="formTransaksi">
        <!-- Informasi Transaksi -->
        <div class="row">
            <div class="col-md-4">
                <label>Kasir</label>
                <input type="text" class="form-control" name="kasir" value="<?= $kasir ?>" readonly>
            </div>
            <div class="col-md-4">
                <label>No. Invoice</label>
                <input type="text" class="form-control" name="no_invoice" value="<?= $no_invoice ?>" readonly>
            </div>
            <div class="col-md-4">
                <label>Tanggal Transaksi</label>
                <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" readonly>
            </div>
        </div>

        <!-- Input Pelanggan -->
        <div class="row mt-3">
            <div class="col-md-6">
                <label>Nama Pelanggan</label>
                <select class="form-control" name="pelanggan_id" id="pelangganSelect">
                    <option value="">Pilih Pelanggan</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
                    <?php endforeach; ?>
                    <option value="new">Tambah Pelanggan Baru</option>
                </select>

            </div>
        </div>

        <hr>

        <!-- Tambah Pembelian -->
        <h4>Tambah Pembelian</h4>
        <div class="row">
            <div class="col-md-6">
                <label>Kode Produk</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="kode_produk" placeholder="Masukkan Kode Produk" id="kodeProdukInput">
                    <button type="button" class="btn btn-primary" id="btnCariProduk">Cari Produk</button>
                </div>
                <div class="input-group mb-3">
                    <select class="form-control mt-2 js-example-basic-single" id="produkSelect">
                        <option value="">Pilih Produk</option>
                        <?php foreach ($produk as $p): ?>
                            <option value="<?= $p['id']; ?>" data-nama="<?= $p['nama_produk']; ?>" data-harga="<?= $p['harga']; ?>">
                                <?= $p['nama_produk']; ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="new">Tambah Produk Baru</option>
                    </select>
                    <input type="text" class="form-control mt-2 d-none" id="namaProdukBaru" name="nama_produk" placeholder="Masukkan Nama Produk Baru">
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-4">
                <label>Nama Produk</label>
                <input type="text" class="form-control" name="nama_produk" readonly>
            </div>
            <div class="col-md-2">
                <label>Harga</label>
                <input type="number" class="form-control" name="harga" readonly>
            </div>
            <div class="col-md-2">
                <label>Jumlah</label>
                <input type="number" class="form-control" name="jumlah">
            </div>
            <div class="col-md-2">
                <label>Total</label>
                <input type="number" class="form-control" name="total" readonly>
            </div>
        </div>
        <button type="button" class="btn btn-success mt-3" id="btnTambah">Tambahkan</button>

        <hr>

        <!-- Daftar Pembelian -->
        <h4>Daftar Pembelian</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody id="daftarPembelian"></tbody>
        </table>

        <hr>

        <!-- Total Pembayaran -->
        <h4>Rincian Total</h4>
        <div class="row">
            <div class="col-md-4">
                <label>Sub Total</label>
                <input type="text" class="form-control" name="sub_total" readonly>
                <span id="subTotalFormatted"></span> <!-- Untuk menampilkan format Rupiah -->
            </div>
            <div class="col-md-4">
                <label>Diskon (%)</label>
                <input type="number" class="form-control" name="diskon" value="0">
            </div>
            <div class="col-md-4">
                <label>Total</label>
                <input type="text" class="form-control" name="totalrincian" readonly>
                <span id="totalFormatted"></span> <!-- Untuk menampilkan format Rupiah -->
            </div>
        </div>
        <button type="button" class="btn btn-danger mt-3" id="btnBatal">Batalkan Transaksi</button>
        <button type="submit" class="btn btn-success mt-3">Buat Transaksi</button>

        <!-- Tombol cetak struk, disembunyikan sampai transaksi berhasil -->
        <button id="btnCetakStruk" class="btn btn-primary mt-3" style="display:none;" onclick="cetakStruk()">Cetak Struk</button>

    </form>
</div>

<!-- unntuk membaca dan pencarian kode produk -->
<script>
    $(document).ready(function() {
        // Event untuk menangani pemindaian kode produk
        $('#kodeProdukInput').on('change', function() {
            const kodeProduk = $(this).val();

            if (kodeProduk) {
                // Panggil fungsi untuk mencari produk berdasarkan kode
                cariProduk(kodeProduk);
            }
        });

        // Fungsi untuk mencari produk berdasarkan kode
        function cariProduk(kodeProduk) {
            $.ajax({
                url: "<?= base_url('produk/cari') ?>", // URL untuk mencari produk
                type: "GET",
                data: {
                    kode_produk: kodeProduk
                },
                success: function(response) {
                    if (response.success) {
                        // Jika produk ditemukan, update form input
                        $('input[name="nama_produk"]').val(response.produk.nama_produk);
                        $('input[name="harga"]').val(response.produk.harga);

                        // Reset jumlah dan total
                        $('input[name="jumlah"]').val('');
                        $('input[name="total"]').val('');

                        // Tampilkan informasi produk jika ditemukan
                        Swal.fire('Produk Ditemukan', response.produk.nama_produk, 'success');
                    } else {
                        // Jika produk tidak ditemukan
                        Swal.fire('Error!', 'Produk tidak ditemukan.', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error!', 'Terjadi kesalahan saat mencari data produk.', 'error');
                }
            });
        }

        // Event saat tombol cari produk diklik (jika pengguna tidak menggunakan scanner)
        $('#btnCariProduk').on('click', function() {
            const kodeProduk = $('#kodeProdukInput').val();
            if (kodeProduk) {
                cariProduk(kodeProduk);
            } else {
                Swal.fire('Error!', 'Masukkan kode produk terlebih dahulu.', 'error');
            }
        });
    });
</script>

<!-- Modal Tambah Data Pelanggan -->
<div class="modal fade" id="tambahModalPelanggan" tabindex="-1" role="dialog" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Pelanggan</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahData">
                    <div class="mb-3">
                        <label for="nama">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama">Telpon</label>
                        <input type="number" class="form-control" id="telepon" name="telepon" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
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

<!-- Script untuk tammbah pelanggan ke backend -->
<script>
    $(document).ready(function() {
        $('#formTambahData').submit(function(e) {
            e.preventDefault(); // Mencegah reload halaman

            const formData = $(this).serialize();

            $.ajax({
                url: "<?= base_url('Pelanggan/tambahData') ?>",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(response) {
                    if (response.sukses) {
                        // Tampilkan SweetAlert sukses
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Pelanggan berhasil ditambahkan.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Tutup modal setelah klik OK
                            $('#tambahModalPelanggan').modal('hide');
                            // Reset form
                            $('#formTambahData')[0].reset();
                            // Tambahkan pelanggan baru ke dropdown
                            $('#pelangganSelect').append(
                                `<option value="${response.data.id}" selected>${response.data.nama}</option>`
                            ).trigger('change');
                        });
                    } else if (response.error) {
                        // Tampilkan SweetAlert error
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.error,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menambah data.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });
</script>

<!-- Untuk select pencarian nama pelanggan -->
<script>
    $(document).ready(function() {
        // Inisialisasi Select2
        $('#pelangganSelect').select2({
            placeholder: "Pilih Pelanggan",
            allowClear: true
        });

        // Menangani Tampilan Input untuk Pelanggan Baru
        $(document).ready(function() {
            // Event listener untuk pilihan dropdown
            $('#pelangganSelect').on('change', function() {
                if ($(this).val() === 'new') {
                    $('#tambahModalPelanggan').modal('show'); // Menampilkan modal tambah pelanggan
                }
            });
        });
    });
</script>

<!-- Untuk select pencarian produk dan menampilkan ketika produk dipilih-->
<script>
    $(document).ready(function() {
        // Inisialisasi Select2
        $('#produkSelect').select2({
            placeholder: "Pilih Produk",
            allowClear: true
        });

        // Event ketika produk dipilih
        $('#produkSelect').on('change', function() {
            const selectedValue = $(this).val();

            if (selectedValue === "new") {
                // Buka modal tambah produk jika "Tambah Produk Baru" dipilih
                $('#tambahProdukModal').modal('show');
            } else if (selectedValue) {
                // Ambil data produk terpilih
                const selectedOption = $(this).find(':selected');
                const namaProduk = selectedOption.data('nama');
                const hargaProduk = selectedOption.data('harga');

                // Isi form input dengan data produk
                $('input[name="nama_produk"]').val(namaProduk);
                $('input[name="harga"]').val(hargaProduk);

                // Reset jumlah dan total saat produk dipilih ulang
                $('input[name="jumlah"]').val('');
                $('input[name="total"]').val('');
            }
        });


        // Event ketika jumlah diinput
        $('input[name="jumlah"]').on('input', function() {
            const harga = parseFloat($('input[name="harga"]').val()) || 0;
            const jumlah = parseInt($(this).val()) || 0;
            const total = harga * jumlah;

            // Isi nilai total ke input total
            $('input[name="total"]').val(total);

            // Aktifkan tombol Tambahkan jika jumlah valid
            if (jumlah > 0) {
                $('#btnTambah').prop('disabled', false);
            } else {
                $('#btnTambah').prop('disabled', true);
            }
        });
    });
</script>

<!-- untuk tambah produk -->
<script>
    $('#produkSelect').on('change', function() {
        const selectedOption = $(this).find(':selected');
        const kodeProduk = selectedOption.val();
        const namaProduk = selectedOption.data('nama');
        const harga = selectedOption.data('harga');

        if (kodeProduk === 'new') {
            $('#namaProdukBaru').removeClass('d-none');
        } else {
            $('#kodeProdukInput').val(kodeProduk);
            $('input[name="nama_produk"]').val(namaProduk);
            $('input[name="harga"]').val(harga);
            $('#namaProdukBaru').addClass('d-none');
        }
    });
</script>

<!-- untuk proses tambah transaksi -->
<script>
    $(document).ready(function() {
        let daftarPembelian = [];

        // Event ketika tombol Tambahkan diklik
        $('#btnTambah').on('click', function() {
            const kodeProduk = $('#produkSelect').val();
            const namaProduk = $('#produkSelect option:selected').data('nama');
            const harga = parseFloat($('#produkSelect option:selected').data('harga')) || 0;
            const jumlah = parseInt($('input[name="jumlah"]').val()) || 0;
            const total = harga * jumlah;

            if (!kodeProduk || jumlah <= 0) {
                Swal.fire('Error!', 'Pilih produk dan masukkan jumlah yang valid.', 'error');
                return;
            }

            daftarPembelian.push({
                kodeProduk,
                namaProduk,
                harga,
                jumlah,
                total
            });
            renderDaftarPembelian();
            $('input[name="jumlah"]').val('');
        });

        // Fungsi untuk memperbarui tabel daftar pembelian
        function renderDaftarPembelian() {
            let html = '';
            let subTotal = 0;

            daftarPembelian.forEach((item, index) => {
                subTotal += item.total;
                html += `
                <tr>
                    <td>${item.kodeProduk}</td>
                    <td>${item.namaProduk}</td>
                    <td>${item.harga}</td>
                    <td>${item.jumlah}</td>
                    <td>${item.total}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="hapusItem(${index})">Hapus</button>
                    </td>
                </tr>
            `;
            });

            $('#daftarPembelian').html(html);
            $('input[name="sub_total"]').val(subTotal);

            hitungTotalRincian();
        }

        // Fungsi untuk menghitung total rincian setelah diskon
        function hitungTotalRincian() {
            const subTotal = parseFloat($('input[name="sub_total"]').val()) || 0;
            const diskon = parseFloat($('input[name="diskon"]').val()) || 0;
            const totalRincian = subTotal - (subTotal * (diskon / 100));
            $('input[name="totalrincian"]').val(totalRincian.toFixed(2));
        }

        // Format untuk Rupiah
        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(angka);
        }

        // Update format rupiah di input dan span
        function updateFormattedFields() {
            const subTotal = parseFloat($('input[name="sub_total"]').val()) || 0;
            const totalRincian = parseFloat($('input[name="totalrincian"]').val()) || 0;

            // Mengupdate value dengan format Rupiah di span
            $('#subTotalFormatted').text(formatRupiah(subTotal));
            $('#totalFormatted').text(formatRupiah(totalRincian));

            // Juga memastikan input tetap memiliki nilai numerik biasa
            $('#subTotalInput').val(subTotal);
            $('#totalRincianInput').val(totalRincian);
        }

        // Event ketika diskon diubah
        $('input[name="diskon"]').on('input', function() {
            let nilaiDiskon = $(this).val();
            if (/^0\d+/.test(nilaiDiskon)) {
                nilaiDiskon = parseInt(nilaiDiskon, 10);
            }
            $(this).val(nilaiDiskon);
            hitungTotalRincian();
        });

        // Fungsi untuk menghapus item dari daftar pembelian
        window.hapusItem = function(index) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Item ini akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    daftarPembelian.splice(index, 1);
                    renderDaftarPembelian();
                }
            });
        };

        // Fungsi untuk menghapus item dari daftar pembelian
        // window.hapusItem = function(index) {
        //     daftarPembelian.splice(index, 1);
        //     renderDaftarPembelian();
        // };

        // Event untuk membatalkan transaksi
        $('#btnBatal').on('click', function() {
            if (confirm('Apakah Anda yakin ingin membatalkan transaksi?')) {
                daftarPembelian = [];
                renderDaftarPembelian();
                $('input[name="diskon"]').val(0);
            }
        });

        // Simpan transaksi
        $('#formTransaksi').submit(function(e) {
            e.preventDefault();

            // Validasi jika pelanggan belum dipilih
            const pelangganId = $('#pelangganSelect').val();
            if (!pelangganId) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Data pelanggan kosong. Silakan pilih pelanggan terlebih dahulu.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#pelangganSelect').focus(); // Kembalikan fokus ke select pelanggan
                });
                return; // Hentikan proses submit
            }

            // Tampilkan konfirmasi sebelum lanjut ke proses simpan
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Transaksi ini akan disimpan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, buat transaksi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {

                    const formData = $(this).serializeArray();
                    const transaksi = {};

                    formData.forEach((item) => {
                        transaksi[item.name] = item.value;
                    });

                    transaksi.pembelian = daftarPembelian;

                    $.ajax({
                        url: "<?= base_url('Transaksi/store') ?>",
                        type: "POST",
                        data: JSON.stringify(transaksi),
                        contentType: "application/json",
                        success: function(response) {
                            Swal.fire({
                                title: 'Transaksi Berhasil!',
                                text: 'Apakah Anda ingin mencetak struk?',
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, Cetak Struk',
                                cancelButtonText: 'Tidak'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    cetakStruk(response.transaksi_id);
                                } else {
                                    Swal.fire('Info', 'Transaksi disimpan tanpa mencetak struk.', 'info');
                                }
                            });
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan transaksi.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>

<script>
    function cetakStruk(transaksi_id) {
        // Redirect ke halaman cetak struk
        window.open('<?= base_url("Transaksi/cetak") ?>/' + transaksi_id, '_blank');

        // Opsional: Setelah mencetak, arahkan kembali ke halaman transaksi baru
        setTimeout(() => {
            window.location.href = '<?= base_url("Transaksi/create") ?>';
        }, 3000);
    }
</script>


<?= $this->endSection(); ?>