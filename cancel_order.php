<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];

    // Query untuk mengupdate status transaksi
    $query = "UPDATE transaksi SET status = 'cancel' WHERE id_produk = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $orderId);

    if ($stmt->execute()) {
        echo "Pesanan berhasil dibatalkan.";
        header("Location: status_pemesanan.php");  // Redirect ke halaman status pemesanan
        exit();
    } else {
        echo "Gagal membatalkan pesanan.";
    }
    $stmt->close();
} else {
    echo "Permintaan tidak valid.";
}

$conn->close();
?>
