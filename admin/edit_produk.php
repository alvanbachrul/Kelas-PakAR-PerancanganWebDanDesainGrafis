<?php
$koneksi = new mysqli("localhost", "root", "", "dunia_mainan");

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "ID produk tidak ditemukan.";
    exit;
}

// Ambil data produk
$result = $koneksi->query("SELECT * FROM produk WHERE id = $id");
$produk = $result->fetch_assoc();

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}

// Ambil semua kategori
$kategoriResult = $koneksi->query("SELECT * FROM kategori");

// Proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = $produk['gambar']; // default ke gambar lama

    // Cek jika upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        $target_dir = "uploads/";
        $gambar = time() . '-' . basename($nama_file);
        move_uploaded_file($tmp_file, $target_dir . $gambar);
    }

    // Update database
    $koneksi->query("UPDATE produk SET 
        nama='$nama', 
        kategori='$kategori', 
        harga='$harga', 
        stok='$stok', 
        gambar='$gambar' 
        WHERE id = $id");

    echo "<script>alert('Produk berhasil diupdate!'); window.location.href='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Edit Produk</h2>
    <form method="POST" enctype="multipart/form-data" class="card p-4">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" value="<?= $produk['nama'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-select" required>
                <?php while ($kategori = $kategoriResult->fetch_assoc()): ?>
                    <option value="<?= $kategori['id'] ?>" <?= $produk['kategori'] == $kategori['id'] ? 'selected' : '' ?>>
                        <?= $kategori['nama'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" value="<?= $produk['harga'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= $produk['stok'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Gambar Produk</label><br>
            <?php if ($produk['gambar']): ?>
                <img src="uploads/<?= $produk['gambar'] ?>" width="100" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar</small>
        </div>
        <button class="btn btn-success" type="submit">Update Produk</button>
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
