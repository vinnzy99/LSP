<?php
include '../config/database.php';
session_start();

if (empty($_SESSION['cart']) || !isset($_SESSION['user_id'])) {
    header("Location: ../user/shop.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = 0;

// Hitung total harga
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['qty'];
}

$date_now = date('Y-m-d H:i:s');

// Insert transaksi utama
$query_trans = "INSERT INTO transactions (user_id, date, total, pay_total) 
                VALUES ('$user_id', '$date_now', '$total_price', '$total_price')";

if (mysqli_query($conn, $query_trans)) {
    $transactions_id = mysqli_insert_id($conn);

    // Insert detail transaksi & update stock
    foreach ($_SESSION['cart'] as $id => $item) {
        $items_id = $item['id']; 
        $qty = $item['qty'];
        $subtotal = $item['price'] * $qty;

        mysqli_query($conn, "INSERT INTO transactions_details (transaction_id, items_id, qty, subtotal) 
                             VALUES ('$transactions_id', '$items_id', '$qty', '$subtotal')");

        mysqli_query($conn, "UPDATE items SET stock = stock - $qty WHERE id = '$items_id'");
    }

    // Kosongkan keranjang
    unset($_SESSION['cart']);

    // Redirect ke struk.php dengan ID transaksi
    echo "<script>
            alert('Checkout Berhasil!');
            window.location.href='../user/struk.php?id=$transactions_id';
          </script>";
} else {
    echo "Error Database: " . mysqli_error($conn);
}
?>