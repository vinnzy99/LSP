<?php
include '../config/database.php';

$id = $_GET['id'] ?? null;

$query = mysqli_query($conn, "SELECT * FROM categories WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if(!$query){
    die("Query error: " . mysqli_error($conn));
}

if(!$data){
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Categori</title>
    <link rel="stylesheet" href="../assets/css/edit_categori.css">
</head>
<body>
    <form action="../function/category_func.php" method="POST">
    <input type="hidden" name="id" value="<?= $data['id']; ?>">
    <input type="text" name="name" value="<?= htmlspecialchars($data['name'])?>">
    <button type="submit" name="edit_btn">Update</button>
</form>
</body>
</html>