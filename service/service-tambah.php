<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';



  $id_service = $_POST['id_service'];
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

  // Memasukkan data ke dalam tabel nota
 mysqli_query($conn, "INSERT INTO service (
    id_service, no_polisi, id_pembawa, mekanik, serviceadvisor, no_urut, tanggal_service,
    KM, kondisi_smh, pit_express, keluhan_konsumen, saran_mekanik, analisis_serviceadvisor,
    alasan_keahas, waktu_dikerjakan, estimasi_selesai, total_harga, statuspart_bekas,
    catatan_lain, konfirmasi
) VALUES (
    '$id_service', '$no_polisi', '$id_pembawa', '$mekanik', '$serviceadvisor', '$no_urut', '$tanggal_service',
    '$KM', '$kondisi_smh', '$pit_express', '$keluhan_konsumen', '$saran_mekanik', '$analisis_serviceadvisor',
    '$alasan_keahas', '$waktu_dikerjakan', '$estimasi_selesai', '$total_harga', '$statuspart_bekas',
    '$catatan_lain', '$konfirmasi'
)");
  // header("location:nota-lihat.php");
  // Gunakan nilai $kodenota untuk keperluan selanjutnya
  echo "<script>window.location.href = 'servicedetail-lihat.php?id_service=" . $id_service . "';</script>";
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
        <label for="tambahNota" class="form-label" style="display: flex; flex-direction: column; align-items: center; text-align: center; font-size: large;">TAMBAH SERVICE</label>
        <hr>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">SERVICE</label>
          <input type="text" name="id_service" class="form-control" placeholder="Id Service" style="display: inline-block; width: calc(100% - 110px);">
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
  <label for="exampleDataList" class="form-label" style="display: inline-block; width: 100px;">PEMBAWA</label>
  <select class="form-control" name="id_pembawa" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
    <option selected disabled>---Pilih----</option>
    <?php
    include '../koneksi.php';
    $query = mysqli_query($conn, "SELECT id_pembawa, nama_pembawa FROM pembawa");
    while ($data = mysqli_fetch_array($query)) {
    ?>
      <option value="<?php echo $data['id_pembawa']; ?>">
        <?php echo $data['nama_pembawa']; ?></option>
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
          <select class="form-control" name="serviceadvisor" aria-label="Default select example" style="display: inline-block; width: calc(100% - 110px);">
            <option selected disabled>---Pilih----</option>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT id_pegawai, nama_pegawai 
            from pegawai
            where jabatan = 'serviceadvisor'");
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
          <label class="form-label" style="display: inline-block; width: 100px;">NO. URUT</label>
          <input type="number" name="no_urut" class="form-control" placeholder="Urutan" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">TANGGAL SERVICE</label>
          <input type="date" name="tanggal_service" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">Kilometer</label>
          <input type="number" name="KM" class="form-control" placeholder="xxxKm" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KONDISI SMH</label>
          <input type="text" name="kondisi_smh" class="form-control" placeholder="Kondisi" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PIT EXPRESS</label>
          <input type="text" name="pit_express" class="form-control" placeholder="Express" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KELUHAN</label>
          <input type="text" name="keluhan_konsumen" class="form-control" placeholder="Keluhan" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">SARAN</label>
          <input type="text" name="saran_mekanik" class="form-control" placeholder="Saran Mekanik" style="display: inline-block; width: calc(100% - 110px);">
        </div>
        
        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ANALISIS</label>
          <input type="text" name="analisis_serviceadvisor" class="form-control" placeholder="Analisis" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">ALASAN</label>
          <input type="text" name="alasan_keahas" class="form-control" placeholder="Alasan Ke Ahass" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">WAKTU DIKERJAKAN</label>
          <input type="date" name="waktu_dikerjakan" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">ESTIMASI SELESAI</label>
          <input type="date" name="estimasi_selesai" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

         <div class="form-element">
          <label for="tanggal" class="form-label" style="display: inline-block; width: 100px;">TOTAL HARGA</label>
          <input type="date" name="total_harga" class="form-control" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">PART BEKAS</label>
          <input type="text" name="statuspart_bekas" class="form-control" placeholder="Analisis" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">CATATAN</label>
          <input type="text" name="catatan_lain" class="form-control" placeholder="CATATAN LAIN" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <div class="form-element">
          <label class="form-label" style="display: inline-block; width: 100px;">KONFIRMASI</label>
          <input type="text" name="konfirmasi" class="form-control" placeholder="KONFIRMASI" style="display: inline-block; width: calc(100% - 110px);">
        </div>

        <br>
        <div class="tombol" style="text-align: right;">
          <button type="submit" name="proses" class="btn btn-success">Tambah</button>
          <a href="service-lihat.php" class="btn btn-danger">Batal</a>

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