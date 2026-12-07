<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'akademik') {
    header("Location: ../auth/login.php");
    exit;
}

include '../includes/header.php';
include '../includes/navbar.php';
?>

<h2>Dashboard Biro Akademik</h2>
<p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
<p>Silakan pilih menu untuk mengelola data akademik.</p>

<?php include '../includes/footer.php'; ?>
