<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: pages/login.php?func=login");
    exit;
}

?>