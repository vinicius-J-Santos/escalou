<?php
include_once 'bd.php';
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
    <form action="actions/cadastrarFuncionario.php" method="post">
        <label for="nome">Insira o nome do seu funcionario:</label>
        <input type="text" name="nome" id="nome">
        <i data-lucide="user-plus"></i>
        <input type="submit" value="Pronto">
    </form>
    <div>
        <h1>Funcionarios:</h1>
        <?php
        
        $sql = "SELECT * FROM funcionarios WHERE id_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $_SESSION["id"]);
        $stmt->execute();

        $resultado = $stmt->get_result();

        while($funcionario = $resultado->fetch_assoc()):
        ?>
        <div>
            <a href="actions/deletar_funcionario.php?id=<?php echo htmlspecialchars($funcionario["id"]); ?>">X</a>
            <h2><?php echo htmlspecialchars($funcionario["nome"]) ?></h2>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>