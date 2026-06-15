<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Semua Tagihan</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm;
            padding: 5mm;
            font-size: 12px;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .header-toko {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo-toko {
            width: 50px;
            height: auto;
            margin-bottom: 5px;
        }

        .info-toko h2 {
            margin: 0;
            font-size: 14px;
        }

        .info-toko p {
            margin: 2px 0;
            font-size: 12px;
        }

        .content p {
            margin: 2px 0;
        }
    </style>
</head>

<body>
    <div class="header-toko">
        <img src="<?= base_url('/uploads/logo/' . $settings['logo']) ?>" alt="Logo Toko" class="logo-toko">
        <div class="info-toko">
            <h2 class="bold"><?= $settings['nama_aplikasi'] ?? 'Toko Jago Digital' ?></h2>
            <p><?= $settings['keterangan'] ?? 'Alamat belum diisi' ?></p>
            <!-- <p>Telp: 08123456789</p> -->
        </div>
    </div>

    <?php foreach ($tagihan as $row): ?>
        <p class="center bold">==============================</p>
        <div class="center">
            <h2 class="bold">Tagihan Pelanggan</h2>
        </div>
        <div class="content">
            <p>Nama: <?= $row['nama_pelanggan'] ?></p>
            <p>Alamat: <?= $row['alamat'] ?></p>
            <p>Telepon: <?= $row['telepon'] ?></p>
        </div>
        <p class="center bold">==============================</p>
        <div class="content">
            <p>Paket: <?= $row['nama_paket'] ?> (<?= $row['kecepatan'] ?> Mbps)</p>
            <p>Jatuh Tempo: <?= date('d-m-Y', strtotime($row['jatuh_tempo'])) ?></p>
            <p>Total: Rp <?= number_format($row['total'], 0, ',', '.') ?></p>
            <p>Status: <strong><?= ucfirst($row['status_tagihan']) ?></strong></p>
        </div>
        <p class="center bold">==============================</p>
    <?php endforeach; ?>

    <div class="center">
        <p>Terima kasih telah menggunakan layanan kami!</p>
    </div>

    <script>
        window.print();
    </script>
</body>


</html>