
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

$nim = $_SESSION['nim'] ?? '';
$pesan = '';

// Proses penyimpanan KRS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $jadwalDipilih = $_POST['jadwalId'] ?? [];

    if (empty($nim)) {
        $pesan = "Akun mahasiswa belum terhubung dengan NIM.";
    } elseif (empty($jadwalDipilih)) {
        $pesan = "Pilih minimal satu jadwal mata kuliah.";
    } else {

        mysqli_begin_transaction($conn);

        try {
            // Membuat registrasi mahasiswa
            $tanggal = date('Y-m-d');

            $stmt = mysqli_prepare($conn,
                "INSERT INTO registrasi (tanggal, nim) VALUES (?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ss", $tanggal, $nim);
            mysqli_stmt_execute($stmt);

            $noReg = mysqli_insert_id($conn);

            // Menyimpan setiap jadwal yang dipilih
            $stmtKrs = mysqli_prepare($conn,
                "INSERT INTO krskhs (noReg, jadwalId) VALUES (?, ?)"
            );

            $jadwalDipilih = array_unique($jadwalDipilih);

            foreach ($jadwalDipilih as $idJadwal) {
                $idJadwal = (int) $idJadwal;

                mysqli_stmt_bind_param($stmtKrs, "ii", $noReg, $idJadwal);
                mysqli_stmt_execute($stmtKrs);
            }

            mysqli_commit($conn);
            $pesan = "KRS berhasil disimpan!";

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesan = "KRS gagal disimpan. Periksa kembali data jadwal.";
        }
    }
}

include '../includes/header.php';
include '../includes/navbar.php';

$query = mysqli_query($conn, "
    SELECT jadwal.jadwalId, jadwal.hari, jadwal.waktu,
           jadwal.grup, jadwal.ruang,
           matakuliah.kodeMk, matakuliah.namaMk, matakuliah.sks,
           dosen.namaDosen
    FROM jadwal
    LEFT JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    LEFT JOIN dosen ON jadwal.nik = dosen.nik
");
?>

<h2>Registrasi Kartu Rencana Studi (KRS)</h2>

<?php if ($pesan != '') : ?>
    <p><?php echo htmlspecialchars($pesan); ?></p>
<?php endif; ?>

<p>Silakan pilih jadwal mata kuliah yang ingin diambil.</p>

<form method="POST">

    <table border="1" cellpadding="8">
        <tr>
            <th>Pilih</th>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Dosen</th>
            <th>Grup</th>
            <th>Ruang</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td>
                <input type="checkbox" name="jadwalId[]"
                       value="<?php echo $data['jadwalId']; ?>">
            </td>
            <td><?php echo htmlspecialchars($data['hari'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['waktu'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['kodeMk'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['namaMk'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['sks'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['namaDosen'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['grup'] ?? ''); ?></td>
            <td><?php echo htmlspecialchars($data['ruang'] ?? ''); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <button type="submit">Simpan KRS</button>

</form>

<?php include '../includes/footer.php'; ?>
