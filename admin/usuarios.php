<?php
/**
 * CRUD de Usuários Operadores (TB_USUARIO)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Processar exclusão/toggle
if ($action === 'toggle' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT SITUACAO FROM `TB_USUARIO` WHERE ID_USUARIO = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        if ($current !== false) {
            $newStatus = $current == 1 ? 0 : 1;
            
            // Impede desativar o próprio usuário logado
            if ($id == $_SESSION['user_id'] && $newStatus == 0) {
                $error = "Você não pode desativar seu próprio usuário.";
            } else {
                $stmt = $pdo->prepare("UPDATE `TB_USUARIO` SET SITUACAO = ? WHERE ID_USUARIO = ?");
                $stmt->execute([$newStatus, $id]);
                $successMsg = "Situação do usuário alterada com sucesso.";
            }
        }
    } catch (PDOException $e) {
        $error = "Erro ao alterar situação: " . $e->getMessage();
    }
    $action = 'list'; // volta para a listagem
}

// Processar Formulário de Inclusão / Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $situacao = isset($_POST['situacao']) ? 1 : 0;
    
    if ($nome !== '' && $email !== '' && $login !== '') {
        if ($action === 'add') {
            if ($senha === '') {
                $error = "A senha é obrigatória para novos usuários.";
            } else {
                try {
                    // Verificar login existente
                    $chk = $pdo->prepare("SELECT COUNT(*) FROM `TB_USUARIO` WHERE `LOGIN` = ?");
                    $chk->execute([$login]);
                    if ($chk->fetchColumn() > 0) {
                        $error = "Este nome de usuário (login) já está sendo utilizado.";
                    } else {
                        $hash = password_hash($senha, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("INSERT INTO `TB_USUARIO` (`NOME`, `EMAIL`, `LOGIN`, `SENHA`, `SITUACAO`) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$nome, $email, $login, $hash, $situacao]);
                        $successMsg = "Usuário cadastrado com sucesso.";
                        $action = 'list';
                    }
                } catch (PDOException $e) {
                    $error = "Erro ao cadastrar: " . $e->getMessage();
                }
            }
        } elseif ($action === 'edit' && $id > 0) {
            try {
                // Verificar login existente (excluindo o atual)
                $chk = $pdo->prepare("SELECT COUNT(*) FROM `TB_USUARIO` WHERE `LOGIN` = ? AND `ID_USUARIO` != ?");
                $chk->execute([$login, $id]);
                if ($chk->fetchColumn() > 0) {
                    $error = "Este nome de usuário (login) já está sendo utilizado.";
                } else {
                    if ($senha !== '') {
                        $hash = password_hash($senha, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE `TB_USUARIO` SET `NOME` = ?, `EMAIL` = ?, `LOGIN` = ?, `SENHA` = ?, `SITUACAO` = ? WHERE `ID_USUARIO` = ?");
                        $params = [$nome, $email, $login, $hash, $situacao, $id];
                    } else {
                        $stmt = $pdo->prepare("UPDATE `TB_USUARIO` SET `NOME` = ?, `EMAIL` = ?, `LOGIN` = ?, `SITUACAO` = ? WHERE `ID_USUARIO` = ?");
                        $params = [$nome, $email, $login, $situacao, $id];
                    }
                    $stmt->execute($params);
                    
                    // Se for o próprio usuário logado editando, atualiza os dados da sessão
                    if ($id == $_SESSION['user_id']) {
                        $_SESSION['user_name'] = $nome;
                        $_SESSION['user_login'] = $login;
                        $_SESSION['user_email'] = $email;
                    }
                    
                    $successMsg = "Usuário atualizado com sucesso.";
                    $action = 'list';
                }
            } catch (PDOException $e) {
                $error = "Erro ao atualizar: " . $e->getMessage();
            }
        }
    } else {
        $error = "Preencha todos os campos obrigatórios.";
    }
}

// Carregar dados para Edição
$user_data = ['NOME' => '', 'EMAIL' => '', 'LOGIN' => '', 'SITUACAO' => 1];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_USUARIO` WHERE ID_USUARIO = ?");
        $stmt->execute([$id]);
        $user_data = $stmt->fetch();
        if (!$user_data) {
            $error = "Usuário não encontrado.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$usuarios = [];
if ($action === 'list') {
    try {
        $usuarios = $pdo->query("SELECT * FROM `TB_USUARIO` ORDER BY NOME ASC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar lista de usuários: " . $e->getMessage();
    }
}
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (!empty($successMsg)): ?>
    <div class="alert alert-success" style="background-color:#d1fae5; color:#065f46; border:1px solid #a7f3d0;">
        ✅ <?php echo htmlspecialchars($successMsg); ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <div class="crud-card">
        <div class="crud-header">
            <span class="crud-title">Lista de Usuários Operadores</span>
            <a href="usuarios.php?action=add" class="btn btn-primary">➕ Novo Usuário</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Login</th>
                        <th>Email</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usr): ?>
                        <tr>
                            <td><?php echo $usr['ID_USUARIO']; ?></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($usr['NOME']); ?></td>
                            <td><?php echo htmlspecialchars($usr['LOGIN']); ?></td>
                            <td><?php echo htmlspecialchars($usr['EMAIL']); ?></td>
                            <td>
                                <span class="badge <?php echo $usr['SITUACAO'] == 1 ? 'ativo' : 'inativo'; ?>">
                                    <?php echo $usr['SITUACAO'] == 1 ? 'Ativo' : 'Inativo'; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="usuarios.php?action=edit&id=<?php echo $usr['ID_USUARIO']; ?>" class="btn-action edit" title="Editar">✏️</a>
                                <a href="usuarios.php?action=toggle&id=<?php echo $usr['ID_USUARIO']; ?>" class="btn-action" title="Ativar/Desativar" onclick="return confirm('Deseja realmente alterar a situação deste usuário?')">🔄</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
    <div class="form-card">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:10px;">
            <?php echo $action === 'add' ? 'Cadastrar Novo Usuário' : 'Editar Usuário'; ?>
        </h2>
        
        <form action="usuarios.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST">
            <div class="form-group">
                <label for="nome">Nome Completo</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($user_data['NOME']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">E-mail Corporativo</label>
                <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['EMAIL']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="login">Nome de Usuário (Login)</label>
                <input type="text" id="login" name="login" class="form-control" value="<?php echo htmlspecialchars($user_data['LOGIN']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="senha">Senha de Acesso <?php echo $action === 'edit' ? '(Deixe em branco para manter a atual)' : ''; ?></label>
                <input type="password" id="senha" name="senha" class="form-control" <?php echo $action === 'add' ? 'required' : ''; ?>>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="situacao" name="situacao" <?php echo $user_data['SITUACAO'] == 1 ? 'checked' : ''; ?> style="width:16px; height:16px; cursor:pointer;">
                <label for="situacao" style="margin-bottom:0; cursor:pointer;">Usuário Ativo</label>
            </div>
            
            <div class="form-actions">
                <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
