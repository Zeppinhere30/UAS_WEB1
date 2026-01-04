<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0; /* Tambah padding untuk body */
        }
        .hero-section {
            background: white;
            border-radius: 20px;
            padding: 40px 30px; /* Kurangi padding: 50px -> 40px 30px */
            box-shadow: 0 15px 40px rgba(0,0,0,0.2); /* Kurangi shadow */
            margin: 20px 0; /* Tambah margin atas bawah */
            max-width: 700px; /* Batasi lebar maksimum */
            margin-left: auto;
            margin-right: auto;
        }
        .coffee-icon {
            font-size: 70px; /* Kurangi dari 80px ke 70px */
            color: #1e3c72;
            margin-bottom: 15px;
        }
        .card {
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn {
            padding: 10px 25px; /* Tombol lebih proporsional */
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-6"> <!-- Lebar kolom lebih kecil -->
                <div class="hero-section text-center">
                    <i class="bi bi-cup-hot-fill coffee-icon"></i>
                    <h1 class="mt-3 mb-2">Selamat Datang di Kafe Kami</h1> <!-- Kurangi margin -->
                    <p class="lead text-muted mb-4">Sistem Manajemen Kafe Digital</p>
                    
                    <div class="row mt-4"> <!-- Kurangi dari mt-5 ke mt-4 -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <i class="bi bi-person-circle" style="font-size: 45px; color: #667eea;"></i> <!-- Kurangi icon -->
                                    <h5 class="mt-2">Login Sistem</h5> <!-- Kurangi margin -->
                                    <p class="text-muted small mb-3">Akses untuk Admin & Kasir</p> <!-- Kurangi ukuran teks -->
                                    <a href="login.php" class="btn btn-primary btn-sm">
                                        <i class="bi bi-box-arrow-in-right"></i> Login
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <i class="bi bi-person-plus-fill" style="font-size: 45px; color: #764ba2;"></i> <!-- Kurangi icon -->
                                    <h5 class="mt-2">Registrasi</h5> <!-- Kurangi margin -->
                                    <p class="text-muted small mb-3">Daftar akun baru</p> <!-- Kurangi ukuran teks -->
                                    <a href="registrasi.php" class="btn btn-secondary btn-sm">
                                        <i class="bi bi-pencil-square"></i> Daftar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top"> <!-- Kurangi margin, tambah border atas -->
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i> 
                            Demo: username: <strong>admin</strong>, password: <strong>admin123</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>