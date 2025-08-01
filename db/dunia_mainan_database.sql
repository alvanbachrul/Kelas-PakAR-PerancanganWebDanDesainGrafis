
-- Tabel produk
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(100),
    harga INT NOT NULL,
    stok INT NOT NULL,
    gambar VARCHAR(255)
);

-- Tabel penjualan
CREATE TABLE IF NOT EXISTS penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    nama_pembeli VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    alamat TEXT,
    no_hp VARCHAR(20)
);

-- Tabel penjualan_detail
CREATE TABLE IF NOT EXISTS penjualan_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    FOREIGN KEY (id_penjualan) REFERENCES penjualan(id),
    FOREIGN KEY (id_produk) REFERENCES produk(id)
);
