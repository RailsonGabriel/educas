<?php
session_start();
require_once '../../config/db.php';

if ($_SESSION['usuario_papel'] !== 'operador') { header("Location: ../../index.php"); exit; }

// 1. Verificar se o ID foi passado
if (!isset($_GET['id'])) {
    header("Location: listar_alunos.php");
    exit;
}

$id = $_GET['id'];

// 2. Buscar dados atuais do aluno
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND papel = 'aluno'");
$stmt->execute([$id]);
$aluno = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$aluno) {
    die("Aluno não encontrado.");
}

// 3. Processar a Atualização ou Exclusão
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['atualizar'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        
        $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
        $pdo->prepare($sql)->execute([$nome, $email, $id]);
        header("Location: listar_alunos.php?msg=atualizado");
        exit;
    } 
    
    if (isset($_POST['excluir'])) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $pdo->prepare($sql)->execute([$id]);
        header("Location: listar_alunos.php?msg=excluido");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="login-card" style="margin: 50px auto; max-width: 500px;">
        <h2>Editar Aluno</h2>
        <form method="POST">
            <div class="input-group">
                <label>Nome Completo</label>
                <input type="text" name="nome" value="<?php echo $aluno['nome']; ?>" required>
            </div>
            <div class="input-group">
                <label>E-mail</label>
                <input type="email" name="email" value="<?php echo $aluno['email']; ?>" required>
            </div>
            
            <button type="submit" name="atualizar" class="btn-login">Salvar Alterações</button>
            
            <button type="submit" name="excluir" class="btn-login" 
                    style="background: #dc3545; margin-top: 10px;" 
                    onclick="return confirm('Tem certeza que deseja excluir este aluno?')">
                Excluir Aluno
            </button>
        </form>
        <br>
        <a href="listar_alunos.php">Cancelar e Voltar</a>
    </div>
</body>
</html>