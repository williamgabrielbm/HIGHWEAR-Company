<?php require_once("verificaAutenticacao.php") ?>

<?php
// Verifica se o usuário está logado
if (!isset($_SESSION['id'])) {
    $_SESSION['mensagem'] = "Sessão expirada. Faça login novamente.";
    header("Location: login.php");
    exit();
}

// Verifica se o usuário é administrador
if ($_SESSION['tipo'] != 1) {
    $_SESSION['mensagem'] = "Acesso negado. Apenas administradores podem acessar esta página.";
    header("Location: site.php");
    exit();
}

// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');
if (!$conexao) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Excluir produto
if (isset($_GET['id'])) {
    $sql = "DELETE FROM produto WHERE id = " . $_GET['id'];
    mysqli_query($conexao, $sql);
    $mensagem = "<i class='bi bi-check-circle'></i> Produto excluído com sucesso.";
}

// Listar produtos
$sql = "SELECT * FROM produto";
$resultado = mysqli_query($conexao, $sql);

// Relatório de vendas
$sqlVendas = "
    SELECT 
        venda.id, 
        venda.data, 
        venda.total, 
        venda.status, 
        venda.formarecebimento, 
        cliente.nome AS nome_cliente 
    FROM 
        venda
    JOIN 
        cliente 
    ON 
        venda.id_cliente = cliente.id
";
$resultadoVendas = mysqli_query($conexao, $sqlVendas);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto Listar - HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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

        .container {
            padding: 20px;
        }
    </style>
</head>
<body>

<header class="bg-white">
    <div class="logo">
        <a href="site.php"><img src="imagens/logo.png" alt="HIGHWEAR"></a>
    </div>
    <nav id="menu-placeholder" class="menu"></nav>
</header>

<div class="container">
    <?php if (isset($mensagem)) { ?>
        <div class="alert alert-success" role="alert">
            <?= $mensagem ?>
        </div>
    <?php } ?>

    <div class="card mt-3 mb-3">
        <div class="card-body">
            <h2 class="card-title">Listagem de Produtos
                <a href="cadastrarproduto.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-square"></i>
                </a>
                <button class="btn btn-secondary btn-sm" onclick="toggleRelatorios()">
                    <i class="bi bi-file-earmark-bar-graph"></i> Relatórios de Vendas
                </button>
            </h2>
        </div>
    </div>

    <!-- Tabela de produtos -->
    <table class="table table-striped table-sm">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Categoria</th>
            <th>Quantidade</th>
            <th>Ação</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($linha = mysqli_fetch_array($resultado)) { ?>
            <tr>
                <td><?= $linha['id'] ?></td>
                <td><?= $linha['nome'] ?></td>
                <td><?= $linha['preco'] ?></td>
                <td><?= $linha['categoria'] ?></td>
                <td><?= $linha['quantidade'] ?></td>
                <td>
                    <a class="btn btn-warning btn-sm" href="alterarproduto.php?id=<?= $linha['id'] ?>">
                        <i class="bi bi-pencil"></i> Alterar
                    </a>
                    <a class="btn btn-danger btn-sm" href="listarproduto.php?id=<?= $linha['id'] ?>"
                       onclick="return confirm('Confirma exclusão?')">
                        <i class="bi bi-trash"></i> Excluir
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

<!-- Relatórios de Vendas -->
<div id="relatorios-vendas" style="display: none;">
    <h3 class="mb-4">Relatórios de Vendas</h3>
    <?php if (mysqli_num_rows($resultadoVendas) > 0) { ?>
        <table class="table table-striped table-sm">
            <thead>
            <tr>
                <th>ID da Venda</th>
                <th>Data</th>
                <th>Total</th>
                <th>Status</th>
                <th>Forma de Recebimento</th>
                <th>Cliente</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($linhaVenda = mysqli_fetch_assoc($resultadoVendas)) { ?>
                <tr>
                    <td><?= $linhaVenda['id'] ?></td>
                    <td><?= $linhaVenda['data'] ?></td>
                    <td>R$ <?= number_format($linhaVenda['total'], 2, ',', '.') ?></td>
                    <td><?= $linhaVenda['status'] ?></td>
                    <td><?= $linhaVenda['formarecebimento'] ?></td>
                    <td><?= $linhaVenda['nome_cliente'] ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <p>Nenhuma venda encontrada.</p>
    <?php } ?>
</div>

</div>

<footer class="footer text-center">
    <p>&copy; 2024 HIGHWEAR. Todos os direitos reservados.</p>
</footer>

<script>
    function toggleRelatorios() {
        const relatorios = document.getElementById('relatorios-vendas');
        relatorios.style.display = relatorios.style.display === 'none' ? 'block' : 'none';
    }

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
