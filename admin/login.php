<?php
/**
 * Tela de Login e Logout do Painel Administrativo
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$error = '';

// Lógica de logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
    header('Location: login.php');
    exit;
}

// Redireciona se já logado
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Processa Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    if ($login !== '' && $senha !== '') {
        $result = login($pdo, $login, $senha);
        if ($result === true) {
            header('Location: index.php');
            exit;
        } else {
            $error = $result; // Mensagem de erro retornada pela função
        }
    } else {
        $error = "Preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Intranet Coren-DF</title>
    <!-- Import Outfit Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/intranet/assets/css/admin.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-header">
            <h1>Intranet Coren-DF</h1>
            <p>Área de Administração e Conteúdo</p>
        </div>
        <div class="login-content">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="login">Nome de Usuário</label>
                    <input type="text" id="login" name="login" class="form-control" placeholder="Ex: admin" required autofocus>
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="senha">Senha de Acesso</label>
                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Sua senha" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">
                    Entrar no Painel
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="/intranet/index.php" style="font-size: 13px; color: var(--text-muted); text-decoration: none;">
                    &larr; Voltar ao Portal Público
                </a>
            </div>
        </div>
    </div>
</body>
</html>
