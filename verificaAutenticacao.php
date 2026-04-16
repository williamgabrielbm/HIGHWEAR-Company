<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    $_SESSION['mensagem'] = "Sessão expirada. Faça login novamente.";
    header("Location: login.php");
    exit();
}
?>
