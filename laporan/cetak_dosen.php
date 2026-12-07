<?php
require_once '../config/koneksi.php';
require_once 'pdf_engine.php';

$query = mysqli_query($conn, "SELECT * FROM dosen");

$html = '
<h2 style="text-align:center;">Laporan Data Dosen</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>NIK</th>
    <th>Nama Dosen</th>
</tr>';

while ($data = mysqli_fetch_assoc($query)) {
    $html .= '<tr>
        <td>' . htmlspecialchars($data['nik']) . '</td>
        <td>' . htmlspecialchars($data['namaDosen'] ?? '') . '</td>
    </tr>';
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("laporan_dosen.pdf", ["Attachment" => false]);
?>
