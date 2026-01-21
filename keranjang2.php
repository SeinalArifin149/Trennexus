<?php
session_start();
require "koneksi.php"; // Pastikan koneksi ke database sudah benar

// Update jumlah dan ukuran produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['product_id'] as $index => $product_id) {
        $new_quantity = $_POST['new_quantity'][$index];
        $new_size = $_POST['ukuran'][$index];

        // Update jumlah dan ukuran di keranjang
        if (isset($_SESSION['keranjang2'][$product_id])) {
            $_SESSION['keranjang2'][$product_id]['jumlah'] = $new_quantity;
            $_SESSION['keranjang2'][$product_id]['ukuran'] = $new_size;
            $_SESSION['keranjang2'][$product_id]['total_harga'] = $_SESSION['keranjang2'][$product_id]['harga_satuan'] * $new_quantity; // Update total harga
        }
    }
}

// Cek jika keranjang belanja ada
if (!isset($_SESSION['keranjang2']) || empty($_SESSION['keranjang2'])) {
    echo "Keranjang kosong.";
    exit();
}

$totalHarga = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#"><i class="fas fa-store"></i> TrenNexus</a>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="keranjang2.php">Keranjang</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container">
    <h1 class="my-4 text-center">Keranjang Belanja</h1>
    <form method="POST" action="">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Ukuran</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['keranjang2'] as $item): 
                    $totalHarga += $item['total_harga']; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td>
                            <select name="ukuran[]" class="form-select">
                                <option value="S" <?= $item['ukuran'] == 'S' ? 'selected' : '' ?>>S</option>
                                <option value="M" <?= $item['ukuran'] == 'M' ? 'selected' : '' ?>>M</option>
                                <option value="L" <?= $item['ukuran'] == 'L' ? 'selected' : '' ?>>L</option>
                                <option value="XL" <?= $item['ukuran'] == 'XL' ? 'selected' : '' ?>>XL</option>
                                <option value="XXL" <?= $item['ukuran'] == 'XXL' ? 'selected' : '' ?>>XXL</option>
                                <option value="XXXL" <?= $item['ukuran'] == 'XXXL' ? 'selected' : '' ?>>XXXL</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="new_quantity[]" value="<?= $item['jumlah'] ?>" min=" 1" class="form-control" required>
                            <input type="hidden" name="product_id[]" value="<?= $item['product_id'] ?>">
                        </td>
                        <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <button type="submit" name="update_cart" class="btn btn-warning">Update</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h3>Total Harga: Rp <?= number_format($totalHarga, 0, ',', '.') ?></h3>
        <div class="text-center">
            <a href="tampilan produk.php" class="btn btn-primary">Kembali ke Produk</a>
            <a href="checkout2.php" class="btn btn-success">Checkout</a>
        </div>
    </form>
</div>

<?php 
include "navbar.php";
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>