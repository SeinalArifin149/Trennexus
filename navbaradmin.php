<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fontawesome/css/fontawesome.min.css">
    <title>Document</title>
    <style>
          /* Navbar Styling */
  .navbar {
    background: linear-gradient(90deg, #1e3c72, #2a5298);
  }

  .navbar-brand {
    font-weight: bold;
    color: #f0f8ff;
    transition: color 0.3s ease;
  }

  .navbar-brand:hover {
    color: #00d1b2;
  }

  .navbar-nav .nav-link {
    color: #dcdcdc;
    transition: color 0.3s ease;
  }

  .navbar-nav .nav-link:hover {
    color: #ffffff;
  }

  .btn-primary {
    background-color: #007bff;
    border: none;
    transition: background-color 0.3s ease, transform 0.3s ease;
  }

  .btn-primary:hover {
    background-color: #0056b3;
    transform: scale(1.05);
  }

  /* Media Query untuk Responsiveness */
  @media (max-width: 768px) {
    .breadcrumb {
      text-align: center;
    }

    .sunmary-kategori, .sunmary-produk {
      text-align: center;
    }

    .sunmary-kategori i, .sunmary-produk i {
      margin-bottom: 10px;
    }
  }

  nav.navbar {
    background-color: #34495e; /* Dark Blue */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease; /* Smooth transition for hover effects */
}

/* Navbar Hover Animation */
nav.navbar:hover {
    background-color: #2c3e50; /* Slightly Darker Blue */
    transform: translateY(-5px); /* Lift navbar slightly */
    box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2); /* More prominent shadow */
}

.sunmary-user {
    background: linear-gradient(135deg, #044cdb, #525cdf);
    border-radius: 15px;
    color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
      <img src="image/logo.png" alt="Logo" width="40" class="d-inline-block align-text-top">
      TRENNEXUS
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-uppercase" href="index.php">
            <i class="fas fa-home me-2"></i>Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="kategori.php">
            <i class="fas fa-th-list me-2"></i>Kategori
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="produk.php">
            <i class="fas fa-box-open me-2"></i>Produk
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="user.php">
          <i class="fa-solid fa-user "></i>user
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-primary btn-sm px-4 rounded-pill text-uppercase" href="logout.php">
            Logout <i class="fas fa-sign-out-alt ms-2"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</body>
</html>