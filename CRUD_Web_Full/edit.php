<?php
session_start();
include "config/db.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM data WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $ket = $_POST['keterangan'];

    mysqli_query($conn,
        "UPDATE data SET 
        nama_barang='$nama',
        jumlah='$jumlah',
        keterangan='$ket'
        WHERE id='$id'"
    );

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Data</h2>

    <form method="post">
        <label>Nama Barang</label>
        <input type="text" name="nama" value="<?= $row['nama_barang']; ?>" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $row['jumlah']; ?>" required>

        <label>Keterangan</label>
        <textarea name="keterangan"><?= $row['keterangan']; ?></textarea>

        <button type="submit" name="update">Update</button>
    </form>

    <div class="link">
        <a href="dashboard.php">Kembali</a>
    </div>
</div>

</body>
</html>
