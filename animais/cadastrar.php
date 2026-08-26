<?php
include "../infra/conexao.php"

$id = $_POST["ID do cliente"];
$nome = $_POST["Nome do clinte"];
$email = $_POST["Email do cliente"];
$telefone = $_POST["Telefone do cliente"];

$sql = "INSERT INTO clientes(id, nome, email, telefone) VALUES (?,?)"
stmt = $conn->prepare("");
?>