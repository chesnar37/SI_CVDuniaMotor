<?php
include '../koneksi.php';

// Periksa apakah 'nota_no' ada di URL
if (isset($_GET['no_polisi'])) {
    $no_polisi = $_GET['no_polisi'];
    $query = mysqli_query($conn, "SELECT k.no_polisi, p.nama_pemilik, k.tipe, k.merk, k.no_mesin, k.no_rangka, k.tahun, k.status_asaldealer
        FROM kendaraan k
        INNER JOIN pemilik p ON k.id_pemilik = p.id_pemilik
        WHERE k.no_polisi = '$no_polisi'");
    $data = mysqli_fetch_array($query);

    // Mengubah format tanggal ke dd/mm/yyyy
    // $tanggal = date('d/m/Y', strtotime($data['tanggal']));

    // Periksa apakah query SQL berhasil mengambil data
//     if ($data) {
//         // Lanjutkan dengan proses normal jika data ada
//     } else {
//         // Tangani kasus di mana data tidak ditemukan
//         die("Nota tidak ditemukan.");
//     }
// } else {
//     // Tangani kasus di mana 'nota_no' tidak ada di URL
//     die("Nota nomor tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Kendaraan-Detail</title>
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
                    <a href="../home.php" class="img logo rounded-circle mb-5" style="background-image: url(../images/ammar.ppg);"></a>
                    <ul class="list-unstyled components mb-5">
                       <li><a href="../home.php">Home</a></li>
          <li><a href="../pemilik/pemilik-lihat.php">Pemilik</a>
          <li><a href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
          <li class="active"><a href="#kendaraan" data-toggle="collapse" aria-expanded="false">Kendaraan</a></li>
          <li><a href="../item/item-lihat.php">Item</a></li>
          <li><a href="../pegawai/pegawai-lihat.php">Pegawai</a></li>
          <li><a href="../service/service-lihat.php">Service</a></li>
          <li><a href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
                        <li>
                        <a href="../index.php" onclick="return confirm('yakin keluar?')">Logout</a>
                        </li>
                    </ul>
                    <div class="footer">
                    <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    CV DuniaMotor &copy;<script>
                    document.write(new Date().getFullYear());
                    </script> <br>  <i class="icon-heart" aria-hidden="true"></i>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div id="content" class="p-4 p-md-5">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <button type="button" id="sidebarCollapse" class="btn btn-primary">
                            <i class="fa fa-bars"></i>
                            <span class="sr-only">Toggle Menu</span>
                        </button>
                        <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-bars"></i>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="nav navbar-nav ml-auto">
                              <li class="nav-item"><a class="nav-link" href="../home.php">Home</a></li>             
              <li class="nav-item"><a class="nav-link" href="../pemilik/pemilik-lihat.php">Pemilik</a></li>
              <li class="nav-item"><a class="nav-link" href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
              <li class="nav-item active"><a class="nav-link" href="#kendaraan">Kendaraan</a></li>
              <li class="nav-item"><a class="nav-link" href="../item/item-lihat.php">Item</a></li>
              <li class="nav-item"><a class="nav-link" href="../pegawai/pegawai-lihat.php">Pegawai</a></li>
              <li class="nav-item"><a class="nav-link" href="../service/service-lihat.php">Service</a></li>
              <li class="nav-item"><a class="nav-link" href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <div class="form">
                    <label class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">DETAIL KENDARAAN: <?php echo htmlspecialchars($data['no_polisi']); ?></label>
                    <hr>
                    <a class="btn btn-danger btn-sm" href="kendaraan-lihat.php">Kembali</a>
                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">NO. POLISI</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['no_polisi']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">PEMILIK</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['nama_pemilik']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">TIPE</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['tipe']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">MERK</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['merk']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">NO. MESIN</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['no_mesin']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">NO. RANGKA</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['no_rangka']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">TAHUN</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['tahun']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <div class="form-element">
                        <label class="form-label" style="display: inline-block; width: 100px;">ASAL DEALER</label>
                        <input class="form-control" value="<?php echo htmlspecialchars($data['status_asaldealer']); ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>
                </div>

                <br>
<!--
                <label class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">TABEL DETAIL NOTA</label>
                <hr>
                <div class="mb-3">
                    <a type="button" class="btn btn-success" href="notadetail-tambah.php?nota_no=<?php echo htmlspecialchars($data['nota_no']); ?>">Tambah</a>
                    <a type="button" class="btn btn-warning" href="notacetak.php?nota_no=<?php echo htmlspecialchars($data['nota_no']); ?>" style="color:white;">Cetak</a>
                </div>
                <table width='100%' border=1 style="text-align: center;">
                    <tr class="table-primary" style="color: black; text-align: center;">
                        <th>No</th>
                        <th>Banyaknya</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>

                    <?php
                    include '../koneksi.php';

                    $index = 1;
                    $query = mysqli_query($conn, "SELECT B.no_barang, B.nama_barang, B.harga_satuan, DB.banyaknya, N.nota_no, DB.jumlah
                                              FROM nota N
                                              JOIN detailbarang DB ON N.nota_no = DB.nota_no
                                              JOIN barang B ON DB.no_barang = B.no_barang
                                              WHERE N.nota_no = '$nota_no'");

                    $jumlah_rp = 0; // Inisialisasi grand total

                    while ($data_barang = mysqli_fetch_array($query)) {
                        $jumlah = $data_barang['harga_satuan'] * $data_barang['banyaknya'];
                        $jumlah_rp += $jumlah;

                        $updateFakturQuery = "UPDATE nota SET jumlah_rp = '$jumlah_rp' WHERE nota_no = '$nota_no'";
                        mysqli_query($conn, $updateFakturQuery);
                    ?>

                        <tr>
                            <td><?php echo htmlspecialchars($index++); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['banyaknya']); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['nama_barang']); ?></td>
                            <td><?php echo htmlspecialchars($data_barang['harga_satuan']); ?></td>
                            <td><?php echo htmlspecialchars($jumlah); ?></td>
                            <td>
                                <a class="btn btn-primary btn-sm" type="button" href="notadetail-ubah.php?nota_no=<?php echo htmlspecialchars($data_barang['nota_no']); ?>&no_barang=<?php echo htmlspecialchars($data_barang['no_barang']); ?>">Ubah</a> |
                                <a class="btn btn-danger btn-sm" type="button" href="notadetail-hapus.php?nota_no=<?php echo htmlspecialchars($data_barang['nota_no']);
                                                                                                                    ?>&no_barang=<?php echo htmlspecialchars($data_barang['no_barang']); ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>

                    <?php } ?>
                    <tr>
                        <td colspan="4" style="text-align: center;"> <strong> TOTAL HARGA </strong> </td>
                        <td><?php echo htmlspecialchars($jumlah_rp); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </form> -->

    <script src="../js/jquery.min.js"></script>
    <script src="../js/popper.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>
