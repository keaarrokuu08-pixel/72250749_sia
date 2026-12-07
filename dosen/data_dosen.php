
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

// Proses tambah, edit, dan hapus
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah') {
        $nik = $_POST['nik'];
        $namaDosen = $_POST['namaDosen'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO dosen (nik, namaDosen) VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ss", $nik, $namaDosen);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'edit') {
        $nik = $_POST['nik'];
        $namaDosen = $_POST['namaDosen'];

        $stmt = mysqli_prepare($conn,
            "UPDATE dosen SET namaDosen = ? WHERE nik = ?"
        );
        mysqli_stmt_bind_param($stmt, "ss", $namaDosen, $nik);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'hapus') {
        $nik = $_POST['nik'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM dosen WHERE nik = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $nik);
        mysqli_stmt_execute($stmt);
    }

    header("Location: data_dosen.php");
    exit;
}

// Mengambil data dosen untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $nikEdit = $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM dosen WHERE nik = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $nikEdit);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);
}

include '../includes/header.php';
include '../includes/navbar.php';

$query = mysqli_query($conn, "SELECT * FROM dosen");
?>

<h2>Data Dosen</h2>

<p>
    <a href="../laporan/cetak_dosen.php" target="_blank">
        Cetak Laporan PDF
    </a>
</p>

<h3><?php echo $editData ? 'Edit Dosen' : 'Tambah Dosen'; ?></h3>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

    <label>NIK</label><br>
    <input type="text" name="nik" maxlength="7" required
           value="<?php echo htmlspecialchars($editData['nik'] ?? ''); ?>"
           <?php echo $editData ? 'readonly' : ''; ?>>
    <br><br>

    <label>Nama Dosen</label><br>
    <input type="text" name="namaDosen" maxlength="35" required
           value="<?php echo htmlspecialchars($editData['namaDosen'] ?? ''); ?>">
    <br><br>

    <button type="submit">
        <?php echo $editData ? 'Simpan Perubahan' : 'Tambah Data'; ?>
    </button>

    <?php if ($editData) : ?>
        <a href="data_dosen.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h3>Daftar Dosen</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>NIK</th>
        <th>Nama Dosen</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['nik']); ?></td>
        <td><?php echo htmlspecialchars($data['namaDosen'] ?? ''); ?></td>
        <td>
            <a href="data_dosen.php?edit=<?php echo urlencode($data['nik']); ?>">
                Edit
            </a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="nik"
                       value="<?php echo htmlspecialchars($data['nik']); ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
