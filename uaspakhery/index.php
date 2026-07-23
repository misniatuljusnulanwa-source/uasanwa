<?php
session_start();
include 'koneksi.php';

function getFallbackProducts()
{
    return [
        [
            'id_produk' => 1,
            'nama_produk' => 'cushion',
            'harga' => 95000,
            'gambar' => 'img/CUSHION1.jpeg'
        ],
        [
            'id_produk' => 2,
            'nama_produk' => 'Cushion',
            'harga' => 145000,
            'gambar' => 'img/CUSHION1.jpeg'
        ],
        [
            'id_produk' => 3,
            'nama_produk' => 'Blush On',
            'harga' => 85000,
            'gambar' => 'img/bluon.jpeg'
        ],
    ];
}

$products = [];

if ($conn instanceof mysqli) {
    $result = $conn->query('SELECT * FROM tbl_produk ORDER BY id_produk DESC');

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    } else {
        $products = getFallbackProducts();
    }
} else {
    $products = getFallbackProducts();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glow Makeup Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div class="text-center text-lg-start">
                <h1 class="fw-bold mb-2">Glow Makeup Store</h1>
                <p class="text-muted mb-0">Temukan kosmetik favorit Anda dengan tampilan yang cantik dan praktis.</p>
            </div>
            <div class="d-flex gap-2">
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if ($_SESSION['user'] === 'admin'): ?>
                        <a href="admin.php" class="btn btn-outline-dark">Admin Panel</a>
                    <?php endif; ?>
                    <a href="profile.php" class="btn btn-outline-success">Profil Saya</a>
                    <a href="logout.php" class="btn btn-outline-danger">Keluar</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-primary">Masuk</a>
                    <a href="registerasi.php" class="btn btn-outline-secondary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $id = $product['id_produk'] ?? $product['id'] ?? 0;
                            $name = $product['nama_produk'] ?? $product['nama'] ?? 'Produk';
                            $price = $product['harga'] ?? $product['harga_produk'] ?? 0;
                            $image = $product['gambar'] ?? $product['image'] ?? 'https://via.placeholder.com/300x180?text=Produk';
                        ?>
                        <div class="col-md-6">
                            <div class="card h-100 card-product shadow-sm border-0">
                                <img src="<?= htmlspecialchars($image) ?>" class="card-img-top" alt="<?= htmlspecialchars($name) ?>" style="height: 180px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-semibold"><?= htmlspecialchars($name) ?></h5>
                                    <p class="text-primary fw-bold mb-3">Rp <?= number_format((int)$price, 0, ',', '.') ?></p>
                                    <button class="btn btn-success mt-auto add-to-cart"
                                            data-id="<?= (int)$id ?>"
                                            data-name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                                            data-price="<?= (int)$price ?>">
                                        Tambahkan ke Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card cart-card sticky-top">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Keranjang</h4>
                            <span class="badge bg-primary" id="cart-count">0</span>
                        </div>
                        <p class="text-muted small mb-3">Klik tombol tambah untuk menambahkan produk favorit Anda.</p>

                        <div id="cart-alert" class="alert alert-success d-none" role="alert"></div>

                        <ul id="cart-list" class="list-group mb-3"></ul>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between fw-bold mb-2">
                                <span>Total</span>
                                <span id="cart-total">Rp 0</span>
                            </div>
                            <button id="checkout-btn" class="btn btn-primary w-100 mb-2" disabled>Checkout</button>
                            <button id="clear-btn" class="btn btn-outline-secondary w-100" disabled>Hapus Semua</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const cart = [];
        const cartList = document.getElementById('cart-list');
        const cartTotal = document.getElementById('cart-total');
        const cartCount = document.getElementById('cart-count');
        const checkoutBtn = document.getElementById('checkout-btn');
        const clearBtn = document.getElementById('clear-btn');
        const cartAlert = document.getElementById('cart-alert');

        document.querySelectorAll('.add-to-cart').forEach((button) => {
            button.addEventListener('click', () => {
                const existingItem = cart.find((item) => item.id === Number(button.dataset.id));

                if (existingItem) {
                    existingItem.qty += 1;
                } else {
                    cart.push({
                        id: Number(button.dataset.id),
                        name: button.dataset.name,
                        price: Number(button.dataset.price),
                        qty: 1
                    });
                }

                renderCart();
            });
        });

        function renderCart() {
            cartList.innerHTML = '';
            let total = 0;
            let count = 0;

            if (cart.length === 0) {
                cartList.innerHTML = '<li class="list-group-item text-muted">Belum ada produk di keranjang</li>';
                cartTotal.textContent = 'Rp 0';
                cartCount.textContent = '0';
                checkoutBtn.disabled = true;
                clearBtn.disabled = true;
                cartAlert.classList.add('d-none');
                return;
            }

            cart.forEach((item) => {
                total += item.price * item.qty;
                count += item.qty;

                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="fw-semibold">${item.name}</div>
                            <div class="text-muted small">Rp ${item.price.toLocaleString('id-ID')}</div>
                        </div>
                        <button class="btn btn-sm btn-outline-danger remove-item" data-id="${item.id}">Hapus</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-secondary decrease-item" data-id="${item.id}">-</button>
                            <button class="btn btn-outline-secondary" disabled>${item.qty}</button>
                            <button class="btn btn-outline-secondary increase-item" data-id="${item.id}">+</button>
                        </div>
                        <div class="fw-semibold">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</div>
                    </div>`;
                cartList.appendChild(li);
            });

            cartTotal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            cartCount.textContent = count;
            checkoutBtn.disabled = false;
            clearBtn.disabled = false;
        }

        cartList.addEventListener('click', (event) => {
            const target = event.target;
            const id = Number(target.dataset.id);

            if (!id) return;

            if (target.classList.contains('remove-item')) {
                const index = cart.findIndex((item) => item.id === id);
                if (index !== -1) {
                    cart.splice(index, 1);
                }
            }

            if (target.classList.contains('decrease-item')) {
                const item = cart.find((item) => item.id === id);
                if (item && item.qty > 1) {
                    item.qty -= 1;
                } else {
                    const index = cart.findIndex((item) => item.id === id);
                    if (index !== -1) {
                        cart.splice(index, 1);
                    }
                }
            }

            if (target.classList.contains('increase-item')) {
                const item = cart.find((item) => item.id === id);
                if (item) {
                    item.qty += 1;
                }
            }

            renderCart();
        });

        checkoutBtn.addEventListener('click', async () => {
            if (cart.length === 0) return;

            const isLoggedIn = <?= isset($_SESSION['user']) ? 'true' : 'false' ?>;
            if (!isLoggedIn) {
                window.location.href = 'login.php';
                return;
            }

            try {
                const response = await fetch('checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ cart })
                });
                const result = await response.json();

                if (result.ok) {
                    cartAlert.textContent = result.message;
                    cartAlert.classList.remove('d-none');
                    cartAlert.classList.remove('alert-danger');
                    cartAlert.classList.add('alert-success');
                    cart.splice(0, cart.length);
                    renderCart();
                } else {
                    cartAlert.textContent = result.message || 'Checkout gagal.';
                    cartAlert.classList.remove('d-none');
                    cartAlert.classList.remove('alert-success');
                    cartAlert.classList.add('alert-danger');
                }
            } catch (error) {
                cartAlert.textContent = 'Checkout gagal. Coba lagi.';
                cartAlert.classList.remove('d-none');
                cartAlert.classList.remove('alert-success');
                cartAlert.classList.add('alert-danger');
            }
        });

        clearBtn.addEventListener('click', () => {
            cart.splice(0, cart.length);
            renderCart();
        });

        renderCart();
    </script>
</body>
</html>
