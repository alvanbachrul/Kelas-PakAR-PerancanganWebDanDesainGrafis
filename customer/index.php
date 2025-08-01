<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// koneksi ke database
$koneksi = new mysqli("localhost", "u747399580_duniamainan", "Alvan111933", "u747399580_dunia_mainan");

// cek koneksi gagal
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// ambil produk + kategori (jika ada)
$produkResult = $koneksi->query("
    SELECT produk.*, kategori.nama AS nama_kategori 
    FROM produk 
    LEFT JOIN kategori ON produk.kategori = kategori.id 
    ORDER BY produk.id DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dunia Mainan - Belanja Mainan Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #c8f7c5, #a3e635, #63c132);
            min-height: 100vh;
        }
        .tagline {
            font-size: 1.25rem;
            font-style: italic;
            color: #2f4f2f;
        }
        .hero {
            background-color: #f6fff7;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .btn-cart {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }
        .btn-cart:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🎁 Dunia Mainan</a>
        <a href="keranjang.php" class="btn btn-warning">🛒 Lihat Keranjang</a>
    </div>
</nav>

<div class="container">
    <div class="hero text-center">
        <h1 class="fw-bold">Selamat Datang di Dunia Mainan!</h1>
        <p class="tagline">Abadikan setiap momen bahagia dengan kejelasan tak tertandingi</p>
    </div>

    <div class="row">
        <?php if ($produkResult && $produkResult->num_rows > 0): ?>
            <?php while ($row = $produkResult->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if ($row['gambar']): ?>
                            <img src="../admin/uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Image">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['nama']) ?></h5>
                            <p class="card-text mb-1"><strong>Kategori:</strong> <?= htmlspecialchars($row['nama_kategori']) ?: '-' ?></p>
                            <p class="card-text text-success fw-bold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>

                            <form action="tambah_keranjang.php" method="POST">
                                <input type="hidden" name="id_produk" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-cart w-100">Tambah ke Keranjang</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Belum ada produk yang ditampilkan.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
