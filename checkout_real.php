<?php
session_start();
require "koneksi.php"; // Pastikan koneksi ke database sudah benar

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Simpan tanggal checkout sekarang
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['payment_method'])) {
    // Menangkap nilai dari form pilihan pembayaran
    $payment_method = $_GET['payment_method']; // Menyimpan pilihan pembayaran dalam variabel
    $_SESSION['payment_method'] = $payment_method; // Menyimpan pilihan pembayaran dalam session
    echo "Metode Pembayaran yang Anda pilih: " . $payment_method;
}
$_SESSION['checkout_date'] = date('Y-m-d H:i:s');

// Cek jika ukuran_id dan jumlah_dipilih ada di session
$ukuran_id = $_SESSION['ukuran_id'] ?? null;
$jumlah_dipilih = $_SESSION['jumlah_dipilih'] ?? null;

// Pastikan session produk ada
$sesi_produk = $_SESSION['id_produk'] ?? null;
if ($sesi_produk) {
    $query_harga = "SELECT * FROM produk WHERE id = $sesi_produk";
    $result = mysqli_query($conn, $query_harga);
    $product = mysqli_fetch_assoc($result); // Ambil data produk
}
?>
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
            object-fit: cover;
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
    <div class="container">
        <h1 class="my-4 text-center">Checkout</h1>
        <div id="checkout-details" class="mb-4">
            <?php if ($product): ?>
                <div>
                    <img src="image/<?= $product['foto'] ?>" class="cart-item-img" alt="<?= $product['nama'] ?>">
                </div>
                <div><strong>Nama Produk:</strong> <?= $product['nama'] ?></div>
                <div><strong>Harga:</strong> IDR <?= number_format($product['harga'], 0, ',', '.') ?></div>
                <div><strong>Jumlah:</strong> <?= $jumlah_dipilih ?></div>
                <div><strong>Total: </strong><span id="total-price">IDR <?= number_format($product['harga'] * $jumlah_dipilih, 0, ',', '.') ?></span></div>
            <?php else: ?>
                <p>Produk tidak ditemukan.</p>
            <?php endif; ?>

            <!-- Menampilkan tanggal checkout jika sudah disimpan -->
            <?php if (isset($_SESSION['checkout_date'])): ?>
                <div><strong>Tanggal Pemesanan:</strong> <?= $_SESSION['checkout_date'] ?></div>
            <?php endif; ?>

            <!-- Menampilkan metode pembayaran yang dipilih -->
            <?php if (isset($_SESSION['payment_method'])): ?>
                <div><strong>Metode Pembayaran:</strong> <?= $_SESSION['payment_method'] ?></div>
            <?php endif; ?>
        </div>
        
        <button class="btn btn-success" id="pay-now-button" style="color: white;">Pilih Metode Pembayaran</button>
    </div>

    <div id="payment-method-screen">
        <h2 class="text-center my-4">Pilih Metode Pembayaran</h2>
        <div id="payment-details">
            <?php if ($product): ?>
                <div>
                    <img src="image/<?= $product['foto'] ?>" class="cart-item-img" alt="<?= $product['nama'] ?>">
                </div>
                <div><strong>Nama Produk:</strong> <?= $product['nama'] ?></div>
                <div><strong>Harga:</strong> IDR <?= number_format($product['harga'], 0, ',', '.') ?></div>
                <div><strong>Jumlah:</strong> <?= $jumlah_dipilih ?></div>
                <div><strong>Total: </strong><span id="total-price">IDR <?= number_format($product['harga'] * $jumlah_dipilih, 0, ',', '.') ?></span></div>
            <?php endif; ?>
        </div>
        <form method="GET" action="seinal int/struk.php">
            <select id="payment-method" name="payment_method" class="form-select mb-3" required>
                <option value="" disabled selected>Pilih Metode Pembayaran</option>
                <option value="OVO">OVO</option>
                <option value="GOPAY">GOPAY</option>
                <option value="DANA">DANA</option>
            </select>
            <button class="btn btn-primary" id="confirm-payment" name="confirm_payment" style="color: white;">Konfirmasi Pembayaran</button>
        </form>
    </div>

    <script>
        document.getElementById('pay-now-button').addEventListener('click', function() {
            document.getElementById('payment-method-screen').style.display = 'block';
        });
    </script>
</body>
</html>

