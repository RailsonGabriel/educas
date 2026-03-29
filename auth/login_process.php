<?php
session_start(); // Inicia a sessão para lembrar quem logou
require_once '../config/db.php'; // Puxa a conexão

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];
    $papel_escolhido = $_POST['papel'];

    // 1. Busca o usuário pelo e-mail e verifica se o papel coincide
    $sql = "SELECT * FROM usuarios WHERE email = :email AND papel = :papel";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email, 'papel' => $papel_escolhido]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verifica se o usuário foi encontrado e se a senha está correta
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        
        // Login com sucesso! Guardamos os dados na Sessão
        $_SESSION['usuario_id']    = $usuario['id'];
        $_SESSION['usuario_nome']  = $usuario['nome'];
        $_SESSION['usuario_papel'] = $usuario['papel'];

        // 3. Redireciona para a pasta correta baseada no papel
        // Ex: pages/aluno/dashboard.php
        header("Location: ../pages/" . $usuario['papel'] . "/dashboard.php");
        exit;

    } else {
        // Falhou! Manda de volta para a tela de login com erro na URL
        header("Location: ../login.php?role=$papel_escolhido&erro=1");
        exit;
    }
} else {
    // Se tentarem acessar este arquivo direto, manda para a index
    header("Location: ../index.php");
    exit;
}