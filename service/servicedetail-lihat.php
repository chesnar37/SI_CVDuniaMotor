<?php
include '../koneksi.php';

if (isset($_GET['id_service'])) {
    $id_service = $_GET['id_service'];
    $query = mysqli_query($conn, "SELECT s.*, k.tipe, k.no_polisi, p.nama_pembawa, m.nama_pegawai as nama_mekanik, sa.nama_pegawai as nama_sa
        FROM service s 
        JOIN kendaraan k ON s.no_polisi = k.no_polisi 
        JOIN pembawa p ON s.id_pembawa = p.id_pembawa 
        LEFT JOIN pegawai m ON s.mekanik = m.id_pegawai
        LEFT JOIN pegawai sa ON s.serviceadvisor = sa.id_pegawai
        WHERE s.id_service = '$id_service'");
    $data = mysqli_fetch_array($query);
    $tanggal = date('d/m/Y', strtotime($data['tanggal_service']));
} else {
    die("ID service tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>detailservice-lihat</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <form action="" method="post">
        <div class="wrapper d-flex align-items-stretch">
            <nav id="sidebar">
                <div class="p-4 pt-5">
                      <a href="../home.php" class="img logo mb-5" style="background-image: url(../images/ammar.png);"></a>
                    <ul class="list-unstyled components mb-5">
                      <li><a href="../home.php">Home</a></li>
          <li><a href="../pemilik/pemilik-lihat.php">Pemilik</a></li>
          <li><a href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
          <li><a href="../kendaraan/kendaraan-lihat.php">Kendaraan</a></li>
          <li><a href="../item/item-lihat.php">Item</a></li>
          <li><a href="../pegawai/pegawai-lihat.php">Pegawai</a></li>
          <li class="active"><a href="#">Service</a></li>
          <li><a href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
                        <li><a href="../index.php" onclick="return confirm('yakin keluar?')">Logout</a></li>
                    </ul>
                    <div class="footer">
                        <p>CV DuniaMotor &copy;
                            <script>document.write(new Date().getFullYear());</script>
                        </p>
                    </div>
                </div>
            </nav>

            <div id="content" class="p-4 p-md-5">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <button type="button" id="sidebarCollapse" class="btn btn-primary">
                            <i class="fa fa-bars"></i>
                            <span class="sr-only">Toggle Menu</span>
                        </button>
                        <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button"
                            data-toggle="collapse" data-target="#navbarSupportedContent"
                            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-bars"></i>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="nav navbar-nav ml-auto">
                               <li class="nav-item"><a class="nav-link" href="../home.php">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#pemilik">Pemilik</a></li>
                            <li class="nav-item"><a class="nav-link" href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
                            <li class="nav-item"><a class="nav-link" href="../kendaraan/kendaraan-lihat.php">Kendaraan</a></li>
                            <li class="nav-item"><a class="nav-link" href="../item/item-lihat.php">Item</a></li>
                            <li class="nav-item"><a class="nav-link" href="../pegawai/pegawai-lihat.php">Pegawai</a></li>
                            <li class="nav-item active"><a class="nav-link" href="#">Service</a></li>
                            <li class="nav-item"><a class="nav-link" href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
                               
                            </ul>
                        </div>
                    </div>
                </nav>

                <div class="form">
                    <label class="form-label"
                        style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">DETAIL
                        SERVICE: <?= htmlspecialchars($data['id_service']); ?></label>
                    <hr>
                    <a class="btn btn-danger btn-sm" href="service-lihat.php">Kembali</a>

                    <div class="form-element">
                        <label class="form-label">ID SERVICE</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['id_service']); ?>" readonly>
                    </div>
                    <div class="form-element">
                        <label class="form-label">TIPE</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['tipe']); ?>" readonly>
                    </div>
                    <div class="form-element">
                        <label class="form-label">MEKANIK</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['nama_mekanik']); ?>" readonly>
                    </div>
                    <div class="form-element">
                        <label class="form-label">SERVICE ADVISOR</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['nama_sa']); ?>" readonly>
                    </div>
                   
                    <div class="form-element">
                        <label class="form-label">KELUHAN KONSUMEN</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['keluhan_konsumen']); ?>"
                            readonly>
                    </div>
                    <div class="form-element">
                        <label class="form-label">SARAN MEKANIK</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['saran_mekanik']); ?>" readonly>
                    </div>
                    <div class="form-element">
                        <label class="form-label">ANALISIS SA</label>
                        <input class="form-control" value="<?= htmlspecialchars($data['analisis_serviceadvisor']); ?>"
                            readonly>
                    </div>
                   

                <h5 class="text-center mt-4">TABEL DETAIL SERVICE</h5>
            <a href="servicedetail-tambah.php?id_service=<?php echo $id_service; ?>"
                class="btn btn-success mb-2">Tambah</a>
            <a href="servicecetak.php?id_service=<?php echo $id_service; ?>"
                class="btn btn-warning mb-2 text-white">Cetak</a>

            <table class="table table-bordered text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Id Service</th>
                        <th>Serial</th>
                        <th>Nama Item</th>
                        <th>QTY</th>
                        <th>Estimasi Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php
                        $index = 1;
                        $grand_total = 0;
                        $query_detail = mysqli_query($conn, "SELECT ds.noserial, ds.id_service, i.nama_item, i.biaya, ds.qty, ds.estimasi_biaya 
                        FROM detailservice ds 
                        JOIN item i ON ds.noserial = i.noserial 
                        WHERE ds.id_service = '$id_service'");
                        while ($row = mysqli_fetch_array($query_detail)) {
                            $harga_satuan = (int) str_replace('.', '', $row['biaya']); // jika 'biaya' berupa string seperti "27.000"
                            $jumlah = $row['qty'] * $harga_satuan;
                            $grand_total += $jumlah;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id_service']) ?></td>
                                <td><?= htmlspecialchars($row['noserial']) ?></td>
                                <td><?= htmlspecialchars($row['nama_item']) ?></td>
                                <td><?= $row['qty'] ?></td>
                                <td><?php echo number_format($jumlah, 0, ',', '.'); ?></td>

                                <td>
                                    <a class="btn btn-primary btn-sm"
                                        href="servicedetail-ubah.php?id_service=<?= $id_service ?>&noserial=<?= $row['noserial'] ?>">Ubah</a>
                                    |
                                    <a class="btn btn-danger btn-sm"
                                        href="servicedetail-hapus.php?id_service=<?= $id_service ?>&noserial=<?= $row['noserial'] ?>"
                                        onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td colspan="5"><strong>ESTIMASI HARGA</strong></td>
                            <td colspan="2"><strong>Rp <?= number_format($grand_total, 0, ',', '.') ?></strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </form>

    <script src="../js/jquery.min.js"></script>
    <script src="../js/popper.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>