<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    $_SESSION['mensagem'] = "Sessão expirada. Faça login novamente.";
    header("Location: login.php");
    exit();
}

// Verifica se o usuário é administrador
if ($_SESSION['tipo'] != 1) {
    $_SESSION['mensagem'] = "Acesso negado. Apenas administradores podem acessar esta página.";
    header("Location: site.php");
    exit();
}
?>
