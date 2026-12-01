<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastre um Livro</title>
 
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
 
    <div class="container">
 
        <h1>Cadastre um Livro</h1>
 
        <form action="salvar.php" method="POST">
 
            <label for="titulo">Titulo:</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                required
            >
            <br><br>
 
            <label for="autor">autor:</label>
            <input
                type="text"
                id="autor"
                name="autor"
                required
            >
            <br><br>
 
            <label for="editora">editora:</label>
            <input
                type="text"
                id="editora"
                name="editora"
                required
            >
            <br><br>

            <label for="ano">data de publicação:</label>
            <input
                type="text"
                id="ano"
                name="ano"
                required
            >
            <br><br>
 
            <button type="submit">Cadastrar livros</button>
 
        </form>
        <p>
            <a href="listar.php"> Ver livros cadastrados</a>
        </p>
 
    </div>
 
</body>
</html>