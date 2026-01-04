<?php
session_start();
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// CREATE - Tambah Menu (POST)
if (isset($_POST['tambah'])) {
    $nama = clean_input($_POST['nama_menu']);
    $kategori = clean_input($_POST['kategori']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $sql = "INSERT INTO menu (nama_menu, kategori, harga, stok) VALUES ('$nama', '$kategori', '$harga', '$stok')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Menu berhasil ditambahkan!";
    } else {
        $error = "Gagal menambahkan menu!";
    }
}

// UPDATE - Edit Menu (POST)
if (isset($_POST['edit'])) {
    $id = clean_input($_POST['id_menu']);
    $nama = clean_input($_POST['nama_menu']);
    $kategori = clean_input($_POST['kategori']);
    $harga = clean_input($_POST['harga']);
    $stok = clean_input($_POST['stok']);
    
    $sql = "UPDATE menu SET nama_menu='$nama', kategori='$kategori', harga='$harga', stok='$stok' WHERE id_menu='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Menu berhasil diupdate!";
    } else {
        $error = "Gagal update menu!";
    }
}

// DELETE - Hapus Menu (GET)
if (isset($_GET['hapus'])) {
    $id = clean_input($_GET['hapus']);
    $sql = "DELETE FROM menu WHERE id_menu='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Menu berhasil dihapus!";
    } else {
        $error = "Gagal menghapus menu!";
    }
}

// READ - Ambil semua data menu
$menu_list = mysqli_query($conn, "SELECT * FROM menu ORDER BY kategori, nama_menu");

// Untuk Edit - Ambil data menu by ID (GET)
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id'"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Kafe System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
    .btn-tambah-menu,
    .btn-simpan-menu {
    background-color: #2563eb!important;   /* biru agak tua */
    border-color: #2563eb !important;
    color: #fff !important;
    }

    .btn-tambah-menu:hover,
    .btn-simpan-menu:hover {
    background-color: #2563eb !important;
    border-color: #2563eb !important;
    }

    </style>
</head>
      
<body class="bg-light">
    <?php include 'navbar.php'; ?>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-card-list"></i> Kelola Menu</h2>
            <button class="btn btn-primary btn-tambah-menu" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle"></i> Tambah Menu
            </button>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error; ?>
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
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($menu_list)): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['nama_menu']; ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo ucfirst($row['kategori']); ?>
                                    </span>
                                </td>
                                <td><?php echo rupiah($row['harga']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['stok'] > 10 ? 'bg-success' : 'bg-warning'; ?>">
                                        <?php echo $row['stok']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $row['id_menu']; ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?hapus=<?php echo $row['id_menu']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus menu ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Menu -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-primary btn-simpan-menu">Simpan</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Menu -->
    <?php if ($edit_data): ?>
    <div class="modal fade show" id="modalEdit" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Menu</h5>
                    <a href="menu.php" class="btn-close"></a>
                </div>
                <form method="POST">
                    <input type="hidden" name="id_menu" value="<?php echo $edit_data['id_menu']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" value="<?php echo $edit_data['nama_menu']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="makanan" <?php echo $edit_data['kategori'] == 'makanan' ? 'selected' : ''; ?>>Makanan</option>
                                <option value="minuman" <?php echo $edit_data['kategori'] == 'minuman' ? 'selected' : ''; ?>>Minuman</option>
                                <option value="snack" <?php echo $edit_data['kategori'] == 'snack' ? 'selected' : ''; ?>>Snack</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" value="<?php echo $edit_data['harga']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?php echo $edit_data['stok']; ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="menu.php" class="btn btn-secondary">Batal</a>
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