<?php session_start();
// echo '<pre>';
// print_r($_SESSION); // Atau bisa menggunakan var_dump($_SESSION);
// echo '</pre>';
require "koneksi.php";
// Pastikan ID produk ada di URL
if (isset($_GET['id_produk'])) {
    $_SESSION['id_produk'] = intval($_GET['id_produk']); // Memperbarui ID produk di sesi
    $product_id = $_SESSION['id_produk']; }
// } else {
//     die("ID produk tidak ditemukan."); // Jika ID tidak ada, hentikan eksekusi
// }

// Query untuk detail produk
$query = "SELECT id, nama, foto, harga, detail, ketersediaan_stok, kategori_id FROM produk WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$produk = $result->fetch_assoc();
$stmt->close();

// $querystok = 'SELECT * from produk_ukuran WHERE produk_id = "$product_id" ';
// $stmt = $conn->prepare($query);
// $stmt->bind_param("i", $product_id);
// $stmt->execute();
// $result_ukuran = $stmt->get_result();
// $ukuran_produk = $result_ukuran->fetch_assoc();
// $stmt->close();

// Query untuk produk terkait
$queryprodukterkait = mysqli_query($conn, "
    SELECT * FROM produk 
    WHERE kategori_id='" . $produk['kategori_id'] . "' 
    AND id != '" . $product_id . "' 
    LIMIT 4
");

// Query untuk ukuran produk
$query_ukuran = $conn->prepare("
    SELECT u.id AS ukuran_id, u.nama AS ukuran_nama, pu.stok AS ukuran_stok
    FROM produk_ukuran pu
    JOIN ukuran u ON pu.ukuran_id = u.id
    WHERE pu.produk_id = ?
");
$query_ukuran->bind_param("i", $product_id);
$query_ukuran->execute();
$result_ukuran = $query_ukuran->get_result();
$ukuran_list = $result_ukuran->fetch_all(MYSQLI_ASSOC);
$query_ukuran->close();


?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
        <title>Detail Produk</title>
        <style>
            /* Tambahkan styling sesuai kebutuhan */
            .short-description {
            display: -webkit-box;
            -webkit-line-clamp: 3; /* Membatasi deskripsi menjadi 3 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#"><i class="fas fa-store"></i> TrenNexus</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Tentang Kami</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <div class="product-content row">
        <div class="col-md-6">
            <img src="image/<?php echo $produk['foto']; ?>" alt="<?php echo htmlspecialchars($produk['nama']); ?>" class="img-fluid">
        </div>
        <div class="col-md-6">
            <h2><?php echo htmlspecialchars($produk['nama']); ?></h2>
            <p class="short-description"><?php echo htmlspecialchars($produk['detail']); ?></p>
            <a href="deskripsi_produk.php?id_produk=<?php echo $produk['id']; ?>" class="btn btn-primary">Lihat Detail Produk</a>
            <button onclick="tambahKeranjang(<?php echo $product_id?>)" 
                class="btn btn-primary">
                Tambah ke Keranjang
            </button>
            <p>Harga: Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
            <!-- <p>Stok: <?php echo htmlspecialchars($produk['ketersediaan_stok']); ?></p> -->
            <p>Ukuran</p>
             <form action="checkout.php" method="POST">
    <table border="1">
        <tr>
            <td>Pilih</td>
            <td>Ukuran</td>
            <td>Stok</td>
        </tr> 
        <?php foreach ($ukuran_list as $ukuran): ?>
            <tr>
                <td>
                    <input type="radio" name="ukuran_id" value="<?php echo $ukuran['ukuran_id']; ?>" <?php echo $ukuran['ukuran_stok'] > 0 ? '' : 'disabled'; ?> >
                </td>
                <td>
                    <?php echo htmlspecialchars($ukuran['ukuran_nama']); ?> 
                </td>
                <td><?php echo $ukuran['ukuran_stok']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <label for="jumlah">Jumlah:</label>
    <input type="number" name="jumlah" id="jumlah" min="1" required>

    <button type="submit" name="submit">Lanjut ke Checkout</button>
<?php 
?>
<form action="keranjang.php" method="POST">
    
    </form>
    </div>
    </div>
    
<script>
    function tambahKeranjang(id) {
        window.location.href = "keranjang.php"; 
        // const xhr = new XMLHttpRequest();
        // xhr.open("POST", "keranjang.php", true);
        // xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        // xhr.onreadystatechange = function () {
        //     if (xhr.readyState === 4 && xhr.status === 200) {
        //         const response = JSON.parse(xhr.responseText);
        //         alert(response.message);
        //     }
        // };
        // xhr.send("id=" + id);
    }

    function beliSekarang(id) {
        window.location.href = "checkout_real.php?id_produk=" + id;
    }
<?php ?>
</script>
<script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    updateKeranjangCount();  // Update jumlah keranjang saat halaman dimuat
    kirimKeranjangKeServer(); // Kirim data ke server saat halaman dimuat
});


function tambahKeranjang(id) {
    const ukuranTerpilih = document.querySelector('input[name="ukuran"]:checked');
    const jumlahInput = document.getElementById('jumlah');
    const jumlah = parseInt(jumlahInput.value, 10);


    if (!ukuranTerpilih) {
        alert("Silakan pilih ukuran sebelum menambahkan ke keranjang.");
        return;
    }

    if (jumlah <= 0) {
        alert("Jumlah produk harus lebih dari nol.");
        return;
    }

    const produkNama = "<?php echo addslashes($produk['nama']); ?>";
    const produkHarga = <?php echo $produk['harga']; ?>;
    const ukuran = ukuranTerpilih.value;


    let keranjang = JSON.parse(localStorage.getItem('keranjang')) || [];

    const produkIndex = keranjang.findIndex(item => item.id === id && item.ukuran === ukuran);
    if (produkIndex > -1) {
        keranjang[produkIndex].jumlah += jumlah;
    } else {
        keranjang.push({
            id: id,
            nama: produkNama,
            harga: produkHarga,
            jumlah: jumlah,
            ukuran: ukuran
        });
    }

    localStorage.setItem('keranjang', JSON.stringify(keranjang));

    updateKeranjangCount();

    kirimKeranjangKeServer();

    alert("Produk berhasil ditambahkan ke keranjang.");
}

function updateKeranjangCount() {
    const keranjang = JSON.parse(localStorage.getItem('keranjang')) || [];
    const totalItem = keranjang.reduce((total, item) => total + item.jumlah, 0);

    const keranjangIcon = document.querySelector('.nav-link i.fa-shopping-cart');
    if (keranjangIcon) {
        let countBadge = keranjangIcon.nextElementSibling;
        if (!countBadge) {
            countBadge = document.createElement('span');
            countBadge.style.backgroundColor = '#dc3545';
            countBadge.style.color = 'white';
            countBadge.style.borderRadius = '50%';
            countBadge.style.padding = '2px 6px';
            countBadge.style.marginLeft = '5px';
            countBadge.style.fontSize = '0.8rem';
            keranjangIcon.parentNode.appendChild(countBadge);
        }
        countBadge.textContent = totalItem;
    }
}

function kirimKeranjangKeServer() {
    const keranjang = JSON.parse(localStorage.getItem('keranjang')) || [];
    
    if (keranjang.length > 0) {
        fetch('keranjang_emi.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(keranjang)
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Gagal memperbarui keranjang di server.');
            }
        })
        .catch(error => {
            console.error('Terjadi kesalahan saat mengirim data ke server:', error);
        });
    }
}

function toggleDescription() {
    const fullDescription = document.getElementById('full-description');
    const shortDescription = document.getElementById('short-description');
    if (fullDescription.style.display === 'none') {
        fullDescription.style.display = 'block';
        shortDescription.style.display = 'none';
    } else {
        fullDescription.style.display = 'none';
        shortDescription.style.display = 'block';
    }
}
</script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
</div>
<?php include "navbar.php" ?>
</body>
</html>
