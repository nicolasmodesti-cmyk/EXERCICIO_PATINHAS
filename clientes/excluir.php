<?php
include "../infra/conexao.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM clientes WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: listar.php?msg=sucesso");
        exit();
    } else {
        echo "Erro " . $conn->error;
    }
} else {
    echo "ID do cliente não foi informado corretamente";
}
?>