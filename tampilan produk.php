<?php
session_start();
require "koneksi.php";

// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
//     $product_id = $_POST['product_id'];
//     $product_name = $_POST['product_name'];
//     $product_price = $_POST['product_price'];
//     $product_quantity = $_POST['product_quantity'];

//     $item = [
//         'product_id' => $product_id,
//         'nama' => $product_name,
//         'harga_satuan' => $product_price,
//         'jumlah' => $product_quantity,
//         'total_harga' => $product_price * $product_quantity
//     ];

//     if (!isset($_SESSION['keranjang'])) {
//         $_SESSION['keranjang'] = [];
//     }

//     $_SESSION['keranjang'][$product_id] = $item;
//     header("Location: keranjang.php");
//     exit();
// }



$query = "SELECT id, nama, harga, ketersediaan_stok, detail, foto FROM produk";
    $result = mysqli_query($conn, $query);
    
    $products = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tampilan Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            padding-bottom: 56px;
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
    </style>
</head>
<body>
    <?php include "navbarup.php" ?>
<?php include "produk_list.php" ?>
<?php include "navbar.php" ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
