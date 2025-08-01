<?php
$koneksi = new mysqli("localhost", "root", "", "dunia_mainan");

// Hapus Produk
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Hapus gambar dari folder jika ada
    $gambar_query = $koneksi->query("SELECT gambar FROM produk WHERE id = $id");
    $gambar_data = $gambar_query->fetch_assoc();
    if ($gambar_data && file_exists("uploads/" . $gambar_data['gambar'])) {
        unlink("uploads/" . $gambar_data['gambar']);
    }

    $koneksi->query("DELETE FROM produk WHERE id = $id");
    echo "<script>alert('Produk berhasil dihapus.'); window.location.href='dashboard.php';</script>";
    exit;
}

// Tambah Produk
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $gambar = '';

    // Upload gambar jika ada
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $nama_file = $_FILES['gambar']['name'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
        $gambar = time() . '-' . uniqid() . '.' . $ext;
        move_uploaded_file($tmp_file, "uploads/" . $gambar);
    }

    $sql = "INSERT INTO produk (nama, kategori, harga, stok, gambar) 
            VALUES ('$nama', '$kategori', '$harga', '$stok', '$gambar')";

    if ($koneksi->query($sql) === TRUE) {
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location.href='dashboard.php';</script>";
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Dunia Mainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">Dashboard Admin - Dunia Mainan</h1>

    <!-- Form Tambah Produk -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">Tambah Produk Baru</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategoriResult = $koneksi->query("SELECT * FROM kategori");
                        while ($kategori = $kategoriResult->fetch_assoc()) {
                            echo "<option value='{$kategori['id']}'>{$kategori['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
                <button type="submit" class="btn btn-success">Tambah Produk</button>
            </form>
        </div>
    </div>

    <!-- Tabel Produk -->
    <div class="card">
        <div class="card-header bg-secondary text-white">Daftar Produk</div>
        <div class="card-body p-0">
            <table class="table table-striped table-bordered m-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $produkResult = $koneksi->query("
                        SELECT produk.*, kategori.nama AS nama_kategori 
                        FROM produk 
                        LEFT JOIN kategori ON produk.kategori = kategori.id 
                        ORDER BY produk.id DESC
                    ");
                    while ($row = $produkResult->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['id']}</td>";
                        echo "<td>{$row['nama']}</td>";
                        echo "<td>{$row['nama_kategori']}</td>";
                        echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                        echo "<td>{$row['stok']}</td>";
                        echo "<td>";
                        if ($row['gambar']) {
                            echo "<img src='uploads/{$row['gambar']}' width='80' height='80' style='object-fit:cover;'>";
                        } else {
                            echo "<span class='text-muted'>-</span>";
                        }
                        echo "</td>";
                        echo "<td>
                            <a href='edit_produk.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='dashboard.php?hapus={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus produk ini?\")'>Hapus</a>
                        </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
