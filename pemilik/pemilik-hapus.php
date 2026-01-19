<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['id_pemilik'])) {
    $id_pemilik=$_GET['id_pemilik'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM pemilik WHERE id_pemilik='$id_pemilik'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location: pemilik-lihat.php");
?>