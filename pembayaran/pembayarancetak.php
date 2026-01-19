<?php
include '../koneksi.php';

if (isset($_GET['invoice'])) {
    $invoice = $_GET['invoice'];

    $query_pembayaran = mysqli_query($conn, "SELECT 
        p.invoice,
        p.no_polisi,
        p.masuk,
        p.keluar,
        p.cetak,
        p.kpb,
       
        p.pajak,
        p.terbilang,
        k.no_mesin,
        k.no_rangka,
        k.tipe,
        pl.nama_pemilik,
        pl.alamat_pemilik,
        pl.no_telppemilik,
        m.nama_pegawai AS mekanik,
        kasir.nama_pegawai AS kasir
        FROM pembayaran p
        JOIN kendaraan k ON p.no_polisi = k.no_polisi
        JOIN pemilik pl ON k.id_pemilik = pl.id_pemilik
        LEFT JOIN pegawai m ON p.mekanik = m.id_pegawai
        LEFT JOIN pegawai kasir ON p.kasir = kasir.id_pegawai
        WHERE p.invoice = '$invoice'");

    $data = mysqli_fetch_array($query_pembayaran);

    $query_detail = mysqli_query($conn, "SELECT d.noserial, i.nama_item, d.qty, i.biaya, i.diskon
                                        FROM detailbayar d
                                        JOIN item i ON d.noserial = i.noserial
                                        WHERE d.invoice = '$invoice'");

    $items = [];
    $total = 0;
    $no = 1;
    while ($row = mysqli_fetch_array($query_detail)) {
        $jumlah = (int) $row['qty'] * (int) str_replace('.', '', $row['biaya']);
        $total += $jumlah;
        $items[] = [
            'no' => $no++,
            'noserial' => $row['noserial'],
            'produk' => $row['nama_item'],
            'qty' => $row['qty'],
            'harga' => $row['biaya'],
            'diskon' => $row['diskon'],
            'jumlah' => $jumlah
        ];
    }

    $kpb = (int) str_replace('.', '', $data['kpb']);
    $diskon = isset($data['diskon']) ? $data['diskon'] : 0;
    $pajak = (int) str_replace('.', '', $data['pajak']);
    $grand_total = $total - $kpb - $diskon + $pajak;

} else {
    die("Invoice tidak disediakan.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Cetak</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-size: 14px;
            font-family: 'Arial', sans-serif;
        }

        .bordered td,
        .bordered th {
            border: 1px solid black;
            padding: 4px;
        }

        .text-small {
            font-size: 12px;
        }

        .underline {
            text-decoration: underline;
        }

        .signature-box {
            height: 30px;
            border-bottom: 1px solid #000;
            margin-bottom: 5px;
        }

        .totals {
            font-size: 13px;
            text-align: right;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="p-4">
    <div class="container-fluid">
        <div class="text-center mb-2">
            <h5 class="mb-0"><strong>CV. DUNIA MOTOR 17010</strong></h5>
            <small>JL. RAYA JATIWARINGIN PERUM SINAR KOMFAS UTAMA</small><br>
        </div>

        <div class="row mb-2">
            <div class="col-sm-6">
                <strong>Kepada:</strong><br>
                <?= $data['nama_pemilik'] ?><br>
                <?= $data['alamat_pemilik'] ?><br>
                <?= $data['no_telppemilik'] ?><br>
                Mekanik: <strong><?= $data['mekanik'] ?></strong>
            </div>
            <div class="col-sm-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td>Catatan</td>
                        <td>: <?= $invoice ?></td>
                    </tr>
                    <tr>
                        <td>Motor</td>
                        <td>: <?= $data['tipe'] ?> [<?= $data['no_polisi'] ?>]</td>
                    </tr>
                    <tr>
                        <td>No. Mesin</td>
                        <td>: <?= $data['no_mesin'] ?></td>
                    </tr>
                    <tr>
                        <td>No. Rangka</td>
                        <td>: <?= $data['no_rangka'] ?></td>
                    </tr>
                    <tr>
                        <td>Masuk</td>
                        <td>: <?= $data['masuk'] ?></td>
                    </tr>
                    <tr>
                        <td>Keluar</td>
                        <td>: <?= $data['keluar'] ?></td>
                    </tr>
                    <tr>
                        <td>Cetak</td>
                        <td>: <?= $data['cetak'] ?></td>
                    </tr>
                    <tr>
                        <td>Pajak</td>
                        <td>: <?= $data['pajak'] ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="table table-sm bordered text-center">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>noserial</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Disk.</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item['no'] ?></td>
                        <td><?= $item['noserial'] ?></td>
                        <td><?= $item['produk'] ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= $item['harga'] ?></td>
                        <td></td>
                        <td><?= number_format($item['jumlah'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="6" class="text-right"><strong>Total Jumlah</strong></td>
                    <td><strong><?= number_format($total, 0, ',', '.') ?></strong></td>
                </tr>
            </tbody>
        </table>

        <p class="mb-1"><strong>Terbilang:</strong> <?= $data['terbilang'] ?></p>

        <div class="row">
            <div class="col-sm-4">
                <strong>Catatan:</strong>
                <ul class="text-small">
                    <li>Oli bekas adalah hak konsumen</li>
                    <li>Harga oli cadang yg dibeli maka sesuai HET</li>
                    <li>Servis sblm servis ringan 7rb atau 500km*</li>
                    <li>Servis sblm servis berat 8rb atau 1000km*</li>
                </ul>
            </div>
            <div class="col-sm-4 text-center">
                <div><strong>Konsumen</strong></div>
                <div class="signature-box"></div>
                <small><?= $data['nama_pemilik'] ?></small>
            </div>
            <div class="col-sm-4 text-center">
                <div><strong>Kasir</strong></div>
                <div class="signature-box"></div>
                <small><?= $data['kasir'] ?></small>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-right totals">
                <p><strong>Jumlah:</strong> <?= number_format($total, 0, ',', '.') ?></p>
                <p><strong>Pajak:</strong> <?= number_format($pajak, 0, ',', '.') ?></p>
                <p><strong>KPB:</strong> <?= number_format($kpb, 0, ',', '.') ?></p>
                <p><strong>Diskon:</strong> <?= number_format($diskon, 0, ',', '.') ?></p>
                <p><strong>Total:</strong> <?= number_format($grand_total, 0, ',', '.') ?></p>
            </div>
        </div>
    </div>
    <div class="no-print mt-3 text-center">
    <button onclick="window.print()" class="btn btn-primary">Print Invoice</button>
    <a href="pembayaran-lihat.php" class="btn btn-secondary ml-2">Kembali</a>
</div>


</body>

</html>