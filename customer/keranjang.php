<?php
session_start();
$koneksi = new mysqli("localhost", "root", "", "dunia_mainan");

$keranjang = $_SESSION['keranjang'] ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja - Dunia Mainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Keranjang Belanja</h2>

    <?php if (empty($keranjang)): ?>
        <div class="alert alert-warning">Keranjang Anda kosong.</div>
        <a href="index.php" class="btn btn-primary">Belanja Sekarang</a>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($keranjang as $id => $jumlah):
                    $produk = $koneksi->query("SELECT * FROM produk WHERE id = $id")->fetch_assoc();
                    $subtotal = $produk['harga'] * $jumlah;
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= $produk['nama'] ?></td>
                    <td>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></td>
                    <td>
    <a href="update_keranjang.php?id=<?= $id ?>&aksi=kurang" class="btn btn-sm btn-danger">−</a>
    <span class="mx-2"><?= $jumlah ?></span>
    <a href="update_keranjang.php?id=<?= $id ?>&aksi=tambah" class="btn btn-sm btn-success">+</a>
</td>

<td>
    <a href="update_keranjang.php?id=<?= $id ?>&aksi=kurang" class="btn btn-sm btn-danger">−</a>
    <span class="mx-2"><?= $jumlah ?></span>
    <a href="update_keranjang.php?id=<?= $id ?>&aksi=tambah" class="btn btn-sm btn-success">+</a><br>
    <a href="hapus_item.php?id=<?= $id ?>" class="btn btn-sm btn-outline-danger mt-2" onclick="return confirm('Yakin hapus produk ini dari keranjang?')">Hapus</a>
</td>


                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td class="fw-bold text-success">Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary">Lanjut Belanja</a>
        <a href="checkout.php" class="btn btn-success">Lanjutkan ke Pembayaran</a>
    <?php endif; ?>
</div>
</body>
</html>
