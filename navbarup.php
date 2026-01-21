<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <style>
        /* Navbar */
.navbar {
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    position: sticky;
}

.navbar-brand {
    font-size: 1.5rem;
    font-weight: bold;
    color: #5476B3 !important;
    display: flex;
    align-items: center;
}

.navbar .search-container input[type="search"] {
    width: 250px;
    border: 2px solid #5476B3;
    padding: 5px 15px;
    transition: all 0.3s ease;
}

.navbar .search-container input[type="search"]:focus {
    outline: none;
    box-shadow: 0 0 10px rgba(84, 118, 179, 0.5);
}

.navbar .search-container button {
    font-size: 1rem;
    font-weight: bold;
    transition: background 0.3s, transform 0.3s;
}

.navbar .search-container button:hover {
    background: #28a745;
    transform: scale(1.1);
    color: white;
}

.nav-link {
    font-size: 1rem;
    color: #6c757d;
    transition: color 0.3s ease;
    text-decoration: none;
}

.nav-link:hover {
    color: #5476B3;
}

.nav-link i {
    margin-right: 5px;
}

    </style>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#"><img src="image/logo.png"  alt="" class="src" width="50" height="50">TrenNexus</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="search-container">
            <form class="form-inline" method="get" action="list-kategori.php">
                <input class="form-control mr-sm-2" type="search" name="keyword" placeholder="Cari produk..." aria-label="Search" required>
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Cari</button>
            </form>
            </div>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="Aboutus/aboutus.php"><i class="fas fa-info-circle fa-lg"></i> Tentang Kami</a>
                </li>
            </ul>
        </div>
    </nav>
</body>
</html>