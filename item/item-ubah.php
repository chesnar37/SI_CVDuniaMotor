<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM item WHERE noserial = '$_GET[noserial]'");
$data = mysqli_fetch_array($query);

?>
<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';
  $noserial = $_GET['noserial'];
  $nama_item = $_POST['nama_item'];
  $jenis = $_POST['jenis'];
  $biaya = $_POST['biaya'];
  $diskon = $_POST['diskon'];

  mysqli_query($conn, "UPDATE item SET nama_item='$nama_item',jenis='$jenis',biaya='$biaya',diskon='$diskon' WHERE noserial='$noserial'");
  header("location:item-lihat.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Item</title>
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
          <li>
	            <a href="../home.php">Home</a>
	          </li>
            <li>
              <a href="../pemilik/pemilik-lihat.php">Pemilik</a>
	          </li>
            <li>
              <a href="../pembawa/pembawa-lihat.php">Pembawa</a>
	          </li>
            <li>
              <a href="../kendaraan/kendaraan-lihat.php">Kendaraan</a>
	          </li>
            <li class="active">
	              <a href="#item" data-toggle="collapse" aria-expanded="false">Item</a>
	          </li>
            <li>
              <a href="../pegawai/pegawai-lihat.php">Pegawai</a>
	          </li>
            <li>
              <a href="../service/service-lihat.php">Service</a>
	          </li>
            <li>
              <a href="../pembayaran/pembayaran-lihat.php">Pembayaran</a>
	          </li>
          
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
                    <a class="nav-link" href="../pemilik/pemilik-lihat.php">Pemilik</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../pembawa/pembawa-lihat.php">Pembawa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../kendaraan/kendaraan-lihat.php">Kendaraan</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="#item">Item</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../pegawai/pegawai-lihat.php">Pegawai</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../service/service-lihat.php">Service</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../pembayaran/pembayaran-lihat.php">Pembayaran</a>
                </li>
              
            </ul>
          </div>
        </div>
      </nav>
      <div class="form">
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">UBAH ITEM</label>
        <hr>
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">SERIAL</label>
          <input type="text" name="noserial" value="<?php echo $data['noserial'] ?>" class="form-control" style="display: inline-block; width: calc(100% - 110px);" readonly>
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NAMA</label>
          <input type="text" name="nama_item" value="<?php echo $data['nama_item'] ?>" class="form-control" placeholder="Nama Produk/Jasa" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">JENIS</label>
          <select class="form-control" name="jenis" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
          <option value="" <?php if($data['jenis'] == '') echo 'selected'; ?>>--Pilih--</option>
          <option value="Produk" <?php if($data['jenis'] == 'Produk') echo 'selected'; ?> > Produk </option>
          <option value="Jasa" <?php if($data['jenis'] == 'Jasa') echo 'selected'; ?> > Jasa </option>
        </select>
        </div>
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">BIAYA</label>
          <input type="number" name="biaya" value="<?php echo $data['biaya'] ?>" class="form-control" placeholder="Biaya" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">DISKON</label>
          <input type="text" name="diskon" value="<?php echo $data['diskon'] ?>" class="form-control" placeholder="Diskon" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        <br>
        <div class="tombol" style="text-align: right;">
          <td><input class="btn btn-success" type="submit" name="proses" value="Ubah Item">
            <a class="btn btn-danger" href="item-lihat.php">kembali</a>
          </td>
        </div>
      </div>

      <script src="../js/jquery.min.js"></script>
      <script src="../js/popper.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="../js/main.js"></script>
</form>

</html>