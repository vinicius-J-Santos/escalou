<?php
include_once '../bd.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM funcionarios WHERE id = ? AND id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $id, $_SESSION['id']);
    $stmt->execute();
}

header("Location: ../index.php?tela=funcionarios");
exit();
?>