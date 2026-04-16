<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info - HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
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

        main {
            padding: 20px;
        }
        body {
            font-family: 'Roboto', sans-serif;
        }

        .card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .card p {
            font-size: 13px;
            color: #555;
            line-height: 1.6;
        }

        header {
            padding: 20px 40px; /* Espaçamento do teto e das laterais */
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative; /* Para posicionar a logo no centro */
        }

        .logo img {
            max-height: 70px;
        }

        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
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

    <main class="flex flex-col items-center p-6">
        <h1 class="text-4xl font-bold mb-6">Informações Importantes</h1>

        <div class="card">
            <h3>Envio</h3>
            <p>
                O prazo de entrega pode variar de acordo com o método escolhido e o local de entrega. Consulte ao inserir o CEP no fechamento da compra. Os prazos começam após o envio, que pode levar até 3 dias úteis.
            </p>
            <p class="text-sm text-gray-500">*Em datas de promoções, o prazo de envio pode ser dobrado.</p>
        </div>

        <div class="card">
            <h3>Devoluções e Trocas</h3>
            <p>
                - Devoluções: até 7 dias após o recebimento.<br>
                - Trocas: até 15 dias após o recebimento.<br>
                - Entre em contato pelo e-mail <a href="mailto:contact@highcompanybr.com" class="text-blue-500 underline">contact@highcompanybr.com</a> para solicitar.
            </p>
        </div>

        <div class="card">
            <h3>Cuidados para Troca/Devolução</h3>
            <p>
                - Utilize a embalagem original ou similar.<br>
                - O produto deve estar intacto, com etiqueta, sem uso ou odor.<br>
                - Não serão aceitas peças ajustadas ou lavadas.<br>
                - Produtos com mau uso não serão trocados.
            </p>
        </div>

        <div class="card">
            <h3>Compras Internacionais</h3>
            <p>Não é possível realizar trocas ou devoluções de pedidos internacionais.</p>
        </div>
    </main>

    <div class="footer">
        <p>© 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});" class="text-blue-500 underline">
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
