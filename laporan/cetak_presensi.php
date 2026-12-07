
<?php
require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$query = mysqli_query($conn, "
    SELECT registrasi.noReg, registrasi.tanggal,
           mahasiswa.nim, mahasiswa.nama
    FROM registrasi
    LEFT JOIN mahasiswa ON registrasi.nim = mahasiswa.nim
    ORDER BY registrasi.noReg
");

$dataMahasiswa = mysqli_fetch_assoc($query);

$html = '
<h2 style="text-align:center;">Laporan Data Presensi</h2>

<table border="0" cellpadding="4" cellspacing="0" width="100%">
<tr>
    <td width="20%"><b>NIM</b></td>
    <td>: ' . htmlspecialchars($dataMahasiswa['nim'] ?? '') . '</td>
</tr>
<tr>
    <td><b>Nama Mahasiswa</b></td>
    <td>: ' . htmlspecialchars($dataMahasiswa['nama'] ?? '') . '</td>
</tr>
</table>

<br>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>No. Registrasi</th>
    <th>Tanggal</th>
</tr>';

if ($dataMahasiswa) {
    do {
        $html .= '<tr>
            <td>' . htmlspecialchars($dataMahasiswa['noReg']) . '</td>
            <td>' . htmlspecialchars($dataMahasiswa['tanggal'] ?? '') . '</td>
        </tr>';
    } while ($dataMahasiswa = mysqli_fetch_assoc($query));
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan_presensi.pdf", ["Attachment" => false]);
?>
