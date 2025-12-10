<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gambar Sama Ukuran</title>
    <style>
        .container-gambar {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); /* Atur ukuran kolom */
            gap: 10px; /* Jarak antar gambar */
        }
        .img-wrapper {
            width: 100%;
            height: 200px; /* Atur tinggi sesuai kebutuhan */
            overflow: hidden; /* Sembunyikan bagian gambar yang keluar */
        }
        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Memastikan gambar mengisi area tanpa merusak rasio */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="img-wrapper">
            <img src="Tiktok.png" alt="Gambar 1">
        </div>
        <div class="img-wrapper">
            <img src="Valesca.png" alt="Gambar 2">
        </div>
        <div class="img-wrapper">
            <img src="salam.PNG" alt="Gambar 3">
        </div>
        <!-- Tambahkan lebih banyak gambar sesuai kebutuhan -->
    </div>
</body>
</html>