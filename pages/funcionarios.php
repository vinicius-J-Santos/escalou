<?php

echo "funcionarios";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="../actions/cadastrarFuncionario.php" method="post">
        <label for="nome">Insira o nome do seu funcionario:</label>
        <input type="text" name="nome" id="nome">
        <input type="submit" value="Pronto">
    </form>
</body>
</html>