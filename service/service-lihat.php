<!doctype html>
<html lang="en">

<head>
  <title>Service</title>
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
          <li class="active"><a href="#">Service</a></li>
          <li><a href="../pembayaran/pembayaran-lihat.php">Pembayaran</a></li>
          
          
          <li><a href="../index.php" onclick="return confirm('yakin keluar?')">Logout</a></li>
        </ul>
        <div class="footer">
          <p>CV DuniaMotor &copy;<script>document.write(new Date().getFullYear());</script></p>
        </div>
      </div>
    </nav>

    <div id="content" class="p-4 p-md-5">
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
          <button type="button" id="sidebarCollapse" class="btn btn-primary">
            <i class="fa fa-bars"></i><span class="sr-only">Toggle Menu</span>
          </button>
          <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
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

      <div style="text-align: end; margin-top:-25px;">
        <a href="service-tambah.php" class="btn btn-warning">+ TAMBAHKAN</a>
      </div>

      <div class="rectangle" style="width: 100%; margin-top: 5px;">
        <table id="example" class="table table-striped table-bordered" style="width:100%; text-align: center;">
          <thead class="table-primary">
            <tr>
              <th>SERVICE</th>
              <th>NO. POLISI</th>
              <th>PEMBAWA</th>
              <th>MEKANIK</th>
              <th>ADVISOR</th>
              <th>NO. URUT</th>
              <th>TANGGAL</th>
              <th>KM</th>
              <th>KELUHAN</th>
              <th>SARAN MEKANIK</th>
              <th>WKT DIKERJAKAN</th>
              <th>ESTIMASI SELESAI</th>
              <th>TOTAL HARGA</th>
              <th>AKSI</th>
              <th>KETERANGAN</th>
            </tr>
          </thead>
          <tbody>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT s.id_service, s.no_polisi, pe.nama_pembawa AS pembawa, 
                      pg.nama_pegawai AS mekanik, pa.nama_pegawai AS sa, s.no_urut, s.tanggal_service,
                      s.KM, s.keluhan_konsumen, s.saran_mekanik, 
                      s.waktu_dikerjakan, s.estimasi_selesai
                      FROM service s
                      JOIN pembawa pe ON s.id_pembawa = pe.id_pembawa
                      JOIN pegawai pg ON s.mekanik = pg.id_pegawai
                      JOIN pegawai pa ON s.serviceadvisor = pa.id_pegawai");

            while ($data = mysqli_fetch_array($query)) {
              $id_service = $data['id_service'];
              $no_polisi = $data['no_polisi'];

              $total = 0;
              $q = mysqli_query($conn, "SELECT ds.qty, i.biaya FROM detailservice ds 
                                        JOIN item i ON ds.noserial = i.noserial 
                                        WHERE ds.id_service = '$id_service'");
              while ($r = mysqli_fetch_assoc($q)) {
                $harga = (int) str_replace('.', '', $r['biaya']);
                $qty = (int) $r['qty'];
                $total += ($harga * $qty);
              }

              $kpb_result = mysqli_query($conn, "SELECT KPB FROM pembayaran WHERE no_polisi = '$no_polisi'");
              $kpb_data = mysqli_fetch_assoc($kpb_result);
              $kpb = isset($kpb_data['KPB']) ? (int) str_replace('.', '', $kpb_data['KPB']) : 0;

              $total_bersih = $total - $kpb;
              if ($total_bersih < 0) $total_bersih = 0;
            ?>
              <tr>
                <td><?php echo $data['id_service']; ?></td>
                <td><?php echo $data['no_polisi']; ?></td>
                <td><?php echo $data['pembawa']; ?></td>
                <td><?php echo $data['mekanik']; ?></td>
                <td><?php echo $data['sa']; ?></td>
                <td><?php echo $data['no_urut']; ?></td>
                <td><?php echo $data['tanggal_service']; ?></td>
                <td><?php echo $data['KM']; ?></td>
                <td><?php echo $data['keluhan_konsumen']; ?></td>
                <td><?php echo $data['saran_mekanik']; ?></td>
                <td><?php echo $data['waktu_dikerjakan']; ?></td>
                <td><?php echo $data['estimasi_selesai']; ?></td>
                <td><?php echo 'Rp ' . number_format($total_bersih, 0, ',', '.'); ?></td>
                <td>
                  <a class="btn btn-success" href="service-ubah.php?id_service=<?php echo $data['id_service']; ?>">Ubah</a> |
                  <a class="btn btn-danger" href="service-hapus.php?id_service=<?php echo $data['id_service']; ?>" onclick="return confirm('yakin hapus?')">Hapus</a>
                </td>
                <td>
                  <a class="btn btn-secondary" href="servicedetail-lihat.php?id_service=<?php echo $data['id_service']; ?>">Detail</a> |
                  <a class="btn btn-primary" href="servicecetak.php?id_service=<?php echo $data['id_service']; ?>">Cetak</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
  <script src="../js/main.js"></script>
  <script>
    $(document).ready(function() {
      $('#example').DataTable();
    });
  </script>

</body>
</html>
