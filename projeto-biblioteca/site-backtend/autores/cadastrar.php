<?php

require_once __DIR__ . '/../includes/conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $nacionalidade = trim($_POST["nacionalidade"]);
    $data_nascimento = $_POST["data_nascimento"];

    if ($nome === "") {

        $mensagem = "O nome do autor e orbigatorio.";

    } else {

        $sql = "INSERT INTO autores (nome, nacionalidade, data_nascimento) VALUES (:nome, :nacionalidade, :data_nascimento)";

        $consulta = $conexao->prepare($sql);

        $consulta->execute([
            ":nome" => $nome,
            ":nacionalidade" => $nacionalidade ?: null,
            ":data_nascimento" => $data_nascimento ?: null
        ]);

        header("Location: index.php");
        exit;

    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastrar Autor - Biblioteca</title>
    <link rel="stylesheet" href="../css/estilo.css">
</head>

<body>

    <h1>Cadastrar Novo Autor</h1>

    <p><?= htmlspecialchars($mensagem) ?></p>

    <form method="POST">

        <label>Nome:</label><br>
        <input type="text" name="nome" required>
        <br><br>

        <label>Nacionalidade:</label><br>
        <input type+"text" name="nacionalidade"
        <br><br>

        <label>Data de Nascimento:</label><br>
        <input type="text" name="data_nascimento"
        <br><br>

        <button type="submit">Cadastrar Autor</button>

    </form>

    <p>
       <a href="index.php">Voltar para a lista de autores</a>
    </p>

</body>
</html>








