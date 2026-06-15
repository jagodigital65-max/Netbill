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
                <input type="text" class="form-control" name="kasir" value="Cahyana Ningsih" readonly>
            </div>
            <div class="col-md-4">
                <label>No. Invoice</label>
                <input type="text" class="form-control" name="no_invoice" value="INV<?= date('YmdHis') ?>" readonly>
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
                <input type="text" class="form-control" name="nama_pelanggan" placeholder="Masukkan Nama Pelanggan">
            </div>
        </div>

        <hr>

        <!-- Tambah Pembelian -->
        <h4>Tambah Pembelian</h4>
        <div class="row">
            <div class="col-md-6">
                <label>Kode Produk</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="kode_produk" placeholder="Masukkan Kode Produk">
                    <button type="button" class="btn btn-primary" id="btnCariProduk">Cari Produk</button>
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
                <input type="number" class="form-control" name="sub_total" readonly>
            </div>
            <div class="col-md-4">
                <label>Diskon (%)</label>
                <input type="number" class="form-control" name="diskon" value="0">
            </div>
            <div class="col-md-4">
                <label>Total</label>
                <input type="number" class="form-control" name="total" readonly>
            </div>
        </div>
        <button type="button" class="btn btn-danger mt-3" id="btnBatal">Batalkan Transaksi</button>
        <button type="submit" class="btn btn-success mt-3">Buat Transaksi</button>
    </form>
</div>

<script>
    // Tambah data ke tabel Daftar Pembelian
    $('#btnTambah').on('click', function() {
        let kodeProduk = $('input[name="kode_produk"]').val();
        let namaProduk = $('input[name="nama_produk"]').val();
        let harga = parseFloat($('input[name="harga"]').val());
        let jumlah = parseInt($('input[name="jumlah"]').val());
        let total = harga * jumlah;

        $('#daftarPembelian').append(`
            <tr>
                <td>${kodeProduk}</td>
                <td>${namaProduk}</td>
                <td>${harga}</td>
                <td>${jumlah}</td>
                <td>${total}</td>
                <td><button class="btn btn-danger btnHapus">Hapus</button></td>
            </tr>
        `);

        // Hapus baris
        $('.btnHapus').on('click', function() {
            $(this).closest('tr').remove();
        });
    });

    // Update Total
    $('input[name="diskon"]').on('change', function() {
        let subTotal = parseFloat($('input[name="sub_total"]').val());
        let diskon = parseFloat($(this).val());
        let total = subTotal - (subTotal * diskon / 100);
        $('input[name="total"]').val(total);
    });
</script>


<script>
    // Tambah data ke tabel Daftar Pembelian
    $('#btnTambah').on('click', function() {
        // Ambil data dari form
        let kodeProduk = $('input[name="kode_produk"]').val();
        let namaProduk = $('input[name="nama_produk"]').val();
        let harga = parseFloat($('input[name="harga"]').val());
        let jumlah = parseInt($('input[name="jumlah"]').val());
        let total = harga * jumlah;

        // Tambahkan ke tabel
        $('#daftarPembelian').append(`
            <tr>
                <td>${kodeProduk}</td>
                <td>${namaProduk}</td>
                <td>${harga}</td>
                <td>${jumlah}</td>
                <td>${total}</td>
                <td><button class="btn btn-danger btnHapus">Hapus</button></td>
            </tr>
        `);

        // Hapus baris
        $('.btnHapus').on('click', function() {
            $(this).closest('tr').remove();
        });
    });
</script>




<?= $this->endSection(); ?>