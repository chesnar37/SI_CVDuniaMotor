<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['id_service'])) {
    $id_service=$_GET['id_service'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM service WHERE id_service='$id_service'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:service-lihat.php");
?>