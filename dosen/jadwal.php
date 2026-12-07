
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
        $hari = $_POST['hari'];
        $waktu = $_POST['waktu'];
        $kodeMk = $_POST['kodeMk'];
        $grup = $_POST['grup'];
        $nik = $_POST['nik'];
        $ruang = $_POST['ruang'];

        $stmt = mysqli_prepare($conn,
            "INSERT INTO jadwal (hari, waktu, kodeMk, grup, nik, ruang)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssss",
            $hari, $waktu, $kodeMk, $grup, $nik, $ruang
        );
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'edit') {
        $jadwalId = (int) $_POST['jadwalId'];
        $hari = $_POST['hari'];
        $waktu = $_POST['waktu'];
        $kodeMk = $_POST['kodeMk'];
        $grup = $_POST['grup'];
        $nik = $_POST['nik'];
        $ruang = $_POST['ruang'];

        $stmt = mysqli_prepare($conn,
            "UPDATE jadwal
             SET hari = ?, waktu = ?, kodeMk = ?, grup = ?, nik = ?, ruang = ?
             WHERE jadwalId = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssssssi",
            $hari, $waktu, $kodeMk, $grup, $nik, $ruang, $jadwalId
        );
        mysqli_stmt_execute($stmt);

    } elseif ($aksi == 'hapus') {
        $jadwalId = (int) $_POST['jadwalId'];

        $stmt = mysqli_prepare($conn,
            "DELETE FROM jadwal WHERE jadwalId = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $jadwalId);
        mysqli_stmt_execute($stmt);
    }

    header("Location: jadwal.php");
    exit;
}

// Mengambil data jadwal untuk diedit
$editData = null;

if (isset($_GET['edit'])) {
    $jadwalEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM jadwal WHERE jadwalId = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $jadwalEdit);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $editData = mysqli_fetch_assoc($resultEdit);
}

include '../includes/header.php';
include '../includes/navbar.php';

$mataKuliah = mysqli_query($conn, "SELECT * FROM matakuliah");
$dosen = mysqli_query($conn, "SELECT * FROM dosen");

$query = mysqli_query($conn, "
    SELECT jadwal.*, matakuliah.namaMk, dosen.namaDosen
    FROM jadwal
    LEFT JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    LEFT JOIN dosen ON jadwal.nik = dosen.nik
");
?>

<h2>Data Jadwal Kuliah</h2>

<p>
    <a href="../laporan/cetak_jadwal.php" target="_blank">
        Cetak Laporan PDF
    </a>
</p>

<h3><?php echo $editData ? 'Edit Jadwal' : 'Tambah Jadwal'; ?></h3>

<form method="POST">
    <input type="hidden" name="aksi"
           value="<?php echo $editData ? 'edit' : 'tambah'; ?>">

    <?php if ($editData) : ?>
        <input type="hidden" name="jadwalId"
               value="<?php echo $editData['jadwalId']; ?>">
    <?php endif; ?>

    <label>Hari</label><br>
    <select name="hari" required>
        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari) : ?>
            <option value="<?php echo $hari; ?>"
                <?php echo (($editData['hari'] ?? '') == $hari) ? 'selected' : ''; ?>>
                <?php echo $hari; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Waktu</label><br>
    <input type="text" name="waktu" maxlength="11" required
           placeholder="07.00-10.00"
           value="<?php echo htmlspecialchars($editData['waktu'] ?? ''); ?>">
    <br><br>

    <label>Mata Kuliah</label><br>
    <select name="kodeMk" required>
        <option value="">Pilih Mata Kuliah</option>
        <?php while ($mk = mysqli_fetch_assoc($mataKuliah)) : ?>
            <option value="<?php echo htmlspecialchars($mk['kodeMk']); ?>"
                <?php echo (($editData['kodeMk'] ?? '') == $mk['kodeMk']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($mk['kodeMk'] . ' - ' . $mk['namaMk']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Grup</label><br>
    <input type="text" name="grup" maxlength="1" required
           value="<?php echo htmlspecialchars($editData['grup'] ?? 'A'); ?>">
    <br><br>

    <label>Dosen</label><br>
    <select name="nik" required>
        <option value="">Pilih Dosen</option>
        <?php while ($dsn = mysqli_fetch_assoc($dosen)) : ?>
            <option value="<?php echo htmlspecialchars($dsn['nik']); ?>"
                <?php echo (($editData['nik'] ?? '') == $dsn['nik']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($dsn['namaDosen'] ?? $dsn['nik']); ?>
            </option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Ruang</label><br>
    <input type="text" name="ruang" maxlength="25" required
           value="<?php echo htmlspecialchars($editData['ruang'] ?? ''); ?>">
    <br><br>

    <button type="submit">
        <?php echo $editData ? 'Simpan Perubahan' : 'Tambah Jadwal'; ?>
    </button>

    <?php if ($editData) : ?>
        <a href="jadwal.php">Batal</a>
    <?php endif; ?>
</form>

<hr>

<h3>Daftar Jadwal Kuliah</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Hari</th>
        <th>Waktu</th>
        <th>Mata Kuliah</th>
        <th>Grup</th>
        <th>Dosen</th>
        <th>Ruang</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($query)) : ?>
    <tr>
        <td><?php echo htmlspecialchars($data['hari'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['waktu'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['namaMk'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['grup'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['namaDosen'] ?? ''); ?></td>
        <td><?php echo htmlspecialchars($data['ruang'] ?? ''); ?></td>
        <td>
            <a href="jadwal.php?edit=<?php echo $data['jadwalId']; ?>">
                Edit
            </a>

            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="jadwalId"
                       value="<?php echo $data['jadwalId']; ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
