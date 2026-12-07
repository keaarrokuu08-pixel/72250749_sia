
<?php
require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$query = mysqli_query($conn, "
    SELECT jadwal.*, matakuliah.namaMk, dosen.namaDosen
    FROM jadwal
    LEFT JOIN matakuliah ON jadwal.kodeMk = matakuliah.kodeMk
    LEFT JOIN dosen ON jadwal.nik = dosen.nik
");

$html = '
<h2 style="text-align:center;">Laporan Jadwal Kuliah</h2>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
<tr>
    <th>Hari</th>
    <th>Waktu</th>
    <th>Mata Kuliah</th>
    <th>Dosen</th>
    <th>Grup</th>
    <th>Ruang</th>
</tr>';

while ($data = mysqli_fetch_assoc($query)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($data['hari'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['waktu'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['namaMk'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['namaDosen'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['grup'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['ruang'] ?? '') . '</td>
    </tr>';
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan_jadwal.pdf", ["Attachment" => false]);
?>
