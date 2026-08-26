<?php
include "../infra/conexao.php";

$sql = "SELECT id, nome, email, telefone FROM animais";
$result = $conn->query($sql);
?>
<h2>Lista de Animais</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>E-mail</th>
        <th>Telefone</th>
    </tr>
    <?php 
    if ($result && $result->num_rows > 0) {
        while ($animal = $result->fetch_assoc()) { 
    ?>
            <tr>
                <td><?= htmlspecialchars($animal['id']) ?>
            </td><td><?= htmlspecialchars($animal['id']) ?></td>
                <td><?= htmlspecialchars($animal['nome']) ?></td>
                <td><?= htmlspecialchars($animal['email']) ?></td>
                <td><?= htmlspecialchars($animal['telefone']) ?></td>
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