<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM pembayaran WHERE invoice = '$_GET[invoice]'");
$data = mysqli_fetch_array($query);
?>

<?php

if (isset($_POST['proses'])) {
  include '../koneksi.php';

  $invoice = $_GET['invoice'];
  $no_polisi = $_POST['no_polisi'];
  $mekanik = $_POST['mekanik'];
  $kasir = $_POST['kasir'];
  $masuk = $_POST['masuk'];
  $keluar = $_POST['keluar'];
  $cetak = $_POST['cetak'];
  $pajak = $_POST['pajak'];
  $KPB = $_POST['KPB'];


  mysqli_query($conn, "UPDATE pembayaran SET no_polisi='$no_polisi', mekanik='$mekanik', kasir='$kasir',
    masuk='$masuk', keluar='$keluar', cetak='$cetak', pajak='$pajak', KPB='$KPB' where invoice='$invoice'");
  header("location:pembayaran-lihat.php");
  echo "<script>window.location.href = 'pembayaran-lihat.php?invoice=" . $invoice . "';</script>";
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
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">UBAH PEMBAYARAN</label>
        <hr>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">INVOICE</label>
          <input type="text" class="form-control" name="invoice" value="<?php echo $data['invoice']; ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">NO. POLISI</label>
          <select class="form-control" name="no_polisi" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpelanggan = mysqli_query($conn, "SELECT * FROM kendaraan");
            while ($pelanggan = mysqli_fetch_array($ambilpelanggan)) {
              $selected = ($data['no_polisi'] == $pelanggan['no_polisi']) ? 'selected' : '';
              echo "<option value='$pelanggan[no_polisi]' $selected>$pelanggan[no_polisi]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">MEKANIK</label>
          <select class="form-control" name="mekanik" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpegawai = mysqli_query($conn, "SELECT nama_pegawai from pegawai where jabatan ='mekanik' ");
            while ($pegawai = mysqli_fetch_array($ambilpegawai)) {
              $selected = ($data['mekanik'] == $pegawai['nama_pegawai']) ? 'selected' : '';
              echo "<option value='$pegawai[id_pegawai]' $selected>$pegawai[nama_pegawai]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">KASIR</label>
          <select class="form-control" name="kasir" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpegawai = mysqli_query($conn, "SELECT nama_pegawai from pegawai where jabatan ='kasir' ");
            while ($pegawai = mysqli_fetch_array($ambilpegawai)) {
              $selected = ($data['kasir'] == $pegawai['nama_pegawai']) ? 'selected' : '';
              echo "<option value='$pegawai[id_pegawai]' $selected>$pegawai[nama_pegawai]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">MASUK</label>
          <input type="date" class="form-control" name="masuk" value="<?php echo $data['masuk']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">KELUAR</label>
          <input type="date" class="form-control" name="keluar" value="<?php echo $data['keluar']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">CETAK</label>
          <input type="date" class="form-control" name="cetak" value="<?php echo $data['cetak']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PAJAK</label>
          <input type="text" class="form-control" name="pajak" placeholder="Pajak" value="<?php echo $data['pajak']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KPB</label>
          <input type="text" class="form-control" name="KPB" placeholder="kpb" value="<?php echo $data['KPB']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <br>
        <div class="tombol" style="text-align: right;">
          <td><input class="btn btn-success" type="submit" name="proses" value="Ubah Pembayaran">
            <a class="btn btn-danger" href="pembayaran-lihat.php">kembali</a>
          </td>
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