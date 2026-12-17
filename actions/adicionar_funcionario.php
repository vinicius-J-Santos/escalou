<?php
include_once "../bd.php";
session_start();

$id_funcionario = trim($_POST["funcionario"]) ?? "";
$id_dia = $_POST["id_dia"];
$periodo = $_POST["periodo"];

if($id_funcionario == ""){
    header("Location: ../index.php?tela=escala");
    exit();
}

$id = bin2hex(random_bytes(16));

$sql = "INSERT INTO escala(id,id_usuario,id_funcionario,id_dia,periodo) VALUES (?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $id,$_SESSION["id"],$id_funcionario,$id_dia,$periodo);

if($stmt->execute()){
    header("location: ../index.php?tela=escala");
    exit;
}else{
    $msg = "Erro ao selecionar o usuario.";
    include_once "../error.php";
    exit;
};

?>