<?php
/**
 * CRUD de Aniversariantes (TB_ANIVERSARIANTES)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Exclusão de aniversariante
if ($action === 'delete' && $id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM `TB_ANIVERSARIANTES` WHERE ID_ANIVERSARIANTE = ?");
        $stmt->execute([$id]);
        $successMsg = "Aniversariante excluído com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir aniversariante: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário de Inclusão / Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $id_depto = intval($_POST['id_depto'] ?? 0);
    $dia_mes = trim($_POST['dia_mes'] ?? '');
    
    if ($nome !== '' && $id_depto > 0 && $dia_mes !== '') {
        // Validar formato de DIA_MES (ex: 15/07)
        if (!preg_match("/^[0-3][0-9]\/[0-1][0-9]$/", $dia_mes)) {
            $error = "O dia e mês de nascimento deve estar no formato DD/MM (ex: 28/07).";
        } else {
            if ($action === 'add') {
                try {
                    $stmt = $pdo->prepare("INSERT INTO `TB_ANIVERSARIANTES` (`NOME`, `ID_DEPTO`, `DIA_MES`) VALUES (?, ?, ?)");
                    $stmt->execute([$nome, $id_depto, $dia_mes]);
                    $successMsg = "Aniversariante cadastrado com sucesso.";
                    $action = 'list';
                } catch (PDOException $e) {
                    $error = "Erro ao cadastrar aniversariante: " . $e->getMessage();
                }
            } elseif ($action === 'edit' && $id > 0) {
                try {
                    $stmt = $pdo->prepare("UPDATE `TB_ANIVERSARIANTES` SET `NOME` = ?, `ID_DEPTO` = ?, `DIA_MES` = ? WHERE `ID_ANIVERSARIANTE` = ?");
                    $stmt->execute([$nome, $id_depto, $dia_mes, $id]);
                    $successMsg = "Aniversariante atualizado com sucesso.";
                    $action = 'list';
                } catch (PDOException $e) {
                    $error = "Erro ao atualizar aniversariante: " . $e->getMessage();
                }
            }
        }
    } else {
        $error = "Preencha todos os campos obrigatórios.";
    }
}

// Carregar Departamentos
$deptos = [];
try {
    $deptos = $pdo->query("SELECT ID_DEPTO, DEPTO FROM `TB_DEPTO` ORDER BY DEPTO ASC")->fetchAll();
} catch (PDOException $e) {
    $error = "Erro ao carregar departamentos: " . $e->getMessage();
}

// Carregar dados para Edição
$aniv_data = ['NOME' => '', 'ID_DEPTO' => 0, 'DIA_MES' => '', 'FOTO' => ''];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_ANIVERSARIANTES` WHERE ID_ANIVERSARIANTE = ?");
        $stmt->execute([$id]);
        $aniv_data = $stmt->fetch();
        if (!$aniv_data) {
            $error = "Aniversariante não encontrado.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$aniversariantes = [];
if ($action === 'list') {
    try {
        $aniversariantes = $pdo->query("SELECT a.*, d.DEPTO 
                                         FROM `TB_ANIVERSARIANTES` a 
                                         LEFT JOIN `TB_DEPTO` d ON a.ID_DEPTO = d.ID_DEPTO 
                                         ORDER BY SUBSTRING(a.DIA_MES, 4, 2) ASC, SUBSTRING(a.DIA_MES, 1, 2) ASC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar aniversariantes: " . $e->getMessage();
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
            <span class="crud-title">Lista de Aniversariantes Cadastrados</span>
            <a href="aniversariantes.php?action=add" class="btn btn-primary">➕ Cadastrar Aniversariante</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Departamento</th>
                        <th>Aniversário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aniversariantes as $a): ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($a['NOME']); ?></td>
                            <td><?php echo htmlspecialchars($a['DEPTO'] ?? 'Sem setor'); ?></td>
                            <td><strong style="color:var(--secondary); font-size: 15px;"><?php echo htmlspecialchars($a['DIA_MES']); ?></strong></td>
                            <td class="actions-cell">
                                <a href="aniversariantes.php?action=edit&id=<?php echo $a['ID_ANIVERSARIANTE']; ?>" class="btn-action edit" title="Editar">✏️</a>
                                <a href="aniversariantes.php?action=delete&id=<?php echo $a['ID_ANIVERSARIANTE']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('Deseja realmente excluir este colaborador aniversariante?')">🗑️</a>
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
            <?php echo $action === 'add' ? 'Cadastrar Novo Aniversariante' : 'Editar Aniversariante'; ?>
        </h2>
        
        <form action="aniversariantes.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST">
            
            <div class="form-group">
                <label for="nome">Nome Completo do Colaborador</label>
                <input type="text" id="nome" name="nome" class="form-control" value="<?php echo htmlspecialchars($aniv_data['NOME']); ?>" required placeholder="Ex: Fernanda Lima">
            </div>
            
            <div class="form-group">
                <label for="id_depto">Departamento/Setor</label>
                <select id="id_depto" name="id_depto" class="form-control" required>
                    <option value="">-- Selecione o Setor --</option>
                    <?php foreach ($deptos as $dep): ?>
                        <option value="<?php echo $dep['ID_DEPTO']; ?>" <?php echo $aniv_data['ID_DEPTO'] == $dep['ID_DEPTO'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dep['DEPTO']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="dia_mes">Data de Aniversário (Dia e Mês)</label>
                <input type="text" id="dia_mes" name="dia_mes" class="form-control" value="<?php echo htmlspecialchars($aniv_data['DIA_MES']); ?>" required placeholder="Formato: DD/MM (Ex: 28/07)">
                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">Use obrigatoriamente duas casas para o dia e duas para o mês (exemplo: 05/09 ou 12/12).</span>
            </div>
            
            <div class="form-actions">
                <a href="aniversariantes.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Aniversariante</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
