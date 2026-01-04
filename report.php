<?php
session_start();
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

// Filter berdasarkan tanggal
$filter_tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

// Ambil data transaksi
$sql = "SELECT t.*, u.nama as nama_kasir 
        FROM transaksi t 
        LEFT JOIN user u ON t.id_user = u.id_user 
        WHERE DATE(t.tanggal) = '$filter_tanggal' 
        ORDER BY t.created_at DESC";
$transaksi = mysqli_query($conn, $sql);

// Hitung total
$total_pendapatan = 0;
$total_transaksi = mysqli_num_rows($transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report - Kafe System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        @media print {
            /* Hide navbar & buttons */
            .no-print, nav, .navbar, header {
                display: none !important;
            }
            
            body {
                background: white !important;
            }
            
            /* LANDSCAPE MODE */
            @page {
                size: A4 landscape;
                margin: 1cm;
            }
            
            /* Full width */
            .container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            
            .card-body {
                padding: 5px !important;
            }
            
            /* Header */
            .print-header {
                margin-bottom: 10px !important;
                padding-bottom: 10px !important;
            }
            
            .print-header h2 {
                font-size: 20px !important;
            }
            
            .print-header h4 {
                font-size: 16px !important;
            }
            
            .print-header p {
                font-size: 12px !important;
            }
            
            /* Summary cards */
            .row.mb-4 {
                margin-bottom: 10px !important;
            }
            
            .row.mb-4 .card-body {
                padding: 10px !important;
            }
            
            .row.mb-4 h6 {
                font-size: 12px !important;
            }
            
            .row.mb-4 h3 {
                font-size: 20px !important;
            }
            
            /* Table */
            .table-responsive {
                overflow: visible !important;
            }
            
            .table {
                font-size: 12px !important;
            }
            
            .table th, .table td {
                padding: 6px 4px !important;
                font-size: 12px !important;
            }
            
            .table tfoot th {
                font-size: 13px !important;
                font-weight: bold !important;
            }
            
            /* Signature */
            .row.mt-5 {
                margin-top: 30px !important;
            }
            
            .row.mt-5 p {
                font-size: 12px !important;
                line-height: 1.4 !important;
            }
        }
        
        .print-header {
            border-bottom: 3px solid #2a5298;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        /* Card colors */
        .bg-primary {
            background-color: #2563eb !important;
        }

        .btn-primary {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
        }

        .btn-primary:hover {
            background-color: #1d4ed8 !important;
        }
    </style>
</head>
<body class="bg-light">
    <div class="no-print">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <!-- Header Laporan -->
                <div class="print-header text-center">
                    <h2><i class="bi bi-cup-hot-fill"></i> KAFE SYSTEM</h2>
                    <h4>Laporan Transaksi Harian</h4>
                    <p class="mb-0">Tanggal: <?php echo date('d F Y', strtotime($filter_tanggal)); ?></p>
                </div>

                <!-- Filter & Print Button -->
                <div class="row mb-4 no-print">
                    <div class="col-md-6">
                        <form method="GET" class="d-flex gap-2">
                            <input type="date" name="tanggal" class="form-control" value="<?php echo $filter_tanggal; ?>">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Filter
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <button onclick="window.print()" class="btn btn-success">
                            <i class="bi bi-printer"></i> Print Laporan
                        </button>
                    </div>
                </div>

                <!-- Summary -->
                <div class="row mb-4 no-print">
                    <div class="col-md-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6>Total Transaksi</h6>
                                <h3><?php echo $total_transaksi; ?> Transaksi</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Total Pendapatan</h6>
                                <h3 id="totalPendapatan">Rp 0</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Transaksi -->
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>No. Order</th>
                                <th>Waktu</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Bayar</th>
                                <th>Kembalian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($transaksi) > 0):
                                mysqli_data_seek($transaksi, 0);
                                while ($row = mysqli_fetch_assoc($transaksi)): 
                                    $total_pendapatan += $row['total_harga'];
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['nomor_order']; ?></td>
                                <td><?php echo date('H:i', strtotime($row['created_at'])); ?></td>
                                <td><?php echo $row['nama_pelanggan']; ?></td>
                                <td><?php echo $row['nama_kasir']; ?></td>
                                <td><?php echo rupiah($row['total_harga']); ?></td>
                                <td><?php echo rupiah($row['bayar']); ?></td>
                                <td><?php echo rupiah($row['kembalian']); ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada transaksi pada tanggal ini</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end">TOTAL PENDAPATAN:</th>
                                <th colspan="3"><?php echo rupiah($total_pendapatan); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Footer Laporan -->
                <div class="row mt-5">
                    <div class="col-md-8"></div>
                    <div class="col-md-4 text-end">
                        <p class="mb-0">Karawang, <?php echo date('d F Y'); ?></p>
                        <br><br><br>
                        <p class="mb-0"><strong><?php echo $_SESSION['nama']; ?></strong></p>
                        <p class="mb-0"><?php echo ucfirst($_SESSION['role']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('totalPendapatan').textContent = '<?php echo rupiah($total_pendapatan); ?>';
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>