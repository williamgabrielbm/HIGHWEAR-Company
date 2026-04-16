<?php
$conexao = mysqli_connect('127.0.0.1', 'root', '', 'highwear');

// Verificar se a conexão foi bem-sucedida
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}

if (isset($_POST['entrar'])) {
    // Pegar os dados do formulário
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $tipo = $_POST['tipo'];

    // Usar prepared statements para evitar SQL Injection
    $stmt = $conexao->prepare("SELECT * FROM cliente WHERE email = ? AND senha = ?");
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        // Realiza a autenticação
        $linha = $resultado->fetch_assoc(); // Pega o usuário
        session_start(); // Inicia a sessão PHP

        // Seta as variáveis de sessão
        $_SESSION['id'] = $linha['id'];
        $_SESSION['nome'] = $linha['nome'];
        $_SESSION['email'] = $linha['email'];
        $_SESSION['tipo'] = $linha['tipo'];

        // Verifique o valor de tipo na variável de sessão
        if ($_SESSION['tipo'] == 1) {
            header('Location: listarproduto.php');
            exit(); // Garante que o script pare aqui
        } else {
            header('Location: site.php');
            exit(); // Garante que o script pare aqui
        }
    } else {
        header('Location: login.php');
        exit(); // Garante que o script pare aqui
    }
}
?>
