<?php
include '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}
$user_id = (int) $_SESSION['user_id'];

$query = "SELECT t.*, 
          GROUP_CONCAT(i.name SEPARATOR ', ') AS product_list
          FROM transactions t
          JOIN transactions_details td ON t.id = td.transaction_id
          JOIN items i ON td.item_id = i.id
          WHERE t.user_id = $user_id
          GROUP BY t.id
          ORDER BY t.date DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        body { background-color: #f0f9ff; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .history-container { max-width: 900px; margin: 40px auto; padding: 20px; }
        .card-history { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #0077b6; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #caf0f8; color: #0077b6; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #f0f0f0; font-size: 15px; color: #444; }
        .status-badge { background: #00b4d8; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .price-text { font-weight: bold; color: #0077b6; }
    </style>
</head>
<body>

    <?php include '../components/navbar.php'; ?>

    <div class="history-container">
        <div class="card-history">
            <h2>📦 Riwayat Belanja Anda</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Daftar Barang</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= date('d M Y, H:i', strtotime($row['date'])) ?></td>
                            <td style="max-width: 300px;"><?= $row['product_list'] ?></td>
                            <td class="price-text">Rp <?= number_format($row['pay_total'], 0, ',', '.') ?></td>
                            <td><span class="status-badge">Selesai</span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #999; padding: 30px;">Anda belum pernah berbelanja.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>