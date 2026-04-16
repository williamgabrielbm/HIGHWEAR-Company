<?php
require_once("verificaAutenticacao.php");

// Conectar ao banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// Lógica para diminuir a quantidade de itens no carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['diminuir'])) {
    $produtoId = $_POST['produto_id'];

    if (isset($_SESSION['cart'][$produtoId])) {
        if ($_SESSION['cart'][$produtoId]['quantidade'] > 1) {
            $_SESSION['cart'][$produtoId]['quantidade']--;
        } else {
            unset($_SESSION['cart'][$produtoId]);
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho de Compras - HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        header {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            background-color: white;
            z-index: 10;
        }
        .logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }
        .menu {
            margin-left: auto;
            display: flex;
            gap: 20px;
        }
        .logo img {
            max-height: 70px;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        .cart-container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
        }
        .cart-header {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            padding: 10px 0;
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .item-details {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .item-name {
            font-size: 1rem;
            font-weight: bold;
        }
        .item-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .total {
            font-size: 1.5rem;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .checkout-button {
            width: 100%;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }
        .checkout-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <header class="bg-white">
        <div class="logo">
            <a href="site.php">
            <img src="imagens/logo.png" alt="HIGHWEAR">
            </a>
        </div>
        <nav id="menu-placeholder" class="menu"></nav>
    </header>

    <main>
        <div class="cart-container">
            <div class="cart-header">Carrinho de Compras</div>

            <?php
            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                echo "<p>Seu carrinho está vazio.</p>";
            } else {
                $total = 0;
                foreach ($_SESSION['cart'] as $produtoId => $item) {
                    echo "<div class='cart-item'>
                            <div class='item-details'>
                                <img src='" . htmlspecialchars($item['imagem']) . "' class='item-image' alt='Produto'>
                                <span class='item-name'>" . htmlspecialchars($item['nome']) . "</span>
                            </div>
                            <div class='item-actions'>
                                <span>R$ " . number_format($item['preco'], 2, ',', '.') . "</span>
                                <span>Qtd: " . intval($item['quantidade']) . "</span>
                                <form action='' method='post' style='display: inline;'>
                                    <input type='hidden' name='produto_id' value='$produtoId'>
                                    <button type='submit' name='diminuir' class='bg-red-500 text-white px-2 py-1 rounded'>Diminuir</button>
                                </form>
                            </div>
                        </div>";
                    $total += $item['preco'] * $item['quantidade'];
                }

                echo "<div class='total'>Total: R$ " . number_format($total, 2, ',', '.') . "</div>";
                echo "<button class='checkout-button' onclick=\"window.location.href='venda.php';\">Finalizar Compra</button>";
            }
            ?>
        </div>
    </main>

    <div class="footer">
        <p>© 2024 HIGHWEAR. Todos os direitos reservados.</p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            fetch("menu.php")
                .then(response => response.text())
                .then(html => {
                    document.getElementById("menu-placeholder").innerHTML = html;
                })
                .catch(error => console.error("Erro ao carregar o menu:", error));
        });
    </script>
</body>
</html>
