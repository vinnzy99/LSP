<?php
include '../config/database.php';
session_start();

if($_SESSION['role'] !== 'admin'){
    header("location: /login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$query = "SELECT items.*, categories.name as category_name 
          FROM items
          JOIN categories ON items.category_id = categories.id";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Data Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/kelola_produk.css">
</head>
<body>
    <div class="wrapper">
    <?php include'../components/sidebar_admin.php'; ?>

    <div class="main-content">
        <div class="header-section">
            <h2 style="color: #0077b6;">Daftar Produk Anda</h2>
            <a href="tambah_produk.php" class="btn-add">Tambah Produk</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) :?>
                <tr>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['category_name'] ?></td>
                    <td>Rp<?= number_format($row['price'], 0, ',', '.'); ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td>
                        <a href="edit_produk.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="../function/product_func.php?action=delete&id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin Ingin Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center; color: #999;">Belum Ada Produk.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>





