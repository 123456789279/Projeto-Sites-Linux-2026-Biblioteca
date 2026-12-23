<?php

$servidor = "192.168.100.20";
$usuario = "biblioteca_user";
$senha = "SenhaForte123:";
$banco = "biblioteca";

$conexao = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if ($conexao->connect_error) {
    die("Erro na conexao: " . $conexao->connect_error);
}

$conexao->set_charset("utf8mb4");

echo "<h1>Conexao realizada com sucesso!</h1>";
echo "<p>PHP conectado ao banco de dados Biblioteca.</p>";

$conexao->close();

?>
