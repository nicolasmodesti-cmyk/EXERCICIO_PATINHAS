<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "menu_db";
$port="6608";

$conexao = new mysqli($host, $usuario, $senha, $banco, $port, $conexao);

if ($conexao->connect_error) {
    die("erro na conexão com o banco: " . $conexao->connect_error);

};

$conexao->set_charset("utf8mb4");
?>