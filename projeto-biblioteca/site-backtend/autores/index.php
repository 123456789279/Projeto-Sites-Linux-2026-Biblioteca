<?php

require_once __DIR__ . '/../includes/conexao.php';

$sql = "SELECT * FROM autores ORDER BY id_autor";
$consulta = $conexao->query($sql);
$autores = $consulta->fetchALL();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autores - Biblioteca</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Gerenciamento de Autores</h1>

    <p>
       <a href="cadastrar.php">Cadastrar novo autor</a>
    </p>

    <table border="1" cellpadding="8">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Nacionalidade</th>
            <th>Data de Nascimento</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($autores as $autor): ?>

        <tr>
            <td><?= htmlspecialchars($autor['id_autor']) ?></td>
            <td><?= htmlspecialchars($autor['nome']) ?></td>
            <td><?= htmlspecialchars($autor['nacionalidade'] ?? '') ?></td>
            <td><?= htmlspecialchars($autor['data_nascimento'] ?? '') ?></td>
            <td>
                <a href="editar.php?id=<?= $autor['id_autor'] ?>">Editar</a>

                <a href="excluir.php?id=<?= $autor['id_autor'] ?>">Excluir</a>
            </td>
        </tr>

        <?php endforeach; ?>


    </table>

    <p>
       <a href="../index.php">Voltar ao ínicio</a>
    </p>

</body>
</html>
