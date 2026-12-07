
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'akademik') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

// Proses tambah, edit, dan hapus
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $kota = $_POST['kota'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO mahasiswa (nim, nama, kota) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $kota);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'edit') {
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $kota = $_POST['kota'];

        $stmt = mysqli_prepare($conn,
            "UPDATE mahasiswa SET nama = ?, kota = ? WHERE nim = ?"
        );
        mysqli_stmt_bind_param($stmt, "sss", $nama, $kota, $nim);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'hapus') {
        $nim = $_POST['nim'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM mahasiswa WHERE nim = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $nim);
        mysqli_stmt_execute($stmt);
    }

    header("Location: mahasiswa.php");
    exit;
}

// Mengambil data mahasiswa untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $nimEdit = $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM mahasiswa WHERE nim = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $nimEdit);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);
}

include '../includes/header.php';
include '../includes/navbar.php';

$query = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<h2>Data Mahasiswa</h2>

<p>
    <a href="../laporan/cetak_mahasiswa.php" target="_blank">
        Cetak Laporan PDF
    </a>
</p>

<h3><?php echo $editData ? 'Edit Mahasiswa' : 'Tambah Mahasiswa'; ?></h3>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

    <label>NIM</label><br>
    <input type="text" name="nim" maxlength="8" required
           value="<?php echo htmlspecialchars($editData['nim'] ?? ''); ?>"
           <?php echo $editData ? 'readonly' : ''; ?>>
    <br><br>

    <label>Nama Mahasiswa</label><br>
    <input type="text" name="nama" maxlength="35" required
           value="<?php echo htmlspecialchars($editData['nama'] ?? ''); ?>">
    <br><br>

    <label>Kota</label><br>
    <input type="text" name="kota" maxlength="25" required
           value="<?php echo htmlspecialchars($editData['kota'] ?? ''); ?>">
    <br><br>

    <button type="submit">
        <?php echo $editData ? 'Simpan Perubahan' : 'Tambah Data'; ?>
    </button>

    <?php if ($editData) : ?>
        <a href="mahasiswa.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h3>Daftar Mahasiswa</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Kota</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['nim']); ?></td>
        <td><?php echo htmlspecialchars($data['nama']); ?></td>
        <td><?php echo htmlspecialchars($data['kota']); ?></td>
        <td>
            <a href="mahasiswa.php?edit=<?php echo urlencode($data['nim']); ?>">
                Edit
            </a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="nim"
                       value="<?php echo htmlspecialchars($data['nim']); ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
