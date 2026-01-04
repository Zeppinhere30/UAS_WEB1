<?php
session_start();
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// =============== PROSES TRANSAKSI ==================
if (isset($_POST['proses'])) {

    $nomor_order = generate_nomor_order();
    $tanggal = date('Y-m-d');
    $nama_pelanggan = clean_input($_POST['nama_pelanggan']);

    // konversi numeric
    $total_harga = (int) clean_input($_POST['total_harga']);
    $bayar       = (int) clean_input($_POST['bayar']);

    $kembalian   = $bayar - $total_harga;
    $id_user     = $_SESSION['id_user'];

    if ($bayar < $total_harga) {
        $error = "Uang bayar kurang!";
    } else {

        // Simpan transaksi ke database
        $sql = "INSERT INTO transaksi (nomor_order, tanggal, nama_pelanggan, total_harga, bayar, kembalian, id_user)
                VALUES ('$nomor_order', '$tanggal', '$nama_pelanggan', '$total_harga', '$bayar', '$kembalian', '$id_user')";

        if (mysqli_query($conn, $sql)) {
            $success = "Transaksi berhasil! Nomor Order: $nomor_order";
            echo "<script>localStorage.removeItem('cart');</script>";
        } else {
            $error = "Transaksi gagal disimpan!";
        }
    }
}

// Ambil data menu
$menu_list = mysqli_query($conn, "SELECT * FROM menu WHERE stok > 0 ORDER BY kategori, nama_menu");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Kafe System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        
        <style>
            :root {
            --blue-main: #2563eb;   /* biru utama */
            --blue-dark: #1e40af;   /* biru harga */
            }

            /* ================= BUTTON ================= */
            .btn-primary {
           background-color: var(--blue-main) !important;
            border-color: var(--blue-main) !important;
           }   

            .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            }

            /* ================= FILTER MENU ================= */
            .btn-outline-primary.active,
            .btn-outline-primary:hover {
           background-color: var(--blue-main) !important;
           color: #fff !important;
           border-color: var(--blue-main) !important;
            }

            /* ================= HARGA MENU ================= */
            .text-primary {
            color: var(--blue-dark) !important;
            font-weight: 600;
            }

            /* ================= CARD MENU ================= */
            .menu-card:hover {
                border-color: var(--blue-main);
            }

            /* ================= HEADER KERANJANG ================= */
            .card-header.bg-primary {
                background-color: var(--blue-main) !important;
            }
            </style>

    </head>

