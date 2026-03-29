<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


require_once 'config/db.php';

// Dados do primeiro usuário
$nome  = "Administrador";
$email = "admin@escola.com";
$senha_pura = "123456"; // Esta é a senha que você vai digitar no login
$papel = "operador";

// Criptografando a senha (Segurança Máxima)
$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nome, email, senha, papel) VALUES (:nome, :email, :senha, :papel)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'nome'  => $nome,
        'email' => $email,
        'senha' => $senha_hash,
        'papel' => $papel
    ]);

    echo "<h2>Sucesso!</h2>";
    echo "Usuário Operador criado com as credenciais:<br>";
    echo "<b>E-mail:</b> $email <br>";
    echo "<b>Senha:</b> $senha_pura <br><br>";
    echo "<a href='index.php'>Ir para a Tela Inicial</a>";

} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "Erro: Este e-mail já está cadastrado.";
    } else {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>