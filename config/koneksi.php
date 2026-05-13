<?php
// Host, User, Password, Nama Database (sesuai screenshot terakhirmu)
$conn = mysqli_connect("localhost", "root", "", "db_sig_ml"); 

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>