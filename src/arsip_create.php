<?php
include 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// PROSES SIMPAN
if (isset($_POST['simpan'])) {

    $kode_klasifikasi = $_POST['kode_klasifikasi'];
    $unit_pengolah   = $_POST['unit_pengolah'];
    $kategori        = $_POST['kategori'];
    $indeks          = $_POST['indeks'];
    $tanggal         = $_POST['tanggal'];
    $uraian          = $_POST['uraian'];
    $jumlah          = $_POST['jumlah'];
    $satuan          = $_POST['satuan'];
    $keterangan      = $_POST['keterangan'];

    $query = "INSERT INTO arsip 
    (kode_klasifikasi, unit_pengolah, kategori, indeks, tanggal, uraian, jumlah, satuan, keterangan)
    VALUES 
    ('$kode_klasifikasi','$unit_pengolah','$kategori','$indeks','$tanggal','$uraian','$jumlah','$satuan','$keterangan')";

    if (mysqli_query($conn_arsip, $query)) {
        $sukses = true;
    } else {
        $error = mysqli_error($conn_arsip);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Arsip</title>
<link rel="stylesheet" href="../node_modules/bootstrap/dist/css/bootstrap.min.css">
<style>
    body { background: #f8f9fa; }
    .card { border-radius: 12px; }

    .side{
        text-decoration: none;
    }
</style>
</head>


<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 bg-white border-end min-vh-100 p-3 side">
        <h5 class="mb-4">📁 Arsip</h5>
        <a href="dasbord.php" class="d-block mb-2">Dashboard</a>
        <a href="arsip_create.php" class="d-block mb-2 fw-bold">Input Arsip</a>
        <a href="logout.php" class="text-danger">Logout</a>
    </div>

    <!-- FORM -->
    <div class="col-md-10 p-4">

        <h4 class="mb-4">Input Arsip</h4>

        <?php if (isset($sukses)) : ?>
            <div class="alert alert-success">✅ Arsip berhasil disimpan</div>
        <?php endif; ?>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger">❌ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card p-3">
                    <h6>Klasifikasi & Unit</h6>
                    <input type="text" name="kode_klasifikasi" class="form-control mb-3" required placeholder="Kode Klasifikasi">
                    <input type="text" name="unit_pengolah" class="form-control" required placeholder="Unit Pengolah Arsip" >
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-3">
                    <h6>Deskripsi Arsip</h6>
                    <input type="text" name="kategori" class="form-control mb-3 " placeholder="Kategori Arsip">
                    <input type="text" name="indeks" class="form-control mb-3" placeholder="Indeks Arsip">
                    <input type="date" name="tanggal" class="form-control mb-3" placeholder="Tanggal Arsip">
                    <textarea name="uraian" class="form-control" placeholder="Uraian Informasi"></textarea>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-3">
                    <h6>Kuantitas</h6>
                    <input type="number" name="jumlah" class="form-control mb-3" placeholder="Jumlah Arsip">
                    <input type="text" name="satuan" class="form-control" placeholder="Satuan Arsip">
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-3">
                    <h6>Keterangan</h6>
                    <textarea name="keterangan" class="form-control"></textarea>
                </div>
            </div>

        </div>

        <button name="simpan" class="btn btn-primary mt-4">💾 Simpan Arsip</button>

        </form>

    </div>

</div>
</div>

</body>
</html>
