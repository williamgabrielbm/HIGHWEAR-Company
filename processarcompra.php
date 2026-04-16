<?php

// Iniciar a sessão
session_start();

// Conexão com o banco de dados
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');
if (!$conexao) {
    die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
}

// Verificar se o carrinho existe e não está vazio
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("O carrinho está vazio. Adicione itens ao carrinho antes de finalizar a compra.");
}

// Dados recebidos do formulário
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$metodo_pagamento = $_POST['metodo_pagamento'] ?? '';
$numero_cartao = $_POST['numero_cartao'] ?? null;
$validade_cartao = $_POST['validade_cartao'] ?? null;
$cvv = $_POST['cvv'] ?? null;


// Validação básica dos dados recebidos
if (empty($nome) || empty($email) || empty($telefone) || empty($endereco) || empty($metodo_pagamento)) {
    die("Por favor, preencha todos os campos obrigatórios.");
}

// Verificar se o cliente já existe ou criar um novo
$query_cliente = "SELECT id FROM cliente WHERE email = ?";
$stmt_cliente = $conexao->prepare($query_cliente);
$stmt_cliente->bind_param("s", $email);
$stmt_cliente->execute();
$resultado_cliente = $stmt_cliente->get_result();
$cliente = $resultado_cliente->fetch_assoc();
$id_cliente = $cliente['id'];

// Processar cada item do carrinho
foreach ($_SESSION['cart'] as $item) {
    $produto_id = intval($item['id']);
    $quantidade = intval($item['quantidade']);

    // Verificar se o produto existe e se há estoque suficiente
    $query = "SELECT nome, preco, quantidade FROM produto WHERE id = ?";
    $stmt = $conexao->prepare($query);
    $stmt->bind_param("i", $produto_id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $produto = $resultado->fetch_assoc();

    if (!$produto) {
        die("Produto com ID $produto_id não encontrado.");
    }

    if ($produto['quantidade'] < $quantidade) {
        die("Estoque insuficiente para o produto {$produto['nome']}. Disponível: {$produto['quantidade']}, solicitado: $quantidade.");
    }

    // Reduzir o estoque
    $novo_estoque = $produto['quantidade'] - $quantidade;
    $update_query = "UPDATE produto SET quantidade = ? WHERE id = ?";
    $stmt = $conexao->prepare($update_query);
    $stmt->bind_param("ii", $novo_estoque, $produto_id);
    $stmt->execute();

    
    // Registrar a venda no banco de dados
    // Inserir a venda na tabela
    $insert_venda = "INSERT INTO venda (data, total, status, formarecebimento, id_cliente) 
                        VALUES (NOW(), ?, 'Pendente', ?, ?)";
    $stmt = $conexao->prepare($insert_venda);
    $preco_total = $produto['preco'] * $quantidade;
    $stmt->bind_param("dsi", $preco_total, $metodo_pagamento, $id_cliente);
    $stmt->execute();
    
    //pegar o último id da venda cadastrada
    $sql_ultimo_id = "select id from venda order by id desc limit 1";
    $resultado = mysqli_query($conexao, $sql_ultimo_id);
    $linha = mysqli_fetch_array($resultado);
    $id_venda = $linha['id'];



    // Registrar item venda
    $produto_preco = $produto['preco'];
    $insert_item_venda = "INSERT INTO itemvenda (quantidade, precounitario,  id_produto, id_venda) 
                            VALUES ($quantidade, $produto_preco, $produto_id, $id_venda)";
    $stmt = $conexao->prepare($insert_item_venda);
    $stmt->execute();
}

echo "<script>alert('Compra concluida com sucesso!');
                        window.location.href = 'site.php';
                      </script>";

// Limpar o carrinho após finalizar a compra
unset($_SESSION['cart']);

// Fechar a conexão com o banco de dados
$conexao->close();

?>
