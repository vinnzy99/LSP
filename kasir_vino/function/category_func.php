<?php
include '../config/database.php';
session_start();

if(isset($_POST['add_category'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $query = "INSERT INTO categories (name) VALUES ('$name')";
    if(mysqli_query($conn, $query)){
        header("location: ../admin/kelola_categori.php");
    }
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $query = "DELETE FROM categories WHERE id = '$id'";
    if(mysqli_query($conn, $query)){
        header("location: ../admin/kelola_categori.php");
    }
}

if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $query = "SELECT * FROM categories WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
}

if(isset($_POST['edit_btn'])){
    $id = $_POST['id'];
    $name = $_POST['name'];

    $query = "UPDATE categories SET name='$name' WHERE id='$id'";
    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: ../admin/kelola_categori.php");
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>