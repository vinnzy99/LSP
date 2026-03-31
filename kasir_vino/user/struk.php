<?php
include '../config/database.php';
session_start();

if (empty($_GET['id'])) {
    die("Transaksi tidak ditemukan!");
}

$transaction_id = intval($_GET['id']);

// Ambil data transaksi
$stmt = $conn->prepare("SELECT * FROM transactions WHERE id = ?");
if (!$stmt) {
    die("Error prepare statement: " . $conn->error);
}
$stmt->bind_param("i", $transaction_id);
$stmt->execute();
$result = $stmt->get_result();
$transaction = $result->fetch_assoc();

if (!$transaction) {
    die("Transaksi tidak ditemukan di database!");
}

$date = date("d-m-Y H:i:s", strtotime($transaction['date']));
$total = $transaction['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        body {
            background: #f0f0f0;
            font-family: 'Courier New', monospace;
            display: flex;
            justify-content: center;
            padding: 50px 0;
        }
        .struk-box {
            width: 320px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px dashed #333;
        }
        .struk-box h2 {
            text-align: center;
            margin: 0 0 10px;
            font-size: 20px;
            color: #0077b6;
        }
        .line {
            border-bottom: 1px dashed #333;
            margin: 10px 0;
        }
        .info {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .total {
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0;
        }
        .thank-you {
            text-align: center;
            font-size: 14px;
            margin-top: 15px;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 10px;
            color: #555;
        }
        .btn-print {
            display: block;
            margin: 15px auto 0;
            padding: 8px 20px;
            font-size: 14px;
            background: #0077b6;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-print:hover {
            background: #005f8a;
        }
    </style>
</head>
<body>
    <div class="struk-box">
        <h2>TOKO VINO</h2>
        <div class="info">ID Transaksi: <?= $transaction['id'] ?></div>
        <div class="info">Tanggal: <?= $date ?></div>
        <div class="line"></div>
        <div class="total">Total: Rp <?= number_format($total,0,',','.') ?></div>
        <div class="line"></div>
        <div class="thank-you">
            Terima kasih telah berbelanja!<br>
            Semoga hari Anda menyenangkan 😊
        </div>
        <div class="footer">
            www.tokovino.com
        </div>
        <button class="btn-print" onclick="window.print()">Cetak Struk</button>
    </div>
</body>
</html>