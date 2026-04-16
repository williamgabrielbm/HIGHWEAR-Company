<?php
// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Iniciar a sessão para gerenciar o carrinho
session_start();

// Verificar se o ID do produto foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Produto não encontrado.");
}

// Obter informações do produto com base no ID
$id = intval($_GET['id']);
$sql = "SELECT * FROM produto WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
$produto = mysqli_fetch_assoc($resultado);

if (!$produto) {
    die("Produto não encontrado.");
}

// Verificar se o produto está sem estoque
$semEstoque = $produto['quantidade'] == 0;

// Adicionar ao carrinho se o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$semEstoque) {
    $quantidade = intval($_POST['quantidade'] ?? 1);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $itemExistente = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $id) {
            $item['quantidade'] += $quantidade;
            $itemExistente = true;
            break;
        }
    }

    if (!$itemExistente) {
        $_SESSION['cart'][] = [
            'id' => $produto['id'],
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => $quantidade,
            'imagem' => $produto['imagem'],
        ];
    }

    header('Location: cart.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Produto - HIGHWEAR Company</title>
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
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .details-container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            max-width: 800px;
            width: 100%;
        }

        .details-container img {
            width: 300px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .details-info {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .details-info h1 {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .details-info .price {
            color: #16a34a;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .details-info .description {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .add-to-cart {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .add-to-cart:hover {
            background-color: #45a049;
        }

        .add-to-cart:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }

        .footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            background-color: white;
            font-size: 14px;
            color: black;
        }

        .text-red-500 {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <header>
        <div class="logo">
            <a href="site.php">
            <img src="imagens/logo.png" alt="HIGHWEAR">
            </a>
        </div>
        <nav id="menu-placeholder" class="menu"></nav>
    </header>

    <!-- Conteúdo principal -->
    <main>
        <div class="details-container">
            <!-- Imagem do produto -->
            <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" alt="Imagem do Produto">
            
            <!-- Informações do produto -->
            <div class="details-info">
                <h1><?php echo htmlspecialchars($produto['nome']); ?></h1>
                <p class="price">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                <p class="description"><?php echo htmlspecialchars($produto['descricao']); ?></p>

                <!-- Exibição do botão de "Adicionar ao Carrinho" -->
                <?php if ($semEstoque): ?>
                    <p class="text-red-500">Este produto está sem estoque</p>
                <?php else: ?>
                    <form method="POST" action="">
                        <label for="quantidade">Quantidade:</label>
                        <input type="number" id="quantidade" name="quantidade" value="1" min="1" class="border rounded p-1">
                        <button type="submit" class="add-to-cart">Adicionar ao Carrinho</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Rodapé -->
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
