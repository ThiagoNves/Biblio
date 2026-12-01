
<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"] ?? "");
    $autor  = trim($_POST["autor"] ?? "");
    $editor = trim($_POST["editora"] ?? "");
    $ano    = trim($_POST["ano"] ?? "");

    if ($titulo == "" || $autor == "" || $editor == "" || $ano == "") {
        die("Preencha os campos.");
    }

    try {
        $sql = "INSERT INTO livros
                (titulo, autor, editora, ano_publicacao)
                VALUES
                (:titulo, :autor, :editora, :ano_publicacao)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":titulo" => $titulo,
            ":autor" => $autor,
            ":editora" => $editor,
            ":ano_publicacao" => $ano
        ]);

        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo '<a href="index.php">Cadastrar outro livro</a><br>';
        echo '<a href="listar.php">Ver livros cadastrados</a>';

    } catch (PDOException $e) {
        echo "Erro ao cadastrar livro: " . $e->getMessage();
    }

} else {
    header("Location: index.php");
    exit;
}
?>
