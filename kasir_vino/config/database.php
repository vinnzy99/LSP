<?php 
$host = 'localhost';
$name = 'root';
$pass = '';
$db = 'ukk_kasir_vino';

$conn = mysqli_connect($host, $name, $pass, $db);

if(!$conn){
    die ("Tidak Terkoneksi :" . mysqli_connect_error());
}