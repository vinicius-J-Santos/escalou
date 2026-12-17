<?php
include_once "../bd.php";

session_start();

$nome = trim($_POST["nome"] ?? "");
$senha = $_POST["senha"] ?? "";
$nome_estab = trim($_POST["nomeESTAB"] ?? "");

if ($nome === "" || $senha === "" || $nome_estab === "") {
    exit("Preencha todos os campos.");
}

$sql = "SELECT * FROM usuarios WHERE nome = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $nome);
$stmt->execute();

$resultado = $stmt->get_result();
if($resultado->num_rows>0){
    $msg = "Esse usuario já existe.";
    include_once "../error.php";
};


$id = bin2hex(random_bytes(16));
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios(id,nome,senha_hash,nome_estabelecimento) VALUES (?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ssss", $id,$nome,$senhaHash,$nome_estab);

if ($stmt->execute()) {
    session_regenerate_id(true);

    $_SESSION['id'] = $id;
    $_SESSION['nome'] = $nome;

    header("Location: ../index.php");
    exit;
} else {
    $msg = "Erro ao cadastrar usuario";
    include_once "/error.php";
}

header("Location: /pages/login.html");
exit;

?>