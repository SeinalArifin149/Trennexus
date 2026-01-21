<?php
session_start();
require "koneksi.php";

// Query kategori
$querykategori = mysqli_query($conn, "SELECT * FROM kategori");

// Query produk berdasarkan filter
if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $queryproduk = mysqli_query($conn, "SELECT * FROM produk WHERE nama LIKE '%$keyword%'");
} elseif (isset($_GET['kategori'])) {
    $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
    $queryGetKategoriId = mysqli_query($conn, "SELECT id FROM kategori WHERE nama='$kategori'");

    if ($queryGetKategoriId && mysqli_num_rows($queryGetKategoriId) > 0) {
        $kategoriid = mysqli_fetch_array($queryGetKategoriId);
        $queryproduk = mysqli_query($conn, "SELECT * FROM produk WHERE kategori_id='{$kategoriid['id']}'");
    } else {
        echo "<script>alert('Kategori \"$kategori\" tidak ditemukan!');</script>";
        $queryproduk = false;
    }
} else {
    $queryproduk = mysqli_query($conn, "SELECT * FROM produk");
}

$countdata = $queryproduk ? mysqli_num_rows($queryproduk) : 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Gaya Produk */
        .card {
            border: none;
            overflow: hidden;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .card img {
            border-radius: 15px 15px 0 0;
            transition: transform 0.3s ease;
        }
        .card img:hover {
            transform: scale(1.1);
        }
        .card-title {
            font-weight: bold;
            color: #5476B3;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Daftar Produk</h2>
    <div class="row">
        <!-- Kategori -->
        <div class="col-md-3">
            <h4>Kategori</h4>
            <ul class="list-group">
                <?php while ($kategori = mysqli_fetch_array($querykategori)) { ?>
                    <a href="list-kategori.php?kategori=<?php echo urlencode($kategori['nama']); ?>" class="list-group-item list-group-item-action">
                        <?php echo htmlspecialchars($kategori['nama']); ?>
                    </a>
                <?php } ?>
            </ul>
        </div>

        <!-- Produk -->
        <div class="col-md-9">
            <div class="row">
                <?php if ($countdata < 1): ?>
                    <p class="text-center">Produk tidak tersedia.</p>
                <?php else: ?>
                    <?php while ($produk = mysqli_fetch_array($queryproduk)) { ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <img src="image/<?php echo htmlspecialchars($produk['foto']); ?>" class="card-img-top" alt="Produk">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($produk['nama']); ?></h5>
                                    <p class="card-text">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                                    <a href="lihatdetail.php?id_produk=<?php echo urlencode($produk['id']); ?>" class="btn btn-primary">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
