
<?php
require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$query = mysqli_query($conn, "SELECT * FROM mahasiswa");

$html = '
<h2 style="text-align:center;">Laporan Data Mahasiswa</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>NIM</th>
    <th>Nama Mahasiswa</th>
    <th>Kota</th>
</tr>';

while ($data = mysqli_fetch_assoc($query)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($data['nim']) . '</td>
        <td>' . htmlspecialchars($data['nama']) . '</td>
        <td>' . htmlspecialchars($data['kota']) . '</td>
    </tr>';
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan_mahasiswa.pdf", ["Attachment" => false]);
?>
