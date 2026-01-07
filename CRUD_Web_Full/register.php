<?php
include "config/db.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username sudah ada atau belum
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Simpan ke database (TANPA HASH dulu biar gampang)
        $query = mysqli_query(
            $conn,
            "INSERT INTO users (username, password) VALUES ('$username', '$password')"
        );

        if ($query) {
            $success = "Registrasi berhasil, silakan login.";
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php if (isset($error)) { ?>
        <p style="color:red; text-align:center;"><?= $error ?></p>
    <?php } ?>

    <?php if (isset($success)) { ?>
        <p style="color:green; text-align:center;"><?= $success ?></p>
    <?php } ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="link">
        <a href="index.php">Sudah punya akun? Login</a>
    </div>
</div>

</body>
</html>
