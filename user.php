<?php
session_start();
include 'config.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$success = '';
$error = '';

// CREATE - Tambah User (POST)
if (isset($_POST['tambah'])) {
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $nama = clean_input($_POST['nama']);
    $role = clean_input($_POST['role']);
    
    // Cek username sudah ada
    $check = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $sql = "INSERT INTO user (username, password, nama, role) VALUES ('$username', '$password', '$nama', '$role')";
        if (mysqli_query($conn, $sql)) {
            $success = "User berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan user!";
        }
    }
}

// UPDATE - Edit User (POST)
if (isset($_POST['edit'])) {
    $id = clean_input($_POST['id_user']);
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $nama = clean_input($_POST['nama']);
    $role = clean_input($_POST['role']);
    
    // Update dengan atau tanpa password
    if (!empty($password)) {
        $sql = "UPDATE user SET username='$username', password='$password', nama='$nama', role='$role' WHERE id_user='$id'";
    } else {
        $sql = "UPDATE user SET username='$username', nama='$nama', role='$role' WHERE id_user='$id'";
    }
    
    if (mysqli_query($conn, $sql)) {
        $success = "User berhasil diupdate!";
    } else {
        $error = "Gagal update user!";
    }
}

    // Di file user.php, bagian hapus user:
    if (isset($_GET['hapus'])) {
        $id_user = clean_input($_GET['hapus']);
        
        // 1. Cek dulu apakah user punya transaksi
        $cek_transaksi = mysqli_query($conn, 
            "SELECT COUNT(*) as total FROM transaksi WHERE id_user = '$id_user'");
        $result = mysqli_fetch_assoc($cek_transaksi);
        
        if ($result['total'] > 0) {
            // User punya transaksi, tampilkan pesan error
            echo "<script>
                alert('Tidak bisa menghapus user! User ini memiliki transaksi.');
                window.location.href = 'user.php';
            </script>";
        } else {
            // User tidak punya transaksi, bisa dihapus
            $sql = "DELETE FROM user WHERE id_user = '$id_user'";
            if (mysqli_query($conn, $sql)) {
                echo "<script>
                    alert('User berhasil dihapus!');
                    window.location.href = 'user.php';
                </script>";
            }
        }
        exit();
    }
// READ - Ambil semua data user
$user_list = mysqli_query($conn, "SELECT * FROM user ORDER BY created_at DESC");

// Untuk Edit - Ambil data user by ID (GET)
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE id_user='$id'"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Kafe System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>

    <style>
        /* Biru utama */
        .btn-primary,
        .bg-primary {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
        }

        .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        
        .badge.bg-primary {
            background-color: #2563eb !important;
        }

        
        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #fff;
        }

        
        .table-hover tbody tr:hover {
            background-color: #f1f5ff;
        }
    </style>
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-people"></i> Kelola User</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-person-plus"></i> Tambah User
            </button>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>Terdaftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($user_list)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <i class="bi bi-person-circle"></i> <?php echo $row['username']; ?>
                                </td>
                                <td><?php echo $row['nama']; ?></td>
                                <td>
                                    <span class="badge <?php echo $row['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?php echo strtoupper($row['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($row['id_user'] != $_SESSION['id_user']): ?>
                                    <a href="?hapus=<?php echo $row['id_user']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus user ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah User -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="kasir">Kasir</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit User -->
    <?php if ($edit_data): ?>
    <div class="modal fade show" id="modalEdit" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <a href="user.php" class="btn-close"></a>
                </div>
                <form method="POST">
                    <input type="hidden" name="id_user" value="<?php echo $edit_data['id_user']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo $edit_data['username']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                            <small class="text-muted">Password lama: <?php echo $edit_data['password']; ?></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $edit_data['nama']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="kasir" <?php echo $edit_data['role'] == 'kasir' ? 'selected' : ''; ?>>Kasir</option>
                                <option value="admin" <?php echo $edit_data['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="user.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" name="edit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>