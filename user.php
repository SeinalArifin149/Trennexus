<?php
session_start();
require "koneksi.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$queryUsers = mysqli_query($conn, "SELECT * FROM users");
$jumlahUsers = mysqli_num_rows($queryUsers);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fontawesome/css/fontawesome.min.css">
    <title>Admin kuasa</title>
    <style>
        /* Tambahkan gaya CSS seperti pada kode awal Anda */
    </style>
</head>
<body>
<?php include "navbaradmin.php"; ?>
<div class="container mt-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">User</li>
        </ol>
    </nav>
    <h3>Tambah Admin</h3>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username" class="form-control">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
         <label for="no_telp" class="form-label">No Telp</label>
            <input type="number" id="no_telp" name="no_telp" class="form-control">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4" class="form-control"></textarea>
        </div>
        <!-- <div class="mb-3">
            <label for="image" class="form-label">Foto Profil</label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
        </div> -->
        <button class="btn btn-primary" type="submit" name="simpan_user">Simpan</button>
    </form>

    <?php
    if (isset($_POST['simpan_user'])) {
        $username = htmlspecialchars($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $no_telp = htmlspecialchars($_POST['no_telp']);
        $email = htmlspecialchars($_POST['email']);
        $alamat = htmlspecialchars($_POST['alamat']);
        // $role = htmlspecialchars($_POST['role']);
        // $imageName = null;

        // if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        //     $imageName = uniqid() . '-' . $_FILES['image']['name'];
        //     move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
        // }

        $stmt = mysqli_prepare($conn, "SELECT username FROM users WHERE username=? OR email=?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo '<div class="alert alert-warning mt-3">Username atau Email sudah ada</div>';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, no_telp, email, alamat, role, profile) VALUES (?, ?, ?, ?, ?, 'admin', ?)");

// Bind parameter
mysqli_stmt_bind_param($stmt, "ssssss", $username, $password, $no_telp, $email, $alamat, $profile);
            $querySimpan = mysqli_stmt_execute($stmt);

            if ($querySimpan) {
                echo '<div class="alert alert-success mt-3">User berhasil ditambahkan</div>';
                echo '<meta http-equiv="refresh" content="1; url=user.php" />';
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
    ?>

    <h2 class="mt-5">List Aktor</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>No Telp</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($jumlahUsers == 0) {
                    echo '<tr><td colspan="8" class="text-center">Data user tidak ada</td></tr>';
                } else {
                    $no = 1;
                    while ($data = mysqli_fetch_array($queryUsers)) {
                        echo '<tr>';
                        echo "<td>{$no}</td>";
                        echo "<td>{$data['username']}</td>";
                        echo "<td>{$data['no_telp']}</td>";
                        echo "<td>{$data['email']}</td>";
                        echo "<td>{$data['alamat']}</td>";
                        echo "<td>{$data['role']}</td>";
                        // echo "<td><img src='" . $data['profile'] . "' width='50'></td>";
                        echo '<td>';
                        
                        echo ' <a href="user-edit.php?x=' . $data['id'] . '" class="btn btn-warning btn-sm">Edit</a>';
                        echo ' <a href="user-delete.php?x=' . $data['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this user?\')">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                        $no++;
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="fontawesome/js/all.min.js"></script>
</body>
</html>
