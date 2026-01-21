<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .card {
            border-radius: 15px;
        }

        .card-header {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        img {
            width: 150px;
            height: 150px;
        }

        .list-group-item {
            border: none;
            background-color: #f8f9fa;
            font-size: 1rem;
        }

        .btn-outline-primary {
            border-radius: 50px;
            padding: 10px 20px;
        }

        .btn-danger {
            border-radius: 50px;
            padding: 10px 20px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }
    </style>
</head>
<body>
<?php
include "koneksi.php";
session_start();

// Menampilkan error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first!'); window.location.href = 'login.php';</script>";
    exit;
}

$sesi_user_id = $_SESSION['user_id'];

// Query untuk mendapatkan data user
$sesi_user_id = mysqli_real_escape_string($conn, $sesi_user_id);
$query = "SELECT * FROM users WHERE id = '$sesi_user_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    $user = [
        'username' => 'Unknown',
        'email' => 'unknown@example.com',
        'role' => 'Guest',
        'joined' => 'N/A',
        'no_telp' => '',
        'profile' => 'https://via.placeholder.com/150'
    ];
}
?>


   
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h2>Welcome <?php echo htmlspecialchars($user['username']);  ?> kuh</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Profile Picture -->
                    <div class="col-md-4 text-center">
                        <img src="<?php echo htmlspecialchars($user['profile']); ?>" alt="Avatar" class="rounded-circle mb-3 img-thumbnail">
                        <h4><?php echo htmlspecialchars($user['username']);  ?></h4>
                        <button class="btn btn-outline-primary mt-3">
                         <a href="edit akun.php">Edit Profile</a>
                        </button>
                    </div>
                    <!-- User Details -->
                    <div class="col-md-8">
                        <h5>Account Details</h5>
                        <ul class="list-group mb-4">
                            <li class="list-group-item"><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></li>
                            <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></li>
                            <li class="list-group-item"><strong>No telp:</strong> <?php echo htmlspecialchars($user['no_telp']); ?></li>
                            <li class="list-group-item"><strong>alamat:</strong> <?php echo htmlspecialchars($user['alamat']); ?></li>
                        </ul>
                        <div class="text-end">
                            <div class="btn btn-primary mt-3" onclick="status_pemesanan()">
                            Status Pemesanan
                            </div>
                        </div>
                        <!-- Logout -->
                        <div class="text-end">
                            <button class="btn btn-danger mt-3" onclick="logout()">Logout</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php 
    include "navbar.php";
    ?>

    <script>
        function logout() {
            if (confirm('apakah anda yakin ingink keluar cuy?')) {
                window.location.href = 'logout.php';
            }
        }
        function status_pemesanan(){
            window.location.href = 'status_pemesanan.php';
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
