<?php
session_start();

$id = $_GET['id'] ?? null;
$aksi = $_GET['aksi'] ?? null;

if (!$id || !$aksi || !isset($_SESSION['keranjang'][$id])) {
    header("Location: keranjang.php");
    exit;
}

if ($aksi === 'tambah') {
    $_SESSION['keranjang'][$id]++;
} elseif ($aksi === 'kurang') {
    $_SESSION['keranjang'][$id]--;
    if ($_SESSION['keranjang'][$id] <= 0) {
        unset($_SESSION['keranjang'][$id]);
    }
}

header("Location: keranjang.php");
exit;
