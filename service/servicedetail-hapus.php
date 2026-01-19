<?php
// Include database connection
include '../koneksi.php';

// Pastikan parameter tersedia
if (isset($_GET['id_service']) && isset($_GET['noserial'])) {
    $id_service = mysqli_real_escape_string($conn, $_GET['id_service']);
    $noserial = mysqli_real_escape_string($conn, $_GET['noserial']);

    // Hapus 1 baris dari detailservice
    $delete = mysqli_query($conn, "DELETE FROM detailservice WHERE id_service = '$id_service' AND noserial = '$noserial' LIMIT 1");

    if ($delete) {
        // Hitung ulang total estimasi biaya
        $query = "SELECT SUM(estimasi_biaya) AS total FROM detailservice WHERE id_service = '$id_service'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $total_baru = $row['total'] ?? 0;

            // Update nilai total_harga di tabel service
            $update = mysqli_query($conn, "UPDATE service SET total_harga = '$total_baru' WHERE id_service = '$id_service'");

            if ($update) {
                header("Location: servicedetail-lihat.php?id_service=$id_service");
                exit();
            } else {
                echo "Gagal update total_harga: " . mysqli_error($conn);
            }
        } else {
            echo "Gagal menghitung ulang total: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal menghapus item: " . mysqli_error($conn);
    }
} else {
    echo "Parameter tidak valid.";
}
?>
