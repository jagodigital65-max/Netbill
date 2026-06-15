<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Transaksi</li>
        <li class="breadcrumb-item active" aria-current="page">Generate Tagihan</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Generate Tagihan Internet</h6>
                <form id="formTagihan">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Pilih Pelanggan</label>
                            <select class="form-control select2" id="pelangganSelect" multiple>
                                <?php foreach ($Pelanggan as $p): ?>
                                    <option value="<?= $p['pelanggan_id']; ?>" data-paket="<?= $p['paket_id']; ?>">
                                        <?= $p['nama_pelanggan']; ?> - <?= $p['email']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Pilih Siklus Tagihan</label>
                            <select class="form-control select2" id="siklusSelect">
                                <option value="" selected disabled>Pilih Siklus</option>
                                <?php foreach ($siklus as $s): ?>
                                    <option value="<?= $s['jumlah_bulan']; ?>"> <?= $s['nama_siklus']; ?> </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggalMulai" value="<?= date('Y-m-d'); ?>">
                        </div>
                    </div>
                </form>

                <br>
                <button class="btn btn-success" id="btnTambahData">
                    <i class="icon-md" data-feather="plus"></i> Tambah Data saja
                </button>

                <hr>
                <h6 class="card-title">Daftar Tagihan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-info text-dark">
                            <tr>
                                <th>Pelanggankk</th>
                                <th>Paket</th>
                                <th>Harga</th>
                                <th>Periode</th>
                                <th>Jatuh Tempo</th>
                                <th>Total</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody id="daftarTagihan"></tbody>
                    </table>
                </div>

                <br>
                <button class="btn btn-primary" id="btnGenerate" style="display: none;">
                    <i class="icon-md" data-feather="check"></i> Generate Tagihan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi Select2 untuk elemen select
        $('#siklusSelect').select2();

        $('#pelangganSelect').select2({
            placeholder: "Pilih Pelanggan", // Menampilkan placeholder
            allowClear: true // Memungkinkan untuk menghapus pilihan
        });
    });
</script>


