<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['invoice'])) {
    $invoice=$_GET['invoice'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM pembayaran WHERE invoice='$invoice'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:pembayaran-lihat.php");
?>