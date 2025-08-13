<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

// Load HTML from file
// Get the HTML content
$html = file_get_contents('certificate.html');

$dompdf = new Dompdf();

// Set base path for local assets (fonts, images)
$options = $dompdf->getOptions();
$options->set('isRemoteEnabled', true);
$dompdf->setOptions($options);

// Set base path to current directory
$dompdf->loadHtml($html);
$dompdf->setBasePath(__DIR__);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Output the generated PDF to browser
$dompdf->stream('certificate.pdf', ['Attachment' => false]);
?>
