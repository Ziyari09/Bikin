<?php
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$q = mysqli_query($conn_arsip, "SELECT COUNT(*) AS total FROM arsip");
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
<style>
    body { background: #f8f9fa; }
    .sidebar {
        min-height: 100vh;
        background: #fff;
        border-right: 1px solid #dee2e6;
    }
    .sidebar a {
        display: block;
        padding: 10px 15px;
        text-decoration: none;
        color: #333;
        border-radius: 6px;
    }
    .sidebar a:hover { background: #e9ecef; }
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

    <div class="col-md-2 sidebar p-3">
        <h5 class="mb-4">📁 Arsip</h5>
        <a href="dasbord.php" class="fw-bold">Dashboard</a>
        <a href="arsip_create.php">Input Arsip</a>
         <a href="arsip_list.php">Data Arsip</a>
        <a href="logout.php" class="text-danger">Logout</a>
    </div>

    <div class="col-md-10 p-4">
        <h3>Dashboard</h3>

        <div class="alert alert-success mt-3">
            Selamat datang, <b><?= $_SESSION['username']; ?></b>
        </div>

        <div class="card p-3 shadow-sm mt-4" style="max-width:300px">
            <h6>Total Arsip</h6>
            <h2><?= $data['total']; ?></h2>
        </div>
    </div>

</div>
</div>
</body>
</html>
