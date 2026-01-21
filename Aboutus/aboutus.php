<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Trennexus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            color: #fff;
            font-family: 'Arial', sans-serif;
        }
        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: #1e3c72;
            transition: color 0.3s;
        }
        .navbar-brand:hover {
            color: #2a5298;
        }
        .nav-link {
            transition: color 0.3s;
        }
        .nav-link:hover {
            color: #2a5298;
        }
        h2 {
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
        .text-muted {
            line-height: 1.6;
            transition: transform 0.3s, opacity 0.3s;
        }
        .text-muted:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
        .content-subscribe {
            background: #1e3c72;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .content-subscribe a {
            color: #fff;
            transition: transform 0.3s;
        }
        .content-subscribe a:hover {
            transform: scale(1.2);
        }
        .navbar-bottom {
            background: #f8f9fa;
            border-top: 2px solid #ddd;
            box-shadow: 0 -4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-bottom .nav-link {
            color: #1e3c72;
            transition: transform 0.3s, color 0.3s;
        }
        .navbar-bottom .nav-link:hover {
            color: #2a5298;
            transform: scale(1.1);
        }

        .card {
    margin: 20px auto;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    background-color: #fff; 
    color: #333;
}

.card-title {
    font-size: 1.25rem;
    font-weight: bold;
    text-align: center; 
    margin-bottom: 10px;
}

.card-img-top {
    width: 100%;
    height: auto;
    aspect-ratio: 1/1;
    object-fit: cover; 
}


.card-body {
    padding: 20px;
    text-align: center;
}

.list-group-item {
    font-size: 1rem;
    border: none;
    padding: 10px 15px;
    background-color: #f8f9fa;
    transition: background-color 0.3s, transform 0.2s;
}

.list-group-item:hover {
    background-color: #e9ecef;
    transform: scale(1.02);
}

.text-muted {
    font-size: 0.9rem;
    color: #6c757d;
    text-align: justify; 
}

.content-subscribe h5 {
    font-weight: bold;
    color: #fff;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
}

.content-subscribe a {
    color: #fff;
    transition: color 0.3s, transform 0.3s;
}

.content-subscribe a:hover {
    color: #adb5bd;
    transform: scale(1.2);
}

.navbar-bottom {
    box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
}

.navbar-bottom .nav-link {
    color: #495057;
    font-size: 0.9rem;
    transition: color 0.3s, transform 0.3s;
}

.navbar-bottom .nav-link:hover {
    color: #1e3c72;
    transform: scale(1.1);
}

/* Gimmick Media Sosial tanpa background */
.social-media-bar {
    padding: 10px 0;
    margin-bottom: 20px; /* Jarak antara gimmick dan navbar bawah */
}

.social-icon {
    color: #fff; /* Warna ikon */
    margin: 0 15px; /* Jarak antar ikon */
    cursor: not-allowed; /* Tidak bisa diklik */
}

.social-icon i {
    transition: transform 0.3s;
}

.social-icon i:hover {
    transform: scale(1.1); /* Efek hover untuk tampilan */
}



</style>


    </style>
</head>
<body>
<?php include "../navbarup.php"
?>1


<div class="container my-5">
    <h2 class="text-center">Tentang Kami</h2>
    <div class="row justify-content-center">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="card">
                <img src="Seinal.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">SEINAL ARIFIN</p>
                    <p class="card-text">230411100149</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Tambah Admin</li>
                        <li class="list-group-item">Status Pemesanan</li>
                        <li class="list-group-item">Struk</li>
                        <li class="list-group-item">Akun</li>
                        <li class="list-group-item">Edit Akun</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="card">
                <img src="Fahri.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">FAHRIZAL UMAM</p>
                    <p class="card-text">230411100056</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Login</li>
                        <li class="list-group-item">Tampilan Admin</li>
                        <li class="list-group-item">Tampilan Kategori</li>
                        <li class="list-group-item">Edit Kategori</li>
                        <li class="list-group-item">Tampilan Tambah Produk</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="card">
                <img src="NUR.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NUR JENNAH</p>
                    <p class="card-text">230411100038</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Deskripsi Produk</li>
                        <li class="list-group-item">Tampilan Spesifikasi</li>
                        <li class="list-group-item">Metode Pembayaran</li>
                        <li class="list-group-item">Edit User</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="AMELIA.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">AMELIA SAFITRI</p>
                    <p class="card-text">230411100039</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Edit Produk</li>
                        <li class="list-group-item">Tampilan Produk</li>
                        <li class="list-group-item">Search</li>
                        <li class="list-group-item">Check Out</li>
                        <li class="list-group-item">Metode Pembarayan</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="Herly.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">HERLY NABILA SAHQI PUTRI WANDANI</p>
                    <p class="card-text">230411100022</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Sign-up</li>
                        <li class="list-group-item">Tampilan Beranda</li>
                        <li class="list-group-item">Tampilan Favorite</li>
                        <li class="list-group-item">Tampilan Keranjang</li>
                        <li class="list-group-item">About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gimmick Media Sosial -->
<nav class="navbar navbar-light social-media-bar justify-content-center">
    <div class="d-flex justify-content-center">
        <div class="social-icon">
            <i class="fab fa-instagram fa-2x"></i>
        </div>
        <div class="social-icon">
            <i class="fab fa-twitter fa-2x"></i>
        </div>
        <div class="social-icon">
            <i class="fab fa-facebook fa-2x"></i>
        </div>
        <div class="social-icon">
            <i class="fab fa-whatsapp fa-2x"></i>
        </div>
    </div>
</nav>



<?php include "../navbar.php" ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
