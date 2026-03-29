<?php
session_start();

// SEGURANÇA: Se não houver sessão ou o papel não for operador, expulsa o usuário
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_papel'] !== 'operador') {
    header("Location: ../../index.php?erro=acesso_negado");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Operador</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container" style="padding: 50px;">
        <header>
            <h1>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h1>
            <p>Você está logado como <strong>Operador</strong>.</p>
        </header>

        <nav style="margin-top: 30px;">
            <ul style="list-style: none; display: flex; gap: 20px; justify-content: center;">
                <li><a href="cadastrar_aluno.php" class="btn-login" style="padding: 10px 20px;">Cadastrar Aluno</a></li>
                <!-- o caminho para cadastrar prof aqui!!!!!!!!! -->
                <li><a href="#" class="btn-login" style="padding: 10px 20px;">Cadastrar Professor</a></li>
                <li><a href="listar_alunos.php" class="btn-login">Ver Alunos Cadastrados</a></li>
                <li><a href="../../auth/logout.php" style="color: red;">Sair</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>