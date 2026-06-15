<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<nav class="page-breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Kategori</li>
        <li class="breadcrumb-item active" aria-current="page">Data Table</li>
    </ol>
</nav>


<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">

                <!-- Tombol Tambah Data & Import -->
                <div class="col-md-2 grid-margin stretch-card">
                    <a class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Data</a>
                    <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">Import Data</a>
                </div>

                <h6 class="card-title">Riwayat Penjualan</h6>

                <!-- Filter Pelanggan & Kategori -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="nama_pelanggan">Pilih Pelanggan</label>
                        <select id="nama_pelanggan" class="form-control select2">
                            <option value="">Pilih Pelanggan</option>
                            <?php foreach ($pelangganList as $pelanggan): ?>
                                <option value="<?= $pelanggan['id'] ?>"><?= $pelanggan['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="kategori_produk">Pilih Kategori Produk</label>
                        <select id="kategori_produk" class="form-control select2">
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($kategoriList as $kategori): ?>
                                <option value="<?= $kategori['id'] ?>"><?= $kategori['nama_kategori'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Tombol Export -->
                <div class="d-flex justify-content-end mb-3">
                    <!-- Tombol Export PDF -->
                    <button type="button" class="btn btn-danger btn-sm" title="Export PDF" onclick="exportPDF()">
                        <i class="icon-md" data-feather="file"></i> Export PDF
                    </button>

                    <!-- Tombol Export Excel -->
                    <button type="button" class="btn btn-success btn-sm ml-3" title="Export Excel" onclick="exportExcel()">
                        <i class="icon-md" data-feather="file-text"></i> Export Excel
                    </button>
                </div>

                <!-- Tabel Riwayat Penjualan -->
                <div class="table-responsive">
                    <table id="dataTableExample" class="table table-bordered table-hover table no-wrap">
                        <thead class="table-info text-dark">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>No Invoice</th>
                                <th>Kasir</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Diskon</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($transaksiList)): ?>
                                <?php foreach ($transaksiList as $index => $transaksi): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $transaksi['no_invoice'] ?></td>
                                        <td><?= $transaksi['kasir'] ?></td>
                                        <td><?= $transaksi['pelanggan']['nama'] ?></td>
                                        <td><?= date('d-m-Y', strtotime($transaksi['tanggal'])) ?></td>
                                        <td><?= $transaksi['diskon'] ?>%</td>
                                        <td>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></td>
                                        <td>
                                            <!-- Tombol Update -->
                                            <button type="button" class="btn btn-warning btn-sm" title="Update Data" onclick="updateData('<?= $transaksi['id'] ?>')">
                                                <i class="icon-md" data-feather="edit"></i>
                                            </button>

                                            <!-- Tombol Delete -->
                                            <button type="button" class="btn btn-danger btn-sm" title="Hapus Data" onclick="deleteData('<?= $transaksi['id'] ?>')">
                                                <i class="icon-md" data-feather="trash-2"></i>
                                            </button>

                                            <!-- Tombol Print Struk -->
                                            <button type="button" class="btn btn-info btn-sm" title="Print Struk" onclick="printStruk('<?= $transaksi['id'] ?>')">
                                                <i class="icon-md" data-feather="printer"></i>
                                            </button>

                                            <!-- Tombol Print Invoice -->
                                            <button type="button" class="btn btn-secondary btn-sm" title="Print Invoice" onclick="printInvoice('<?= $transaksi['id'] ?>')">
                                                <i class="icon-md" data-feather="file-text"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center" style="background-color: #f9f9f9; color: #888; font-style: italic; padding: 20px;">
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

<!-- Custom js for template -->
<script src="<?= base_url(); ?>/public/assets/js/template.js"></script>

<!-- Custom js for tabel ada pagination dan search -->
<script src="<?= base_url(); ?>/public/assets/js/data-table.js"></script>

<!-- untuk input tanggal -->
<script src="<?= base_url(); ?>/public/assets/js/flatpickr.js"></script>

<!-- untuk icon tabel -->
<script src="<?= base_url(); ?>/public/assets/js/template.js"></script>

<!-- untuk select2 -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>

<!-- untuk cetak print struk -->
<script>
    function printStruk(transaksiId) {
        const url = '<?= base_url('Transaksi/cetak') ?>/' + transaksiId;
        window.open(url, '_blank'); // Membuka halaman cetak di tab baru
    }
</script>

<script>
    function printInvoice(transaksiId) {
        const url = '<?= base_url('Transaksi/invoice') ?>/' + transaksiId;
        window.open(url, '_blank'); // Membuka halaman cetak invoice di tab baru
    }
</script>

<?= $this->endSection(); ?>