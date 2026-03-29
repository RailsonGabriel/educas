<?php
session_start();
require_once '../../config/db.php';

// Segurança: Apenas operador acessa
if (!isset($_SESSION['usuario_papel']) || $_SESSION['usuario_papel'] !== 'operador') {
    header("Location: ../../index.php");
    exit;
}

// 1. Buscar todos os usuários que são 'aluno'
try {
    $sql = "SELECT id, nome, email FROM usuarios WHERE papel = 'aluno' ORDER BY nome ASC";
    $stmt = $pdo->query($sql);
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar alunos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Listagem de Alunos</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Estilo rápido para a tabela */
        .tabela-alunos { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        .tabela-alunos th, .tabela-alunos td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .tabela-alunos th { background-color: #007bff; color: white; }
        .tabela-alunos tr:nth-child(even) { background-color: #f2f2f2; }
        .btn-voltar { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <div class="container" style="padding: 40px;">
        <a href="dashboard.php" class="btn-voltar">← Voltar ao Painel</a>
        
        <header>
            <h2>Alunos Cadastrados</h2>
            <p>Total de alunos: <?php echo count($alunos); ?></p>
        </header>

        <table class="tabela-alunos">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($alunos) > 0): ?>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?php echo $aluno['id']; ?></td>
                            <td><?php echo $aluno['nome']; ?></td>
                            <td><?php echo $aluno['email']; ?></td>
                            <td>
                                <!-- Futuramente você pode colocar botões de Editar ou Excluir aqui -->
                                <a href="editar_aluno.php?id=<?php echo $aluno['id']; ?>" class="btn-editar">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">Nenhum aluno cadastrado ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>