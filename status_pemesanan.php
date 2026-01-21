<?php 
session_start();
require "koneksi.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// echo '<pre>';
// print_r($_SESSION); // Atau bisa menggunakan var_dump($_SESSION);
// echo '</pre>';
$sesi_user_id = $_SESSION['user_id'];

// Query untuk mengambil data transaksi berdasarkan user_id
$querystatus = "SELECT 
    transaksi.id AS transaksi_id, 
    transaksi.user_id, 
    transaksi.id_produk, 
    transaksi.tanggal_pesan, 
    transaksi.status, 
    produk.id AS produk_id, 
    produk.nama, 
    produk.harga, 
    transaksi.total 
FROM 
    transaksi 
JOIN 
    produk 
ON 
    transaksi.id_produk = produk.id 
WHERE 
    transaksi.user_id = '$sesi_user_id';";
$result = mysqli_query($conn, $querystatus);
// $status = mysqli_fetch_assoc($result);
$queryuser = "SELECT * FROM users WHERE id = '$sesi_user_id'";
$resultuser = mysqli_query($conn,$queryuser);
$user = mysqli_fetch_assoc($resultuser);
// var_dump($user);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pemesanan</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .status-icon {
            font-size: 2rem;
            margin-right: 10px;
        }

        .status-icon.processing {
            color: #f0ad4e;
        }

        .status-icon.success {
            color: #28a745;
        }

        .status-icon.failed {
            color: #dc3545;
        }

        .status-icon.shipped {
            color: #007bff;
        }

        .card.processing {
            border-left: 5px solid #f0ad4e;
        }

        .card.success {
            border-left: 5px solid #28a745;
        }

        .card.failed {
            border-left: 5px solid #dc3545;
        }
        
        .card.shipped {
            border-left: 5px solid #007bff;
        }
        .navbar {
    margin-left: auto;
    margin-right: auto;
}
body{
    margin-top: 70px;
    margin-bottom: 70px;
    padding-bottom: 70px;
}

</style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center text-white mb-5">Status Pemesanan</h1>
        <?php while ($status = mysqli_fetch_assoc($result)) : ?>
             

        <div class="row justify-content-center">
           
            <!-- Card dinamis untuk setiap transaksi -->
                <div class="col-md-6">
                    <div class="card <?= getCardClass($status['status']) ?> p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas <?= getStatusIcon($status['status']) ?> status-icon <?= getIconClass($status['status']) ?>"></i>
                                <div>
                                    <h5 class="card-title mb-1">Pesanan #<?= $status['transaksi_id'] ?></h5>
                                    <p class="mb-1 text-muted">Tanggal: <?= $status['tanggal_pesan'] ?></p>
                                    <span class="badge <?= getBadgeClass($status['status']) ?>"><?= getStatusLabel($status['status']) ?></span>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#orderDetailsModal" onclick="loadDetails('<?= $status['id_produk'] ?>', '<?= getStatusLabel($status['status']) ?>')">Lihat Detail</button>
                                <?php if ($status['status'] == 'proses'): ?>
                                    <form method="POST" action="" style="display:inline;">
                                        <input type="hidden" name="orderId" value="<?= $status['id_produk'] ?>">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal" onclick="cancelOrderAndRedirect(<?= $status['id_produk'] ?>)">Batalkan </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                        </div>
                    </div>
                </div>
                </div>
                </div>
                
                <!-- Modal untuk Detail Pemesanan -->
                <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderDetailsModalLabel">Detail Pemesanan</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>ID Pemesanan:</strong> <?= $status['transaksi_id']?></p>
                    <p><strong>Status:</strong> <span id="orderStatus"></span></p>
                    <p><strong>Produk:</strong><?= $status['nama'] ?></p>
                    <p><strong>Alamat Pengiriman:</strong> <?= $user['alamat']?></p>
                    <p><strong>Total Pembayaran:</strong> <?= $status['total']?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <?php endwhile; ?>1
    
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function loadDetails(orderId, orderStatus) {
            document.getElementById('orderId').textContent = orderId;
            document.getElementById('orderStatus').textContent = orderStatus;
        }
        </script>
        <?php include "navbar.php"; ?>

    <?php 
    // Fungsi PHP untuk menentukan kelas CSS sesuai status
    function getCardClass($status) {
        switch ($status) {
            case 'proses': return 'processing';
            case 'dikirim': return 'shipped';
            case 'complete': return 'success';
            case 'cancel': return 'failed';
            default: return '';
        }
    }

    // Fungsi untuk menentukan ikon sesuai status
    function getStatusIcon($status) {
        switch ($status) {
            case 'proses': return 'fa-clock';
            case 'dikirim': return 'fa-truck';
            case 'complete': return 'fa-check-circle';
            case 'cancel': return 'fa-times-circle';
            default: return '';
        }
    }

    // Fungsi untuk menentukan kelas ikon sesuai status
    function getIconClass($status) {
        switch ($status) {
            case 'proses': return 'processing';
            case 'dikirim': return 'shipped';
            case 'complete': return 'success';
            case 'cancel': return 'failed';
            default: return '';
        }
    }

    // Fungsi untuk menentukan kelas badge sesuai status
    function getBadgeClass($status) {
        switch ($status) {
            case 'proses': return 'badge-warning';
            case 'dikirim': return 'badge-info';
            case 'complete': return 'badge-success';
            case 'cancel': return 'badge-danger';
            default: return '';
        }
    }
    
    // Fungsi untuk mendapatkan label status
   // Fungsi untuk mendapatkan label status
function getStatusLabel($status) {
    switch ($status) {
        case 'proses': return 'Sedang Diproses';
        case 'dikirim': return 'Dikirim';
        case 'complete': return 'Sukses Dikirim'; // Perubahan disini
        case 'cancel': return 'Dibatalkan';
        default: return 'Unknown';
    }
}

    ?>
    <script>
    function cancelOrderAndRedirect(orderId) {
    // Konfirmasi pembatalan
    if (confirm("Apakah Anda yakin ingin membatalkan pesanan ini?")) {
        // Buat form secara dinamis
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "cancel_order.php";

        // Tambahkan input hidden untuk menyimpan parameter order_id
        const inputOrderId = document.createElement("input");
        inputOrderId.type = "hidden";
        inputOrderId.name = "order_id";
        inputOrderId.value = orderId;
        
        // Tambahkan input hidden ke form
        form.appendChild(inputOrderId);

        // Tambahkan form ke body dan submit
        document.body.appendChild(form);
        form.submit();
    }
}


</script>

</body>
</html>
