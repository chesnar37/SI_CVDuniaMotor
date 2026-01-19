<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM kendaraan WHERE no_polisi = '$_GET[no_polisi]'");
$data = mysqli_fetch_array($query);

?>
<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';
  $no_polisi = $_GET['no_polisi'];
  $id_pemilik = $_POST['id_pemilik'];
  $tipe = $_POST['tipe'];
  $merk = $_POST['merk'];
  $no_mesin = $_POST['no_mesin'];
  $no_rangka = $_POST['no_rangka'];
  $tahun = $_POST['tahun'];
  $status_asaldealer = $_POST['status_asaldealer'];

  mysqli_query($conn, "UPDATE kendaraan SET id_pemilik='$id_pemilik',tipe='$tipe',merk='$merk',no_mesin='$no_mesin',
  no_rangka='$no_rangka',tahun='$tahun',status_asaldealer='$status_asaldealer' WHERE no_polisi='$no_polisi'");
  header("location:kendaraan-lihat.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Kendaraan</title>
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
            Mbd &copy;<script>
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
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">UBAH KENDARAAN</label>
        <hr>
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NO. POLISI</label>
          <input type="text" name="no_polisi" value="<?php echo $data['no_polisi'] ?>" class="form-control" style="display: inline-block; width: calc(100% - 110px);" readonly>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">PEMILIK</label>
          <select class="form-control" name="id_pemilik" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpemilik = mysqli_query($conn, "SELECT * FROM pemilik");
            while ($pemilik = mysqli_fetch_array($ambilpemilik)) {
              $selected = ($data['id_pemilik'] == $pemilik['id_pemilik']) ? 'selected' : '';
              echo "<option value='$pemilik[id_pemilik]' $selected>$pemilik[nama_pemilik]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">TIPE</label>
          <input type="text" name="tipe" value="<?php echo $data['tipe'] ?>" class="form-control" placeholder="Tipe" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">MERK</label>
          <input type="text" name="merk" value="<?php echo $data['merk'] ?>" class="form-control" placeholder="Merk" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NO. MESIN</label>
          <input type="text" name="no_mesin" value="<?php echo $data['no_mesin'] ?>" class="form-control" placeholder="No. Mesin" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NO. RANGKA</label>
          <input type="text" name="no_rangka" value="<?php echo $data['no_rangka'] ?>" class="form-control" placeholder="No. Rangka" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">TAHUN</label>
          <input type="text" name="tahun" value="<?php echo $data['tahun'] ?>" class="form-control" placeholder="Tahun" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ASAL DEALER</label>
          <input type="text" name="status_asaldealer" value="<?php echo $data['status_asaldealer'] ?>" class="form-control" placeholder="Asal Dealer" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <br>
        <div class="tombol" style="text-align: right;">
          <td><input class="btn btn-success" type="submit" name="proses" value="Ubah Kendaraan">
            <a class="btn btn-danger" href="kendaraan-lihat.php">kembali</a>
          </td>
        </div>
      </div>

      <script src="../js/jquery.min.js"></script>
      <script src="../js/popper.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="../js/main.js"></script>
</form>

</html>