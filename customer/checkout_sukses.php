<?php
$id = $_GET['id'] ?? '0';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Sukses - Dunia Mainan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
    <h1 class="text-success">✅ Pembayaran Berhasil!</h1>
    <p>Terima kasih telah berbelanja di <strong>Dunia Mainan</strong>.</p>
    <p>No Pesanan Anda: <strong>#<?= $id ?></strong></p>
    <a href="index.php" class="btn btn-primary mt-3">Kembali ke Beranda</a>
</div>
</body>
</html>
