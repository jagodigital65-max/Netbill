<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 100mm;
            /* Sesuaikan dengan lebar kertas termal */
            padding: 10mm;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .underline {
            text-decoration: underline;
        }

        .total {
            font-size: 1.2em;
        }

        .item-list {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .item-list td {
            padding: 5px 0;
            text-align: left;
            width: 33%;
        }

        .item-list th {
            padding: 5px 0;
            text-align: left;
            border-bottom: 1px solid #000;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .footer {
            font-size: 0.8em;
        }
    </style>
    <style>
        .header-toko {
            display: flex;
            align-items: center;
            /* Memastikan logo dan info toko sejajar secara vertikal */
            justify-content: space-between;
            /* Menyebarkan elemen secara merata */
            margin-bottom: 20px;
        }

        .logo-toko {
            width: 100px;
            /* Ukuran logo */
            height: auto;
            margin-right: 20px;
            /* Jarak antara logo dan informasi toko */
        }

        .info-toko h2 {
            margin: 0;
            font-size: 20px;
            /* Ukuran font untuk nama toko */
        }

        .info-toko p {
            margin: 2px 0;
            font-size: 14px;
            /* Ukuran font untuk alamat dan telepon */
        }
    </style>

</head>

<body>

    <div class=" header-toko">
        <!-- Logo Toko -->
        <img src="<?= base_url('/public/assets/images/faces/' . $settings['logo']) ?>" alt="Logo Toko" class="logo-toko">

        <!-- Informasi Toko -->
        <div class="info-toko">
            <h2 class="bold"><?= $settings['nilai'] ?? 'Toko Jago Digital' ?></h2> <!-- Nama Toko -->
            <p>Alamat: <?= $settings['keterangan'] ?? 'Alamat belum diisi' ?></p> <!-- Alamat Toko -->
            <p>Telp: 08123456789</p> <!-- Nomor Telepon -->
        </div>
    </div>
    <p>=====================================================</p>




    <div class="item-list">
        <table style="width: 100%;">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th style="width: 50px; text-align: center; padding: 0;">Qty</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detailTransaksi as $detail): ?>
                    <tr>
                        <td><?= $detail['nama_produk'] ?></td> <!-- Ganti dengan nama produk -->
                        <td>Rp <?= number_format($detail['harga'], 0, ',', '.') ?></td>
                        <td style=" text-align: center;width: 50px;"><?= $detail['jumlah'] ?></td>
                        <td>Rp <?= number_format($detail['total'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="divider"></div>

    <div class="total">
        <p>Total: Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></p>
        <p>Diskon: <?= number_format($transaksi['diskon'], 0, ',', '.') ?>%</p>
        <p><span class="bold">Total Bayar: Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span></p>
    </div>

    <div class="footer center">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>www.jagodigital.com</p>
        <p>==============================</p>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>