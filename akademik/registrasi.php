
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
        $tanggal = $_POST['tanggal'];
        $nim = $_POST['nim'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ss", $tanggal, $nim);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'edit') {
        $noReg = (int) $_POST['noReg'];
        $tanggal = $_POST['tanggal'];
        $nim = $_POST['nim'];

        $stmt = mysqli_prepare($conn,
            "UPDATE registrasi SET tanggal = ?, nim = ? WHERE noReg = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssi", $tanggal, $nim, $noReg);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'hapus') {
        $noReg = (int) $_POST['noReg'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM registrasi WHERE noReg = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $noReg);
        mysqli_stmt_execute($stmt);
    }

    header("Location: registrasi.php");
    exit;
}

// Mengambil data untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $noRegEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM registrasi WHERE noReg = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $noRegEdit);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);
}

include '../includes/header.php';
include '../includes/navbar.php';

$mahasiswa = mysqli_query($conn, "SELECT * FROM mahasiswa");

$query = mysqli_query($conn, "
    SELECT registrasi.noReg, registrasi.tanggal,
           mahasiswa.nim, mahasiswa.nama
    FROM registrasi
    LEFT JOIN mahasiswa ON registrasi.nim = mahasiswa.nim
");
?>

<h2>Data Registrasi Mahasiswa</h2>

<p>
    <a href="../laporan/cetak_presensi.php" target="_blank">
        Cetak Laporan PDF
    </a>
</p>

<h3><?php echo $editData ? 'Edit Registrasi' : 'Tambah Registrasi'; ?></h3>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

    <?php if ($editData) : ?>
        <input type="hidden" name="noReg"
               value="<?php echo $editData['noReg']; ?>">
    <?php endif; ?>

    <label>Tanggal Registrasi</label><br>
    <input type="date" name="tanggal" required
           value="<?php echo htmlspecialchars($editData['tanggal'] ?? ''); ?>">
    <br><br>

    <label>Mahasiswa</label><br>
    <select name="nim" required>
        <option value="">Pilih Mahasiswa</option>

        <?php while ($mhs = mysqli_fetch_assoc($mahasiswa)) : ?>
            <option value="<?php echo htmlspecialchars($mhs['nim']); ?>"
                <?php echo (($editData['nim'] ?? '') == $mhs['nim']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($mhs['nim'] . ' - ' . $mhs['nama']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <button type="submit">
        <?php echo $editData ? 'Simpan Perubahan' : 'Tambah Registrasi'; ?>
    </button>

    <?php if ($editData) : ?>
        <a href="registrasi.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h3>Daftar Registrasi</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>No. Registrasi</th>
        <th>Tanggal</th>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['noReg']); ?></td>
        <td><?php echo htmlspecialchars($data['tanggal'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['nim'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['nama'] ?? ''); ?></td>
        <td>
            <a href="registrasi.php?edit=<?php echo $data['noReg']; ?>">
                Edit
            </a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus registrasi ini?');">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="noReg"
                       value="<?php echo $data['noReg']; ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
