<?php
session_start();
include '../config/database.php';

// LOGIKA REGISTER //
if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Registrasi Berhasil!.'); window.location='../login.php'; </script>";
    } else {
        echo "ERROR:" . mysqli_error($conn);
    }
}

// LOGIKA LOGIN //
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");

    if(mysqli_num_rows($result) === 1){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

        if($user['role'] === 'admin'){
            header ("location: ../admin/dashboard.php");
        } else {
            header ("location: ../index.php");
        }
        } 
    }
    echo "<script>alert('Email/Password Salah!'); window.location='../login.php'; </script>";
}