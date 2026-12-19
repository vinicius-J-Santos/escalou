<?php
include_once 'actions/auth.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escalou</title>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <?php
    echo htmlspecialchars($_SESSION["nome"]);
    ?>
    <a href="actions/logout.php">Sair</a>
    
    <nav>
        <a href="index.php?tela=funcionarios">Funcionários</a>
        <a href="index.php?tela=escala">Escala</a>
    </nav>

    <?php
    $tela = isset($_GET["tela"]) ? $_GET["tela"] : "escala";

    if ($tela == "escala") {
        include_once 'pages/escala.php';
    } else {
        include_once 'pages/funcionarios.php';
    }
    ?>

    

</body>
<script>
    lucide.createIcons();
</script>
</html>