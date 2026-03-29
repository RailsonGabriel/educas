<?php
session_start();
// Proteção: Só operador entra aqui
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'operador') {
    header("Location: ../../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Novo Aluno</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

    <div class="login-wrapper" style="max-width: 500px;">
        <div class="login-card">
            <header>
                <h2>Novo Aluno</h2>
                <p>Preencha os dados para criar a conta do aluno</p>
            </header>

            <?php if(isset($_GET['sucesso'])): ?>
                <div class="alert-error" style="background: #d4edda; color: #155724;">Aluno cadastrado com sucesso!</div>
            <?php endif; ?>

            <form action="processa_aluno.php" method="POST">
                <div class="input-group">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" placeholder="Ex: João Silva" required>
                </div>

                <div class="input-group">
                    <label>E-mail (Login)</label>
                    <input type="email" name="email" placeholder="aluno@escola.com" required>
                </div>

                <div class="input-group">
                    <label>Senha Provisória</label>
                    <input type="password" name="senha" placeholder="******" required>
                </div>

                <button type="submit" class="btn-login">Finalizar Cadastro</button>
            </form>

            <div class="login-footer">
                <a href="dashboard.php">← Voltar ao Painel</a>
            </div>
        </div>
    </div>

</body>
</html>