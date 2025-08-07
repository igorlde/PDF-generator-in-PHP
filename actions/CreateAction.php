<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../controllers/PdfController.php';
require_once __DIR__ . '/../model/Pdf.php';
use controllers\PdfController;
use model\Pdf;
$controller = new PdfController();
  try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdf = new Pdf(
            (int) ($_POST['id'] ?? 0),
            $_POST['name_pdf'] ?? '',
            $_POST['content_pdf'] ?? '' 
        );
        $result = $controller->register_pdf($pdf);
        if ($result) {
            header('Location: /POO-PHP/views/pdfs/list_pdf.php'); 
            exit;
        }
    }
} catch(Exception $e) {
    echo $e->getMessage();
}
?>