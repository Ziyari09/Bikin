<?php
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$data = mysqli_query($conn_arsip, "SELECT * FROM arsip ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Arsip</title>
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

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar p-3">
        <h5 class="mb-4">📁 Arsip</h5>

        <a href="dasbord.php">Dashboard</a>
        <a href="arsip_create.php">Input Arsip</a>
        <a href="arsip_list.php" class="fw-bold">Data Arsip</a>

        <a href="logout.php" class="text-danger mt-3">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 p-4">

        <h4 class="mb-4">Data Arsip</h4>

        <div class="card shadow-sm">
        <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Unit</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>

            <?php $no=1; while($row = mysqli_fetch_assoc($data)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['kode_klasifikasi'] ?></td>
                    <td><?= $row['unit_pengolah'] ?></td>
                    <td><?= $row['kategori'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['jumlah'].' '.$row['satuan'] ?></td>
                    <td><?= $row['keterangan'] ?></td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>

        </div>
        </div>

    </div>

</div>
</div>
</body>
</html>
