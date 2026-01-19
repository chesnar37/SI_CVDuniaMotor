<!doctype html>
<html lang="en">

<head>
  <title>Pembayaran</title>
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


      <div style="text-align: end; margin-top:-25px;">
        <a href="pembayaran-tambah.php" class="btn btn-warning" type="button">+ TAMBAHKAN</a>
      </div>

      <div class="rectangle mt-3">
        <table id="example" class="table table-striped table-bordered text-center" style="width:100%;">
          <thead class="table-primary">
            <tr>
              <th>INVOICE</th>
              <th>NO POLISI</th>
              <th>TANGGAL MASUK</th>
              <th>TANGGAL KELUAR</th>
              <th>CETAK</th>
              <th>MEKANIK</th>
              <th>KASIR</th>
              <th>PAJAK</th>
              <th>TERBILANG</th>
              <th>TOTAL RP</th>
              <th>Aksi</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php
            include '../koneksi.php';
            $query = mysqli_query($conn, "SELECT pe.*, kn.no_polisi, 
                                                m.nama_pegawai AS nama_mekanik, 
                                                k.nama_pegawai AS nama_kasir
                                          FROM pembayaran pe
                                          LEFT JOIN pegawai m ON pe.mekanik = m.id_pegawai
                                          LEFT JOIN pegawai k ON pe.kasir = k.id_pegawai
                                          join kendaraan kn on pe.no_polisi = kn.no_polisi");

            while ($data = mysqli_fetch_array($query)) {
              $invoice = $data['invoice'];

              // Hitung total dari detailbayar
              $total = 0;
              $q = mysqli_query($conn, "SELECT dp.qty, i.biaya 
                          FROM detailbayar dp 
                          JOIN item i ON dp.noserial = i.noserial 
                          WHERE dp.invoice = '$invoice'");
              while ($r = mysqli_fetch_assoc($q)) {
                $harga = (int) str_replace('.', '', $r['biaya']);
                $qty = (int) $r['qty'];
                $total += ($harga * $qty);
              }

              $kpb = (int) str_replace('.', '', $data['KPB']);
              $total_bersih = $total - $kpb;
              if ($total_bersih < 0)
                $total_bersih = 0;

              // Format tanggal
              $masuk = date('d/m/Y', strtotime($data['masuk']));
              $keluar = date('d/m/Y', strtotime($data['keluar']));
              $cetak = date('d/m/Y', strtotime($data['cetak']));
              ?>
              <tr>
                <td><?= htmlspecialchars($data['invoice']) ?></td>
                <td><?= htmlspecialchars($data['no_polisi']) ?></td>
                <td><?= $masuk ?></td>
                <td><?= $keluar ?></td>
                <td><?= $cetak ?></td>
                <td><?= htmlspecialchars($data['nama_mekanik']) ?></td>
                <td><?= htmlspecialchars($data['nama_kasir']) ?></td>
                <td><?= htmlspecialchars($data['pajak']) ?></td>
                <td><?= htmlspecialchars($data['terbilang']) ?></td>
                <td>Rp <?= number_format($total_bersih, 0, ',', '.') ?></td>
                <td>
                  <a class="btn btn-success btn-sm" href="pembayaran-ubah.php?invoice=<?= $invoice ?>">Ubah</a> |
                  <a class="btn btn-danger btn-sm" href="pembayaran-hapus.php?invoice=<?= $invoice ?>"
                    onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
                <td>
                  <a class="btn btn-secondary btn-sm" href="pembayarandetail-lihat.php?invoice=<?= $invoice ?>">Detail</a>
                  |
                  <a class="btn btn-primary btn-sm" href="pembayarancetak.php?invoice=<?= $invoice ?>">Cetak</a>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- JS Scripts -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#example').DataTable();
    });
  </script>
</body>

</html>