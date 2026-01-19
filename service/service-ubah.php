<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM service WHERE id_service = '$_GET[id_service]'");
$data = mysqli_fetch_array($query);
?>

<?php

if (isset($_POST['proses'])) {
  include '../koneksi.php';

  $id_service = $_GET['id_service'];
  $no_polisi = $_POST['no_polisi'];
  $id_pembawa = $_POST['id_pembawa'];
  $mekanik = $_POST['mekanik'];
  $serviceadvisor = $_POST['serviceadvisor'];
  $no_urut = $_POST['no_urut'];
  $tanggal_service = $_POST['tanggal_service'];
  $KM = $_POST['KM'];
  $kondisi_smh = $_POST['kondisi_smh'];
  $pit_express = $_POST['pit_express'];
  $keluhan_konsumen = $_POST['keluhan_konsumen'];
  $saran_mekanik = $_POST['saran_mekanik'];
  $analisis_serviceadvisor = $_POST['analisis_serviceadvisor'];
  $alasan_keahas = $_POST['alasan_keahas'];
  $waktu_dikerjakan = $_POST['waktu_dikerjakan'];
  $estimasi_selesai = $_POST['estimasi_selesai'];
  $total_harga = $_POST['total_harga'];
  $statuspart_bekas = $_POST['statuspart_bekas'];
  $catatan_lain = $_POST['catatan_lain'];
  $konfirmasi = $_POST['konfirmasi'];

  mysqli_query($conn, "UPDATE service SET no_polisi='$no_polisi', id_pembawa='$id_pembawa', mekanik='$mekanik', serviceadvisor='$serviceadvisor',no_urut='$no_urut',tanggal_service='$tanggal_service',KM='$KM',
  kondisi_smh='$kondisi_smh',pit_express='$pit_express',keluhan_konsumen='$keluhan_konsumen',saran_mekanik='$saran_mekanik',analisis_serviceadvisor='$analisis_serviceadvisor', alasan_keahas='$alasan_keahas',
  waktu_dikerjakan='$waktu_dikerjakan', estimasi_selesai='$estimasi_selesai', total_harga='$total_harga', statuspart_bekas='$statuspart_bekas', catatan_lain='$catatan_lain', konfirmasi='$konfirmasi' where id_service='$id_service'");
  //header("location:service-lihat.php");
  echo "<script>window.location.href = 'service-lihat.php?id_service=" . $id_service . "';</script>";
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Service</title>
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
          <li class="active"><a href="#">Service</a></li>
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
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">UBAH SERVICE</label>
        <hr>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">SERVICE</label>
          <input type="text" class="form-control" name="id_service" value="<?php echo $data['id_service']; ?>" style="display: inline-block; width: calc(100% - 110px);" readonly>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">NO. POLISI</label>
          <select class="form-control" name="no_polisi" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilkendaraan = mysqli_query($conn, "SELECT * FROM kendaraan");
            while ($kendaraan = mysqli_fetch_array($ambilkendaraan)) {
              $selected = ($data['no_polisi'] == $kendaraan['no_polisi']) ? 'selected' : '';
              echo "<option value='$kendaraan[no_polisi]' $selected>$kendaraan[no_polisi]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">PEMBAWA</label>
          <select class="form-control" name="id_pembawa" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpembawa = mysqli_query($conn, "SELECT nama_pembawa from pembawa");
            while ($pembawa = mysqli_fetch_array($ambilpembawa)) {
              $selected = ($data['id_pembawa'] == $pembawa['nama_pembawa']) ? 'selected' : '';
              echo "<option value='$pembawa[id_pembawa]' $selected>$pembawa[nama_pembawa]</option>";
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
          <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">SERVICE ADVISOR</label>
          <select class="form-control" name="serviceadvisor" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>Pilih</option>
            <?php
            include '../koneksi.php';
            $ambilpegawai = mysqli_query($conn, "SELECT nama_pegawai from pegawai where jabatan ='serviceadvisor' ");
            while ($pegawai = mysqli_fetch_array($ambilpegawai)) {
              $selected = ($data['serviceadvisor'] == $pegawai['nama_pegawai']) ? 'selected' : '';
              echo "<option value='$pegawai[id_pegawai]' $selected>$pegawai[nama_pegawai]</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">NO. URUT</label>
          <input type="text" class="form-control" name="no_urut" placeholder="Urutan" value="<?php echo $data['no_urut']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">TANGGAL SERVICE</label>
          <input type="date" class="form-control" name="tanggal_service" value="<?php echo $data['tanggal_service']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KILOMETER</label>
          <input type="number" class="form-control" name="KM" placeholder="xxxx Km" value="<?php echo $data['KM']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KONDISI SMH</label>
          <input type="text" class="form-control" name="kondisi_smh" placeholder="Kondisi SMH" value="<?php echo $data['kondisi_smh']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PIT EXPRESS</label>
          <input type="text" class="form-control" name="pit_express" placeholder="Express" value="<?php echo $data['pit_express']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KELUHAN</label>
          <input type="text" class="form-control" name="keluhan_konsumen" placeholder="Keluhan" value="<?php echo $data['keluhan_konsumen']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">SARAN</label>
          <input type="text" class="form-control" name="saran_mekanik" placeholder="Saran" value="<?php echo $data['saran_mekanik']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ANALISIS</label>
          <input type="text" class="form-control" name="analisis_serviceadvisor" placeholder="Analisis" value="<?php echo $data['analisis_serviceadvisor']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ALASAN KE AHASS</label>
          <input type="text" class="form-control" name="alasan_keahas" placeholder="Alasan" value="<?php echo $data['alasan_keahas']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">WAKTU DIKERJAKAN</label>
          <input type="date" class="form-control" name="waktu_dikerjakan" value="<?php echo $data['waktu_dikerjakan']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">ESTIMASI SELESAI</label>
          <input type="date" class="form-control" name="estimasi_selesai" value="<?php echo $data['estimasi_selesai']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">TOTAL</label>
          <input type="number" class="form-control" name="total_harga" placeholder="Total" value="<?php echo $data['total_harga']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PART BEKAS</label>
          <input type="text" class="form-control" name="statuspart_bekas" placeholder="Part Bekas" value="<?php echo $data['statuspart_bekas']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">CATATAN</label>
          <input type="text" class="form-control" name="catatan_lain" placeholder="Note" value="<?php echo $data['catatan_lain']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KONFIRM</label>
          <input type="text" class="form-control" name="konfirmasi" placeholder="Konfirm" value="<?php echo $data['konfirmasi']; ?>" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <br>
        <div class="tombol" style="text-align: right;">
          <td><input class="btn btn-success" type="submit" name="proses" value="Ubah Service">
            <a class="btn btn-danger" href="service-lihat.php">kembali</a>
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