<?php

$host = 'localhost';
$user = 'root';
$pass = 'etec';
$bd = 'escala';
$port = 3306;

$conn = new mysqli($host,$user,$pass,$bd,$port);

if($conn->connect_error){
    die('erro de conexão:' . $conn->connect_error);
};

?>