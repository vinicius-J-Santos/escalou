<?php

session_start();

if (!isset($_SESSION['idUsuario'])) {
    header("Location: pages/login.html");
    exit;
}

?>