<!-- <script>
    document.getElementById('btnTambahData').addEventListener('click', function() {
        let pelangganSelect = document.getElementById('pelangganSelect');
        let siklus = parseInt(document.getElementById('siklusSelect').value);
        let tanggalMulai = new Date(document.getElementById('tanggalMulai').value);
        let daftarTagihan = document.getElementById('daftarTagihan');

        // Validasi: Cek apakah pelanggan dipilih
        if (pelangganSelect.selectedOptions.length === 0) {
            Swal.fire({
                title: "Pilih Pelanggan!",
                text: "Silakan pilih minimal satu pelanggan sebelum menambahkan.",
                icon: "warning"
            });
            return;
        }

        if (isNaN(siklus) || siklus <= 0) {
            Swal.fire({
                title: "Pilih Siklus Tagihan!",
                text: "Silakan pilih periode tagihan terlebih dahulu.",
                icon: "warning"
            });
            return;
        }

        // Tampilkan konfirmasi sebelum menambahkan data
        Swal.fire({
            title: "Apakah Anda Yakin?",
            text: "Pastikan data pelanggan dan siklus tagihan sudah benar sebelum menambahkan.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Tambahkan",
            cancelButtonText: "Batal",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {

                [...pelangganSelect.selectedOptions].forEach(option => {
                    let pelangganId = option.value;
                    let pelangganNama = option.text;
                    let paketId = option.getAttribute('data-paket');

                    // Cek apakah paketId ada
                    if (!paketId) {
                        console.log("Paket ID tidak ditemukan");
                    } else {
                        console.log("Paket ID:", paketId);
                    }

                    if ([...daftarTagihan.querySelectorAll('tr')].some(tr => tr.dataset.pelanggan == pelangganId)) {
                        Swal.fire({
                            title: "Pelanggan Sudah Ditambahkan!",
                            text: "Silakan pilih pelanggan lain.",
                            icon: "warning"
                        });
                        return;
                    }

                    fetch('<?= base_url("Tagihan/getHargaPaket") ?>/' + paketId)
                        .then(response => response.json())
                        .then(data => {
                            let harga = parseFloat(data.harga); // Pastikan harga dalam format angka
                            if (isNaN(harga) || harga <= 0) {
                                Swal.fire({
                                    title: "Kesalahan!",
                                    text: "Harga paket tidak valid.",
                                    icon: "error"
                                });
                                return;
                            }

                            // Perhitungan periode akhir
                            let periodeAkhir = new Date(tanggalMulai);
                            periodeAkhir.setMonth(periodeAkhir.getMonth() + siklus);

                            // Jika hasil perhitungan tidak valid (misalnya 31 Februari), atur ke tanggal terakhir bulan tersebut
                            if (periodeAkhir.getDate() !== tanggalMulai.getDate()) {
                                periodeAkhir.setDate(0); // Set tanggal ke hari terakhir bulan yang benar
                            }

                            // Perhitungan jatuh tempo (20 hari setelah tanggal mulai)
                            let jatuhTempo = new Date(tanggalMulai);
                            jatuhTempo.setDate(jatuhTempo.getDate() + 20);

                            // Pastikan jatuh tempo tidak lebih dari akhir bulan
                            let lastDayOfMonth = new Date(jatuhTempo.getFullYear(), jatuhTempo.getMonth() + 1, 0).getDate();
                            if (jatuhTempo.getDate() > lastDayOfMonth) {
                                jatuhTempo.setDate(lastDayOfMonth);
                            }

                            let total = harga * siklus;

                            let newRow = document.createElement("tr");
                            newRow.dataset.pelanggan = pelangganId;
                            newRow.dataset.paket = paketId; // Pastikan paket_id disertakan di sini
                            newRow.innerHTML = `
                    <td>${pelangganNama}</td>
                    <td>${data.nama_paket}</td>
                    <td>Rp ${harga.toLocaleString("id-ID")}</td>
                    <td>${tanggalMulai.toLocaleDateString("id-ID")} - ${periodeAkhir.toLocaleDateString("id-ID")}</td>
                    <td>${jatuhTempo.toLocaleDateString("id-ID")}</td>
                    <td>Rp ${total.toLocaleString("id-ID")}</td>
                    <td><button class='btn btn-danger' onclick='hapusTagihan(this, ${pelangganId})'>Hapus</button></td>
                `;
                            daftarTagihan.appendChild(newRow);

                            option.remove();
                            document.getElementById('btnGenerate').style.display = "block";
                        })
                        .catch(error => {
                            console.error(error);
                            Swal.fire({
                                title: "Error!",
                                text: "Gagal mengambil harga paket.",
                                icon: "error"
                            });
                        });
                });
            }
        });
    });

    function hapusTagihan(btn, pelangganId) {
        let pelangganSelect = document.getElementById('pelangganSelect');
        let pelangganNama = btn.parentElement.parentElement.cells[0].innerText;
        let paketNama = btn.parentElement.parentElement.cells[1].innerText;

        // Tampilkan konfirmasi menggunakan SweetAlert
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: `Anda akan menghapus pelanggan ${pelangganNama} dari daftar tagihan.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika user mengkonfirmasi, lakukan penghapusan
                let newOption = document.createElement("option");
                newOption.value = pelangganId;
                newOption.text = pelangganNama;
                newOption.setAttribute('data-paket', paketNama);
                pelangganSelect.appendChild(newOption);

                btn.parentElement.parentElement.remove();

                // Cek apakah ada data di daftar tagihan
                if (document.getElementById('daftarTagihan').children.length === 0) {
                    document.getElementById('btnGenerate').style.display = "none";
                }

                Swal.fire({
                    title: "Dihapus!",
                    text: `${pelangganNama} telah dihapus dari daftar tagihan.`,
                    icon: "success"
                });
            } else {
                // Jika user membatalkan, tidak ada aksi dilakukan
                Swal.fire({
                    title: "Batal!",
                    text: "Penghapusan dibatalkan.",
                    icon: "info"
                });
            }
        });
    }
</script>

<script>
    document.getElementById('btnGenerate').addEventListener('click', function() {
        console.log("Tombol Generate diklik"); // Debugging

        let tagihanData = [];
        document.querySelectorAll("#daftarTagihan tr").forEach(row => {
            let data = {
                pelanggan: row.dataset.pelanggan, // Kirim pelanggan_id, bukan nama!
                paket: row.dataset.paket, // Kirim paket_id, bukan nama paket!
                harga: row.cells[2].innerText.replace("Rp ", "").replace(/\./g, ""),
                periode: row.cells[3].innerText,
                jatuhTempo: row.cells[4].innerText,
                total: row.cells[5].innerText.replace("Rp ", "").replace(/\./g, "")
            };
            tagihanData.push(data);
        });

        console.log("Tagihan Data:", tagihanData); // Debugging

        if (tagihanData.length === 0) {
            Swal.fire({
                title: "Tidak Ada Data!",
                text: "Silakan tambahkan pelanggan ke daftar tagihan sebelum generate.",
                icon: "warning"
            });
            return;
        }

        Swal.fire({
            title: "Konfirmasi Generate Tagihan",
            text: "Pastikan semua data sudah benar sebelum menyimpan tagihan.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Simpan",
            cancelButtonText: "Batal",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                console.log("User menekan Ya, Simpan");

                fetch('<?= base_url("Tagihan/simpanTagihan") ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(tagihanData)
                    })
                    .then(response => response.json())
                    .then(result => {
                        console.log("Respon server:", result); // Debugging

                        if (result.success) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Tagihan berhasil disimpan.",
                                icon: "success"
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Gagal!",
                                text: "Terjadi kesalahan saat menyimpan.",
                                icon: "error"
                            });
                        }
                    })
                    .catch(error => {
                        console.error("Error fetch:", error); // Debugging
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal menghubungi server.",
                            icon: "error"
                        });
                    });
            } else {
                console.log("User membatalkan aksi");
            }
        });
    });
</script> -->

<!-- Script untuk tambah data -->
<script>
    document.getElementById('btnTambahData').addEventListener('click', function() {
        let pelangganSelect = document.getElementById('pelangganSelect');
        let siklus = parseInt(document.getElementById('siklusSelect').value);
        let tanggalMulai = new Date(document.getElementById('tanggalMulai').value);
        let daftarTagihan = document.getElementById('daftarTagihan');

        // Validasi: Cek apakah pelanggan dipilih
        if (pelangganSelect.selectedOptions.length === 0) {
            Swal.fire({
                title: "Pilih Pelanggan!",
                text: "Silakan pilih minimal satu pelanggan sebelum menambahkan.",
                icon: "warning"
            });
            return;
        }

        if (isNaN(siklus) || siklus <= 0) {
            Swal.fire({
                title: "Pilih Siklus Tagihan!",
                text: "Silakan pilih periode tagihan terlebih dahulu.",
                icon: "warning"
            });
            return;
        }

        // Tampilkan konfirmasi sebelum menambahkan data
        Swal.fire({
            title: "Apakah Anda Yakin?",
            text: "Pastikan data pelanggan dan siklus tagihan sudah benar sebelum menambahkan.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Tambahkan",
            cancelButtonText: "Batal",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {

                [...pelangganSelect.selectedOptions].forEach(option => {
                    let pelangganId = option.value;
                    let pelangganNama = option.text;
                    let paketId = option.getAttribute('data-paket');

                    // Cek apakah paketId ada
                    if (!paketId) {
                        console.log("Paket ID tidak ditemukan");
                    } else {
                        console.log("Paket ID:", paketId);
                    }

                    if ([...daftarTagihan.querySelectorAll('tr')].some(tr => tr.dataset.pelanggan == pelangganId)) {
                        Swal.fire({
                            title: "Pelanggan Sudah Ditambahkan!",
                            text: "Silakan pilih pelanggan lain.",
                            icon: "warning"
                        });
                        return;
                    }

                    fetch('<?= base_url("Tagihan/getHargaPaket") ?>/' + paketId)
                        .then(response => response.json())
                        .then(data => {
                            let harga = parseFloat(data.harga); // Pastikan harga dalam format angka
                            if (isNaN(harga) || harga <= 0) {
                                Swal.fire({
                                    title: "Kesalahan!",
                                    text: "Harga paket tidak valid.",
                                    icon: "error"
                                });
                                return;
                            }

                            // Perhitungan periode akhir
                            let periodeAkhir = new Date(tanggalMulai);
                            periodeAkhir.setMonth(periodeAkhir.getMonth() + siklus);

                            // Jika hasil perhitungan tidak valid (misalnya 31 Februari), atur ke tanggal terakhir bulan tersebut
                            if (periodeAkhir.getDate() !== tanggalMulai.getDate()) {
                                periodeAkhir.setDate(0); // Set tanggal ke hari terakhir bulan yang benar
                            }

                            // Perhitungan jatuh tempo (20 hari setelah tanggal mulai)
                            let jatuhTempo = new Date(periodeAkhir);
                            // angkah 20 untuk perhitungan tanggal jatuh tempo
                            jatuhTempo.setDate(jatuhTempo.getDate() + 20);

                            // Pastikan jatuh tempo tidak lebih dari akhir bulan
                            let lastDayOfMonth = new Date(jatuhTempo.getFullYear(), jatuhTempo.getMonth() + 1, 0).getDate();
                            if (jatuhTempo.getDate() > lastDayOfMonth) {
                                jatuhTempo.setDate(lastDayOfMonth);
                            }

                            let total = harga * siklus;

                            let newRow = document.createElement("tr");
                            newRow.dataset.pelanggan = pelangganId;
                            newRow.dataset.paket = paketId; // Pastikan paket_id disertakan di sini
                            newRow.innerHTML = `
                    <td>${pelangganNama}</td>
                    <td>${data.nama_paket}</td>
                    <td>Rp ${harga.toLocaleString("id-ID")}</td>
                    <td>${tanggalMulai.toLocaleDateString("id-ID")} - ${periodeAkhir.toLocaleDateString("id-ID")}</td>
                    <td>${jatuhTempo.toLocaleDateString("id-ID")}</td>
                    <td>Rp ${total.toLocaleString("id-ID")}</td>
                    <td><button class='btn btn-danger' onclick='hapusTagihan(this, ${pelangganId})'>Hapus</button></td>
                `;
                            daftarTagihan.appendChild(newRow);

                            option.remove();
                            document.getElementById('btnGenerate').style.display = "block";
                        })
                        .catch(error => {
                            console.error(error);
                            Swal.fire({
                                title: "Error!",
                                text: "Gagal mengambil harga paket.",
                                icon: "error"
                            });
                        });
                });
            }
        });
    });

    function hapusTagihan(btn, pelangganId) {
        let pelangganSelect = document.getElementById('pelangganSelect');
        let pelangganNama = btn.parentElement.parentElement.cells[0].innerText;
        let paketNama = btn.parentElement.parentElement.cells[1].innerText;

        // Tampilkan konfirmasi menggunakan SweetAlert
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: `Anda akan menghapus pelanggan ${pelangganNama} dari daftar tagihan.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika user mengkonfirmasi, lakukan penghapusan
                let newOption = document.createElement("option");
                newOption.value = pelangganId;
                newOption.text = pelangganNama;
                newOption.setAttribute('data-paket', paketNama);
                pelangganSelect.appendChild(newOption);

                btn.parentElement.parentElement.remove();

                // Cek apakah ada data di daftar tagihan
                if (document.getElementById('daftarTagihan').children.length === 0) {
                    document.getElementById('btnGenerate').style.display = "none";
                }

                Swal.fire({
                    title: "Dihapus!",
                    text: `${pelangganNama} telah dihapus dari daftar tagihan.`,
                    icon: "success"
                });
            } else {
                // Jika user membatalkan, tidak ada aksi dilakukan
                Swal.fire({
                    title: "Batal!",
                    text: "Penghapusan dibatalkan.",
                    icon: "info"
                });
            }
        });
    }
