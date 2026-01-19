<!doctype html>
<html lang="en">

<head>
  <title>Home</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="wrapper d-flex align-items-stretch">
    <nav id="sidebar">
      <div class="p-4 pt-5">
        <a href="#" class="img logo mb-5" style="background-image: url(images/ammar.png);"></a>
        <ul class="list-unstyled components mb-5">
          <li class="active">
            <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false">Home</a>
          </li>
          <li>
            <a href="pemilik/pemilik-lihat.php">Pemilik</a>
          </li>
          <li>
            <a href="pembawa/pembawa-lihat.php">Pembawa</a>
          </li>
          <li>
            <a href="kendaraan/kendaraan-lihat.php">Kendaraan</a>
          </li>
          <li>
            <a href="item/item-lihat.php">Item</a>
          </li>
          <li>
            <a href="pegawai/pegawai-lihat.php">Pegawai</a>
          </li>
          <li>
            <a href="service/service-lihat.php">Service</a>
          </li>
          <li>
            <a href="pembayaran/pembayaran-lihat.php">Pembayaran</a>
          </li>
          
          
          <li>
            <a href="index.php">Logout</a>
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
              <li class="nav-item active">
                <a class="nav-link" href="#">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="pemilik/pemilik-lihat.php">Pemilik</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="pembawa/pembawa-lihat.php">Pembawa</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="kendaraan/kendaraan-lihat.php">Kendaraan</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="service/service-lihat.php">Service</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="pembayaran/pembayaran-lihat.php">Pembayaran</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="pegawai/pegawai-lihat.php">Pegawai</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="item/item-lihat.php">Item</a>
              </li>
 
            </ul>
          </div>
        </div>
      </nav>

      <h2 class="mb-4">Home</h2>
      
      <div class="row">
        
        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Pelanggan</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS id_pembawa FROM pembawa";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['id_pembawa'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-regular fa-user"></i>
              </div>
            </div>
          </div>
        </div>

         <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Kendaraan</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS no_polisi FROM kendaraan";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['no_polisi'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-solid fa-motorcycle"></i>
              </div>
            </div>
          </div>
        </div>

         <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Service</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS id_service FROM service";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['id_service'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Item</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS noserial FROM item";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['noserial'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-solid fa-tools"></i>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Pembayaran</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS invoice FROM pembayaran";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['invoice'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
            </div>
          </div>
        </div>

         <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h5 class="card-title">Jumlah Pegawai</h5>
                <p class="card-text" style="font-size: 2rem;">
                  <?php
                  include 'koneksi.php';
                  $query = "SELECT COUNT(*) AS id_pegawai FROM pegawai";
                  $result = mysqli_query($conn, $query);
                  $row = mysqli_fetch_assoc($result);
                  echo $row['id_pegawai'];
                  ?>
                </p>
              </div>
              <div style="font-size: 4rem; color:#333;">
                <i class="fa-solid fa-user"></i>
              </div>
            </div>
          </div>
        </div>
        
      </div>

    </div>
  </div>

  <script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
</body>

</html>
