<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HIGHWEAR Company</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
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
            height: calc(100vh - 150px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            text-align: center;
            padding: 10px 0;
            background-color: white;
            font-size: 14px;
            color: black;
        }

        .footer p {
            margin: 0;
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
        <div class="login-container">
            <h1>Entrar na HIGHWEAR</h1>
            <link rel="icon" href="imagens/icon.png" type="image/x-icon">
            <form method="POST" action="autenticacao.php">
                <div class="mb-4">
                    <label for="email" class="block text-left text-gray-700">E-mail</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite seu e-mail" 
                        required>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-left text-gray-700">Senha</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite sua senha" 
                        required>
                </div>
                <button 
                    type="submit" name="entrar"
                    class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700 transition">
                    Entrar
                </button>
            </form>
            <p class="mt-4 text-sm">
                Não tem uma conta? <a href="register.php" class="text-blue-600 hover:underline">Cadastre-se</a>
            </p>
            <p class="mt-4 text-sm">
                Esqueceu a senha? <a href="recuperasenha.php" class="text-blue-600 hover:underline">Recuperar</a>
            </p>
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
