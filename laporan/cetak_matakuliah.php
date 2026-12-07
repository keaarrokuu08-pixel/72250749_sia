<?php
require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$query = mysqli_query($conn, "SELECT * FROM matakuliah");

$html = '
<h2 style="text-align:center;">Laporan Data Mata Kuliah</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>Kode MK</th>
    <th>Nama Mata Kuliah</th>
    <th>SKS</th>
</tr>';

while ($data = mysqli_fetch_assoc($query)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($data['kodeMk']) . '</td>
        <td>' . htmlspecialchars($data['namaMk'] ?? '') . '</td>
        <td>' . htmlspecialchars($data['sks'] ?? '') . '</td>
    </tr>';
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan_matakuliah.pdf", ["Attachment" => false]);
?>
