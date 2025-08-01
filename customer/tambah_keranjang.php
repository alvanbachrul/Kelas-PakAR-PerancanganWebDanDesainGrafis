<?php
session_start();

$id = $_POST['id_produk'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Tambahkan produk ke session
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (isset($_SESSION['keranjang'][$id])) {
    $_SESSION['keranjang'][$id] += 1; // tambah jumlah
} else {
    $_SESSION['keranjang'][$id] = 1; // baru
}

header("Location: keranjang.php");
exit;
