<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../controllers/PdfController.php';
use controllers\PdfController;

$controller = new PdfController();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $controller->generated_pdf($id);
        exit;
    } else {
        echo "ID do PDF não informado.";
    }
} catch(Exception $e) {
    echo "Erro ao gerar PDF: " . $e->getMessage();
}
?>
