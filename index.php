<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include_once 'actions/auth.php';
    session_start();
    echo $_SESSION["nome"];
    ?>
    <nav>
        <a href="index.php?tela=funcionarios">funcionario</a>
        <a href="index.php?tela=escala">escala</a>
    </nav>
    <?php
    $tela = isset($_GET["tela"])? $_GET["tela"] : $tela = "escala" ;
    if($tela=="escala"){
        include_once 'pages/escala.php';
    } else {
        include_once 'pages/funcionarios.php';
    }
    ?>
    <a href="actions/logout.php">Sair</a>
</body>
</html>