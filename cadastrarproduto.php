<?php
session_start();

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

// Conectar ao banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');
if (!$conexao) {
    die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
}

if (isset($_POST['cadastrar'])) {
    // Dados do formulário
    $categoria = $_POST['categoria'];
    $preco = $_POST['preco'];
    $descricao = $_POST['descricao'];
    $nome = $_POST['nome'];
    $quantidade = $_POST['quantidade'];

    // Processar upload da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $imagem = $_FILES['imagem'];

        // Diretório para salvar a imagem
        $diretorioUploads = 'uploads/';
        if (!is_dir($diretorioUploads)) {
            mkdir($diretorioUploads, 0777, true);
        }

        // Gerar um nome único para o arquivo
        $nomeArquivo = uniqid() . '-' . basename($imagem['name']);
        $caminhoCompleto = $diretorioUploads . $nomeArquivo;

        // Mover o arquivo para o diretório
        if (move_uploaded_file($imagem['tmp_name'], $caminhoCompleto)) {
            // Montar a SQL
            $sql = "INSERT INTO produto (categoria, preco, descricao, imagem, nome, quantidade)
                    VALUES ('$categoria', '$preco', '$descricao', '$caminhoCompleto', '$nome', '$quantidade')";

            // Executar a SQL
            if (mysqli_query($conexao, $sql)) {
                echo "<script>
                        alert('Peça cadastrada com sucesso!');
                        window.location.href = 'listarproduto.php';
                      </script>";
                exit; // Importante: parar a execução do script aqui
            }
        } else {
            echo "Erro ao cadastrar: " . mysqli_error($conexao);
        }
    } else {
        echo "Erro no upload da imagem. Código de erro: " . ($_FILES['imagem']['error'] ?? 'Desconhecido');
    }
}


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto - HIGHWEAR Company</title>
    <link rel="icon" href="imagens/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; margin: 0; padding: 0; }
        header { padding: 20px 40px; display: flex; align-items: center; justify-content: space-between; position: relative; }
        .logo { position: absolute; left: 50%; transform: translateX(-50%); }
        .menu { margin-left: auto; display: flex; gap: 20px; }
        .logo img { max-height: 70px; }
        main { min-height: calc(100vh - 150px); display: flex; justify-content: center; align-items: center; padding: 20px; }
        .footer { text-align: center; padding: 10px 0; background-color: white; font-size: 14px; color: black; }
        .footer p { margin: 0; }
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
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full">
            <h2 class="text-2xl font-bold mb-4 text-center">Cadastro de Peças</h2>
            <form action="" method="post" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label for="nome" class="block text-sm font-medium text-gray-700">Nome do Produto</label>
                    <input type="text" id="nome" name="nome" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" placeholder="Ex: Jaqueta estilo streetwear" required>
                </div>

                <div>
                    <label for="categoria" class="block text-sm font-medium text-gray-700">Categoria</label>
                    <select id="categoria" name="categoria" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" required>
                        <option value="">Selecione uma categoria</option>
                        <option value="jaquetas">Jaquetas</option>
                        <option value="calças">Calças</option>
                        <option value="camisetas">Camisetas</option>
                        <option value="moletons">Moletons</option>
                    </select>
                </div>

                <div>
                    <label for="preco" class="block text-sm font-medium text-gray-700">Preço (R$)</label>
                    <input type="number" id="preco" name="preco" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" placeholder="Ex: 120.00" step="0.01" required>
                </div>

                <div>
                    <label for="descricao" class="block text-sm font-medium text-gray-700">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" placeholder="Detalhes sobre o produto" required></textarea>
                </div>

                <div>
                    <label for="quantidade" class="block text-sm font-medium text-gray-700">Quantidade</label>
                    <input type="number" id="quantidade" name="quantidade" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" placeholder="Ex: 1, 2, 20" required>
                </div>

                <div>
                    <label for="imagem" class="block text-sm font-medium text-gray-700">Imagem do Produto</label>
                    <input type="file" id="imagem" name="imagem" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-black focus:border-black" accept="image/*" required>
                </div>

                <button type="submit" name="cadastrar" class="w-full bg-black text-white py-2 rounded-md shadow-md hover:bg-gray-800">Cadastrar</button>
            </form>
        </div>
    </main>

    <div class="footer">
        <p>© 2024 HIGHWEAR. Todos os direitos reservados.</p>
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'});">Ir ao Topo</button>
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
