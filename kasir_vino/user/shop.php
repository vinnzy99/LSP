<?php
include '../config/database.php';
session_start();

$query = "SELECT items.*, categories.name AS category_name 
          FROM items 
          JOIN categories ON items.category_id = categories.id 
          ORDER BY items.id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="../assets/css/index.css"> 
    <link rel="stylesheet" href="../assets/css/shop.css">
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <div class="shop-container">
        <h2 class="shop-title">Koleksi Produk Terbaik</h2>

        <div class="product-grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                
                <div class="product-info">
                    <span class="product-category"><?= $row['category_name'] ?></span>
                    <h3 class="product-name"><?= $row['name'] ?></h3>
                    <p class="product-price">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
                    <p style="font-size: 13px; color: #777;">Stok: <?= $row['stock'] ?></p>
                </div>

                <a href="../function/cart_func.php?id=<?= $row['id'] ?>" class="btn-buy">Tambah ke Keranjang</a>
            </div>
            <?php endwhile; ?>
        </div>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <p style="text-align: center; color: #777;">Belum ada produk yang dijual.</p>
        <?php endif; ?>
    </div>

</body>
</html>