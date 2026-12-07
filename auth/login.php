<?php
session_start();
if (isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Akademik</title>
</head>
<body>

    <h2>LOGIN SISTEM INFORMASI AKADEMIK</h2>
    <p>Silakan masuk menggunakan akun Anda.</p>

    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
