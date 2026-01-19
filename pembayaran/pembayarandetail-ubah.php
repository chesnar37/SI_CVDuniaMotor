<?php
include '../koneksi.php';

// Proses simpan perubahan
if (isset($_POST['proses'])) {
    $invoice = $_GET['invoice'];
    $noserial = $_GET['noserial'];
    $qty = $_POST['qty'];
    $jumlah = $_POST['jumlah'];

    $queryUpdate = "UPDATE detailbayar SET qty='$qty', jumlah='$jumlah' WHERE invoice='$invoice' AND noserial='$noserial' LIMIT 1";
    $result = mysqli_query($conn, $queryUpdate);

    if ($result) {
        header("Location: pembayarandetail-lihat.php?invoice=$invoice");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}

// Ambil data untuk ditampilkan di form
if (isset($_GET['invoice']) && isset($_GET['noserial'])) {
    $invoice = $_GET['invoice'];
    $noserial = $_GET['noserial'];

    $q_header = mysqli_query($conn, "SELECT p.*, k.no_polisi FROM pembayaran p JOIN kendaraan k ON p.no_polisi = k.no_polisi WHERE p.invoice = '$invoice'");
    $header = mysqli_fetch_array($q_header);

    $q_detail = mysqli_query($conn, "SELECT db.*, i.nama_item, i.biaya 
                                     FROM detailbayar db 
                                     JOIN item i ON db.noserial = i.noserial 
                                     WHERE db.invoice = '$invoice' AND db.noserial = '$noserial'");
    $data = mysqli_fetch_array($q_detail);
} else {
    die("Invoice dan Serial tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">
<head>
  <title>Ubah Detail Pembayaran</title>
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
          <button type="button" id="sidebarCollapse" class="btn btn-primary"><i class="fa fa-bars"></i></button>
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

      <div class="form">
        <label class="form-label text-center font-weight-bold">UBAH DETAIL PEMBAYARAN: <?= htmlspecialchars($header['invoice']); ?></label>
        <hr>
        <div class="form-element">
          <label class="form-label" style="width: 100px;">Invoice</label>
          <input type="text" class="form-control" value="<?= $header['invoice']; ?>" readonly style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <div class="form-element">
          <label class="form-label" style="width: 100px;">No Polisi</label>
          <input type="text" class="form-control" value="<?= $header['no_polisi']; ?>" readonly style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <label class="form-label mt-4 text-center">UBAH ITEM</label>
        <hr>
        <div class="form-element">
          <label class="form-label" style="width: 100px;">Nama Item</label>
          <input type="text" class="form-control" value="<?= $data['nama_item']; ?>" readonly style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <div class="form-element">
          <label class="form-label" style="width: 100px;">Qty</label>
          <input type="number" name="qty" class="form-control" value="<?= $data['qty']; ?>" style="display: inline-block; width: calc(100% - 110px);" oninput="hitungTotal()">
        </div>
        <div class="form-element">
          <label class="form-label" style="width: 100px;">Jumlah</label>
          <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" readonly style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="text-right mt-3">
          <button type="submit" name="proses" class="btn btn-success">Simpan</button>
          <a href="pembayarandetail-lihat.php?invoice=<?= $header['invoice']; ?>" class="btn btn-danger">Kembali</a>
        </div>
      </div>
    </div>
  </div>
</form>

<script src="../js/jquery.min.js"></script>
<script src="../js/popper.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script>
<script>
  function hitungTotal() {
    let qty = document.querySelector("input[name='qty']").value;
    let harga = <?= (int)str_replace('.', '', $data['biaya']) ?>;
    document.querySelector("input[name='jumlah']").value = qty * harga;
  }
</script>
</body>
</html>
