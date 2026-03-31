<?php
include '../config/database.php';
session_start();

if (isset($_POST['edit_product'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $query = "UPDATE items SET 
                name = '$name', 
                category_id = '$category_id', 
                price = '$price', 
                stock = '$stock'
              WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Produk berhasil diperbarui!');
                window.location.href='../admin/kelola_produk.php';
              </script>";
    } 
}