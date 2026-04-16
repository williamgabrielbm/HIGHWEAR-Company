<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Produto - HIGHWEAR</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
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
            padding: 40px 20px;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .product-details img {
            max-width: 400px;
            width: 100%;
            border-radius: 8px;
        }

        .product-details h1 {
            font-size: 2rem;
            font-weight: bold;
        }

        .product-details p {
            font-size: 1.2rem;
            text-align: center;
        }

        .product-details .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4caf50;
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

        .add-to-cart-btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }

        .add-to-cart-btn:hover {
            background-color: #0056b3;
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
        <div class="product-details">
            <img id="produto-imagem" src="" alt="Imagem do Produto">
            <h1 id="produto-nome">Nome do Produto</h1>
            <p id="produto-descricao">Descrição do produto aparecerá aqui.</p>
            <p id="produto-preco" class="price">R$ 0,00</p>
            <button class="add-to-cart-btn" onclick="addToCart()">Adicionar ao Carrinho</button>
        </div>
    </main>

    <div class="footer">
        <p>© 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});">
            Ir ao Topo
        </button>
    </div>

    <script>
        // Função para obter os parâmetros da URL
        function getURLParams() {
            const params = new URLSearchParams(window.location.search);
            return {
                nome: params.get("nome"),
                descricao: params.get("descricao"),
                preco: params.get("preco"),
                imagem: params.get("imagem")
            };
        }

        // Carregar os detalhes do produto
        document.addEventListener("DOMContentLoaded", () => {
            const produto = getURLParams();
            if (produto.nome) document.getElementById("produto-nome").textContent = produto.nome;
            if (produto.descricao) document.getElementById("produto-descricao").textContent = produto.descricao;
            if (produto.preco) document.getElementById("produto-preco").textContent = `R$ ${produto.preco}`;
            if (produto.imagem) {
                document.getElementById("produto-imagem").src = produto.imagem;
                document.getElementById("produto-imagem").alt = produto.nome;
            }
        });

        // Adicionar ao carrinho
        function addToCart() {
            const produto = getURLParams();
            let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
            carrinho.push(produto);
            localStorage.setItem("carrinho", JSON.stringify(carrinho));
            alert(`${produto.nome} foi adicionado ao carrinho!`);
        }

        // Carregar o menu dinâmico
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
