<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM data ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="dashboard">
    <div class="top-bar">
        <h2>Data Barang</h2>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>

    <a href="tambah.php" class="btn btn-edit">+ Tambah Data</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; ?>
        <?php while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['jumlah']; ?></td>
                <td><?= $row['keterangan']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" 
                       class="btn btn-delete"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                       Hapus
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
