<?php
// koneksi.php
require "koneksi.php"; // Pastikan file ini berisi koneksi ke database MySQL

// Query untuk mengambil produk dari database
$sql = "SELECT * FROM produk";
$result = $conn->query($sql);

if (!$result) {
    die("Query Error: " . $conn->error);
}

// Menyimpan hasil query dalam array
$produkList = [];
while ($row = $result->fetch_assoc()) {
    $produkList[] = [
        'name' => $row['nama'],
        'image' => $row['foto'],
        'price' => $row['harga'],
        'favorite' => false, // Placeholder, tambahkan logika sesuai kebutuhan
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            padding-bottom: 56px; /* Menghindari tumpang tindih dengan navbar bawah */
        }
        .btn {
            background: #7671fa;
            color: white;
        }
        .card {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            color: white;
        }
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .navbar-bottom {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: #f8f9fa;
            border-top: 1px solid #ddd;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#"><i class="fas fa-store"></i> TrenNexus</a>
</nav>

<div class="container">
    <h1 class="my-4 text-center">Tampilan Produk TrenNexus</h1>
    <div class="row">
        <?php foreach ($produkList as $produk): ?>
            <div class="col-md-3">
                <div class="card mb-4">
                    <img src="<?= htmlspecialchars($produk['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($produk['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($produk['name']) ?></h5>
                        <p>Harga: <?= htmlspecialchars(number_format($produk['price'], 0, ',', '.')) ?> IDR</p>
                        <button class="btn btn-primary">Tambahkan ke Keranjang</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<nav class="navbar navbar-expand navbar-bottom">
    <ul class="navbar-nav nav-justified w-100">
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="fas fa-home fa-lg"></i><br>Beranda</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="fas fa-shopping-cart fa-lg"></i><br>Keranjang</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="fas fa-heart fa-lg"></i><br>Favorit</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#"><i class="fas fa-user fa-lg"></i><br>Me</a>
        </li>
    </ul>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
