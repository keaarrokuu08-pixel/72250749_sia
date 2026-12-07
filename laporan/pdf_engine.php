<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
// Mengatur konfigurasi PDF
$options = new Options();
$options->set('isRemoteEnabled', true);

// Membuat objek DOMPDF
$dompdf = new Dompdf($options);

// Mengatur ukuran kertas
$dompdf->setPaper('A4', 'portrait');

?>
