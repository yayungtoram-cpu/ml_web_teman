<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Peta Sebaran Player ML</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <style>
        #map { height: 600px; } /* Tinggi peta */
    </style>
</head>
<body>
    <body>
    <div style="padding: 10px; background: #f4f4f4; border-bottom: 1px solid #ccc;">
        <a href="admin/index.php" style="font-weight: bold; text-decoration: none; color: blue;">
            ⚙️ Kelola Data Player (Admin Panel)
        </a>
    </div>

    <h2 style="text-align:center;">Sebaran Lokasi Player ML Teman</h2>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Fokus peta ke area Manado [cite: 445, 537]
        var map = L.map('map').setView([1.4748, 124.8421], 11);

        // Menampilkan gambar peta dari OpenStreetMap [cite: 538-540]
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Mengambil data dari database menggunakan PHP [cite: 541-542]
        <?php
        $query = mysqli_query($conn, "SELECT * FROM kasus_dbd");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            // Menampilkan marker untuk setiap player [cite: 544-550]
            L.marker([<?= $data['latitude']; ?>, <?= $data['longitude']; ?>])
            .addTo(map)
            .bindPopup(`
                <b>Nama:</b> <?= $data['wilayah']; ?><br>
                <b>ID Player:</b> <?= $data['jumlah_kasus']; ?>
            `);
        <?php } ?>
    </script>
</body>
</html>

