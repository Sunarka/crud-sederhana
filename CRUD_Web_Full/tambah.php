<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $ket = $_POST['keterangan'];

    mysqli_query($conn,
        "INSERT INTO data (nama_barang, jumlah, keterangan)
         VALUES ('$nama','$jumlah','$ket')"
    );

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Data</h2>

    <form method="post">
        <label>Nama Barang</label>
        <input type="text" name="nama" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" required>

        <label>Keterangan</label>
        <textarea name="keterangan"></textarea>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <div class="link">
        <a href="dashboard.php">Kembali</a>
    </div>
</div>

</body>
</html>
