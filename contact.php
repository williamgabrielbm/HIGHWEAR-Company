<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - HIGHWEAR Company</title>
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
        }

        .logo img {
            max-height: 70px;
        }

        /* Centralizar conteúdo da página */
        main {
            height: calc(100vh - 150px); /* Altura total menos o header e footer */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        h1 {
            font-size: 48px;
            color: black;
            text-align: center;
        }

        h2 {
            font-size: 24px;
            color: black;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="bg-white">
        <!-- Menu dinâmico -->
        <nav id="menu-placeholder" class="menu"></nav>

        <!-- Logo centralizada -->
        <div class="logo">
            <a href="site.php">
                <img src="imagens/logo.png" alt="HIGHWEAR">
            </a>
        </div>
    </header>

    <script>
        // Carrega o menu dinamicamente
        document.addEventListener("DOMContentLoaded", () => {
            fetch("menu.php")
                .then(response => response.text())
                .then(html => {
                    document.getElementById("menu-placeholder").innerHTML = html;
                })
                .catch(error => console.error("Erro ao carregar o menu:", error));
        });
    </script>

    <!-- Main Content -->
    <main class="bg-white">
        <h1>Contact</h1>
        <h2>contato.highwear@gmail.com
        </h2>
    </main>

    <!-- Footer -->
    <footer class="bg-white text-bg-black p-4 text-center">
        <p>&copy; 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
            Ir ao Topo
        </button>
    </footer>
</body>
</html>
