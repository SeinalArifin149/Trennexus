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

    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#"><i class="fas fa-store"></i> TrenNexus</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="search-container">
            <form class="d-flex" method="get" action="list-kategori.php">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Cari produk..." aria-label="Search" required>
                <button class="btn btn-outline-success" type="submit">Cari</button>
            </form>
        </div>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="aboutus.php"><i class="fas fa-info-circle fa-lg"></i> Tentang Kami</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <h2 class="text-center">Tentang Kami</h2>
    <div class="row justify-content-center">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="card">
                <img src="" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NAMA:</p>
                    <p class="card-text">NIM:</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="col-md-4">
            <div class="card">
                <img src="image/FAHRI.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NAMA:</p>
                    <p class="card-text">NIM:</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="card">
                <img src="image/Herly.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NAMA:</p>
                    <p class="card-text">NIM:</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="image/AMELIA.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NAMA:</p>
                    <p class="card-text">NIM:</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="image/NUR.jpg" class="card-img-top" alt="...">
                <div class="card-body">
                    <p class="card-text">NAMA:</p>
                    <p class="card-text">NIM:</p>
                    <p class="card-text">INTERFACE:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                        <li class="list-group-item">A second item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                        <li class="list-group-item">A third item</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include"navbar.php";?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>1