<?php
// Dados do InfinityFree (Substitua pelos seus dados reais do painel)
$host = 'localhost'; // Ex: sql302.epizy.com
$db   = 'educas_db';     // Nome do banco criado no painel
$user = 'root';             // Usuário do banco
$pass = '';      // Sua senha da conta

try {
    // Usamos PDO por ser mais seguro contra SQL Injection
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // Configura o PDO para lançar exceções em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Em produção (InfinityFree), o ideal é não mostrar o erro detalhado, 
    // mas para desenvolver, vamos deixar assim:
    die("Erro na conexão: " . $e->getMessage());
}
?>