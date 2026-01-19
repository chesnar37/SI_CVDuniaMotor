<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM pemilik WHERE id_pemilik = '$_GET[id_pemilik]'");
$data = mysqli_fetch_array($query);

?>
<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';
  $id_pemilik = $_GET['id_pemilik'];
  $nama_pemilik = $_POST['nama_pemilik'];
  $alamat_pemilik = $_POST['alamat_pemilik'];
  $no_telppemilik = $_POST['no_telppemilik'];
  $email_pemilik = $_POST['email_pemilik'];
  $sosmed = $_POST['sosmed'];
  $status_member = $_POST['status_member'];

  mysqli_query($conn, "UPDATE pemilik SET nama_pemilik='$nama_pemilik',alamat_pemilik='$alamat_pemilik',no_telppemilik='$no_telppemilik',
  email_pemilik='$email_pemilik',sosmed='$sosmed',status_member='$status_member' WHERE id_pemilik='$id_pemilik'");
  header("location:pemilik-lihat.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Pemilik</title>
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
          <li class="active"><a href="#pemilik" data-toggle="collapse" aria-expanded="false">Pemilik</a></li>
          <li><a href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
          <li><a href="../kendaraan/kendaraan-lihat.php">Kendaraan</a></li>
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
              <li class="nav-item active"><a class="nav-link" href="#pemilik">Pemilik</a></li>
              <li class="nav-item"><a class="nav-link" href="../pembawa/pembawa-lihat.php">Pembawa</a></li>
              <li class="nav-item"><a class="nav-link" href="../kendaraan/kendaraan-lihat.php">Kendaraan</a></li>
              <li class="nav-item"><a class="nav-link" href="../item/item-lihat.php">Item</a></li>
              <li class="nav-item"><a class="nav-link" href="../pegawai/pegawai-lihat.php">Pegawai</a></li>
              <li class="nav-item"><a class="nav-link" href="../service/service-lihat.php">Service</a></li>
              <li class="nav-item"><a class="nav-link" href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
            </ul>
          </div>
        </div>
      </nav>
      <div class="form">
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">UBAH PEMILIK</label>
        <hr>
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PEMILIK</label>
          <input type="text" name="id_pemilik" value="<?php echo $data['id_pemilik'] ?>" class="form-control" style="display: inline-block; width: calc(100% - 110px);" readonly>
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NAMA</label>
          <input type="text" name="nama_pemilik" value="<?php echo $data['nama_pemilik'] ?>" class="form-control" placeholder="Nama Lengkap" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ALAMAT</label>
          <input type="text" name="alamat_pemilik" value="<?php echo $data['alamat_pemilik'] ?>" class="form-control" placeholder="Alamat" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">TELEPON</label>
          <input type="number" name="no_telppemilik" value="<?php echo $data['no_telppemilik'] ?>" class="form-control" placeholder="08xxxx" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">EMAIL</label>
          <input type="text" name="email_pemilik" value="<?php echo $data['email_pemilik'] ?>" class="form-control" placeholder="xxx@gmail.com" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">SOSMED</label>
          <input type="text" name="sosmed" value="<?php echo $data['sosmed'] ?>" class="form-control" placeholder="Sosial Media" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">MEMBER</label>
          <select class="form-control" name="status_member" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
          <option value="" <?php if($data['status_member'] == '') echo 'selected'; ?>>--Pilih--</option>
          <option value="Ya" <?php if($data['status_member'] == 'Ya') echo 'selected'; ?> > Ya </option>
          <option value="Tidak" <?php if($data['status_member'] == 'Tidak') echo 'selected'; ?> > Tidak </option>
       
        </select>
        </div>

        <br>
        <div class="tombol" style="text-align: right;">
          <td><input class="btn btn-success" type="submit" name="proses" value="Ubah Pemilik">
            <a class="btn btn-danger" href="pemilik-lihat.php">kembali</a>
          </td>
        </div>
      </div>

      <script src="../js/jquery.min.js"></script>
      <script src="../js/popper.js"></script>
      <script src="../js/bootstrap.min.js"></script>
      <script src="../js/main.js"></script>
</form>

</html>