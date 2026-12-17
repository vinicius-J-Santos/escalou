<?php
include_once "../bd.php";

session_start();

$nome = trim($_POST["nome"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($nome === "" || $senha === "") {
    $msg = "Preencha todos os campos!";
    include_once "../error.php";
    exit;
}

$sql = "SELECT * FROM usuarios WHERE nome = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nome);
$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();

if ($usuario && password_verify($senha, $usuario['senha_hash'])) {

    session_regenerate_id(true);

    $_SESSION['id'] = $usuario['id'];
    $_SESSION['nome'] = $usuario['nome'];

    header("Location: ../index.php");
    exit;

} else {
    $msg = "Nome de usuário ou senha incorretos.";
    include_once "../error.php";
    exit;
}

?>