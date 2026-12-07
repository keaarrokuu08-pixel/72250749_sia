
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

$nim = $_SESSION['nim'] ?? '';

$stmt = mysqli_prepare($conn, "
    SELECT registrasi.noReg, registrasi.tanggal,
           matakuliah.kodeMk, matakuliah.namaMk,
           matakuliah.sks, krskhs.nilai
    FROM registrasi
    JOIN krskhs ON registrasi.noReg = krskhs.noReg
    JOIN jadwal ON krskhs.jadwalId = jadwal.jadwalId
    JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    WHERE registrasi.nim = ?
");

mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<h2>Kartu Rencana Studi dan Kartu Hasil Studi</h2>

<p>
    <a href="../laporan/cetak_krs.php" target="_blank">Cetak KRS PDF</a>
    |
    <a href="../laporan/cetak_khs.php" target="_blank">Cetak KHS PDF</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>No. Registrasi</th>
        <th>Tanggal</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Nilai</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['noReg']); ?></td>
        <td><?php echo htmlspecialchars($data['tanggal'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['kodeMk']); ?></td>
        <td><?php echo htmlspecialchars($data['namaMk'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['sks'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['nilai'] ?? ''); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