</script>

<script>
    document.getElementById('btnGenerate').addEventListener('click', function() {
        console.log("Tombol Generate diklik"); // Debugging

        let tagihanData = [];
        document.querySelectorAll("#daftarTagihan tr").forEach(row => {
            let data = {
                pelanggan: row.dataset.pelanggan, // Kirim pelanggan_id, bukan nama!
                paket: row.dataset.paket, // Kirim paket_id, bukan nama paket!
                harga: row.cells[2].innerText.replace("Rp ", "").replace(/\./g, ""),
                periode: row.cells[3].innerText,
                jatuhTempo: row.cells[4].innerText,
                total: row.cells[5].innerText.replace("Rp ", "").replace(/\./g, "")
            };
            tagihanData.push(data);
        });

        console.log("Tagihan Data:", tagihanData); // Debugging

        if (tagihanData.length === 0) {
            Swal.fire({
                title: "Tidak Ada Data!",
                text: "Silakan tambahkan pelanggan ke daftar tagihan sebelum generate.",
                icon: "warning"
            });
            return;
        }

        Swal.fire({
            title: "Konfirmasi Generate Tagihan",
            text: "Pastikan semua data sudah benar sebelum menyimpan tagihan.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Simpan",
            cancelButtonText: "Batal",
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                console.log("User menekan Ya, Simpan");

                fetch('<?= base_url("Tagihan/simpanTagihan") ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(tagihanData)
                    })
                    .then(response => response.json())
                    .then(result => {
                        console.log("Respon server:", result); // Debugging

                        if (result.success) {
                            Swal.fire({
                                title: "Berhasil!",
                                text: "Tagihan berhasil disimpan.",
                                icon: "success"
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "Gagal!",
                                text: "Terjadi kesalahan saat menyimpan.",
                                icon: "error"
                            });
                        }
                    })
                    .catch(error => {
                        console.error("Error fetch:", error); // Debugging
                        Swal.fire({
                            title: "Error!",
                            text: "Gagal menghubungi server.",
                            icon: "error"
                        });
                    });
            } else {
                console.log("User membatalkan aksi");
            }
        });
    });
</script>

<?= $this->endSection(); ?>