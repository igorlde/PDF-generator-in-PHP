<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar pdf</title>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
</head>
<body>
    <form action="/POO-PHP/actions/CreateAction.php" method="post">
        <div class="name-pdf">
            <label for="name-pdf">Nome pdf</label>
            <input type="text" name="name_pdf" id="name_pdf">
        </div>
        <div id="editor">
            <textarea name="content_pdf" id="editor" cols="30" placeholder="Digite seu pdf"></textarea>
        </div>
        <button type="submit">Criar</button>
    </form>
    <script>
        const quill = new Quill('#editor', 
            {
                theme: 'snow'
            }
        );
    </script>
     
</body>
</html>