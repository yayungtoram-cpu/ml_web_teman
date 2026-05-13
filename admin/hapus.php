<?php 
include '../config/koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];

// Menghapus data berdasarkan ID
$query = mysqli_query($conn, "DELETE FROM kasus_dbd WHERE id='$id'");

if ($query) {
    // Kembali ke halaman daftar jika berhasil
    header("location:index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>