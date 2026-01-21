<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Pembayaran</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .dropdown-item img {
            width: 24px;
            height: 24px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Metode Pembayaran</h2>
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Pilih Bank</h4>
            </div>
            <div class="card-body">
                <form>
                <div class="mb-3">
                        <label for="bankSelect" class="form-label">No Rek yang ada</label>
                        <div class="dropdown">
                            <button 
                                class="btn btn-primary dropdown-toggle w-100" 
                                type="button" 
                                id="pilih no rek" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                                Pilih No rek yang ada
                            </button>
                            <ul class="dropdown-menu w-100" aria-labelledby="bankDropdown">
                                <li>
                                    <a class="dropdown-item" href="#" data-value="">
                                        Seinal,352000145,Bank Bri
                                    </a>
                                </li>
                                </ul>
                            </div>
                    <!-- Pilihan Bank -->
                    <div class="mb-3">
                        <label for="bankSelect" class="form-label">Bank Tujuan</label>
                        <div class="dropdown">
                            <button 
                                class="btn btn-primary dropdown-toggle w-100" 
                                type="button" 
                                id="bankDropdown" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                                Pilih Bank
                            </button>
                            <ul class="dropdown-menu w-100" aria-labelledby="bankDropdown">
                                <li>
                                    <a class="dropdown-item" href="#" data-value="bca">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/69/BCA_logo.svg/512px-BCA_logo.svg.png" alt="BCA Logo">
                                        BCA
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-value="mandiri">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Bank_Mandiri_logo.svg/512px-Bank_Mandiri_logo.svg.png" alt="Mandiri Logo">
                                        Mandiri
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-value="bni">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0e/Bank_BNI_logo.svg/512px-Bank_BNI_logo.svg.png" alt="BNI Logo">
                                        BNI
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="#" data-value="bri">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/27/Bank_Rakyat_Indonesia_%28BRI%29_logo.svg/512px-Bank_Rakyat_Indonesia_%28BRI%29_logo.svg.png" alt="BRI Logo">
                                        BRI
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Input Nomor Rekening -->
                    <div class="mb-3">
                        <label for="accountNumber" class="form-label">Nomor Rekening</label>
                        <input type="number" class="form-control" id="accountNumber" placeholder="Masukkan nomor rekening" required>
                    </div>

                    <!-- Input Nama Pemilik Rekening -->
                    <div class="mb-3">
                        <label for="accountName" class="form-label">Nama Pemilik Rekening</label>
                        <input type="text" class="form-control" id="accountName" placeholder="Masukkan nama pemilik rekening" required>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn btn-primary w-100">Lanjutkan Pembayaran</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Link JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Event untuk mengganti teks dropdown dengan pilihan bank
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                const selectedBank = this.textContent.trim();
                document.getElementById('bankDropdown').textContent = selectedBank;
            });
        });
    </script>
</body>
</html>
