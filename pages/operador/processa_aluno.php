<?php
session_start();
require_once '../../config/db.php';

// 1. Proteção: Verifica se quem está tentando cadastrar é mesmo o operador
if (!isset($_SESSION['usuario_papel']) || $_SESSION['usuario_papel'] !== 'operador') {
    die("Acesso negado.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $papel = 'aluno';

    try {
        $sql = "INSERT INTO usuarios (nome, email, senha, papel) VALUES (:nome, :email, :senha, :papel)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nome'  => $nome,
            'email' => $email,
            'senha' => $senha,
            'papel' => $papel
        ]);

        // 2. REDIRECIONAMENTO DE SUCESSO:
        // Se você não colocar o exit; após o header, o PHP pode continuar tentando processar coisas e dar erro.
        header("Location: cadastrar_aluno.php?sucesso=1");
        exit; 

    } catch (PDOException $e) {
        // Se der erro (ex: e-mail duplicado), ele para aqui e te avisa
        die("Erro ao salvar no banco: " . $e->getMessage());
    }
}