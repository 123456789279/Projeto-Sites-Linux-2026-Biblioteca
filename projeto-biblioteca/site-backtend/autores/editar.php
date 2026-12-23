<?php

require_once __DIR__ . '/../includes/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID do autor invalido.");
}

$sql = "SELECT * FROM autores WHERE id_autor = :id";
$consulta = $conexao->prepare($sql);
$consulta->execute([':id' => $id]);

$autor = $consulta->fetch();

if (!$autor) {
    die("Autor nao encontrado");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $nacionalidade = trim($_POST["nacionalidade"] ?? "");
    $data_nascimento = $_POST["data_nascimento"] ?? "";

    if ($nome === "") {

        $mensagem = "O nome do autor e obrigatorio";

    } else {

        $sql = "UPDATE autores SET nome = :nome, nacionalidade = :nacionalidade, data_nascimento = :data_nascimento WHERE id_autor = :id";

        $consulta = $conexao->prepare($sql);

        $consulta->execute([':nome' => $nome, ':nacionalidade' => $nacionalidade ?: null, ':data_nascimento' => $data_nascimento ?: null, ':id' => $id ]);

        header("Location: index.php");
        exit;

      }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Autor - Biblioteca</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Editar Autor</h1>

    <p><?= htmlspecialchars($mensagem ?? '') ?></p>

    <form method="POST">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?= htmlspecialchars($autor['nome']) ?>" required>
        <br><br>

        <label>Nacionalidade:</label><br>
        <input type="text" name="nacionalidade" value="<?= htmlspecialchars($autor['nacionalidade'] ?? '') ?>">
        <br><br>

        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento" value="<?= htmlspecialchars($autor['data_nascimento'] ?? '') ?>">
        <br><br>

        <button type="submit">Salvar Alterações</button>

    </form>

    <p>
       <a href="index.php">Voltar para  a lista de autores</a>
    </p>

</body>
</html>
