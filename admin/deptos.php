<?php
/**
 * CRUD de Departamentos / Setores (TB_DEPTO)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Processar exclusão
if ($action === 'delete' && $id > 0) {
    try {
        // Verifica se existem ramais vinculados
        $chk = $pdo->prepare("SELECT COUNT(*) FROM `TB_RAMAL` WHERE ID_DEPTO = ?");
        $chk->execute([$id]);
        $linkedRamais = $chk->fetchColumn();
        
        if ($linkedRamais > 0) {
            $error = "Não é possível excluir este departamento porque existem {$linkedRamais} ramais vinculados a ele.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM `TB_DEPTO` WHERE ID_DEPTO = ?");
            $stmt->execute([$id]);
            $successMsg = "Departamento excluído com sucesso.";
        }
    } catch (PDOException $e) {
        $error = "Erro ao excluir departamento: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário de Inclusão / Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $depto = trim($_POST['depto'] ?? '');
    $andar = trim($_POST['andar'] ?? '');
    $local = trim($_POST['local'] ?? '');
    
    if ($depto !== '') {
        if ($action === 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO `TB_DEPTO` (`DEPTO`, `ANDAR`, `LOCAL`) VALUES (?, ?, ?)");
                $stmt->execute([$depto, $andar, $local]);
                $successMsg = "Departamento cadastrado com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao cadastrar departamento: " . $e->getMessage();
            }
        } elseif ($action === 'edit' && $id > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE `TB_DEPTO` SET `DEPTO` = ?, `ANDAR` = ?, `LOCAL` = ? WHERE `ID_DEPTO` = ?");
                $stmt->execute([$depto, $andar, $local, $id]);
                $successMsg = "Departamento atualizado com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao atualizar departamento: " . $e->getMessage();
            }
        }
    } else {
        $error = "O nome do departamento é obrigatório.";
    }
}

// Carregar dados para Edição
$depto_data = ['DEPTO' => '', 'ANDAR' => '', 'LOCAL' => ''];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_DEPTO` WHERE ID_DEPTO = ?");
        $stmt->execute([$id]);
        $depto_data = $stmt->fetch();
        if (!$depto_data) {
            $error = "Departamento não encontrado.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$departamentos = [];
if ($action === 'list') {
    try {
        $departamentos = $pdo->query("SELECT * FROM `TB_DEPTO` ORDER BY DEPTO ASC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar lista de departamentos: " . $e->getMessage();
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
            <span class="crud-title">Lista de Departamentos / Setores</span>
            <a href="deptos.php?action=add" class="btn btn-primary">➕ Novo Departamento</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Departamento/Setor</th>
                        <th>Andar</th>
                        <th>Localização</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departamentos as $dep): ?>
                        <tr>
                            <td><?php echo $dep['ID_DEPTO']; ?></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($dep['DEPTO']); ?></td>
                            <td><?php echo htmlspecialchars($dep['ANDAR'] ?? 'Não informado'); ?></td>
                            <td>📍 <?php echo htmlspecialchars($dep['LOCAL'] ?? 'Não informado'); ?></td>
                            <td class="actions-cell">
                                <a href="deptos.php?action=edit&id=<?php echo $dep['ID_DEPTO']; ?>" class="btn-action edit" title="Editar">✏️</a>
                                <a href="deptos.php?action=delete&id=<?php echo $dep['ID_DEPTO']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('Deseja realmente excluir este departamento?')">🗑️</a>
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
            <?php echo $action === 'add' ? 'Cadastrar Novo Departamento' : 'Editar Departamento'; ?>
        </h2>
        
        <form action="deptos.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST">
            <div class="form-group">
                <label for="depto">Nome do Departamento/Setor</label>
                <input type="text" id="depto" name="depto" class="form-control" value="<?php echo htmlspecialchars($depto_data['DEPTO']); ?>" required placeholder="Ex: Coordenação de Atendimento">
            </div>
            
            <div class="form-group">
                <label for="andar">Andar/Sala</label>
                <input type="text" id="andar" name="andar" class="form-control" value="<?php echo htmlspecialchars($depto_data['ANDAR']); ?>" placeholder="Ex: 2º Andar - Sala 204">
            </div>
            
            <div class="form-group">
                <label for="local">Prédio/Localização</label>
                <input type="text" id="local" name="local" class="form-control" value="<?php echo htmlspecialchars($depto_data['LOCAL']); ?>" placeholder="Ex: Sede - Brasília">
            </div>
            
            <div class="form-actions">
                <a href="deptos.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
