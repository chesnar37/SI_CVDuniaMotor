<?php
include '../koneksi.php';

if (isset($_GET['invoice'])) {
    $invoice = $_GET['invoice'];
    $query = mysqli_query($conn, "SELECT p.*, ka.nama_pegawai AS kasir, mk.nama_pegawai AS mekanik
                                   FROM pembayaran p 
                                   JOIN kendaraan k ON p.no_polisi = k.no_polisi 
                                   JOIN pegawai ka ON p.kasir = ka.id_pegawai
                                   JOIN pegawai mk ON p.mekanik = mk.id_pegawai
                                   WHERE invoice = '$invoice'");
    $data = mysqli_fetch_array($query);
    $tanggal = date('d/m/Y', strtotime($data['masuk']));

    if (!$data) {
        die("Data tidak ditemukan.");
    }
} else {
    die("Invoice tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Detail Pembayaran</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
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
          <li><a href="../service/service-lihat.php">Service</a></li>
          <li class="active"><a href="#">Pembayaran</a></li>
                    <li><a href="../index.php" onclick="return confirm('yakin keluar?')">Logout</a></li>
                </ul>
                <div class="footer">
                    <p>CV DuniaMotor &copy;
                        <script>document.write(new Date().getFullYear());</script>
                    </p>    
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
                    <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="nav navbar-nav ml-auto">
                          <li class="nav-item">
                <a class="nav-link" href="../home.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#pemilik">Pemilik</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../pembawa/pembawa-lihat.php">Pembawa</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../kendaraan/kendaraan-lihat.php">Kendaraan</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../item/item-lihat.php">Item</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../pegawai/pegawai-lihat.php">Pegawai</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="../service/service-lihat.php">Service</a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="#">Pembayaran</a>
              </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <h4 class="text-center">DETAIL PEMBAYARAN: <?php echo htmlspecialchars($data['invoice']); ?></h4>
            <hr>
            <a class="btn btn-danger btn-sm mb-3" href="pembayaran-lihat.php">Kembali</a>

            <div class="form-group">
                <label>Invoice</label>
                <input class="form-control" value="<?php echo htmlspecialchars($data['invoice']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input class="form-control" value="<?php echo $tanggal; ?>" readonly>
            </div>

            <div class="form-group">
                <label>Tanggal Keluar</label>
                <input class="form-control" value="<?php echo $tanggal; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label>Cetak</label>
                <input class="form-control" value="<?php echo htmlspecialchars($data['cetak']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>No. Polisi</label>
                <input class="form-control" value="<?php echo htmlspecialchars($data['no_polisi']); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Kasir</label>
                <input class="form-control" value="<?php echo htmlspecialchars($data['kasir']); ?>" readonly>
            </div>

            <div class="form-group">
                <label>Mekanik</label>
                <input class="form-control" value="<?php echo htmlspecialchars($data['mekanik']); ?>" readonly>
            </div>


            <h5 class="text-center mt-4">TABEL DETAIL PEMBAYARAN</h5>
            <a href="pembayarandetail-tambah.php?invoice=<?php echo $invoice; ?>"
                class="btn btn-success mb-2">Tambah</a>
            <a href="pembayarancetak.php?invoice=<?php echo $invoice; ?>"
                class="btn btn-warning mb-2 text-white">Cetak</a>

            <table class="table table-bordered text-center">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Qty</th>
                        <th>Nama Item</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $index = 1;
                    $grand_total = 0;
                    $query_detail = mysqli_query($conn, "SELECT db.noserial, i.nama_item, i.biaya, db.qty, db.jumlah 
                                               FROM detailbayar db 
                                               JOIN item i ON db.noserial = i.noserial 
                                               WHERE db.invoice = '$invoice'");
                    while ($row = mysqli_fetch_array($query_detail)) {
                        $harga_satuan = (int) str_replace('.', '', $row['biaya']);
                        $jumlah = $row['qty'] * $harga_satuan;
                        $grand_total += $jumlah;
                        ?>
                        <tr>
                            <td><?php echo $index++; ?></td>
                            <td><?php echo $row['qty']; ?></td>
                            <td><?php echo $row['nama_item']; ?></td>
                            
                            <td><?php echo number_format($jumlah, 0, ',', '.'); ?></td>
                            <td>
                                <a class="btn btn-primary btn-sm"
                                    href="pembayarandetail-ubah.php?invoice=<?php echo $invoice; ?>&noserial=<?php echo $row['noserial']; ?>">Ubah</a>
                                |
                                <a class="btn btn-danger btn-sm"
                                    href="pembayarandetail-hapus.php?invoice=<?php echo $invoice; ?>&noserial=<?php echo $row['noserial']; ?>"
                                    onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="4"><strong>JUMLAH</strong></td>
                        <td colspan="2"><strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
    <script src="../js/main.js"></script>
</body>

</html>