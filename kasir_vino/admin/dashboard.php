<?php 
include '../config/database.php';
session_start();

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$count_categories = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM categories"));
$count_items = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM items"));
$count_transaksi = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM transactions"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="wrapper">
    <?php include'../components/sidebar_admin.php' ?>

    <div class="main-content">
        <h2>Dashboard Statistik</h2>

        <div class="stats-grid">
            <div class="stat-card">
            <h3>Total Kategori :</h3>
            <p><?php echo $count_categories; ?></p>
            </div>

            <div class="stat-card">
            <h3>Total Produk :</h3>
            <p><?php echo $count_items ?></p>
            </div>

            <div class="stat-card">
            <h3>Total Transaksi :</h3>
            <p><?php echo $count_transaksi ?></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>