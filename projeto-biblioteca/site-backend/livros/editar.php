<?php

require_once __DIR__ . '/../includes/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID do livro invalido");
}

$sql = "SELECT * FROM livros WHERE id_livro = :id";

$consulta = $conexao->prepare($sql);
$consulta->execute([':id' => $id]);

$livro = $consulta->fetch();

if (!$livro) {
    die("Livro nao encontrado.");
}

$sql = "SELECT id_autor, nome FROM autores ORDER BY nome";

$consulta = $conexao->query($sql);
$autores = $consulta->fetchAll();

if ($_SEVER['REQUEST_METHOD'] === 'POST') {

    $titulo = $_POST['titulo'];
    $isbn = $_POST['isbn'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $id_autor = $_POST['id_autor'];

    $sql = "UPDATE livros SET titulo = :titulo, isbn = :isbn, ano_publicacao = :ano_publicacao, id_autor = :id_autor WHERE id_livro = :id";

    $consulta = $conexao->prepare($sql);

    $consulta->execute([':titulo' => $titulo, ':isbn' => $isbn, ':ano_publicacao' => $ano_publicacao, ':id_autor' => $id_autor, ':id' => $id]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE hrml>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"
    <title>Editar Livro - Biblioteca</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Editar Livro</h1>

    <form method="POST">

        <label>Titulo:</label<br>
        <input type="text" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required>
        <br><br>

        <label>ISBN:</label><br>
        <input type="text" name="isbn" value="<?= htmlspecialchars($livro['isbn'] ?? '') ?>">
        <br><br>

        <label>Ano de publicacao:</label><br>
        <input type="number" name="ano_publicacao" value="<?= htmlspecialchars($livro['ano_publicacao'] ?? '') ?>">
        <br><br>

        <label>Autor:</label><br>
        <select name="id_autor" required>

            <?php foreach ($autores as $autor): ?>

                <option value="<?= $autor['id_autor'] ?>" <?= $autor['id_autor'] == $livro['id_livro'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($autor['nome']) ?>
                </option>

            <?php endforeach; ?>

        </select>
        <br><br>

        <button type="submit">Salvar Alteracoes</button>

    </form>

    <p>
        <a href="index.php">Voltar para livros</p>
    </p>

</body>
</html>
