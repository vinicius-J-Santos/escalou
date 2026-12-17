<?php
include_once "../db.php";

session_start();

$nome = trim($_POST["nome"] ?? "");

if($nome == ""){
    $msg = "Preencha o campo nome!";
    include_once "../error.php";
};

$id = bin2hex(random_bytes(16));
$id_usuario = $_SESSION["id"];

$sql = "SELECT * FROM funcionarios WHERE nome = ? AND id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $nome,$id_usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows>0){
    $msg = "Esse funcionario já existe!";
    include_once "../error.php";
}

$sql = "INSERT INTO funcionarios(id,nome) VALUES (?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $id,$nome);

if ($stmt->execute()) {
    header("Location: ../index.php");
    exit;
} else {
    $msg = "Erro ao cadastrar funcionario";
    include_once "/error.php";
}

header("Location: /pages/login.html");
exit;

?>