<?php
require_once("verificaAutenticacao.php");

// Conectar ao banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// Verificar se o carrinho existe na sessão
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p style='text-align: center; margin-top: 20px; font-size: 1.2rem;'>Seu carrinho está vazio. Adicione itens antes de finalizar a compra.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra - HIGHWEAR Company</title>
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
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        }

        .form-container h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-group input[type="radio"] {
            width: auto;
        }

        .payment-methods {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            background-color: white;
            font-size: 14px;
            color: black;
        }

        #pix-info {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 4px;
        }

        #card-fields {
            display: none;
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
        <div class="form-container">
            <h1>Resumo do Pedido</h1>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                echo "<div>
                        <p><strong>Produto:</strong> " . htmlspecialchars($item['nome']) . "</p>
                        <p><strong>Preço:</strong> R$ " . number_format($item['preco'], 2, ',', '.') . "</p>
                        <p><strong>Quantidade:</strong> " . intval($item['quantidade']) . "</p>
                      </div><hr>";
                $total += $item['preco'] * $item['quantidade'];
            }
            echo "<p><strong>Total:</strong> R$ " . number_format($total, 2, ',', '.') . "</p>";
            ?>
            <hr>
            <h1>Finalizar Compra</h1>
            <form action="processarcompra.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
                </div>
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required placeholder="Digite seu e-mail">
                </div>
                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input type="text" id="telefone" name="telefone" required placeholder="(xx) xxxxx-xxxx">
                </div>
                <div class="form-group">
                    <label for="endereco">Endereço de Entrega</label>
                    <input type="text" id="endereco" name="endereco" required placeholder="Digite seu endereço completo">
                </div>
                <div class="form-group">
                    <label>Método de Pagamento</label>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <input type="radio" id="pix" name="metodo_pagamento" value="pix" required>
                            <label for="pix">PIX</label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="debito" name="metodo_pagamento" value="debito" required>
                            <label for="debito">Cartão de Débito</label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" id="credito" name="metodo_pagamento" value="credito" required>
                            <label for="credito">Cartão de Crédito</label>
                        </div>
                    </div>
                </div>
                <div id="pix-info">
                    <p><strong>Chave PIX:</strong> luiseduardofreitas777@gmail.com</p>
                </div>
                <div id="card-fields">
                    <div class="form-g0roup">
                        <label for="numero_cartao">Número do Cartão</label>
                        <input type="text" id="numero_cartao" name="numero_cartao" placeholder="0000 0000 0000 0000" maxlength="19">
                    </div>
                    <div class="form-group">
                        <label for="validade_cartao">Validade do Cartão</label>
                        <input type="text" id="validade_cartao" name="validade_cartao" placeholder="MM/AA" maxlength="5">
                    </div>
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3">
                    </div>
                </div>
                <button type="submit" class="btn">Confirmar Compra</button>
            </form>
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

            const pixRadio = document.getElementById("pix");
            const debitoRadio = document.getElementById("debito");
            const creditoRadio = document.getElementById("credito");
            const pixInfo = document.getElementById("pix-info");
            const cardFields = document.getElementById("card-fields");

            pixRadio.addEventListener("change", () => {
                pixInfo.style.display = "block";
                cardFields.style.display = "none";
            });

            debitoRadio.addEventListener("change", () => {
                pixInfo.style.display = "none";
                cardFields.style.display = "block";
            });

            creditoRadio.addEventListener("change", () => {
                pixInfo.style.display = "none";
                cardFields.style.display = "block";
            });

            document.getElementById("numero_cartao").addEventListener("input", (e) => {
                e.target.value = e.target.value.replace(/\D/g, "").replace(/(\d{4})(?=\d)/g, "$1 ");
            });

            document.getElementById("validade_cartao").addEventListener("input", (e) => {
                e.target.value = e.target.value.replace(/\D/g, "").replace(/(\d{2})(\d)/, "$1/$2");
            });
        });
    </script>
</body>
</html>
