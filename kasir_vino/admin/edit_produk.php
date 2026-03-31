<?php
include '../config/database.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: kelola_produk.php");
    exit();
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM items WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='kelola_produk.php';</script>";
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/css/edit_produk.css">
</head>
<body>
<div class="wrapper">
    <div class="main-content">
        <div class="form-card">
            <h2>Edit Produk</h2>
            <form action="../function/edit_produk.php" method="POST">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" value="<?= $data['name'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id">
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $data['category_id']) ? 'selected' : '' ?>>
                                <?= $cat['name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="price" value="<?= $data['price'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stock" value="<?= $data['stock'] ?>" required>
                </div>

                <button type="submit" name="edit_product" class="btn-save">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>