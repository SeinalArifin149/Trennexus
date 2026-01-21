<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Rekening</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Form Input Rekening</h2>
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Informasi Rekening</h4>
            </div>
            <div class="card-body">
                <form>
                    <!-- Input Nama Pemilik -->
                    <div class="mb-3">
                        <label for="accountName" class="form-label">Nama Pemilik Rekening</label>
                        <input type="text" class="form-control" id="accountName" placeholder="Masukkan nama pemilik rekening" required>
                    </div>

                    <!-- Input Nomor Rekening -->
                    <div class="mb-3">
                        <label for="accountNumber" class="form-label">Nomor Rekening</label>
                        <input type="number" class="form-control" id="accountNumber" placeholder="Masukkan nomor rekening" required>
                    </div>

                    <!-- Input Bank -->
                    <div class="mb-3">
                        <label for="bankName" class="form-label">Nama Bank</label>
                        <select class="form-select" id="bankName" required>
                            <option value="" selected disabled>Pilih Bank</option>
                            <option value="bca">BCA</option>
                            <option value="mandiri">Mandiri</option>
                            <option value="bni">BNI</option>
                            <option value="bri">BRI</option>
                        </select>
                    </div>

                    <!-- Input Deskripsi Rekening -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Rekening</label>
                        <textarea class="form-control" id="description" rows="3" placeholder="Tambahkan deskripsi (opsional)"></textarea>
                    </div>

                    <!-- Tombol Simpan -->
                    <button type="submit" class="btn btn-primary w-100">Simpan Rekening</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Link JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
