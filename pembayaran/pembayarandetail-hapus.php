<?php
include '../koneksi.php';

if (isset($_GET['invoice']) && isset($_GET['noserial'])) {
    $invoice = mysqli_real_escape_string($conn, $_GET['invoice']);
    $noserial = mysqli_real_escape_string($conn, $_GET['noserial']);

    // Hapus data detail
    $delete = mysqli_query($conn, "DELETE FROM detailbayar WHERE invoice = '$invoice' AND noserial = '$noserial' LIMIT 1");

    if ($delete) {
        // Redirect ke halaman detail pembayaran
        header("Location: pembayarandetail-lihat.php?invoice=$invoice");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "Parameter tidak lengkap.";
}
?>
