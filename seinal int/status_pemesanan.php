<?php 
session_start();
require "koneksi.php";

$sesi_user_id = $_SESSION['user_id'];

// Query untuk mengambil data transaksi berdasarkan user_id
$querystatus = "SELECT * FROM transaksi WHERE user_id = '$sesi_user_id'";
$result = mysqli_query($conn, $querystatus);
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
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center text-white mb-5">Status Pemesanan</h1>

        <div class="row justify-content-center">
            <?php while ($status = mysqli_fetch_assoc($result)): ?>
                <!-- Card dinamis untuk setiap transaksi -->
                <div class="col-md-6">
                    <div class="card <?= getCardClass($status['status']) ?> p-4 mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas <?= getStatusIcon($status['status']) ?> status-icon <?= getIconClass($status['status']) ?>"></i>
                                <div>
                                    <h5 class="card-title mb-1">Pesanan #<?= $status['id'] ?></h5>
                                    <p class="mb-1 text-muted">Tanggal: <?= $status['checkout_date'] ?></p>
                                    <span class="badge <?= getBadgeClass($status['status']) ?>"><?= getStatusLabel($status['status']) ?></span>
                                </div>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#orderDetailsModal" onclick="loadDetails('<?= $status['id'] ?>', '<?= getStatusLabel($status['status']) ?>')">Lihat Detail</button>
                                <?php if ($status['status'] == 'proses'): ?>
                                    <form method="POST" action="" style="display:inline;">
                                        <input type="hidden" name="orderId" value="<?= $status['id'] ?>">
                                        <button type="submit" name="cancelOrder" class="btn btn-danger btn-sm">Batalkan</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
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
                    <p><strong>ID Pemesanan:</strong> <span id="orderId"></span></p>
                    <p><strong>Status:</strong> <span id="orderStatus"></span></p>
                    <p><strong>Produk:</strong> Laptop ASUS Zenbook 14</p>
                    <p><strong>Alamat Pengiriman:</strong> Jl. Mawar No. 15, Surabaya</p>
                    <p><strong>Total Pembayaran:</strong> Rp 14.500.000</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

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
    function getStatusLabel($status) {
        switch ($status) {
            case 'proses': return 'Sedang Diproses';
            case 'dikirim': return 'Dikirim';
            case 'complete': return 'Sukses';
            case 'cancel': return 'Dibatalkan';
            default: return 'Unknown';
        }
    }
    ?>
</body>
</html>
