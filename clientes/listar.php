<?php
include "../infra/conexao.php";

$sql = "SELECT id, nome, email, telefone FROM clientes";
$result = $conn->query($sql);
?>
<h2>Lista de Clientes</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>E-mail</th>
        <th>Telefone</th>
    </tr>
    <?php 
    if ($result && $result->num_rows > 0) {
        while ($cliente = $result->fetch_assoc()) { 
    ?>
            <tr>
                <td><?= htmlspecialchars($cliente['id']) ?></td>
                <td><?= htmlspecialchars($cliente['nome']) ?></td>
                <td><?= htmlspecialchars($cliente['email']) ?></td>
                <td><?= htmlspecialchars($cliente['telefone']) ?></td>
            </tr>
    <?php 
        }
    } else {
    ?>
        <tr>
            <td colspan="4">Nenhum cliente encontrado.</td>
        </tr>
    <?php } ?>
</table>