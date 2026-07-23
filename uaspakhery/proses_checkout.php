<?php
ob_start();
session_start();
include 'koneksi.php';
ob_end_clean();

header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}
$input = json_decode(file_get_contents('php://input'), true);
$cart = $input['cart'] ?? [];

if (!is_array($cart) || empty($cart)) {
    echo json_encode(['ok' => false, 'message' => 'Keranjang kosong.']);
    exit;
}

if (!$conn instanceof mysqli) {
    echo json_encode(['ok' => false, 'message' => 'Koneksi database tidak tersedia.']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$total = 0;
$items = [];

foreach ($cart as $item) {
    $price = isset($item['price']) ? (int) $item['price'] : 0;
    $qty = isset($item['qty']) ? (int) $item['qty'] : 1;
    $total += $price * $qty;
    $items[] = [
        'id_produk' => $item['id'] ?? 0,
        'nama_produk' => $item['name'] ?? 'Produk',
        'harga' => $price,
        'qty' => $qty
    ];
}

$conn->begin_transaction();

try {
    $stmt = $conn->prepare('INSERT INTO tbl_orders (user_id, nama_pelanggan, total_harga, status) VALUES (?, ?, ?, ?)');
    $namaPelanggan = $_SESSION['user'];
    $status = 'Menunggu';
    $stmt->bind_param('isis', $userId, $namaPelanggan, $total, $status);
    $stmt->execute();
    $orderId = $stmt->insert_id;

    $itemStmt = $conn->prepare('INSERT INTO tbl_order_items (order_id, id_produk, nama_produk, harga, qty) VALUES (?, ?, ?, ?, ?)');
    foreach ($items as $item) {
        $itemStmt->bind_param('iisii', $orderId, $item['id_produk'], $item['nama_produk'], $item['harga'], $item['qty']);
        $itemStmt->execute();
    }

    $conn->commit();
    echo json_encode(['ok' => true, 'message' => 'Checkout berhasil! Pesanan Anda telah disimpan.']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['ok' => false, 'message' => 'Checkout gagal: ' . $e->getMessage()]);
}
