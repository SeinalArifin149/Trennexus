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
            cursor: pointer;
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
    </style>
</head>
<body>
    <?php 
    require "koneksi.php";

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

    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_FILES['profile_picture'])) {
        $target_dir = "uploads/"; // Folder penyimpanan gambar
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES['profile_picture']['name']);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi file
        if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif']) && $_FILES['profile_picture']['size'] <= 2000000) {
            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file)) {
                // Update kolom profile di database
                $update_query = "UPDATE users SET profile = '$target_file' WHERE id = '$sesi_user_id'";
                if (mysqli_query($conn, $update_query)) {
                    echo "<script>alert('Profile picture updated successfully!'); window.location.href = 'edit akun.php';</script>";
                } else {
                    echo "<script>alert('Failed to update profile picture in database.');</script>";
                }
            } else {
                echo "<script>alert('Failed to upload file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type or size. Only JPG, PNG, JPEG, GIF under 2MB allowed.');</script>";
        }
    }
     // Skrip untuk menyimpan data form
     if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['username'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $no_telp = mysqli_real_escape_string($conn, $_POST['no_telp']);
        $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

        $update_query = "UPDATE users SET username = '$username', email = '$email', no_telp = '$no_telp', alamat ='$alamat' WHERE id = '$sesi_user_id'";

        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Data has been updated successfully!'); window.location.href = 'Akun.php';</script>";
        } else {
            echo "<script>alert('Failed to update data.');</script>";
        }
    }
    ?>

    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white text-center">
                <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?></h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Profile Picture -->
                    <div class="col-md-4 text-center">
                        <form id="profilePictureForm" method="POST" enctype="multipart/form-data">
                            <label for="profile_picture">
                                <img src="<?php echo htmlspecialchars($user['profile'] ?: 'https://via.placeholder.com/150'); ?>" alt="Avatar" class="rounded-circle mb-3 img-thumbnail">
                            </label><br>
                            <input type="file" id="profile_picture" name="profile_picture" accept="image/*" style="display: none;">
                            <button type="submit" class="btn btn-success mt-3">Upload Photo</button>
                        </form>
                    </div>
                    <!-- User Details -->
                    <div class="col-md-8">
                        <h5>Account Edit</h5>
                        <form id="editForm" method="POST">
                            <ul class="list-group mb-4">
                                <label for="username">Username : </label>
                                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" placeholder="Enter Username"> 
                                <br>
                                <label for="email">Email : </label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" placeholder="Enter Email">
                                <br>
                                <label for="no_telp">No Telp : </label>
                                <input type="number" id="no_telp" name="no_telp" value="<?php echo htmlspecialchars($user['no_telp']); ?>" placeholder="Enter No Telp">
                                <label for="no_telp">Alamat : </label>
                                <input type="text" id="alamat" name="alamat" value="<?php echo htmlspecialchars($user['alamat']); ?>" placeholder="Enter alamat"> 
                                 
                                <br>
                            </ul>
                            <div class="text-end">
                                <button type="submit" class="btn btn-success mt-3">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
