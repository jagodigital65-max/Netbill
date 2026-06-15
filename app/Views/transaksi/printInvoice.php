<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice Transaksi</title>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .header-left img {
            max-width: 80px;
            margin-right: 20px;
        }

        .header-left .store-info {
            line-height: 1.2;
        }

        .header-right {
            text-align: right;
        }

        .barcode {
            margin: 5px 0;
        }

        .content {
            margin-top: 20px;
        }

        .content table {
            width: 100%;
            border-collapse: collapse;
        }

        .content table th,
        .content table td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .terbilang {
            margin-top: 20px;
            font-style: italic;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature-box {
            width: 30%;
            text-align: center;
        }

        .signature-box p {
            margin: 50px 0 0 0;
            border-top: 1px solid #000;
        }

        .note-section {
            margin-top: 20px;
            font-style: italic;
        }
    </style>
</head>

<body onload="generateBarcode()">
    <div class="header">
        <!-- Kiri: Logo, Nama Toko, Alamat -->
        <div class="header-left">
            <img src="<?= base_url('/public/assets/images/faces/' . $settings['logo']) ?>" alt="Logo Toko">
            <div class="store-info">
                <h2><?= $settings['nama_toko'] ?? 'Toko Jago Digital' ?></h2>
                <p><?= $settings['alamat_toko'] ?? 'Alamat belum diisi' ?></p>
                <p><strong>Telp:</strong> <?= $settings['telp_toko'] ?? '-' ?></p>
            </div>
        </div>
        <!-- Kanan: Barcode, Invoice, Tanggal -->
        <div class="header-right">
            <svg id="barcode" class="barcode"></svg>
            <p><strong>Invoice:</strong> <?= $transaksi['no_invoice'] ?></p>
            <p><strong>Tanggal:</strong> <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])) ?></p>
        </div>
    </div>

    <div class="content">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detailTransaksi as $detail): ?>
                    <tr>
                        <td><?= $detail['nama_produk'] ?></td>
                        <td><?= $detail['jumlah'] ?></td>
                        <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($detail['total'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></th>
                </tr>
                <tr>

                </tr>
                <tr>

                </tr>
            </tfoot>
        </table>
    </div>



    <div class="signature-section">
        <div class="signature-box">
            <p>Customer</p>
        </div>
        <div class="signature-box">
            <p>Hormat Kami</p>
        </div>
        <div class="signature-box">
            <p><?= $transaksi['nama_kasir'] ?? 'Kasir' ?></p>
        </div>
    </div>

    <div class="note-section">
        <p><strong>Catatan:</strong> <?= $transaksi['catatan'] ?? '-' ?></p>
    </div>

    <script>
        // Generate barcode using JsBarcode
        function generateBarcode() {
            JsBarcode("#barcode", "<?= $transaksi['no_invoice'] ?>", {
                format: "CODE128",
                displayValue: true,
                fontSize: 14,
                width: 2,
                height: 50
            });
        }
    </script>
</body>

</html>