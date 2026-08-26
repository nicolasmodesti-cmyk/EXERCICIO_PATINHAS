<?php
include "../infra/conexao.php";

$id = $_POST["ID do cliente"];
$nome = $_POST["Nome do cliente"];
$email = $_POST["Email do cliente"];
$telefone = $_POST["Telefone do cliente"];

$sql = "INSERT INTO clientes(id, nome, email, telefone) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $id, $nome, $email, $telefone); // Assuming MySQLi ('i' for int, 's' for string)
$stmt->execute();
?>