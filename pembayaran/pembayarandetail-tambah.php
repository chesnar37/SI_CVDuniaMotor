<?php
include '../koneksi.php';

if (isset($_POST['proses'])) {
    $invoice = $_POST['invoice'];
    $noserial = $_POST['noserial'];
    $qty_baru_dari_form = $_POST['qty']; 
    $qty_baru_dari_form = (int)$qty_baru_dari_form;

    $query_harga_satuan = mysqli_query($conn, "SELECT biaya FROM item WHERE noserial = '$noserial'");
    $data_harga_satuan = mysqli_fetch_assoc($query_harga_satuan);
    $harga_satuan = $data_harga_satuan['biaya'];
    $harga_satuan_numerik = (float)str_replace('.', '', $harga_satuan); 
    $check_query = "SELECT qty FROM detailbayar WHERE invoice = '$invoice' AND noserial = '$noserial'";
    $result_check = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($result_check) > 0) {
        $qty_lama_di_db = $row['qty'];
        $new_total_qty = $qty_lama_di_db + $qty_baru_dari_form;
        $new_total_jumlah = $new_total_qty * $harga_satuan_numerik;
        $update = mysqli_query($conn, "UPDATE detailbayar SET qty = '$new_total_qty', jumlah = '$new_total_jumlah' WHERE invoice = '$invoice' AND noserial = '$noserial'");

        if ($update) {
            header("Location: pembayarandetail-lihat.php?invoice=$invoice");
            exit;
        } else {
            echo "Gagal memperbarui kuantitas: " . mysqli_error($conn);
        }

    } else {
        $jumlah_untuk_insert = $qty_baru_dari_form * $harga_satuan_numerik;

        $insert = mysqli_query($conn, "INSERT INTO detailbayar (invoice, noserial, qty, jumlah)
                                       VALUES('$invoice', '$noserial', '$qty_baru_dari_form', '$jumlah_untuk_insert')");

        if ($insert) {
            header("Location: pembayarandetail-lihat.php?invoice=$invoice");
            exit;
        } else {
            echo "Gagal simpan item baru: " . mysqli_error($conn);
        }
    }
}

if (isset($_GET['invoice'])) {
    $invoice = $_GET['invoice'];
    $query = mysqli_query($conn, "SELECT * FROM pembayaran p JOIN kendaraan k ON p.no_polisi = k.no_polisi WHERE p.invoice = '$invoice'");
    $data = mysqli_fetch_array($query);
    if (!$data) {
        die("Data invoice tidak ditemukan.");
    }
} else {
    die("Invoice tidak disediakan.");
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Tambah Detail Pembayaran</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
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
                    <h5 class="text-center">FORM DETAIL PEMBAYARAN: <?= htmlspecialchars($data['invoice']); ?></h5>
                    <hr>
                    <input type="hidden" name="invoice" value="<?= htmlspecialchars($data['invoice']); ?>">

                    <div class="form-element mb-3">
                        <label style="display: inline-block; width: 100px;">No Polisi</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($data['no_polisi']); ?>"
                            style="display: inline-block; width: calc(100% - 110px);" readonly>
                    </div>

                    <label class="form-label mt-4 text-center">TAMBAH ITEM</label>
                    <hr>

                    <div class="form-element mb-3">
                        <label style="display: inline-block; width: 100px;">Item</label>
                        <select class="form-control" name="noserial"
                            style="display: inline-block; width: calc(100% - 110px);" required>
                            <option selected disabled>-- Pilih --</option>
                            <?php
                            $item = mysqli_query($conn, "SELECT * FROM item");
                            while ($i = mysqli_fetch_array($item)) {
                                echo "<option value='$i[noserial]' data-harga='$i[biaya]'>$i[noserial] - $i[nama_item] - $i[biaya]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-element mb-3">
                        <label style="display: inline-block; width: 100px;">Qty</label>
                        <input type="number" name="qty" class="form-control"
                            style="display: inline-block; width: calc(100% - 110px);" required>
                    </div>

                    <div class="form-element mb-3">
                        <label style="display: inline-block; width: 100px;">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" readonly
                            style="display: inline-block; width: calc(100% - 110px);">
                    </div>


                    <div class="text-right">
                        <button type="submit" name="proses" class="btn btn-success">Simpan Detail</button>
                        <a href="pembayarandetail-lihat.php?invoice=<?= htmlspecialchars($data['invoice']); ?>"
                            class="btn btn-danger">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="../js/jquery.min.js"></script>
    <script src="../js/popper.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/main.js"></script>

    <script>
        const selectItem = document.querySelector("select[name='noserial']");
        const inputQty = document.querySelector("input[name='qty']");
        const inputJumlah = document.querySelector("input[name='jumlah']");

        function hitungJumlah() {
            const harga = selectItem.options[selectItem.selectedIndex]?.getAttribute("data-harga")?.replace('.', '') || 0;
            const qty = inputQty.value || 0;
            inputJumlah.value = parseInt(harga) * parseInt(qty);
        }

        selectItem.addEventListener("change", hitungJumlah);
        inputQty.addEventListener("input", hitungJumlah);
    </script>
</body>

</html>