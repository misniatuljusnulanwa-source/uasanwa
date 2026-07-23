<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || !isset($_SESSION['user_id'])) {
    // Debug: Tampilkan pesan sebelum redirect
    echo '<!-- DEBUG: User belum login, redirect ke login.php -->';
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$orders = [];

if ($conn instanceof mysqli) {
    $stmt = $conn->prepare('SELECT id_order, nama_pelanggan, total_harga, status, created_at FROM tbl_orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $ordersResult = $stmt->get_result();
    while ($row = $ordersResult->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Profil User</h2>
                <p class="text-muted mb-0">Halo, <?= htmlspecialchars($_SESSION['user']) ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-primary">Kembali ke Toko</a>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Riwayat Pesanan</h5>
                <?php if (empty($orders)): ?>
                    <div class="alert alert-info mb-0">Belum ada pesanan.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $index => $order): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($order['nama_pelanggan'] ?? '-') ?></td>
                                        <td>Rp <?= number_format((int) $order['total_harga'], 0, ',', '.') ?></td>
                                        <td><span class="badge bg-success"><?= htmlspecialchars($order['status']) ?></span></td>
                                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
