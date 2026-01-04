<?php
session_start();
include 'config.php';

// Cek sudah login atau belum
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

// Inisialisasi variabel dengan nilai default
$total_menu = 0;
$total_transaksi = 0;
$total_pendapatan = 0;
$total_user = 0;

// Ambil data statistik dengan error handling
$query_menu = mysqli_query($conn, "SELECT COUNT(*) as total FROM menu");
if ($query_menu && mysqli_num_rows($query_menu) > 0) {
    $total_menu = mysqli_fetch_assoc($query_menu)['total'];
}

$query_transaksi = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
if ($query_transaksi && mysqli_num_rows($query_transaksi) > 0) {
    $total_transaksi = mysqli_fetch_assoc($query_transaksi)['total'];
}

$query_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transaksi");
if ($query_pendapatan && mysqli_num_rows($query_pendapatan) > 0) {
    $result = mysqli_fetch_assoc($query_pendapatan);
    $total_pendapatan = $result['total'] ?: 0;
}

$query_user = mysqli_query($conn, "SELECT COUNT(*) as total FROM user");
if ($query_user && mysqli_num_rows($query_user) > 0) {
    $total_user = mysqli_fetch_assoc($query_user)['total'];
}

// Ambil transaksi terbaru
$transaksi_terbaru = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        /* Efek transisi untuk gradient - DASHBOARD SPECIFIC */
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            animation: gradientShift 15s ease infinite alternate;
            background-size: 200% 200%;
        }
        
        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        .sidebar {
            background: linear-gradient(135deg, rgba(30, 60, 114, 0.9) 0%, rgba(42, 82, 152, 0.9) 100%);
            min-height: 100vh;
            color: white;
            backdrop-filter: blur(10px);
            animation: slideInLeft 0.8s ease-out;
            position: relative;
            z-index: 2;
        }
        
        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 8px;
            margin: 5px 10px;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .sidebar a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.7s;
        }
        
        .sidebar a:hover::before {
            left: 100%;
        }
        
        /* Stat Cards dengan efek khusus */
        .stat-card {
            border-left: 4px solid;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: cardPopIn 0.6s ease-out;
            animation-fill-mode: both;
            cursor: pointer;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
        }
        
        @keyframes cardPopIn {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Delay untuk animasi card */
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2) !important;
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, transparent 30%, rgba(255,255,255,0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .stat-card:hover::after {
            opacity: 1;
        }
        
        /* Konten utama */
        .col-md-10.p-4 {
            background: rgba(255, 255, 255, 0.95);
            min-height: 100vh;
            border-radius: 20px 0 0 0;
            animation: slideInRight 0.8s ease-out;
            backdrop-filter: blur(5px);
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        /* Tabel transaksi terbaru */
        .table-responsive {
            animation: fadeInUp 1s ease-out;
            animation-delay: 0.5s;
            animation-fill-mode: both;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Efek untuk baris tabel */
        .table-hover tbody tr {
            transition: all 0.3s ease;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(30, 60, 114, 0.05);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        /* Efek untuk badge */
        .badge {
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            transform: scale(1.1);
        }
        
        /* Efek ripple untuk semua elemen yang bisa diklik */
        .clickable {
            position: relative;
            overflow: hidden;
        }
        
        .clickable::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(30, 60, 114, 0.2);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        .clickable:active::after {
            animation: ripple 0.6s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(100, 100);
                opacity: 0;
            }
        }
        
        /* Floating efek untuk icon */
        i.bi {
            transition: transform 0.5s ease;
        }
        
        .stat-card:hover i.bi {
            transform: scale(1.2) rotate(5deg);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-4">
                    <h4><i class="bi bi-cup-hot-fill"></i> Kafe System</h4>
                    <hr style="border-color: rgba(255,255,255,0.3);">
                    <p class="mb-0">
                        <i class="bi bi-person-circle"></i> <?php echo $_SESSION['nama']; ?><br>
                        <small><span class="badge bg-light text-dark clickable"><?php echo strtoupper($_SESSION['role']); ?></span></small>
                    </p>
                </div>
                
                <a href="dashboard.php" class="active clickable">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="menu.php" class="clickable">
                    <i class="bi bi-card-list"></i> Kelola Menu
                </a>
                <a href="transaksi.php" class="clickable">
                    <i class="bi bi-cart-check"></i> Transaksi
                </a>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="user.php" class="clickable">
                    <i class="bi bi-people"></i> Kelola User
                </a>
                <?php endif; ?>
                <a href="report.php" class="clickable">
                    <i class="bi bi-file-earmark-text"></i> Report/Print
                </a>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <a href="logout.php" class="clickable" onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2 class="mb-4">Dashboard</h2>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card border-0 shadow-sm clickable" style="border-left-color: #667eea !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Total Menu</h6>
                                        <h3><?php echo $total_menu; ?></h3>
                                    </div>
                                    <div>
                                        <i class="bi bi-card-list" style="font-size: 40px; color: #667eea;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card border-0 shadow-sm clickable" style="border-left-color: #28a745 !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Total Transaksi</h6>
                                        <h3><?php echo $total_transaksi; ?></h3>
                                    </div>
                                    <div>
                                        <i class="bi bi-cart-check" style="font-size: 40px; color: #28a745;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card border-0 shadow-sm clickable" style="border-left-color: #ffc107 !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Total Pendapatan</h6>
                                        <h3><?php echo rupiah($total_pendapatan); ?></h3>
                                    </div>
                                    <div>
                                        <i class="bi bi-cash-coin" style="font-size: 40px; color: #ffc107;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card border-0 shadow-sm clickable" style="border-left-color: #17a2b8 !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="text-muted">Total User</h6>
                                        <h3><?php echo $total_user; ?></h3>
                                    </div>
                                    <div>
                                        <i class="bi bi-people" style="font-size: 40px; color: #17a2b8;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Terbaru -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Transaksi Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Order</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($transaksi_terbaru && mysqli_num_rows($transaksi_terbaru) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($transaksi_terbaru)): ?>
                                        <tr class="clickable">
                                            <td><?php echo $row['nomor_order']; ?></td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                            <td><?php echo $row['nama_pelanggan']; ?></td>
                                            <td><?php echo rupiah($row['total_harga']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada transaksi</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tambahkan efek interaktif untuk dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Efek untuk stat cards
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.zIndex = '10';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.zIndex = '1';
                });
            });
            
            // Efek ripple untuk semua elemen dengan class clickable
            const clickables = document.querySelectorAll('.clickable');
            clickables.forEach(element => {
                element.addEventListener('click', function(e) {
                    // Hanya untuk link yang mengarah ke halaman lain
                    if (this.tagName === 'A' && this.getAttribute('href') && 
                        !this.getAttribute('href').startsWith('#') &&
                        !this.getAttribute('href').startsWith('javascript:')) {
                        
                        // Efek smooth transition sebelum redirect
                        document.body.style.opacity = '0.7';
                        document.body.style.transition = 'opacity 0.4s ease';
                    }
                });
            });
            
            // Animasi untuk angka statistik (counting effect)
            function animateValue(element, start, end, duration) {
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const value = Math.floor(progress * (end - start) + start);
                    element.textContent = value.toLocaleString();
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    }
                };
                window.requestAnimationFrame(step);
            }
            
            // Animasikan angka statistik jika tidak 0
            const statValues = document.querySelectorAll('.stat-card h3');
            statValues.forEach(valueElement => {
                const value = parseInt(valueElement.textContent.replace(/\D/g, ''));
                if (value > 0 && value < 10000) {
                    valueElement.textContent = '0';
                    setTimeout(() => {
                        animateValue(valueElement, 0, value, 1500);
                    }, 1000);
                }
            });
        });
    </script>
</body>
</html>