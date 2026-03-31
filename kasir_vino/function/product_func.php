<?php
include '../config/database.php';
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = $_GET['id'];

    $query = "DELETE FROM items WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Produk berhasil dihapus!');
                window.location.href='../admin/kelola_produk.php';
              </script>";
    }

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $query = "INSERT INTO items (name, category_id, price, stock) 
              VALUES ('$name', '$category_id', '$price', '$stock')";

    if (mysqli_query($conn, $query)) {
        header("Location: ../admin/kelola_produk.php");
        exit();
    }
} 
}
