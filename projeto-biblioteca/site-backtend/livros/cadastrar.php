<?php

require_once __DIR__ . '/../includes/conexao.php';

$sql = "SELECT id_autor, nome FROM autores ORDER BY nome";
$consulta = $conexao->query($sql);
$autores = $consulta->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $isbn = $_POST['isbn'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $id_autor = $_POST['id_autor'];

    $sql = "INSERT INTO livros (titulo, isbn, ano_publicacao, id_autor) VALUES (:titulo, :isbn, :ano_publicacao, :id_autor)";

    $consulta = $conexao->prepare($sql);

    $consulta->execute([':titulo' => $titulo, ':isbn' => $isbn, ':ano_publicacao' => $ano_publicacao, ':id_autor' => $id_autor]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="device-width, initial-scale=1.0">
    <title>Cadastrar Livro</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Cadastrar Novo Livro</h1>

    <form method="POST">

        <label>Titulo:</label><br>
        <input type="text" name="titulo" required>
        <br><br>

        <label>ISBN:</label><br>
        <input type="text" namme="isbn">
        <br><br>

        <label>Ano de publicação:</label><br>
        <input type="number" name="ano_publicacao" min="0" max="65535">
        <br><br>

        <label>Autor:</label><br>
        <select name="id_autor" required>

            <option value="">Selecione um autor</option>

            <?php foreach ($autores as $autor): ?>

                <option value="<?= $autor['id_autor'] ?>">
                    <?= htmlspecialchars($autor['nome']) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Cadastrar Livros</button>

    </form>

    <p>
        <a href="index.php">Voltar para livros</a>
    </p>

</body>
</html>
