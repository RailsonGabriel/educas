<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Acadêmico - Seleção de Perfil</title>
    <!-- Link para o CSS que criaremos abaixo -->
    <link rel="stylesheet" href="assets/css/style_index.css">
</head>
<body>

    <div class="main-wrapper">
        <header class="header">
            <h1>Sistema de Controle Acadêmico</h1>
            <p>Escolha seu perfil de acesso para continuar</p>
        </header>

        <section class="roles-container">
            <!-- Card Operador -->
            <div class="role-card" onclick="selecionarPerfil('operador')">
                <div class="icon-box color-operador">⚙️</div>
                <h3>Operador</h3>
                <p>Cadastros e configurações</p>
            </div>

            <!-- Card Professor -->
            <div class="role-card" onclick="selecionarPerfil('professor')">
                <div class="icon-box color-professor">👨‍🏫</div>
                <h3>Professor</h3>
                <p>Notas, faltas e aulas</p>
            </div>

            <!-- Card Aluno -->
            <div class="role-card" onclick="selecionarPerfil('aluno')">
                <div class="icon-box color-aluno">🎓</div>
                <h3>Aluno</h3>
                <p>Notas e frequências</p>
            </div>

            <!-- Card Gestor -->
            <div class="role-card" onclick="selecionarPerfil('gestor')">
                <div class="icon-box color-gestor">📊</div>
                <h3>Gestor</h3>
                <p>Relatórios e desempenho</p>
            </div>
        </section>

        <footer class="footer">
            <p>&copy; 2026 Sistema Escolar - Hospedado em InfinityFree</p>
        </footer>
    </div>

    <!-- Script para o redirecionamento -->
    <script src="assets/js/main.js"></script>
</body>
</html>