<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';

  $invoice = $_POST['invoice'];
  $no_polisi = $_POST['no_polisi'];
  $mekanik = $_POST['mekanik'];
  $kasir = $_POST['kasir'];
  $masuk = $_POST['masuk'];
  $keluar = $_POST['keluar'];
  $cetak = $_POST['cetak'];
  $pajak = $_POST['pajak'];
  $KPB = $_POST['KPB'];

  // Memasukkan data ke dalam tabel nota
  mysqli_query($conn, "INSERT INTO pembayaran VALUES ('$invoice', '$no_polisi', '$mekanik', '$kasir', '$masuk','$keluar', '$cetak', '$pajak', NULL, NULL ,'$KPB')");
  // header("location:pembayaran-lihat.php");
  // Gunakan nilai $kodenota untuk keperluan selanjutnya
  echo "<script>window.location.href = 'pembayarandetail-lihat.php?invoice=" . $invoice . "';</script>";
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Pembayaran</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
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

    <!-- Page Content  -->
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
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">TAMBAH NOTA</label>
        <hr>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">INVOICE</label>
          <input type="text" name="invoice" class="form-control" placeholder="Invoice" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">NO. POLISI</label>
          <select class="form-control" name="no_polisi" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>---Pilih----</option>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT * FROM kendaraan");
            while ($data = mysqli_fetch_array($query)) {
            ?>
              <option value="<?php echo $data['no_polisi']; ?>">
                <?php echo $data['no_polisi']; ?></option>
            <?php
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">MEKANIK</label>
          <select class="form-control" name="mekanik" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>---Pilih----</option>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT id_pegawai, nama_pegawai 
            from pegawai
            where jabatan = 'mekanik'");
            while ($data = mysqli_fetch_array($query)) {
            ?>
              <option value="<?php echo $data['id_pegawai']; ?>">
                <?php echo $data['nama_pegawai']; ?></option>
            <?php
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">SERVICE ADVISOR</label>
          <select class="form-control" name="kasir" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>---Pilih----</option>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT id_pegawai, nama_pegawai 
            from pegawai
            where jabatan = 'kasir'");
            while ($data = mysqli_fetch_array($query)) {
            ?>
              <option value="<?php echo $data['id_pegawai']; ?>">
                <?php echo $data['nama_pegawai']; ?></option>
            <?php
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">MASUK</label>
          <input type="date" name="masuk" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">KELUAR</label>
          <input type="date" name="keluar" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">CETAK</label>
          <input type="date" name="cetak" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PAJAK</label>
          <input type="number" name="pajak" class="form-control" placeholder="Pajak" style="display: inline-block; width: calc(100% - 110px);">
        </div>


        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KPB</label>
          <input type="number" name="KPB" class="form-control" placeholder="kpb" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <br>
        <div class="tombol" style="text-align: right;">
          <button type="submit" name="proses" class="btn btn-success">Tambah</button>
          <a href="pembayaran-lihat.php" class="btn btn-danger">Batal</a>

        </div>

      </div>

    </div>
  </div>

  <script src="../js/jquery.min.js"></script>
  <script src="../js/popper.js"></script>
  <script src="../js/bootstrap.min.js"></script>
  <script src="../js/main.js"></script>
</form>

</html>