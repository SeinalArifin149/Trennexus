<?php
session_start();
require 'koneksi.php';

// Ambil produk favorit dari session
$products = [];
if (isset($_SESSION['favorites']) && !empty($_SESSION['favorites'])) {
    $placeholders = implode(',', array_fill(0, count($_SESSION['favorites']), '?'));
    $stmt = $conn->prepare("SELECT * FROM produk WHERE id IN ($placeholders)");
    $stmt->bind_param(str_repeat('i', count($_SESSION['favorites'])), ...$_SESSION['favorites']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Mengambil semua produk yang cocok
    $products = $result->fetch_all(MYSQLI_ASSOC);  // Ganti fetch_assoc() dengan fetch_all()
}
// Hapus produk dari favorit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_favorites'])) {
    $selected_ids = $_POST['product_ids'] ?? [];
    $_SESSION['favorites'] = array_diff($_SESSION['favorites'], $selected_ids);
    header("Location: favorite.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<style>

    body{
    margin-top: 70px;
    margin-bottom: 70px;
    padding-bottom: 100px;
}
/* Navbar bawah */
.navbar-bottom {
    background: #fff;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 1030; /* Memastikan navbar berada di atas elemen lainnya */
    box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1); /* Memberikan sedikit bayangan untuk estetika */
}
.navbar-bottom .nav-item .nav-link {
    color: #666;
    transition: color 0.3s ease;
}
.navbar-bottom .nav-item .nav-link:hover {
    color: #5476B3;
}
.navbar-bottom .nav-item .nav-link i {
    transition: transform 0.3s ease;
}
.navbar-bottom .nav-item .nav-link:hover i {
    transform: scale(1.2);
}
.btn-hapus-favorit {
    position: fixed;
    bottom: 60px; /* Memberikan jarak dari navbar bawah */
    right: 20px;  /* Memberikan jarak dari tepi kanan layar */
    z-index: 1050; /* Memastikan tombol berada di atas elemen lainnya */
}

</style>
<body style="background: linear-gradient(90deg, #1e3c72, #2a5298)">
     <?php include"navbarup.php"; ?>
    <div class="container mt-4">
        <h1 class="text-white">Produk Favorit</h1>
        <?php include"produk_list.php";?>

   <!-- Navbar Bottom -->
<?php 
include "navbar.php";
?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
