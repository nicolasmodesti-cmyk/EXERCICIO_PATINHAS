<?php
include "../infra/conexao.php";

$id = $_GET["id"];

$stmt = $conexao->prepare("DELETE FROM animais WHERE id_animal=?");
$stmt->bind_param("i", $id);
$stmt->execute();


?>