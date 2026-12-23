<?php

require_once __DIR__ . '/../biblioteca-backend/includes/conexao.php';

$sql = "SELECT id_autor, nome, nacionalidade, data_nacionalidade FROM autores ORDER BY nome";

$consulta = $conexao->query($sql);
$autores = $consulta->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores - Biblioteca IFRN</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <header>
        <h1>Autores da Biblioteca</h1>
        <p>Conheça os escritores presentes em nosso catálogo</p>
    </header>

    <nav>
        <a href="index.php">Início</a>

        <a href="livros.php">Livros</a>

        <a href="autores.php">Autores</a>
    </nav>

    <main>

        <h2>Autores Cadastrados</h2>

        <table border="1" cellpadding="8">

            <tr>
                <th>Nome</th>
                <th>Nacionalidade</th>
                <th>Data de nascimento</th>
            </tr>

            <?php foreach ($autores as $autor): ?>

            <tr>
                <td><?= htmlspecialchars($livro['nome']) ?></td>
                <td><?= htmlspecialchars($livro['nacionalidade'] ?? '') ?></td>
                <td><?= htmlspecialchars($livro['data_nascimento'] ?? '') ?></td>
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
