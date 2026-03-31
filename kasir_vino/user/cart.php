<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja - MyStore</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/shop.css"> <style>
        .cart-container { max-width: 800px; margin: 40px auto; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; border-bottom: 2px solid #0077b6; padding: 10px; }
        td { padding: 15px 10px; border-bottom: 1px solid #eee; }
        .btn-checkout { display: inline-block; background: #0077b6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; margin-top: 20px; float: right; }
    </style>
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <div class="cart-container">
        <h2>🛒 Keranjang Belanja</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                if (!empty($_SESSION['cart'])): 
                    foreach ($_SESSION['cart'] as $id => $item): 
                        $subtotal = $item['price'] * $item['qty'];
                        $total += $subtotal;
                ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                    <td><a href="../function/cart_func.php?remove=<?= $id ?>" style="color: red;">Hapus</a></td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">Keranjang kosong.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (!empty($_SESSION['cart'])): ?>
            <h3 style="text-align: right; margin-top: 20px;">Total: Rp <?= number_format($total, 0, ',', '.') ?></h3>
            <a href="checkout.php" class="btn-checkout">Lanjut Pembayaran (Checkout)</a>
        <?php endif; ?>
    </div>
</body>
</html>