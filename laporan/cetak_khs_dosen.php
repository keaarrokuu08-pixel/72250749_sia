
<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$nim = $_GET['nim'] ?? '';

if ($nim == '') {
    die("NIM mahasiswa tidak ditemukan.");
}

$stmt = mysqli_prepare($conn, "
    SELECT mahasiswa.nim, mahasiswa.nama,
           registrasi.noReg, registrasi.tanggal,
           matakuliah.kodeMk, matakuliah.namaMk,
           matakuliah.sks, krskhs.nilai
    FROM mahasiswa
    JOIN registrasi ON mahasiswa.nim = registrasi.nim
    JOIN krskhs ON registrasi.noReg = krskhs.noReg
    JOIN jadwal ON krskhs.jadwalId = jadwal.jadwalId
    JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    WHERE mahasiswa.nim = ?
    ORDER BY registrasi.noReg, matakuliah.kodeMk
");

mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

$dataMahasiswa = mysqli_fetch_assoc($query);

if (!$dataMahasiswa) {
    die("Data KHS mahasiswa tidak ditemukan.");
}

$html = '
<h2 style="text-align:center;">KARTU HASIL STUDI (KHS)</h2>

<table border="0" cellpadding="5" width="100%">
<tr>
    <td width="20%"><b>NIM</b></td>
    <td>: ' . htmlspecialchars($dataMahasiswa['nim']) . '</td>
</tr>
<tr>
    <td><b>Nama Mahasiswa</b></td>
    <td>: ' . htmlspecialchars($dataMahasiswa['nama']) . '</td>
</tr>
</table>

<br>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No. Registrasi</th>
    <th>Kode MK</th>
    <th>Mata Kuliah</th>
    <th>SKS</th>
    <th>Nilai</th>
</tr>';

do {
    $html .= '<tr>
        <td>' . htmlspecialchars($dataMahasiswa['noReg']) . '</td>
        <td>' . htmlspecialchars($dataMahasiswa['kodeMk']) . '</td>
        <td>' . htmlspecialchars($dataMahasiswa['namaMk']) . '</td>
        <td>' . htmlspecialchars($dataMahasiswa['sks']) . '</td>
        <td>' . htmlspecialchars($dataMahasiswa['nilai']) . '</td>
    </tr>';
} while ($dataMahasiswa = mysqli_fetch_assoc($query));

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("KHS_" . $nim . ".pdf", ["Attachment" => false]);
?>
