<?php

$servidor = "192.168.100.20";
$banco = "biblioteca";
$usuario = "biblioteca_user";
$senha = "SenhaForte123:";

try {

    $conexao = new PDO(
        "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $conexao->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $conexao->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $erro) {

    die("Erro na conexao com o banco de dados.");

}

?>
