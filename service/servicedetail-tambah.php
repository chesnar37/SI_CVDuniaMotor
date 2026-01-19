<?php
include '../koneksi.php';

if (isset($_POST['proses'])) {
    $id_service = $_POST['id_service'];
    $noserial = $_POST['noserial'];
    $qty = $_POST['qty'];
    $estimasi_biaya = $_POST['estimasi_biaya'];

    $query_insert = "INSERT INTO detailservice (id_service, noserial, qty, estimasi_biaya) 
                     VALUES ('$id_service', '$noserial', '$qty', '$estimasi_biaya')";
    $result_insert = mysqli_query($conn, $query_insert);

    if ($result_insert) {
        // Update total_harga dari detailservice, bukan detail_service
        $query_total = mysqli_query($conn, "SELECT SUM(estimasi_biaya) AS total FROM detailservice WHERE id_service = '$id_service'");
        $total = mysqli_fetch_assoc($query_total)['total'];
        mysqli_query($conn, "UPDATE service SET total_harga = '$total' WHERE id_service = '$id_service'");

        header("Location: servicedetail-lihat.php?id_service=$id_service");
        exit;
    }
}

if (isset($_GET['id_service'])) {
    $id_service = $_GET['id_service'];
    $query = mysqli_query($conn, "SELECT * FROM service WHERE id_service = '$id_service'");
    $data = mysqli_fetch_array($query);
} else {
    die("ID Service tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">
<head>
  <title>Tambah Detail Service</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<form action="" method="post">
  <div class="wrapper d-flex align-items-stretch">
    <!-- SIDEBAR -->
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

    <!-- PAGE CONTENT -->
    <div id="content" class="p-4 p-md-5">
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
          <button type="button" id="sidebarCollapse" class="btn btn-primary">
            <i class="fa fa-bars"></i>
            <span class="sr-only">Toggle Menu</span>
          </button>
          <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button"
            data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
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

      <!-- FORM -->
      <h4 class="text-center mb-3">Form Detail Service: <?php echo htmlspecialchars($data['id_service']); ?></h4>
      <hr>

      <div class="form-element">
        <label>ID SERVICE</label>
        <input type="text" name="id_service" class="form-control" value="<?php echo htmlspecialchars($data['id_service']); ?>" readonly>
      </div>

      <div class="form-element">
        <label>NO. POLISI</label>
        <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['no_polisi']); ?>" readonly>
      </div>

      <label class="form-label mt-4 text-center font-weight-bold">TAMBAH ITEM SERVICE</label>
      <hr>

      <div class="form-element">
        <label>ITEM</label>
        <select class="form-control" name="noserial" id="noserial">
          <option disabled selected>-- Pilih Item --</option>
          <?php
          $query = mysqli_query($conn, "SELECT * FROM item");
          while ($item = mysqli_fetch_array($query)) {
              $harga_bersih = preg_replace('/\D/', '', $item['biaya']);
              echo "<option value='{$item['noserial']}' data-harga='{$harga_bersih}'>
                      {$item['noserial']} - {$item['nama_item']} - Rp " . number_format($harga_bersih, 0, ',', '.') . "
                    </option>";
          }
          ?>
        </select>
      </div>

      <div class="form-element">
        <label>QTY</label>
        <input type="number" name="qty" class="form-control" id="qty" min="1" required>
      </div>

      <div class="form-element">
        <label>ESTIMASI BIAYA</label>
        <input type="number" name="estimasi_biaya" class="form-control" id="estimasi_biaya" readonly>
        <small class="form-text text-muted">Dalam Rupiah: <span id="estimasi_formatted">Rp 0</span></small>
      </div>

      <div class="tombol text-right mt-3">
        <button type="submit" name="proses" class="btn btn-success">Simpan</button>
        <a href="servicedetail-lihat.php?id_service=<?php echo htmlspecialchars($data['id_service']); ?>" class="btn btn-danger">Kembali</a>
      </div>
    </div>
  </div>

  <script src="../js/jquery.min.js"></script>
  <script>
    const selectItem = document.getElementById("noserial");
    const qtyInput = document.getElementById("qty");
    const biayaInput = document.getElementById("estimasi_biaya");
    const biayaFormatted = document.getElementById("estimasi_formatted");

    function formatRupiah(angka) {
      return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
      }).format(angka);
    }

    function updateBiaya() {
      const selectedOption = selectItem.options[selectItem.selectedIndex];
      const harga = parseInt(selectedOption.getAttribute("data-harga")) || 0;
      const qty = parseInt(qtyInput.value) || 0;
      const total = harga * qty;

      biayaInput.value = total;
      biayaFormatted.textContent = formatRupiah(total);
    }

    selectItem.addEventListener("change", updateBiaya);
    qtyInput.addEventListener("input", updateBiaya);
  </script>
</form>
</html>
