<?php

// Função para validar CPF
function validarCPF($cpf) {
    // Remove caracteres não numéricos
    $cpf = preg_replace('/\D/', '', $cpf);

    // Verifica se o CPF tem 11 dígitos ou se é uma sequência inválida
    if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Cálculo do primeiro dígito verificador
    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }

    return true;
}

// 1. Conectar no BD (IP, usuário, senha, nome do banco)
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// O usuário clicou no botão salvar? Se sim, entra no if
if (isset($_POST['cadastrar'])) {
    // Pegar os dados para inserir no BD
    $nome = $_POST['nome']; 
    $email = $_POST['email']; 
    $telefone = $_POST['telefone'];
    $rg = $_POST['rg'];
    $cpf = preg_replace('/\D/', '', $_POST['cpf']); // Remove tudo que não é número
    $cep = $_POST['cep'];
    $senha = $_POST['senha'];

    // Validação do CPF
    if (!validarCPF($cpf)) {
        echo "<script>alert('CPF inválido. Verifique suas informações.'); window.history.back();</script>";
        exit;
    }

    // Verificar duplicidade no banco de dados
    $sql_verificar = "SELECT * FROM cliente WHERE email = '$email' OR cpf = '$cpf' OR rg = '$rg'";
    $resultado = mysqli_query($conexao, $sql_verificar);

    if (mysqli_num_rows($resultado) > 0) {
        echo "<script>alert('E-mail, CPF ou RG já cadastrado. Verifique suas informações.'); window.history.back();</script>";
    } else {
        $sql_inserir = "INSERT INTO cliente (nome, email, telefone, rg, cpf, cep, senha)
                        VALUES ('$nome', '$email', '$telefone', '$rg', '$cpf', '$cep', '$senha')";

        if (mysqli_query($conexao, $sql_inserir)) {
            echo "<script>alert('Cadastrado com sucesso!'); window.location.href='site.php';</script>";
        } else {
            echo "<script>alert('Erro ao cadastrar. Tente novamente.'); window.history.back();</script>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente - HIGHWEAR Company</title>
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
            height: calc(100vh - 150px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }

        .form-container h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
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
        <div class="form-container">
            <h1>Cadastro de Cliente</h1>
            <form method="POST">
                <div class="mb-4">
                    <label for="nome" class="block text-left text-gray-700">Nome Completo</label>
                    <input 
                        type="text" 
                        id="nome" 
                        name="nome" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite seu nome completo" 
                        required>
                </div>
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
                    <label for="telefone" class="block text-left text-gray-700">Telefone</label>
                    <input 
                        type="tel" 
                        id="telefone" 
                        name="telefone" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="(XX) XXXXX-XXXX" 
                        required>
                </div>
                <div class="mb-4">
                    <label for="rg" class="block text-left text-gray-700">RG</label>
                    <input 
                        type="text" 
                        id="rg" 
                        name="rg" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite seu RG" 
                        required>
                </div>
                <div class="mb-4">
                    <label for="cpf" class="block text-left text-gray-700">CPF</label>
                    <input 
                        type="text" 
                        id="cpf" 
                        name="cpf" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite seu CPF" 
                        maxlength="14" 
                        oninput="mascaraCPF(this)" 
                        required>
                </div>
                <div class="mb-4">
                    <label for="cep" class="block text-left text-gray-700">CEP</label>
                    <input 
                        type="text" 
                        id="cep" 
                        name="cep" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite seu CEP" 
                        required>
                </div>
                <div class="mb-4">
                    <label for="senha" class="block text-left text-gray-700">Senha</label>
                    <input 
                        type="password" 
                        id="senha" 
                        name="senha" 
                        class="w-full border border-gray-300 rounded px-4 py-2 mt-1"
                        placeholder="Digite sua senha"
                        required>
                </div>
                <button 
                    name="cadastrar"
                    type="submit" 
                    class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700 transition">
                    Cadastrar
                </button>
            </form>
        </div>
    </main>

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
        
        function mascaraCPF(input) {
            let cpf = input.value.replace(/\D/g, ''); // Remove tudo que não é número
            cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2'); // Adiciona o primeiro ponto
            cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2'); // Adiciona o segundo ponto
            cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2'); // Adiciona o traço
            input.value = cpf;
        }
    </script>
</body>
</html>
