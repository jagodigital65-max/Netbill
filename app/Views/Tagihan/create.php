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

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h4 class="fw-bold text-primary mb-1">
                            Generate Tagihan Internet
                        </h4>

                        <p class="text-muted mb-0">
                            Buat tagihan pelanggan berdasarkan siklus pembayaran
                        </p>
                    </div>

                    <div>
                        <span class="badge bg-primary fs-6">
                            Billing System
                        </span>
                    </div>

                </div>

                <!-- FORM -->
                <form id="formTagihan">

                    <div class="row g-3">

                        <!-- PELANGGAN -->
                        <div class="col-md-5">

                            <label class="form-label fw-semibold">
                                Pilih Pelanggan
                            </label>

                            <select class="form-control select2"
                                id="pelangganSelect"
                                multiple>

                                <?php foreach ($Pelanggan as $p): ?>

                                    <option
                                        value="<?= $p['pelanggan_id']; ?>"
                                        data-paket="<?= $p['paket_id']; ?>"
                                        data-harga="<?= $p['harga'] ?? 0; ?>"
                                        data-nama="<?= $p['nama_pelanggan']; ?>">

                                        <?= $p['nama_pelanggan']; ?>
                                        -
                                        <?= $p['email']; ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <small class="text-muted">
                                Bisa memilih lebih dari satu pelanggan
                            </small>

                        </div>

                        <!-- SIKLUS -->
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Siklus Tagihan
                            </label>

                            <select class="form-control select2"
                                id="siklusSelect">

                                <option value="" selected disabled>
                                    Pilih Siklus
                                </option>

                                <?php foreach ($siklus as $s): ?>

                                    <option value="<?= $s['jumlah_bulan']; ?>">

                                        <?= $s['nama_siklus']; ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- TANGGAL -->
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Tanggal Mulai
                            </label>

                            <input type="date"
                                class="form-control"
                                id="tanggalMulai"
                                value="<?= date('Y-m-d'); ?>">

                        </div>

                    </div>

                </form>

                <!-- BUTTON -->
                <div class="mt-4 d-flex gap-2">

                    <button class="btn btn-success"
                        id="btnTambahData">

                        <i class="icon-sm me-1"
                            data-feather="plus-circle"></i>

                        Tambah Tagihan

                    </button>

                    <button class="btn btn-primary"
                        id="btnGenerate"
                        style="display:none;">

                        <i class="icon-sm me-1"
                            data-feather="check-circle"></i>

                        Generate Tagihan

                    </button>

                </div>

                <!-- TABLE -->
                <div class="mt-5">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <h5 class="fw-bold mb-1">
                                Daftar Tagihan
                            </h5>

                            <p class="text-muted mb-0">
                                Preview tagihan sebelum digenerate
                            </p>

                        </div>

                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>Pelanggan</th>

                                    <th>Paket</th>

                                    <th>Harga</th>

                                    <th>Periode</th>

                                    <th>Jatuh Tempo</th>

                                    <th>Total</th>

                                    <th width="100">Opsi</th>

                                </tr>

                            </thead>

                            <tbody id="daftarTagihan">

                                <tr>

                                    <td colspan="7"
                                        class="text-center text-muted py-4">

                                        Belum ada data tagihan

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<script>
    function checkEmptyTable() {
        let tbody = document.getElementById('daftarTagihan');

        if (tbody.children.length === 0) {
            tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    Belum ada data tagihan
                </td>
            </tr>
        `;
        }
    }
</script>

<!-- fungsi untuk select ada  fitur pencarian -->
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

<!-- Fungsi untuk menambah data  pelanggan dengan siklus tagihan -->
<script>
    document.getElementById('btnTambahData').addEventListener('click', function() {

        let pelangganSelect = document.getElementById('pelangganSelect');
        let siklus = parseInt(document.getElementById('siklusSelect').value);
        let tanggalMulaiVal = document.getElementById('tanggalMulai').value;
        let daftarTagihan = document.getElementById('daftarTagihan');

        let tanggalMulai = new Date(tanggalMulaiVal);

        // VALIDASI
        if (pelangganSelect.selectedOptions.length === 0) {
            return Swal.fire("Pilih Pelanggan!", "Minimal pilih 1 pelanggan", "warning");
        }

        if (!siklus || siklus <= 0) {
            return Swal.fire("Pilih Siklus!", "Siklus tagihan belum dipilih", "warning");
        }

        if (isNaN(tanggalMulai.getTime())) {
            return Swal.fire("Tanggal tidak valid!", "Isi tanggal mulai dengan benar", "error");
        }

        Swal.fire({
            title: "Konfirmasi",
            text: "Tambah data tagihan?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, Tambahkan"
        }).then((result) => {

            if (!result.isConfirmed) return;

            [...pelangganSelect.selectedOptions].forEach(option => {

                let pelangganId = option.value;
                let pelangganNama = option.text;
                let paketId = option.dataset.paket;

                // CEK DUPLIKAT
                let exists = [...daftarTagihan.querySelectorAll('tr')]
                    .some(tr => tr.dataset.pelanggan === pelangganId);

                if (exists) {
                    Swal.fire("Duplikat!", pelangganNama + " sudah ada", "warning");
                    return;
                }

                fetch(`<?= base_url("Tagihan/getHargaPaket") ?>/${paketId}`)
                    .then(res => res.json())
                    .then(data => {

                        if (!data || data.status !== 'success') {
                            throw new Error(data.message || 'Paket gagal dimuat');
                        }

                        let harga = parseFloat(data.data.harga);
                        let namaPaket = data.data.nama_paket;

                        if (isNaN(harga) || harga <= 0) {
                            throw new Error("Harga paket tidak valid dari server");
                        }

                        let mulai = new Date(tanggalMulai);
                        let akhir = new Date(mulai);
                        akhir.setMonth(akhir.getMonth() + siklus);

                        let jatuhTempo = new Date(akhir);
                        jatuhTempo.setDate(jatuhTempo.getDate() + 20);

                        let total = harga * siklus;

                        // 🔥 FIX PENTING DI SINI
                        daftarTagihan.innerHTML = '';

                        let row = document.createElement("tr");
                        row.dataset.pelanggan = pelangganId;
                        row.dataset.paket = paketId;

                        row.innerHTML = `
                        <td>${pelangganNama}</td>
                        <td>${namaPaket}</td>
                        <td>Rp ${harga.toLocaleString("id-ID")}</td>
                        <td>${mulai.toLocaleDateString("id-ID")} - ${akhir.toLocaleDateString("id-ID")}</td>
                        <td>${jatuhTempo.toLocaleDateString("id-ID")}</td>
                        <td>Rp ${total.toLocaleString("id-ID")}</td>
                        <td>
                            <button class="btn btn-danger btn-sm"
                                onclick="hapusTagihan(this, ${pelangganId}, ${paketId}, '${pelangganNama}')">
                                Hapus
                            </button>
                        </td>
                    `;

                        daftarTagihan.appendChild(row);

                        option.remove();
                        document.getElementById('btnGenerate').style.display = "inline-block";
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire("Error", err.message || "Gagal ambil data paket", "error");
                    });
            });
        });
    });
</script>

<!-- fungsi untuk menghapus tagihan -->
<script>
    function hapusTagihan(btn, pelangganId, paketId, pelangganNama) {

        let pelangganSelect = document.getElementById('pelangganSelect');

        Swal.fire({
            title: "Hapus?",
            text: `Hapus ${pelangganNama} dari tagihan?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Hapus"
        }).then((res) => {

            if (!res.isConfirmed) return;

            let opt = document.createElement("option");
            opt.value = pelangganId;
            opt.text = pelangganNama;
            opt.dataset.paket = paketId;

            pelangganSelect.appendChild(opt);

            btn.closest('tr').remove();

            if (document.getElementById('daftarTagihan').children.length === 0) {
                document.getElementById('btnGenerate').style.display = "none";
            }

            Swal.fire("Dihapus", "Data berhasil dihapus", "success");
        });
    }
</script>

<!-- fungsi untuk generate tagihan  -->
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