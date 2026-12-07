<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<h2>Dashboard Mahasiswa</h2>
<p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<p>Silakan pilih menu untuk melihat informasi akademik.</p>

<?php include '../includes/footer.php'; ?>
