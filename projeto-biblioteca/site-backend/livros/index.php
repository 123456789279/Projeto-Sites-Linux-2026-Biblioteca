<?php

require_once __DIR__ . '/../includes/conexao.php';

$sql = "SELECT livros.id_livro, livros.titulo, livros.isbn, livros.ano_publicacao, autores.nome AS autor FROM livros INNER JOIN autores ON livros.id_autor = autores.id_autor ORDER BY livros.id_livro";

$consulta = $conexao->query($sql);
$livros = $consulta->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content"width=device-width, initial-scale=1.0">
    <title>Livros - Biblioteca</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Gerenciamento de Livros</h1>

    <p>
        <a href="cadastrar.php">Cadastrar novo livro</a>
    </p>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>ISBN</th>
            <th>Ano de publucacao</th>
            <th>Autor</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($livros as $livro): ?>

        <tr>
            <td><?= htmlspecialchars($livro['id_livro']) ?></td>
            <td><?= htmlspecialchars($livro['titulo']) ?></td>
            <td><?= htmlspecialchars($livro['isbn'] ?? '') ?></td>
            <td><?= htmlspecialchars($livro['ano_publicacao'] ?? '') ?></td>
            <td><?= htmlspecialchars($livro['autor']) ?></td>

            <td>
                <a href="editar.php?id=<?= $livro['id_livro'] ?>">Editar</a>

                <a href="excluir.php?id=<?= $livro['id_livro'] ?>">Excluir</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

    <p>
        <a href="../index.php">Voltar ao inicio</a>
    </p>

</body>
<html>
