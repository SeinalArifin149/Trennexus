<?php
session_start(); 

require "koneksi.php";
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// echo '<pre>';
// print_r($_SESSION); // Atau bisa menggunakan var_dump($_SESSION);
// echo '</pre>';
// var_dump($id_produk);
// var_dump($id_user);
$id_produk = $_SESSION['id_produk'];
$id_user = $_SESSION['user_id'];
$queryInsert = "INSERT IGNORE INTO keranjang (id_produk,id_user) VALUES ('$id_produk','$id_user')";
mysqli_query($conn,$queryInsert);


// if (mysqli_query($conn, $queryInsert)) {
    //     echo "<h3 text='white'>Produk berhasil ditambahkan ke keranjang.</h3>";
    // } else {
        //     echo "Gagal menambahkan produk ke keranjang: " . mysqli_error($conn);
        // }
        
        // $queryinsert="INSERT INTO keranjang( `id_produk`) VALUES ('$id_produk')";
        // mysqli_query($conn,$queryinsert);
        if (!empty($id_user)) {
            $query = "SELECT produk.* 
              FROM produk
              JOIN keranjang ON keranjang.id_produk = produk.id
              WHERE keranjang.id_user = $id_user";

$result = mysqli_query($conn, $query);

if ($result) {
    $products = mysqli_fetch_all($result,MYSQLI_ASSOC);
} else {
    echo "Error: " . mysqli_error($conn);  // Menampilkan error dari MySQL
}
} else {
    echo "ID User tidak ditemukan.";
}
if ($products == 0){
    include "navbarup.php";
    echo "Belum ada produk disimpan ke keranjang";
    include "navbar.php";
    exit;
}
// var_dump($products);
// Menampilkan data berdasarkan nama kolom
    
// $queryproduk="SELECT * FROM produk where id ='$id_produk'";
// $resultp=mysqli_query($conn,$queryproduk);
// if (mysqli_num_rows($result) > 0) {
//     $products= mysqli_fetch_assoc($result);
// } else {
//     echo "Tidak ada data di keranjang.";
// }



// Memulai sesi untuk mengambil data keranjang

// // Periksa apakah keranjang sudah ada di sesi
// if (isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0) {
//     $keranjang = $_SESSION['keranjang'];
//     $totalKeseluruhan = 0;
//     foreach ($keranjang as $item) {
//         $totalKeseluruhan += $item['total_harga'];
//     }
// } else {
//     $keranjang = [];
//     $totalKeseluruhan = 0;
// }
// ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body{
    margin-top: 70px;
    margin-bottom: 70px;
    padding-bottom: 100px;
}
    </style>
</head>
<body style="background: linear-gradient(90deg, #1e3c72, #2a5298)">
    
     <?php include "navbarup.php"; ?>
     <h2 class="text-center text-white">Daftar keranjang</h2>
     <?php include "produk_list.php" ?>
    
    </div>
     <?php include"navbar.php"; ?>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>