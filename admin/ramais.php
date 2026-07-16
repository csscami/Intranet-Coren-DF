<?php
/**
 * CRUD de Ramais Telefônicos (TB_RAMAL)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Processar exclusão/toggle
if ($action === 'toggle' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT SITUACAO FROM `TB_RAMAL` WHERE ID_RAMAL = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        if ($current !== false) {
            $newStatus = $current == 1 ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE `TB_RAMAL` SET SITUACAO = ? WHERE ID_RAMAL = ?");
            $stmt->execute([$newStatus, $id]);
            $successMsg = "Situação do ramal alterada com sucesso.";
        }
    } catch (PDOException $e) {
        $error = "Erro ao alterar situação: " . $e->getMessage();
    }
    $action = 'list';
}

if ($action === 'delete' && $id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM `TB_RAMAL` WHERE ID_RAMAL = ?");
        $stmt->execute([$id]);
        $successMsg = "Ramal excluído com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir ramal: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $ramal_num = trim($_POST['ramal'] ?? '');
    $id_depto = intval($_POST['id_depto'] ?? 0);
    $situacao = isset($_POST['situacao']) ? 1 : 0;
    $id_usuario_logado = $_SESSION['user_id'];
    
    if ($nome !== '' && $ramal_num !== '' && $id_depto > 0) {
        if ($action === 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO `TB_RAMAL` (`NOME`, `RAMAL`, `ID_DEPTO`, `SITUACAO`, `ID_USUARIO`) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nome, $ramal_num, $id_depto, $situacao, $id_usuario_logado]);
                $successMsg = "Ramal cadastrado com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao cadastrar ramal: " . $e->getMessage();
            }
        } elseif ($action === 'edit' && $id > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE `TB_RAMAL` SET `NOME` = ?, `RAMAL` = ?, `ID_DEPTO` = ?, `SITUACAO` = ?, `ID_USUARIO` = ? WHERE `ID_RAMAL` = ?");
                $stmt->execute([$nome, $ramal_num, $id_depto, $situacao, $id_usuario_logado, $id]);
                $successMsg = "Ramal atualizado com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao atualizar ramal: " . $e->getMessage();
            }
        }
    } else {
        $error = "Preencha todos os campos obrigatórios.";
    }
}

// Carregar Departamentos para o Dropdown
$deptos = [];
try {
    $deptos = $pdo->query("SELECT ID_DEPTO, DEPTO FROM `TB_DEPTO` ORDER BY DEPTO ASC")->fetchAll();
} catch (PDOException $e) {
    $error = "Erro ao carregar departamentos: " . $e->getMessage();
}

// Carregar dados para Edição
$ramal_data = ['NOME' => '', 'RAMAL' => '', 'ID_DEPTO' => 0, 'SITUACAO' => 1];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_RAMAL` WHERE ID_RAMAL = ?");
        $stmt->execute([$id]);
        $ramal_data = $stmt->fetch();
        if (!$ramal_data) {
            $error = "Ramal não encontrado.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$ramais = [];
if ($action === 'list') {
    try {
        $ramais = $pdo->query("SELECT r.*, d.DEPTO, u.NOME as OPERADOR 
                               FROM `TB_RAMAL` r 
                               LEFT JOIN `TB_DEPTO` d ON r.ID_DEPTO = d.ID_DEPTO 
                               LEFT JOIN `TB_USUARIO` u ON r.ID_USUARIO = u.ID_USUARIO 
                               ORDER BY r.NOME ASC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar lista de ramais: " . $e->getMessage();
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
            <span class="crud-title">Lista de Ramais Telefônicos</span>
            <a href="ramais.php?action=add" class="btn btn-primary">➕ Adicionar Ramal</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Ramal</th>
                        <th>Departamento</th>
                        <th>Cadastrado por</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ramais as $ram): ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($ram['NOME']); ?></td>
                            <td><strong style="color:var(--secondary);"><?php echo htmlspecialchars($ram['RAMAL']); ?></strong></td>
                            <td><?php echo htmlspecialchars($ram['DEPTO'] ?? 'Sem departamento'); ?></td>
                            <td><?php echo htmlspecialchars($ram['OPERADOR'] ?? 'Sistema'); ?></td>
                            <td>
                                <span class="badge <?php echo $ram['SITUACAO'] == 1 ? 'ativo' : 'inativo'; ?>">
                                    <?php echo $ram['SITUACAO'] == 1 ? 'Ativo' : 'Inativo'; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="ramais.php?action=edit&id=<?php echo $ram['ID_RAMAL']; ?>" class="btn-action edit" title="Editar">✏️</a>
                                <a href="ramais.php?action=toggle&id=<?php echo $ram['ID_RAMAL']; ?>" class="btn-action" title="Ativar/Desativar" onclick="return confirm('Deseja realmente alterar a situação deste ramal?')">🔄</a>
                                <a href="ramais.php?action=delete&id=<?php echo $ram['ID_RAMAL']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('Deseja realmente excluir este ramal?')">🗑️</a>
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
            <?php echo $action === 'add' ? 'Adicionar Novo Ramal' : 'Editar Ramal'; ?>
        </h2>
        
        <form action="ramais.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST">
            <div class="form-group">
                <label for="nome">Nome do Contato/Colaborador/Mesa</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($ramal_data['NOME']); ?>" required placeholder="Ex: João da Silva ou Recepção Principal">
            </div>
            
            <div class="form-group">
                <label for="ramal">Número do Ramal</label>
                <input type="text" id="ramal" name="ramal" class="form-control" value="<?php echo htmlspecialchars($ramal_data['RAMAL']); ?>" required placeholder="Ex: 1020">
            </div>
            
            <div class="form-group">
                <label for="id_depto">Departamento/Setor</label>
                <select id="id_depto" name="id_depto" class="form-control" required>
                    <option value="">-- Selecione o Setor --</option>
                    <?php foreach ($deptos as $dep): ?>
                        <option value="<?php echo $dep['ID_DEPTO']; ?>" <?php echo $ramal_data['ID_DEPTO'] == $dep['ID_DEPTO'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dep['DEPTO']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="situacao" name="situacao" <?php echo $ramal_data['SITUACAO'] == 1 ? 'checked' : ''; ?> style="width:16px; height:16px; cursor:pointer;">
                <label for="situacao" style="margin-bottom:0; cursor:pointer;">Ramal Ativo (Exibir na lista pública)</label>
            </div>
            
            <div class="form-actions">
                <a href="ramais.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
