<?php
session_start();
if (empty($_SESSION['cart'])) { 
    header("Location: shop.php"); 
    exit(); 
}

// Hitung total
$total = 0;
foreach($_SESSION['cart'] as $item) { 
    $total += $item['price'] * $item['qty']; 
}

// Format tanggal
$date = date("d-m-Y H:i:s");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nota Pesanan</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="stylesheet" href="../assets/css/shop.css">
    <style>
        body {
            background: #f4f4f4;
            font-family: 'Arial', sans-serif;
        }
        .nota-box {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .nota-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0077b6;
        }
        .nota-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .nota-table th, .nota-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .nota-table th {
            background: #0077b6;
            color: white;
        }
        .total-row td {
            font-weight: bold;
            font-size: 18px;
        }
        .btn-confirm {
            background: #0077b6;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            display: block;
            margin: 20px auto 0;
            font-weight: bold;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .nota-footer {
            text-align: center;
            font-size: 14px;
            color: #666;
            margin-top: 20px;
        }
        .nota-footer a {
            color: #0077b6;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <div class="nota-box">
        <h2>NOTA PEMBAYARAN</h2>
        <p>Tanggal: <?= $date ?></p>

        <table class="nota-table">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
            <?php $i=1; foreach($_SESSION['cart'] as $item): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">Total</td>
                <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
            </tr>
        </table>

        <form action="../function/checkout.php" method="POST">
            <button type="submit" class="btn-confirm">BAYAR SEKARANG</button>
        </form>

        <div class="nota-footer">
            <p>Pastikan saldo/uang Anda cukup.</p>
            <a href="cart.php">Batal & Kembali ke Keranjang</a>
        </div>
    </div>
</body>
</html>