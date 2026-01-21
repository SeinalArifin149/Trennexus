<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-item-img {
            width: 200px;
            height: 200px;
        }
        #payment-method-screen {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            z-index: 9999;
            color: white;
            padding: 20px;
        }
    </style>
</head>
<body>
<?php 
    require "koneksi.php";
    session_start();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
    // Pastikan session produk ada
    if (isset($_SESSION['id_produk'])) {
        $sesi_produk = $_SESSION['id_produk'];
        $query_harga = "SELECT * FROM produk WHERE id = $sesi_produk";
        $result = mysqli_query($conn, $query_harga);
        
        if ($result) {
            $product = mysqli_fetch_assoc($result); // Ambil data produk
        }
    }
?>

<div class="container">
    <h1 class="my-4 text-center">Checkout</h1>

    <div class="mb-4">
        <?php if (isset($product) && $product): ?>
            <div><img src="<?= $product['foto'] ?>" class="cart-item-img" alt="<?= $product['nama'] ?>"></div>
            <div><strong>Nama Produk:</strong> <?= $product['nama'] ?></div>
            <div><strong>Harga:</strong> IDR <?= number_format($product['harga'], 0, ',', '.') ?></div> <!-- Format harga IDR -->
            <div><strong>Detail:</strong> <?= $product['detail'] ?></div>
            <div><strong>Total: </strong><span id="total-price"><?= "IDR " . number_format($product['harga'], 0, ',', '.') ?></span></div>
        <?php else: ?>
            <p>Produk tidak ditemukan.</p>
        <?php endif; ?>
    </div>
    
    <button class="btn btn-success" id="pay-now-button" style="color: white;">Pilih Metode Pembayaran</button>
</div>

<div id="payment-method-screen">
    <h2 class="text-center my-4">Pilih Metode Pembayaran</h2>
    <select id="payment-method" class="form-select mb-3">
        <option value="" disabled selected>Pilih Metode Pembayaran</option>
        <option value="OVO">OVO</option>
        <option value="GOPAY">GOPAY</option>
        <option value="DANA">DANA</option>
    </select>
    <button class="btn btn-primary" id="confirm-payment" style="color: white;">Konfirmasi Pembayaran</button>
</div>

</body>
</html>
