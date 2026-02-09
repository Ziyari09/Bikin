<?php
$conn = mysqli_connect("localhost", "root", "", "db_login");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


$conn_arsip = mysqli_connect("localhost", "root", "", "db_arsip");

if (!$conn_arsip) {
    die("Koneksi arsip gagal: " . mysqli_connect_error());
}


session_start();


?>
