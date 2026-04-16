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
?>

<?php
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

if (isset($_POST['salvar'])) {
    $id = $_POST['id'];
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];

    // Verificar se uma nova imagem foi enviada
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == UPLOAD_ERR_OK) {
        $diretorio = 'uploads/';
        $nomeArquivo = basename($_FILES['imagem']['name']);
        $caminhoArquivo = $diretorio . $nomeArquivo;

        // Mover o arquivo para o diretório de destino
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoArquivo)) {
            $imagem = $caminhoArquivo;
        } else {
            echo "Erro ao fazer upload do arquivo.";
            exit;
        }
    } else {
        // Se nenhuma nova imagem foi enviada, manter a imagem atual
        $imagem = $_POST['imagem_atual'];
    }

    $sql = "UPDATE produto
            SET nome = '$nome',
                preco = '$preco',
                categoria = '$categoria',
                descricao = '$descricao',
                quantidade = '$quantidade',
                imagem = '$imagem'
            WHERE id = '$id'";

    mysqli_query($conexao, $sql);
    $mensagem = "<i class='bi bi-check-circle'></i>Registro alterado com sucesso";
}

$sql = "SELECT * FROM produto WHERE id = " . $_GET['id'];
$resultado = mysqli_query($conexao, $sql);
$produto = mysqli_fetch_array($resultado);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Produto - HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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

    <!-- Header -->
    <header class="bg-white">
        <div class="logo">
            <a href="site.php">
            <img src="imagens/logo.png" alt="HIGHWEAR">
            </a>
        </div>
        <nav id="menu-placeholder" class="menu"></nav>
    </header>

    <div class="container">

    <?php if (isset($mensagem)) { ?>
    <div class="alert alert-success" role="alert">
    <?= $mensagem ?>
    </div>
    <?php } ?>

        <h1 class="mt-2">Alterar Produto</h1>

        <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
    <input type="hidden" name="imagem_atual" value="<?= $produto['imagem'] ?>">
            
            <div class="mb-3">
                <label for="nome" class="block text-sm font-medium text-gray-700">Nome</label>
                <input name="nome" type="text" class="form-control" 
                id="nome" required
                value="<?php echo $produto['nome']?>">

            </div>

            <div class="mb-3">
                <label for="categoria" class="form-label">Categoria</label>
                <select id="categoria" name="categoria" class="block text-sm font-medium text-gray-700" value="<?php echo $produto['categoria']?>" id="categoria" required>
                        <option value="">selecione uma categoria</option>
                        <option value="jaquetas">Jaquetas</option>
                        <option value="calças">Calças</option>
                        <option value="camisetas">Camisetas</option>
                        <option value="moletons">Moletons</option>
                    </select>
            </div>

            <div class="mb-3">
                <label for="preco" class="block text-sm font-medium text-gray-700">Preço</label>
                <input name="preco" type="number" class="form-control" 
                id="preco" required
                value="<?php echo $produto['preco']?>">

            </div>

            <div class="mb-3">
                <label for="descricao" class="block text-sm font-medium text-gray-700">Descricao</label>
                <input name="descricao" type="text" class="form-control" 
                id="descricao" required
                value="<?php echo $produto['descricao']?>">

            </div>

            <div class="mb-3">
                <label for="quantidade" class="block text-sm font-medium text-gray-700">Quantidade</label>
                <input name="quantidade" type="number" class="form-control" 
                id="quantidade" required
                value="<?php echo $produto['quantidade']?>">

            </div>

            <div class="mb-3">
        <label for="imagem" class="block text-sm font-medium text-gray-700">Imagem</label>
        <input name="imagem" type="file" class="form-control" id="imagem">
        <p>Imagem atual: <img src="<?= $produto['imagem'] ?>" alt="Imagem do produto" style="max-width: 150px;"></p>
    </div>

            </div>

            <center> <button name="salvar" type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check"></i> Salvar
            </button>

            <a href="listarproduto.php">Voltar</a>
            </center>
        </form>
    </div>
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