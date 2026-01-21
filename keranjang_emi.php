<?php
session_start(); // Memulai sesi
require "koneksi.php";
echo '<pre>';
print_r($_SESSION);
print_r($_POST); // Atau bisa menggunakan var_dump($_SESSION);
echo '</pre>';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Jika data keranjang dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input'); // Mengambil data JSON dari request POST
    $data = json_decode($json, true); // Mengubah JSON menjadi array PHP

    if (is_array($data)) {
        $_SESSION['keranjang'] = []; // Set sesi keranjang dengan data baru
        foreach ($data as $item) {
            $_SESSION['keranjang'][] = [
                'id' => $item['id'],
                'nama' => $item['nama'],
                'harga_satuan' => $item['harga'],
                'jumlah' => $item['jumlah'],
                'ukuran' => $item['ukuran'], // Tambahkan ukuran
                'total_harga' => $item['harga'] * $item['jumlah'],
            ];
        }
    }

    // Balasan JSON untuk konfirmasi
    echo json_encode(['success' => true]);
    exit;
}

// Fungsi untuk menghapus item dari keranjang berdasarkan ID
if (isset($_GET['hapus_id'])) {
    $hapusId = $_GET['hapus_id'];
    if (isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = array_filter($_SESSION['keranjang'], function ($item) use ($hapusId) {
            return $item['id'] != $hapusId;
        });
    }
    header("Location: keranjang.php"); // Refresh halaman
    exit;
}

// Periksa apakah keranjang sudah ada di sesi
$keranjang = isset($_SESSION['keranjang']) ? $_SESSION['keranjang'] : [];
$totalKeseluruhan = 0;

if (!empty($keranjang)) {
    foreach ($keranjang as $item) {
        $totalKeseluruhan += $item['total_harga'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<style>
 /* CSS Navbar bawah tetap sama seperti sebelumnya */
.navbar-bottom {
    background: #fff;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    position: fixed;
    bottom: 0;
    width: 100%;
    z-index: 1030;
    box-shadow: 0 -1px 5px rgba(0, 0, 0, 0.1);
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
</style>
<body style="background: linear-gradient(90deg, #1e3c72, #2a5298)">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#"><img src="image/logobaru.png" alt="" class="src" width="50" height="50">TrenNexus</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-info-circle fa-lg"></i> Tentang Kami</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="container mt-5">
        <h2 class="text-white">Keranjang Belanja</h2>
        <?php if (!empty($keranjang)): ?>
            <table class="table table-bordered table-striped bg-white">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan (Rp)</th>
                        <th>Jumlah</th>
                        <th>Ukuran</th>
                        <th>Total Harga (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($keranjang as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['nama']) ?></td>
                            <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                            <td><?= $item['jumlah'] ?></td>
                            <td><?= htmlspecialchars($item['ukuran']) ?></td> <!-- Tampilkan ukuran -->
                            <td>Rp <?= number_format($item['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="keranjang.php?hapus_id=<?= $item['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total Keseluruhan</strong></td>
                        <td>Rp <?= number_format($totalKeseluruhan, 0, ',', '.') ?></td>
                        <td>
                            <a href="checkout.php" class="btn btn-success btn-sm">Checkout</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-white">Keranjang Anda kosong.</p>
        <?php endif; ?>
    </div>
    <!-- Navbar Bottom -->
    <?php include"navbar.php";?>
</body>
</html>