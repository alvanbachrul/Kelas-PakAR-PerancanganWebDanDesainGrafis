<?php
$host = "localhost";
$user = "u747399580_duniamainan"; // Ganti jika username DB kamu berbeda di Hostinger
$pass = "Alvan111933";     // Ganti jika ada passwordnya
$db   = "u747399580_dunia_mainan"; // Pastikan ini nama database kamu

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>
