<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "dunia_mainan");

$keranjang = $_SESSION['keranjang'] ?? [];

if (empty($keranjang)) {
    echo "<script>alert('Keranjang kosong!'); window.location.href='index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];

    // Simpan ke tabel pesanan
    $koneksi->query("INSERT INTO pesanan (nama_customer, alamat, no_hp) 
                     VALUES ('$nama', '$alamat', '$no_hp')");
    $id_pesanan = $koneksi->insert_id;

    // Simpan detail produk ke pesanan_detail
    foreach ($keranjang as $id_produk => $jumlah) {
        $koneksi->query("INSERT INTO pesanan_detail (id_pesanan, id_produk, jumlah) 
                         VALUES ('$id_pesanan', '$id_produk', '$jumlah')");
    }

    // Kosongkan keranjang
    unset($_SESSION['keranjang']);

    // Redirect ke halaman sukses
    echo "<script>window.location.href='checkout_sukses.php?id=$id_pesanan';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Dunia Mainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>
    <form method="POST" class="card p-4">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat Lengkap</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Konfirmasi Pembelian</button>
        <a href="keranjang.php" class="btn btn-secondary">Kembali ke Keranjang</a>
    </form>
</div>
</body>
</html>
