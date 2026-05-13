<?php 
include '../config/koneksi.php';

// Ambil ID dari URL [cite: 613]
$id = $_GET['id'];

// Ambil data lama dari database berdasarkan ID [cite: 614]
$query_data = mysqli_query($conn, "SELECT * FROM kasus_dbd WHERE id='$id'");
$data = mysqli_fetch_array($query_data);

if (isset($_POST['update'])) {
    $wilayah = $_POST['wilayah'];
    $jumlah  = $_POST['jumlah'];
    $lat     = $_POST['lat'];
    $lng     = $_POST['lng'];
    $tgl     = $_POST['tgl'];

    // Update data di database [cite: 624-631]
    $update = mysqli_query($conn, "UPDATE kasus_dbd SET 
                                   wilayah='$wilayah', 
                                   jumlah_kasus='$jumlah', 
                                   latitude='$lat', 
                                   longitude='$lng', 
                                   tanggal='$tgl' 
                                   WHERE id='$id'");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>Edit Data Player ML</h2>
<form method="POST">
    Nama: <input type="text" name="wilayah" value="<?= $data['wilayah']; ?>" required><br><br>
    ID Player: <input type="number" name="jumlah" value="<?= $data['jumlah_kasus']; ?>" required><br><br>
    Latitude: <input type="text" name="lat" value="<?= $data['latitude']; ?>" required><br><br>
    Longitude: <input type="text" name="lng" value="<?= $data['longitude']; ?>" required><br><br>
    Tanggal: <input type="date" name="tgl" value="<?= $data['tanggal']; ?>"><br><br>
    <button name="update">Update Player</button>
</form>