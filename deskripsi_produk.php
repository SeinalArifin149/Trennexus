<?php 
session_start();
if (isset($_GET['id_produk'])) {
    $product_id = intval($_GET['id_produk']); // Ambil ID produk dari URL
    $_SESSION['id_product'] = $product_id; // Simpan ID produk di sesi
} else {
    die("ID produk tidak ditemukan."); // Jika ID tidak ada, hentikan eksekusi
}

require "koneksi.php";

// Mengambil data produk berdasarkan ID produk
$query = "SELECT * FROM produk WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id); // Binding parameter untuk menghindari SQL injection
$stmt->execute();
$result = $stmt->get_result();

$produk = [];
if ($result->num_rows > 0) {
    $produk = $result->fetch_assoc(); // Ambil data produk pertama saja
} else {
    die("Produk tidak ditemukan.");
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Produk</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <style>
        /* Style tetap sama */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 100px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .product-content {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }
        .swiper-container {
            width: 100%;
            max-width: 600px;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }
        .swiper-slide img {
            width: 80%; /* Gambar menggunakan 80% dari lebar container */
            height: auto; /* Tinggi otomatis agar proporsional */
            object-fit: contain; /* Menjaga gambar tetap proporsional */
            padding: 10px; /* Memberikan ruang di sekitar gambar */
            border-radius: 8px; /* Tambahkan efek sudut membulat (opsional) */
        }
        
        .swiper-button-prev,
        .swiper-button-next {
            color: #fff;
        }
        .swiper-pagination-bullet-active {
            background: #ff4500;
        }
        .product-description {
            flex: 1;
            padding: 20px;
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            border-radius: 12px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .product-description h2 {
            margin-top: 0;
            color: #ffdf85;
        }
        .product-description ul {
            list-style: none;
            padding: 0;
        }
        .product-description li {
            margin: 8px 0;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        .footer button {
            padding: 12px 20px;
            background-color: #ff4500;
            border: none;
            color: white;
            border-radius: 8px;
            flex: 1;
            margin: 0 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .footer button:hover {
            background-color: #e13f00;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .modal-content h3 {
            margin: 0 0 10px;
            color: #333;
        }
        .modal-content button {
            background-color: #ff4500;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="product-content">
        <!-- Bagian Gambar Produk -->
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <!-- Menampilkan gambar produk -->
                <div class="swiper-slide"><img src="image/<?= $produk['foto'] ?>" alt="<?= $produk['nama'] ?>"></div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
        
        <!-- Bagian Deskripsi Produk -->
        <div class="product-description">
            <h2><?= $produk['nama'] ?></h2>
            <p><?= $produk['detail'] ?></p>
        </div>
    </div>
</div>

<div class="footer">
    <button onclick="tambahKeranjang()">Kembali</button>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <h3 id="modal-message"></h3>
        <button onclick="closeModal()">Tutup</button>
    </div>
</div>

<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    // Inisialisasi Swiper
    var swiper = new Swiper('.swiper-container', {
        loop: true,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: false,
    });

    // Fungsi untuk menampilkan modal
    function showModal(message) {
        const modal = document.getElementById('modal');
        document.getElementById('modal-message').textContent = message;
        modal.style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }

    // Fungsi untuk menambah produk ke keranjang
    function tambahKeranjang() {
        window.history.back();
    }

    // Fungsi untuk membeli produk
    function beliSekarang() {
        window.location.href = 'checkout.php';
    }
</script>

</body>
</html>
