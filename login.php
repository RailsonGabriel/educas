<?php
// Captura o papel da URL. Se não existir, volta para a index.
$role = isset($_GET['role']) ? $_GET['role'] : header("Location: index.php");

// Nomes amigáveis para exibir na tela
$nomes_papeis = [
    'operador'  => 'Operador do Sistema',
    'professor' => 'Portal do Professor',
    'aluno'     => 'Área do Aluno',
    'gestor'    => 'Painel de Gestão'
];

$titulo_atual = $nomes_papeis[$role] ?? 'Acesso';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo $titulo_atual; ?></title>
    <link rel="stylesheet" href="assets/css/style_login.css">
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <header>
                <h2><?php echo $titulo_atual; ?></h2>
                <p>Insira suas credenciais abaixo</p>
            </header>

            <!-- Exibe erro caso o login_process.php devolva um erro na URL -->
            <?php if(isset($_GET['erro'])): ?>
                <div class="alert-error">E-mail ou senha incorretos!</div>
            <?php endif; ?>

            <form action="auth/login_process.php" method="POST" id="loginForm">
                <!-- Campo oculto para enviar o papel ao PHP sem o usuário ver -->
                <input type="hidden" name="papel" value="<?php echo $role; ?>">

                <div class="input-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>

                <div class="input-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="********" required>
                </div>

                <button type="submit" class="btn-login">Entrar no Sistema</button>
            </form>

            <div class="login-footer">
                <a href="index.php">← Voltar e alterar perfil</a>
            </div>
        </div>
    </div>

</body>
</html>