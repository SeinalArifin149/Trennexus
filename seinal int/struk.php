<?php 
session_start();
require "koneksi.php";

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Menghitung ukuran sesi
// $sesi_serialized = serialize($_SESSION); // Serialisasi data sesi
// $ukuran_sesi = strlen($sesi_serialized); // Menghitung panjang string

// echo "Ukuran sesi: " . $ukuran_sesi . " bytes<br>";

$ukuran_id = $_SESSION['ukuran_id'] ?? null;
$jumlah_dipilih = $_SESSION['jumlah_dipilih'] ?? null;
$username = $_SESSION['username'] ?? null;
$tanggal_CO = $_SESSION['checkout_date'] ?? null;
$bank = $_GET['payment_method'] ?? null;

// Menampilkan Username

$id_product = $_SESSION['id_produk'] ?? null;
$id_user = $_SESSION['user_id'] ?? null;
$query = "SELECT * FROM produk WHERE id = $id_product";
$result = mysqli_query($conn, $query);

// Mengecek apakah query berhasil dan mengambil data produk
if (mysqli_num_rows($result) > 0) {
    while ($produk = mysqli_fetch_assoc($result)) {
        $produk_nama = $produk['nama'];
        $produk_harga = $produk['harga'];
        $produk_stok = $produk['ketersediaan_stok'];
        $produk_detail = $produk['detail'];
        $produk_foto = $produk['foto'];
    }
} else {
    echo "<p>Tidak ada produk yang ditemukan.</p>";
}
$subtotal = $produk_harga * $jumlah_dipilih;
$_SESSION['subtotal'] = $subtotal;

// Ambil data dari session
$sesi_user_id = $_SESSION['user_id'] ?? null;
$subtotal = $_SESSION['subtotal'] ?? 0;

// Query SQL dengan interpolasi variabel
$querytransaksi = "INSERT INTO `transaksi` (`id`, `user_id`, `total`, `status`, `tanggal_pesan`, `id_produk`) 
VALUES (NULL, '$sesi_user_id', '$subtotal', 'proses', '$tanggal_CO', '$id_product')";

;
mysqli_query($conn,$querytransaksi);
$queryshtransaksi = "SELECT * FROM transaksi WHERE user_id =  '$id_user'";
$resultshow = mysqli_query($conn,$queryshtransaksi);
if (mysqli_num_rows($result) > 0) {
    while ($transaksi = mysqli_fetch_assoc($resultshow)) {
        $transaksi_id= $transaksi['id'];
        
    }
} else {
    echo "<p>Tidak ada produk yang ditemukan.</p>";
}
// echo "<pre>";
// var_dump($_SESSION); 
// var_dump($_GET);// Atau gunakan var_dump() untuk lebih detail
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h3>BUKTI PEMBELIAN</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6><strong>Transaksi ID:</strong> <?php echo"
                        $transaksi_id"?></h6>
                        <h6><strong>Tanggal pembelian:</strong> <?php echo "$tanggal_CO"; ?></h6>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6><strong>Pembeli:</strong> <?php echo "$username"; ?></h6>
                        <h6><strong>Payment Method:</strong> <?php echo "$bank"; ?></h6>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>item</th>
                            <th>Harga produk</th>
                            <th>Jumlah</th>
                            <th>foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo "$produk_nama"; ?></td>
                            <td><?php echo "Rp " . number_format($produk_harga, 0, ',', '.'); ?></td>
                            <td><?php echo "$jumlah_dipilih"; ?></td>
                            <td><img src="../image/<?php echo $produk_foto; ?>" alt="Foto Produk" width="100"></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Subtotal</th>
                            <th><?php echo number_format($subtotal, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>

                <div class="text-center mt-4">
                    <h5 class="text-success">(: Terima kasih atas pembeliannya :)</h5>
                    <p>Jika anda mempunyai pertanyaan silahkan kontak admin @Fahrizalyuman.com</p>
                </div>
            </div>
            <div class="card-footer text-center">
                <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
                <a href="../beranda.php" class="btn btn-secondary">Return to Home</a>
            </div>
            <button onclick="status()">Lihat Status Pesanan saya</button>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function status() {
            window.location.href = '../status_pemesanan.php'; // Pastikan ini adalah URL yang benar
        }
    </script>
</body>
</html>
