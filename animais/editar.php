<?php
include "../infra/conexao.php";

$id = $_GET["id"];
$sql = "SELECT * FROM animais WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXERCICIO_PATINHAS</title>
</head>
<body>
    <header>
        <h1> CRUD </h1>
    </header>
    <main>
        <h2>Editando o animal<?php echo $animal["prato"]?>!</h2>
        <form action="atualizar.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $animal["id"]?>">

            <label for="id">ID:</label>
            <input type="text" name="id" value="<?php echo $animal["ID do animal"]?>">
            <br><br>
            <label for="nome">Nome do animal</label>
            <input type="text" name="nome" value="<?php echo $animal["Nome do animal"]?>">
            <br><br>
            <label for="email">Email</label>
            <input Type="text" name="email" value="<?php echo $animal["Email do cliente"]?>">
            <br><br>
            <label for="telefone">Telefone</label>
            <input type="text" name="telefone" value="<?php echo $animal["Telefone do cliente"]?>">
            <br><br>
            <button type="submit">Atualizar</button>
        </form>
    </main>
    
</body>
</html>