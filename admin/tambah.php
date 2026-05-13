<?php include '../config/koneksi.php'; ?>
<h2>Tambah Data Player ML</h2>
<form method="POST">
    Nama: <input type="text" name="wilayah" required><br><br>
    ID Player: <input type="number" name="jumlah" required><br><br>
    Latitude: <input type="text" name="lat" required><br><br>
    Longitude: <input type="text" name="lng" required><br><br>
    Tanggal: <input type="date" name="tgl" value="<?= date('Y-m-d'); ?>"><br><br>
    <button name="simpan">Simpan Player</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $wilayah = $_POST['wilayah'];
    $jumlah  = $_POST['jumlah'];
    $lat     = $_POST['lat'];
    $lng     = $_POST['lng'];
    $tgl     = $_POST['tgl'];

    // Kode di bawah ini sudah diperbaiki (teks telah dihapus)
    $insert = mysqli_query($conn, "INSERT INTO kasus_dbd (wilayah, jumlah_kasus, latitude, longitude, tanggal) 
                                   VALUES ('$wilayah', '$jumlah', '$lat', '$lng', '$tgl')");
    
    if ($insert) {
        echo "<script>alert('Data tersimpan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>