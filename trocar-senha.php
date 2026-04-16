<?php
// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// Inicializa variáveis
$mensagem = "";
$cpf = "";

// Verifica se o CPF foi enviado pela URL
if (isset($_GET['cpf'])) {
    $cpf = $_GET['cpf'];
    $cpf = preg_replace('/\D/', '', $cpf); // Remove caracteres não numéricos

    // Verifica se o CPF existe no banco
    $stmt = $conexao->prepare("SELECT cpf FROM cliente WHERE cpf = ?");
    $stmt->bind_param('s', $cpf);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $mensagem = "CPF não encontrado.";
    }

    $stmt->close();
} else {
    $mensagem = "CPF não informado.";
}

// Processa a alteração de senha
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($mensagem)) {
    $novaSenha = $_POST['newPassword'] ?? '';
    $confirmacaoSenha = $_POST['confirmPassword'] ?? '';

    if (!empty($novaSenha) && $novaSenha === $confirmacaoSenha) {
        // Atualiza a senha no banco sem usar hash
        $stmt = $conexao->prepare("UPDATE cliente SET Senha = ? WHERE cpf = ?");
        $stmt->bind_param('ss', $novaSenha, $cpf);

        if ($stmt->execute()) {
            $mensagem = "Senha alterada com sucesso!";
        } else {
            $mensagem = "Erro ao atualizar a senha. Tente novamente.";
        }

        $stmt->close();
    } else {
        $mensagem = "As senhas não correspondem ou estão vazias.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trocar Senha - HIGHWEAR</title>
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
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 0 20px; /* Diminui o espaçamento lateral */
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

<main>
    <div class="w-full max-w-md">
        <h1 class="text-2xl font-bold mb-4">Trocar Senha</h1>
        <?php if ($mensagem): ?>
            <p class="text-<?php echo strpos($mensagem, 'sucesso') !== false ? 'green' : 'red'; ?>-500 mb-4">
                <?= htmlspecialchars($mensagem); ?>
            </p>
        <?php endif; ?>
        <?php if (empty($mensagem) || strpos($mensagem, 'sucesso') === false): ?>
            <form method="POST" action="">
                <div class="mb-4">
                    <label for="newPassword" class="block text-gray-700">Nova Senha:</label>
                    <input 
                        type="password" 
                        id="newPassword" 
                        name="newPassword" 
                        class="w-full border border-gray-300 rounded px-4 py-2"
                        required>
                </div>
                <div class="mb-4">
                    <label for="confirmPassword" class="block text-gray-700">Confirmar Nova Senha:</label>
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        name="confirmPassword" 
                        class="w-full border border-gray-300 rounded px-4 py-2"
                        required>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Alterar Senha
                </button>
            </form>
        <?php endif; ?>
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