<body class="bg-light">

    <?php include 'navbar.php'; ?>

    <div class="container mt-4">

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> <?= $success ?>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">

            <!-- MENU -->
            <div class="col-md-8">
                <h4 class="mb-4"><i class="bi bi-card-list"></i> Daftar Menu</h4>

                <!-- Filter -->
                <div class="btn-group mb-3">
                    <button class="btn btn-outline-primary active" onclick="filterMenu('semua')">Semua</button>
                    <button class="btn btn-outline-primary" onclick="filterMenu('makanan')">Makanan</button>
                    <button class="btn btn-outline-primary" onclick="filterMenu('minuman')">Minuman</button>
                    <button class="btn btn-outline-primary" onclick="filterMenu('snack')">Snack</button>
                </div>

                <div class="row" id="menuContainer">
                    <?php while ($menu = mysqli_fetch_assoc($menu_list)): ?>
                        <div class="col-md-4 mb-3 menu-item" data-category="<?= $menu['kategori'] ?>">
                            <div class="card menu-card h-100" onclick='addToCart(<?= json_encode($menu) ?>)'>

                                <div class="card-body position-relative">
                                    <span class="badge category-badge 
                                        <?= $menu['kategori'] === 'makanan' ? 'bg-success' : ($menu['kategori'] === 'minuman' ? 'bg-info' : 'bg-warning') ?>">
                                        <?= ucfirst($menu['kategori']) ?>
                                    </span>

                                    <h5 class="card-title mt-3"><?= $menu['nama_menu'] ?></h5>
                                    <p>
                                        <strong class="text-primary"><?= rupiah($menu['harga']) ?></strong><br>
                                        <small class="text-muted">Stok: <?= $menu['stok'] ?></small>
                                    </p>

                                    <button class="btn btn-sm btn-primary w-100">
                                        <i class="bi bi-plus-circle"></i> Tambah
                                    </button>
                                </div>

                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- KERANJANG -->
            <div class="col-md-4">
                <div class="cart-section">

                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h5><i class="bi bi-cart"></i> Keranjang Belanja</h5>
                        </div>

                        <div class="card-body">

                            <form method="POST">

                                <div class="mb-3">
                                    <label>Nama Pelanggan</label>
                                    <input type="text" name="nama_pelanggan" class="form-control" required>
                                </div>

                                <div id="cartItems" class="mb-3">
                                    <p class="text-center text-muted">Keranjang kosong</p>
                                </div>

                                <hr>

                                <div class="mb-3">
                                    <h5>Total: <span id="totalHarga">Rp 0</span></h5>
                                    <input type="hidden" name="total_harga" id="inputTotalHarga" value="0">
                                </div>

                                <div class="mb-3">
                                    <label>Uang Bayar</label>
                                    <input type="number" name="bayar" id="inputBayar" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>Kembalian</label>
                                    <input type="text" id="kembalian" class="form-control" readonly>
                                </div>

                                <!-- FIX SUBMIT -->
                                <button type="submit" name="proses" class="btn btn-success w-100">
                                    <i class="bi bi-cash-coin"></i> Bayar Sekarang
                                </button>

                                <button type="button" class="btn btn-danger w-100 mt-2" onclick="clearCart()">
                                    <i class="bi bi-trash"></i> Kosongkan Keranjang
                                </button>

                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- =================== CART JS =================== -->
    <script>
        let cart = [];

        window.onload = () => {
            const saved = localStorage.getItem('cart');
            if (saved) {
                cart = JSON.parse(saved);
                updateCart();
            }
        };

        function addToCart(menu) {
            const exist = cart.find(i => i.id_menu === menu.id_menu);
            if (exist) exist.qty++;
            else cart.push({
                id_menu: menu.id_menu,
                nama_menu: menu.nama_menu,
                harga: parseFloat(menu.harga),
                qty: 1
            });

            saveCart();
            updateCart();
        }

        function updateCart() {
            const cartItems = document.getElementById('cartItems');
            let html = '',
                total = 0;

            if (cart.length === 0) {
                cartItems.innerHTML = '<p class="text-center text-muted">Keranjang kosong</p>';
                document.getElementById('totalHarga').innerText = 'Rp 0';
                document.getElementById('inputTotalHarga').value = 0;
                calculateChange();
                return;
            }

            cart.forEach((item, i) => {
                const subtotal = item.harga * item.qty;
                total += subtotal;

                html += `
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                    <div>
                        <strong>${item.nama_menu}</strong><br>
                        <small>Rp ${formatRupiah(item.harga)} x ${item.qty}</small>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-danger" onclick="removeItem(${i})"><i class="bi bi-dash"></i></button>
                        <button class="btn btn-outline-success" onclick="addQty(${i})"><i class="bi bi-plus"></i></button>
                    </div>
                </div>`;
            });

            cartItems.innerHTML = html;
            document.getElementById('totalHarga').innerText = 'Rp ' + formatRupiah(total);
            document.getElementById('inputTotalHarga').value = total;

            calculateChange();
        }

        function addQty(i) {
            cart[i].qty++;
            saveCart();
            updateCart();
        }

        function removeItem(i) {
            if (cart[i].qty > 1) cart[i].qty--;
            else cart.splice(i, 1);

            saveCart();
            updateCart();
        }

        function clearCart() {
            if (confirm("Kosongkan keranjang?")) {
                cart = [];
                saveCart();
                updateCart();
            }
        }

        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        document.getElementById('inputBayar').addEventListener('input', calculateChange);

        function calculateChange() {
            const total = parseFloat(document.getElementById('inputTotalHarga').value) || 0;
            const bayar = parseFloat(document.getElementById('inputBayar').value) || 0;
            const k = bayar - total;

            document.getElementById('kembalian').value = k >= 0 ?
                "Rp " + formatRupiah(k) : "Uang kurang!";
        }

        function formatRupiah(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function filterMenu(kat) {

        // hapus active dari semua tombol
        document.querySelectorAll('.btn-group .btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // tombol yang diklik jadi active
        event.target.classList.add('active');

        // filter menu
        document.querySelectorAll('.menu-item').forEach(item => {
            if (kat === 'semua' || item.dataset.category === kat) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
         });
        }
    </script>
</body>
</html>
