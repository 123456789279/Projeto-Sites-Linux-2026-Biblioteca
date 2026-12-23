<?php

require_once __DIR__ . '/../includes/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID do livro invalido.");
}

$sql = "DELETE FROM livros WHERE id_livro = :id";

$consulta = $conexao->prepare($sql);
$consulta->execute([':id' => $id]);

header("Location: index.php");
exit;


?>
