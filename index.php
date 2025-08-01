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
