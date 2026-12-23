<?php

require_once __DIR__ . '/../biblioteca-backend/includes/conexao.php';

$sql = "SELECT livros.id_livro, livros.titulo, livros.isbn, livros.ano_publicacao, autores.nome AS autor FROM livros INNER JOIN autores ON livros.id_autor = autores.id_autor ORDER BY livros.titulo";

$consulta = $conexao->query($sql);
$livros = $consulta->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Livros - Biblioteca IFRN</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <header>
        <h1>Catálogo de Livros</h1>
        <p>Conheça os livros disponíveis em nossa biblioteca.</p>
    </header>

    <nav>
        <a href="index.php">Início</a>

        <a href="livros.php">Livros</a>

        <a href="autores.php">Autores</a>
    </nav>

    <main>

        <h2>Livros cadastrados</h2>

        <table border="1" cellpadding="8">

            <tr>
                <th>Título</th>
                <th>Autor</th>
                <th>ISBN</th>
                <th>Ano de publicação</th>
            </tr>

            <?php foreach ($livros as $livro): ?>

            <tr>
                <td><?= htmlspecialchars($livro['titulo']) ?></td>
                <td><?= htmlspecialchars($livro['autor']) ?></td>
                <td><?= htmlspecialchars($livro['isbn'] ?? '') ?></td>
                <td><?= htmlspecialchars($livro['ano_publicacao'] ?? '') ?></td>
            </tr>

            <?php endforeach; ?>

        </table>

    </main>

    <footer>
        <p>Biblioteca IFRN - Projeto Sites Linux 2026</p>
        <p>Made By Ranielly Brito de Azevedo Filho</p>
    </footer>

</body>
</html>
