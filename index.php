<?php
session_start();
// Memeriksa apakah pengguna sudah login
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit;
}

// Mengarahkan pengguna berdasarkan role
if ($_SESSION['role'] == 'dosen') {
    header("Location: dosen/index.php");
} elseif ($_SESSION['role'] == 'akademik') {
    header("Location: akademik/index.php");
} elseif ($_SESSION['role'] == 'mahasiswa') {
    header("Location: mahasiswa/index.php");
} else {
    session_destroy();
    header("Location: auth/login.php");
}

exit;
?>
