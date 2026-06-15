<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Balita</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .header {
            text-align: center;
            margin-top: 3mm;
            /* Mengurangi jarak margin header */
        }

        .logo {
            max-width: 80px;
            /* Mengurangi ukuran logo agar lebih rapat */
            margin-bottom: 3px;
            /* Mengurangi jarak antara logo dan nama perusahaan */
        }

        .company-name {
            font-size: 16px;
            /* Menyesuaikan ukuran font nama perusahaan */
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .company-address {
            font-size: 12px;
            /* Menyesuaikan ukuran font alamat perusahaan */
            margin-top: 2px;
        }

        .sub-header {
            text-align: center;
            font-size: 14px;
            /* Mengurangi ukuran font sub-header */
            margin-top: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
            font-size: 10px;
            /* Menurunkan ukuran font data tabel */
        }

        th,
        td {
            padding: 6px;
            /* Mengurangi padding pada tabel */
            text-align: center;
            border: 1px solid #ddd;
            word-wrap: break-word;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 10px;
            color: #888;
        }

        .footer p {
            margin: 0;
        }

        /* Menambahkan nomor halaman pada footer */
        .footer::after {
            content: "Page " counter(page);
        }

        /* Untuk orientasi print landscape dan margin */
        @page {
            size: A4 landscape;
            margin: 10mm;
            /* Mengurangi margin agar lebih rapat */
        }

        /* Styling untuk cetak */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            table {
                width: 100%;
            }

            .header,
            .footer {
                page-break-before: always;
            }

            /* Menambahkan nomor halaman di footer saat dicetak */
            .footer::after {
                content: "Page " counter(page);
            }
        }

        /* Responsif untuk tampilan kecil */
        @media (max-width: 768px) {
            .logo {
                max-width: 80px;
            }

            .company-name {
                font-size: 16px;
            }

            .sub-header {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- Header dengan logo dan alamat -->
    <div class="header">
        <!-- Logo -->
        <?php if (!empty($company_logo)): ?>
            <img src="<?= base_url('/public/assets/images/faces/' . $company_logo) ?>" alt="Logo" class="logo">
        <?php endif; ?>
        <div class="company-name"><?= isset($company_name) ? $company_name : 'Nama Perusahaan' ?></div>
        <div class="company-address"><?= isset($company_address) ? $company_address : 'Alamat Perusahaan' ?></div>
    </div>

    <!-- Sub-header (periode laporan) -->
    <div class="sub-header">
        Periode: <?= date('d-m-Y', strtotime($tanggalAwal)) ?> - <?= date('d-m-Y', strtotime($tanggalAkhir)) ?>
    </div>

    <!-- Tabel laporan data balita -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Nama Ibu</th>
                <th>Nama Ayah</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Berat Badan (Kg)</th>
                <th>Tinggi Badan (Cm)</th>
                <th>Status Imunisasi</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($laporan as $index => $data): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['nik'] ?></td>
                    <td><?= $data['alamat'] ?></td>
                    <td><?= $data['nama_ibu'] ?></td>
                    <td><?= $data['nama_ayah'] ?></td>
                    <td><?= $data['jenis_kelamin'] ?></td>
                    <td><?= date('d-m-Y', strtotime($data['tanggal_lahir'])) ?></td>
                    <td><?= number_format($data['berat_badan'], 2) ?></td>
                    <td><?= number_format($data['tinggi_badan'], 2) ?></td>
                    <td><?= $data['status_imunisasi'] ?></td>
                    <td><?= $data['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 Posyandu - Laporan Data Balita</p>
    </div>

</body>

</html>