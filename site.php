<?php
session_start(); // Sempre iniciar a sessão

// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Consulta para obter os produtos
$sql = "SELECT * FROM produto";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }

        header {
            padding: 20px 40px; /* Espaçamento do teto e das laterais */
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative; /* Para posicionar a logo no centro */
        }

        .logo {
            position: absolute; /* Para centralizar no meio */
            left: 50%; /* Centraliza horizontalmente */
            transform: translateX(-50%); /* Ajusta para o centro exato */
        }

        .menu {
            margin-left: auto; /* Alinha o menu à direita */
            display: flex;
            gap: 20px; /* Espaçamento entre os itens do menu */
        }

        .logo img {
            max-height: 70px;
        }

        main {
            padding: 20px;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            justify-content: center; /* Centraliza horizontalmente */
        }

        .product-card {
            display: flex;
            flex-direction: column;
            background-color: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-details {
            padding: 16px;
        }

        .product-title {
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 8px;
        }

        .product-price {
            color: #16a34a;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .product-description {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .add-to-cart-btn {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 10px;
        }

        .add-to-cart-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .text-red-500 {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-white">
        <div class="logo">
            <a href="site.php">
                <img src="imagens/logo.png" alt="HIGHWEAR">
            </a>
        </div>
        <nav id="menu-placeholder" class="menu"></nav>
    </header>

    <!-- Main Content -->
    <main class="bg-white container mx-auto my-8">
        <div class="products-container">
            <?php
            // Exibir as roupas recuperadas do banco
            if (mysqli_num_rows($resultado) > 0) {
                while ($produto = mysqli_fetch_assoc($resultado)) {
                    // Verifica a quantidade do produto
                    $semEstoque = $produto['quantidade'] == 0;

                    echo '
                    <a href="detalhes.php?id=' . $produto['id'] . '" class="product-card">
                        <img src="' . htmlspecialchars($produto['imagem']) . '" alt="Imagem do Produto">
                        <div class="product-details">
                            <h2 class="product-title">' . htmlspecialchars($produto['nome']) . '</h2>
                            <p class="product-price">R$ ' . number_format($produto['preco'], 2, ',', '.') . '</p>
                            <p class="product-category">' . htmlspecialchars($produto['categoria']) . '</p>';
                    
                    // Se o produto estiver sem estoque, adiciona o aviso e desabilita o botão de adicionar ao carrinho
                    if ($semEstoque) {
                        echo '<p class="text-red-500">Sem estoque</p>';
                    }

                    echo '</div>
                    </a>';
                }
            } else {
                echo '<p class="text-center">Nenhum produto cadastrado ainda.</p>';
            }
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white text-bg-black p-4 text-center">
        <p>&copy; 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});">Ir ao Topo</button>
    </footer>

    <script defer>
        fetch("menu.php")
            .then(response => response.text())
            .then(html => {
                document.getElementById("menu-placeholder").innerHTML = html;
            })
            .catch(error => console.error("Erro ao carregar o menu:", error));
    </script>
</body>
</html>
