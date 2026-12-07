
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';

$daftarNilai = [
    'A+', 'A', 'A-',
    'B+', 'B', 'B-',
    'C+', 'C', 'C-',
    'D+', 'D', 'D-',
    'E'
];

// Proses pembaruan nilai
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idKrs = (int) $_POST['idKrs'];
    $nilai = $_POST['nilai'];

    if (in_array($nilai, $daftarNilai, true)) {
        $stmt = mysqli_prepare($conn,
            "UPDATE krskhs SET nilai = ? WHERE idKrs = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $nilai, $idKrs);
        mysqli_stmt_execute($stmt);
    }

    header("Location: nilai_krs.php");
    exit;
}

include '../includes/header.php';
include '../includes/navbar.php';

$query = mysqli_query($conn, "
    SELECT krskhs.idKrs, mahasiswa.nim, mahasiswa.nama,
           matakuliah.namaMk, krskhs.nilai
    FROM krskhs
    LEFT JOIN registrasi ON krskhs.noReg = registrasi.noReg
    LEFT JOIN mahasiswa ON registrasi.nim = mahasiswa.nim
    LEFT JOIN jadwal ON krskhs.jadwalId = jadwal.jadwalId
    LEFT JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    ORDER BY mahasiswa.nim, krskhs.idKrs
");

$kelompokMahasiswa = [];

while ($data = mysqli_fetch_assoc($query)) {
    $key = $data['nim'] ?? 'tanpa-nim-' . $data['idKrs'];
    $kelompokMahasiswa[$key][] = $data;
}
?>

<h2>Pengelolaan Nilai KRS</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Mata Kuliah</th>
        <th>Nilai</th>
        <th>Aksi</th>
        <th>Cetak KHS</th>
    </tr>

    <?php if (empty($kelompokMahasiswa)) : ?>
        <tr>
            <td colspan="6">Belum ada data KRS mahasiswa.</td>
        </tr>
    <?php else : ?>

        <?php foreach ($kelompokMahasiswa as $daftar) : ?>
            <?php $jumlah = count($daftar); ?>

            <?php foreach ($daftar as $index => $data) : ?>
            <tr>

                <?php if ($index == 0) : ?>
                    <td rowspan="<?php echo $jumlah; ?>">
                        <?php echo htmlspecialchars($data['nim'] ?? ''); ?>
                    </td>

                    <td rowspan="<?php echo $jumlah; ?>">
                        <?php echo htmlspecialchars($data['nama'] ?? ''); ?>
                    </td>
                <?php endif; ?>

                <td>
                    <?php echo htmlspecialchars($data['namaMk'] ?? ''); ?>
                </td>

                <td>
                    <select name="nilai"
                            form="form-<?php echo $data['idKrs']; ?>"
                            required>
                        <?php foreach ($daftarNilai as $nilai) : ?>
                            <option value="<?php echo $nilai; ?>"
                                <?php echo ($data['nilai'] == $nilai) ? 'selected' : ''; ?>>
                                <?php echo $nilai; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>

                <td>
                    <form method="POST"
                          id="form-<?php echo $data['idKrs']; ?>">
                        <input type="hidden" name="idKrs"
                               value="<?php echo $data['idKrs']; ?>">
                        <button type="submit">Simpan Nilai</button>
                    </form>
                </td>

                <?php if ($index == 0) : ?>
                    <td rowspan="<?php echo $jumlah; ?>">
                        <a href="../laporan/cetak_khs_dosen.php?nim=<?php echo urlencode($data['nim']); ?>"
                           target="_blank">
                            Cetak KHS PDF
                        </a>
                    </td>
                <?php endif; ?>

            </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>

    <?php endif; ?>
</table>

<?php include '../includes/footer.php'; ?>
