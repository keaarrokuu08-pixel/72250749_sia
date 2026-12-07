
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
        $kodeMk = $_POST['kodeMk'];
        $namaMk = $_POST['namaMk'];
        $sks = (int) $_POST['sks'];

        $stmt = mysqli_prepare($conn, 
            "INSERT INTO matakuliah (kodeMk, namaMk, sks) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssi", $kodeMk, $namaMk, $sks);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'edit') {
        $kodeMk = $_POST['kodeMk'];
        $namaMk = $_POST['namaMk'];
        $sks = (int) $_POST['sks'];

        $stmt = mysqli_prepare($conn,
            "UPDATE matakuliah SET namaMk = ?, sks = ? WHERE kodeMk = ?"
        );
        mysqli_stmt_bind_param($stmt, "sis", $namaMk, $sks, $kodeMk);
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'hapus') {
        $kodeMk = $_POST['kodeMk'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM matakuliah WHERE kodeMk = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $kodeMk);
        mysqli_stmt_execute($stmt);
    }

    header("Location: matakuliah.php");
    exit;
}

// Mengambil data untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $kodeEdit = $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM matakuliah WHERE kodeMk = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $kodeEdit);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);
}

include '../includes/header.php';
include '../includes/navbar.php';

$query = mysqli_query($conn, "SELECT * FROM matakuliah");
?>

<h2>Data Mata Kuliah</h2>

<p>
    <a href="../laporan/cetak_matakuliah.php" target="_blank">
        Cetak Laporan PDF
    </a>
</p>

<h3><?php echo $editData ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah'; ?></h3>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

    <label>Kode Mata Kuliah</label><br>
    <input type="text" name="kodeMk"
           maxlength="6" required
           value="<?php echo htmlspecialchars($editData['kodeMk'] ?? ''); ?>"
           <?php echo $editData ? 'readonly' : ''; ?>>
    <br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="namaMk" required
           value="<?php echo htmlspecialchars($editData['namaMk'] ?? ''); ?>">
    <br><br>

    <label>SKS</label><br>
    <input type="number" name="sks" min="1" max="6" required
           value="<?php echo htmlspecialchars($editData['sks'] ?? ''); ?>">
    <br><br>

    <button type="submit">
        <?php echo $editData ? 'Simpan Perubahan' : 'Tambah Data'; ?>
    </button>

    <?php if ($editData) : ?>
        <a href="matakuliah.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h3>Daftar Mata Kuliah</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['kodeMk']); ?></td>
        <td><?php echo htmlspecialchars($data['namaMk'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['sks'] ?? ''); ?></td>
        <td>
            <a href="matakuliah.php?edit=<?php echo urlencode($data['kodeMk']); ?>">
                Edit
            </a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="kodeMk"
                       value="<?php echo htmlspecialchars($data['kodeMk']); ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
