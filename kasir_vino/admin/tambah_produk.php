<?php
include '../config/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../assets/css/tambah_produk.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .main-content {
            margin-left: 0 !important;
            width: 100%;
            display: flex;
            justify-content: center;
        }
        .btn-back {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: none;
            color: #0077b6;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-back:hover {
            color: #023e8a;
        }
    </style>
</head>
<body>

    <a href="kelola_produk.php" class="btn-back">
        ← Kembali ke Daftar Produk
    </a>

    <div class="main-content">
        <div class="form-card">
            <h2>Tambah Produk Baru</h2>
            <p style="color: #666; margin-bottom: 20px;">Isi detail produk dengan benar untuk mulai berjualan.</p>
            
            <form action="../function/tambah_produk.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" placeholder="Misal: Sepatu Olahraga" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-row" style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 2;">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" placeholder="0" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Stok</label>
                        <input type="number" name="stock" placeholder="0" required>
                    </div>
                </div>

                <button type="submit" name="add_product" class="btn-save">Simpan Produk</button>
            </form>
        </div>
    </div>

</body>
</html>