<?php
require_once __DIR__ . '/../controllers/PdfController.php';
use controllers\PdfController;

$controller = new PdfController();
try{
    if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])){
        $id = (int) $_GET['id'];
        $controller->delete_pdf_id($id);
        header('Location: /POO-PHP/views/pdfs/list_pdf.php');
        exit;
        
    }
}catch(Exception $e){
    echo $e->getMessage();
}

?>