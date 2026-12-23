<?php

require_once __DIR__ . '/../includes/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID do autor invalido.");
}

$sql = "SELECT COUNT(*) FROM livros WHERE id_autor = :id";

$consulta = $conexao->prepare($sql);
$consulta->execute([':id' => $id]);

$total_livros = $consulta->fetchColumn();

if ($total_livros > 0) {
    die("Este autor possui livros cadastrados e nao pode ser excluido.");
}

$sql = "DELETE FROM autores WHERE id_autor = :id";

$consulta = $conexao->prepare($sql);
$consulta->execute([':id' => $id]);

header("Location: index.php");
exit;

?>
