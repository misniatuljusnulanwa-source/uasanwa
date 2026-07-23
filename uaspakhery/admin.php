<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = trim($_POST['status'] ?? 'Menunggu');
        if ($conn instanceof mysqli) {
            $stmt = $conn->prepare('UPDATE tbl_orders SET status = ? WHERE id_order = ?');
            $stmt->bind_param('si', $status, $orderId);
            $stmt->execute();
            $message = 'Status pesanan berhasil diperbarui.';
        }
    }

    if (isset($_POST['add_product'])) {
        $namaProduk = trim($_POST['nama_produk'] ?? '');
        $harga = (int)($_POST['harga'] ?? 0);
        $gambar = trim($_POST['gambar'] ?? '');

        if ($conn instanceof mysqli && $namaProduk !== '') {
            $stmt = $conn->prepare('INSERT INTO tbl_produk (nama_produk, harga, gambar) VALUES (?, ?, ?)');
            $stmt->bind_param('sis', $namaProduk, $harga, $gambar);
            $stmt->execute();
            $message = 'Produk berhasil ditambahkan.';
        }
    }

    if (isset($_POST['update_product'])) {
        $productId = (int)($_POST['product_id'] ?? 0);
        $namaProduk = trim($_POST['nama_produk'] ?? '');
        $harga = (int)($_POST['harga'] ?? 0);
        $gambar = trim($_POST['gambar'] ?? '');

        if ($conn instanceof mysqli && $productId > 0 && $namaProduk !== '') {
            $stmt = $conn->prepare('UPDATE tbl_produk SET nama_produk = ?, harga = ?, gambar = ? WHERE id_produk = ?');
            $stmt->bind_param('sisi', $namaProduk, $harga, $gambar, $productId);
            $stmt->execute();
            $message = 'Produk berhasil diperbarui.';
        }
    }

    if (isset($_POST['delete_product'])) {
        $productId = (int)($_POST['product_id'] ?? 0);
        if ($conn instanceof mysqli) {
            $stmt = $conn->prepare('DELETE FROM tbl_produk WHERE id_produk = ?');
            $stmt->bind_param('i', $productId);
            $stmt->execute();
            $message = 'Produk berhasil dihapus.';
        }
    }
}

$orders = [];
$products = [];

if ($conn instanceof mysqli) {
    $ordersResult = $conn->query('SELECT o.id_order, o.user_id, o.nama_pelanggan, o.total_harga, o.status, o.created_at, u.username FROM tbl_orders o JOIN tbl_users u ON u.id_user = o.user_id ORDER BY o.created_at DESC');
    if ($ordersResult) {
        while ($row = $ordersResult->fetch_assoc()) {
            $orders[] = $row;
        }
    }

    $productsResult = $conn->query('SELECT * FROM tbl_produk ORDER BY id_produk DESC');
    if ($productsResult) {
        while ($row = $productsResult->fetch_assoc()) {
            $products[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Admin Panel</h2>
                <p class="text-muted mb-0">Kelola pesanan dan produk</p>
            </div>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-primary">Ke Toko</a>
                <a href="logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">Daftar Pesanan</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $index => $order): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($order['username']) ?> / <?= htmlspecialchars($order['nama_pelanggan']) ?></td>
                                    <td>Rp <?= number_format((int)$order['total_harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <form method="post" enctype="multipart/form-data" class="row g-3 mb-4">
                                            <input type="hidden" name="order_id" value="<?= (int)$order['id_order'] ?>">
                                            <select name="status" class="form-select form-select-sm">
                                                <option value="Menunggu" <?= $order['status'] === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                                <option value="Diproses" <?= $order['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                                                <option value="Selesai" <?= $order['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                        </form>
                                    </td>
                                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($order['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Menambah Produk</h5>

                <form method="post" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Upload Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="add_product" class="btn btn-success w-100">Tambah</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $index => $product): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($product['nama_produk']) ?></td>
                                    <td>Rp <?= number_format((int)$product['harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="edit_product.php?id=<?= (int)$product['id_produk'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="product_id" value="<?= (int)$product['id_produk'] ?>">
                                                <button type="submit" name="delete_product" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
