<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Kelola Player</title>
</head>
<body>
    <h2>Daftar Player Mobile Legends</h2>
    <a href="tambah.php">(+) Tambah Player Baru</a> | <a href="../index.php">Lihat Peta</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Player</th>
            <th>ID Player</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        // Mengambil data dari tabel kasus_dbd 
        $query = mysqli_query($conn, "SELECT * FROM kasus_dbd");
        
        // Pengecekan jika query gagal agar tidak muncul error di while
        if (!$query) {
            die("Gagal mengambil data: " . mysqli_error($conn));
        }

        // Perulangan untuk menampilkan data 
        while ($d = mysqli_fetch_array($query)) { 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['wilayah']; ?></td>
            <td><?= $d['jumlah_kasus']; ?></td>
            <td><?= $d['latitude']; ?></td>
            <td><?= $d['longitude']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>