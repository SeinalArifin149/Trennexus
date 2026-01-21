<?php
session_start();
require "koneksi.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Memeriksa apakah data 'ukuran_id' dan 'jumlah' ada dalam POST
if (isset($_POST['ukuran_id'], $_POST['jumlah'])) {
    $ukuran_id = (int)$_POST['ukuran_id'];
    $jumlah_dipilih = (int)$_POST['jumlah'];
    $product_id = $_SESSION['id_produk'] ?? null; // ID produk dari sesi
    $_SESSION['ukuran_id'] = $ukuran_id;
    $_SESSION['jumlah_dipilih'] = $jumlah_dipilih;
    
    if (!$product_id) {
        echo "<script>alert('ID produk tidak ditemukan di sesi.'); window.location.href = 'lihatdetail.php';</script>";
        exit;
    }

    // Query untuk memeriksa stok
    $query = $conn->prepare("SELECT stok FROM produk_ukuran WHERE ukuran_id = ? AND produk_id = ?");
    $query->bind_param("ii", $ukuran_id, $product_id);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $ukuran = $result->fetch_assoc();
        
        // Periksa stok cukup
        if ($ukuran['stok'] >= $jumlah_dipilih) {
            // Kurangi stok
            $query_update_stok = $conn->prepare("
                UPDATE produk_ukuran 
                SET stok = stok - ? 
                WHERE ukuran_id = ? AND produk_id = ?
            ");
            $query_update_stok->bind_param("iii", $jumlah_dipilih, $ukuran_id, $product_id);
            
            if ($query_update_stok->execute()) {
                echo "<script>alert('Stok Cukup silahkan pilih metode pembayaran.'); window.location.href = 'checkout_real.php';</script>";
            } else {
                echo "<script>alert('Terjadi kesalahan saat memperbarui stok.'); window.location.href = 'lihatdetail.php';</script>";
            }

            $query_update_stok->close();
        } else {
            // Jika stok tidak cukup
            echo "<script>alert('Stok untuk ukuran yang dipilih tidak cukup. Mohon pilih ukuran lain atau kurangi jumlah pembelian.'); window.location.href = 'lihatdetail.php';</script>";
        }
    } else {
        echo "<script>alert('Ukuran produk tidak ditemukan.'); window.location.href = 'lihatdetail.php';</script>";
    }

    $query->close();
} else {
    echo "<script>alert('Data tidak lengkap. Mohon isi ukuran dan jumlah.'); window.location.href = 'lihatdetail.php';</script>";
}

// Pastikan session produk ada
$sesi_produk = $_SESSION['id_produk'] ?? null;
if ($sesi_produk) {
    $query_harga = "SELECT * FROM produk WHERE id = $sesi_produk";
    $result = mysqli_query($conn, $query_harga);
    $product = mysqli_fetch_assoc($result); // Ambil data produk
}

// Debug untuk melihat sesi saat ini
echo "<pre>";
print_r($_SESSION); // Atau gunakan var_dump() untuk lebih detail
echo "</pre>";

// Menyimpan tanggal checkout hanya jika belum ada di sesi
if (isset($_POST['confirm_payment'])) {
    $selected_payment_method = $_POST['payment_method'] ?? '';
    if ($selected_payment_method) {
        $_SESSION['payment_method'] = $selected_payment_method;
        $_SESSION['checkout_date'] = date('Y-m-d H:i:s'); // Menyimpan tanggal checkout
    }
}
$username = $_SESSION['username'] ?? 'Pengguna';
echo $username;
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
        <form method="POST" action="checkout.php">
            <select id="payment-method" name="payment_method" class="form-select mb-3" required>
                <option value="" disabled selected>Pilih Metode Pembayaran</option>
                <option value="OVO">OVO</option>
                <option value="GOPAY">GOPAY</option>
                <option value="DANA">DANA</option>
            </select>
            <button class="btn btn-primary" id="confirm-payment" name="confirm_payment" type="submit" style="color: white;">Konfirmasi Pembayaran</button>
        </form>
    </div>

    <script>
        document.getElementById('pay-now-button').addEventListener('click', function() {
            document.getElementById('payment-method-screen').style.display = 'block';
        });
    </script>
</body>
</html>
