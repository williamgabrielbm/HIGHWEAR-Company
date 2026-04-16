<?php
// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// Inicializa variáveis
$mensagem = "";
$cpf = "";

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = $_POST['cpf'] ?? '';

    // Remove caracteres não numéricos do CPF
    $cpf = preg_replace('/\D/', '', $cpf);

    if (!empty($cpf)) {
        // Consulta para verificar se o CPF existe no banco de dados
        $stmt = $conexao->prepare("SELECT cpf FROM cliente WHERE cpf = ?");
        $stmt->bind_param('s', $cpf);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            // Redireciona para a página de troca de senha, enviando o CPF
            header("Location: trocar-senha.php?cpf=" . urlencode($cpf));
            exit;
        } else {
            $mensagem = "CPF não encontrado. Verifique e tente novamente.";
        }

        $stmt->close();
    } else {
        $mensagem = "Por favor, insira um CPF válido.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha - HIGHWEAR Company</title>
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
            padding: 0 20px; /* Diminui o espaçamento lateral */
        }

        .footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            background-color: white;
            font-size: 14px;
            color: black;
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
    <div class="w-full max-w-md">
        <h1 class="text-2xl font-bold mb-4">Recuperar Senha</h1>
        <form method="POST" action="">
            <div class="mb-4">
                <label for="cpf" class="block text-gray-700">CPF:</label>
                <input 
                    type="text" 
                    id="cpf" 
                    name="cpf" 
                    class="w-full border border-gray-300 rounded px-4 py-2"
                    placeholder="000.000.000-00" 
                    required>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Recuperar
            </button>
        </form>
        <?php if ($mensagem): ?>
            <p class="mt-4 text-red-500"><?= htmlspecialchars($mensagem); ?></p>
        <?php endif; ?>
    </div>
    </main>

    <div class="footer">
        <p>© 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
            Ir ao Topo
        </button>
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
