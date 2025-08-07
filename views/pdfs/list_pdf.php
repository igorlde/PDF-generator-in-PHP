<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../controllers/PdfController.php';
use controllers\PdfController;
    $controller = new PdfController();
    $pdfs = $controller->get_all_pdf();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista de pdfs</title>
</head>
<body>
    <div class="card-pdfs">
        <?php foreach($pdfs as $pd): ?>
        <a href="/POO-PHP/actions/ListAction.php?id=<?= $pd['id'] ?>">
        <?= $pd['name_pdf'] ?>: baixar pdf
        </a>
        <a href="/POO-PHP/actions/DeleteAction.php?id=<?= $pd['id'] ?>">
            Deletar pdf
        </a>
        <?php endforeach; ?>
    </div>
</body>
</html>