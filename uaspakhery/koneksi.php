<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'db_makeup_store';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "Koneksi berhasil";

$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");

// Membuat tabel users
$conn->query("CREATE TABLE IF NOT EXISTS tbl_users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Membuat tabel orders
$conn->query("CREATE TABLE IF NOT EXISTS tbl_orders (
    id_order INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_pelanggan VARCHAR(150) DEFAULT NULL,
    total_harga INT NOT NULL DEFAULT 0,
    status VARCHAR(50) NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES tbl_users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Membuat tabel order items
$conn->query("CREATE TABLE IF NOT EXISTS tbl_order_items (
    id_order_item INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    id_produk INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga INT NOT NULL,
    qty INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES tbl_orders(id_order) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Membuat tabel produk
$conn->query("CREATE TABLE IF NOT EXISTS tbl_produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$makeupProducts = [
    ['Lipstik Matte', 95000, 'img/LIPSTIK.jpeg'],
    ['Cushion', 145000, 'img/CUSHION1.jpeg'],
    ['Blush On', 85000, 'img/bluon.jpeg'],
    ['Mascara', 89000, 'img/OIP.jpeg'],
    ['Eyeshadow Palette', 159000, 'img/eyshedow.jpeg'],
    ['Eyeliner', 76000, 'img/eyliner.jpeg'],
    ['Setting Spray', 109000, 'img/setingspray.jpeg'],
    ['Highlighter', 98000, 'img/HIGLETER.jpeg'],
    ['Garnier serum Cream', 98000, 'img/GARNIER2.jpg'],
    ['Bedak Tabur Azzura', 98000, 'img/AZZURA.jpg'],
    ['Kuas 1 Set', 98000, 'img/kuas 1 set.jpeg']
];

foreach ($makeupProducts as $product) {
    $name = $product[0];
    $price = (int)$product[1];
    $image = $product[2];

    $stmt = $conn->prepare("INSERT INTO tbl_produk (nama_produk, harga, gambar)
                            SELECT ?, ?, ?
                            WHERE NOT EXISTS (
                                SELECT 1 FROM tbl_produk WHERE nama_produk = ?
                            )");
    $stmt->bind_param("siss", $name, $price, $image, $name);
    $stmt->execute();
}

$result = $conn->query("SELECT id_user FROM tbl_users WHERE username='admin' LIMIT 1");

if ($result->num_rows == 0) {
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    $conn->query("INSERT INTO tbl_users(username,password) VALUES('admin','$hash')");
}
?>