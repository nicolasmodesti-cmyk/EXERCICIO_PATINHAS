<?php
include "../infra/conexao.php";

$id = $_POST["ID do animal"];
$cliente_id = $_POST["ID do cliente"];
$nome = $_POST["Nome do dono"];
$email = $_POST["Email do dono"];
$telefone = $_POST["Telefone do dono"];

$sql = "INSERT INTO animais(id, cliente_id, nome, email, telefone) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisss", $id, $cliente_id, $nome, $email, $telefone); // Assuming MySQLi ('i' for int, 's' for string)
$stmt->execute();
?>