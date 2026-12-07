<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM pengguna WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['id_pengguna'] = $user['id_pengguna'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['nim'] = $user['nim'];
            $_SESSION['nik'] = $user['nik'];

            if ($user['role'] == 'dosen') {
                header("Location: ../dosen/index.php");
            } elseif ($user['role'] == 'akademik') {
                header("Location: ../akademik/index.php");
            } elseif ($user['role'] == 'mahasiswa') {
                header("Location: ../mahasiswa/index.php");
            } else {
                header("Location: login.php");
            }
            exit;

        } else {
            echo "Password salah!";
        }

    } else {
        echo "Username tidak ditemukan!";
    }

} else {
    header("Location: login.php");
    exit;
}
?>
