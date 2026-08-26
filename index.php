<?php
include "../infra/conexao.php";
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H1>Cóe mané</H1>
    <main>
        <h2>Usuario</h2>
        <form action="public/cadastrar.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>
            <br><br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br><br>
            <button type="submit">Cadastrar</button>
        </form>
        <h2>Clientes</h2>
        <form action="public/cadastrar.php" method="POST">
             <label for="nome">Nome:</label>
             <input type="text" id="nome" name="nome" required>
             <br><br>
             <label for="email">Email:</label>
             <input type="email" id="email" name="email" required>
             <br><br>
             <button type="submit">Cadastrar</button>
        </form>
    </main>
    
</body>
</html>