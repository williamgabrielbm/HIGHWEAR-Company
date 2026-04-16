<?php
session_start(); // Sempre iniciar a sessão no início
$usuario_logado = isset($_SESSION['id']); // Verifica se o usuário está logado
?>
<nav class="flex justify-center space-x-4">
    <a href="site.php" class="menu-item">Shop</a>
    <a href="contact.php" class="menu-item">Contact</a>
    <a href="info.php" class="menu-item">Info</a>
    <a href="cart.php" class="menu-item">Cart</a>
    
    <?php if ($usuario_logado): ?>
        <!-- Exibe o botão "Carrinho" e "Sair" se o usuário estiver logado -->
        <a href="sair.php" class="menu-item">Sair</a>
    <?php else: ?>
        <!-- Exibe o botão "Login" se o usuário não estiver logado -->
        <a href="login.php" class="menu-item">Login</a>
    <?php endif; ?>
</nav>
