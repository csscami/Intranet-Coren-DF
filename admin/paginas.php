<?php
/**
 * Editor de Conteúdo Dinâmico das Páginas (CMS)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Processar Formulário de Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'edit' && $id > 0) {
    $conteudo = trim($_POST['conteudo'] ?? '');
    
    if ($conteudo !== '') {
        try {
            $stmt = $pdo->prepare("UPDATE `TB_PAGINAS` SET `CONTEUDO` = ? WHERE `ID_PAGINA` = ?");
            $stmt->execute([$conteudo, $id]);
            $successMsg = "Conteúdo da página atualizado com sucesso.";
            $action = 'list';
        } catch (PDOException $e) {
            $error = "Erro ao atualizar conteúdo: " . $e->getMessage();
        }
    } else {
        $error = "O conteúdo não pode ficar em branco.";
    }
}

// Carregar dados para Edição
$page_data = ['TITULO' => '', 'CHAVE' => '', 'CONTEUDO' => ''];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_PAGINAS` WHERE `ID_PAGINA` = ?");
        $stmt->execute([$id]);
        $page_data = $stmt->fetch();
        if (!$page_data) {
            $error = "Página ou seção não encontrada.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$paginas = [];
if ($action === 'list') {
    try {
        $paginas = $pdo->query("SELECT * FROM `TB_PAGINAS` ORDER BY TITULO ASC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar listagem: " . $e->getMessage();
    }
}
?>

<div class="ramais-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size:24px; font-weight:800; color:var(--primary); margin-bottom:5px;">📄 Gerenciador de Páginas</h1>
        <p style="font-size:14px; color:var(--text-muted);">Edite o texto e as informações das páginas públicas da intranet.</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="background-color:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; padding:15px; border-radius:8px; margin-bottom:20px;">
        ⚠️ <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if (!empty($successMsg)): ?>
    <div class="alert alert-success" style="background-color:#d1fae5; color:#065f46; border:1px solid #a7f3d0; padding:15px; border-radius:8px; margin-bottom:20px;">
        ✅ <?php echo htmlspecialchars($successMsg); ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <div class="crud-card" style="background-color:#ffffff; border:1px solid var(--border); border-radius:var(--radius); overflow:hidden;">
        <div class="crud-header" style="padding:20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <span class="crud-title" style="font-size:16px; font-weight:700; color:var(--primary);">Páginas e Seções Editáveis</span>
        </div>
        <div class="crud-table-container">
            <table class="crud-table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background-color:#f8fafc; border-bottom:1px solid var(--border); text-align:left;">
                        <th style="padding:15px 20px;">Título da Seção / Página</th>
                        <th style="padding:15px 20px;">Identificador</th>
                        <th style="padding:15px 20px;">Visualização Prévia do Conteúdo</th>
                        <th style="padding:15px 20px;">Última Atualização</th>
                        <th style="padding:15px 20px; text-align:center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($paginas)): ?>
                        <?php foreach ($paginas as $pag): ?>
                            <tr style="border-bottom:1px solid var(--border);">
                                <td style="padding:15px 20px; font-weight: 600; color: var(--primary);"><?php echo htmlspecialchars($pag['TITULO']); ?></td>
                                <td style="padding:15px 20px; font-family: monospace; font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($pag['CHAVE']); ?></td>
                                <td style="padding:15px 20px; color:var(--text); font-size:13px; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    <?php echo htmlspecialchars(mb_strimwidth($pag['CONTEUDO'], 0, 80, '...')); ?>
                                </td>
                                <td style="padding:15px 20px; font-size:13px; color:var(--text-muted);">
                                    <?php echo date('d/m/Y H:i', strtotime($pag['DT_ATUALIZACAO'])); ?>
                                </td>
                                <td style="padding:15px 20px; text-align:center;">
                                    <a href="paginas.php?action=edit&id=<?php echo $pag['ID_PAGINA']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 13px; border-radius:6px; display:inline-flex; align-items:center; gap:5px; text-decoration:none; background-color:var(--secondary); color:#ffffff;">
                                        ✏️ Editar Conteúdo
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="padding:30px; text-align:center; color:var(--text-muted);">Nenhuma página cadastrada para edição.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'edit' && $id > 0): ?>
    <div class="form-card" style="background-color:#ffffff; border:1px solid var(--border); border-radius:var(--radius); padding:30px; max-width:800px; margin:0 auto;">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:10px;">
            Editar Conteúdo: <?php echo htmlspecialchars($page_data['TITULO']); ?>
        </h2>
        
        <form action="paginas.php?action=edit&id=<?php echo $id; ?>" method="POST">
            <div class="form-group" style="margin-bottom:20px;">
                <label style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Identificador Interno (Chave)</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($page_data['CHAVE']); ?>" disabled style="background-color:#f1f5f9; font-family:monospace; cursor:not-allowed; border:1px solid var(--border); width:100%; padding:10px; border-radius:6px;">
            </div>
            
            <div class="form-group" style="margin-bottom:20px;">
                <label for="conteudo" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Conteúdo da Seção/Página</label>
                <textarea id="conteudo" name="conteudo" class="form-control" rows="12" required style="width:100%; padding:15px; border:1px solid var(--border); border-radius:6px; font-family:inherit; font-size:14px; line-height:1.6; resize:vertical; outline:none;" placeholder="Digite o conteúdo aqui..."><?php echo htmlspecialchars($page_data['CONTEUDO']); ?></textarea>
                <span style="font-size:12px; color:var(--text-muted); margin-top:6px; display:block;">⚠️ Você pode digitar textos simples ou formatados. Lembre-se de manter os contatos e dados institucionais atualizados.</span>
            </div>
            
            <div class="form-actions" style="display:flex; gap:12px; justify-content:flex-end; border-top:1px solid var(--border); padding-top:20px; margin-top:20px;">
                <a href="paginas.php" class="btn btn-secondary" style="padding:10px 20px; border-radius:6px; border:1px solid var(--border); background-color:#ffffff; color:var(--text); text-decoration:none; font-weight:600; display:inline-block;">Cancelar</a>
                <button type="submit" class="btn btn-primary" style="padding:10px 20px; border-radius:6px; border:none; background-color:var(--secondary); color:#ffffff; font-weight:600; cursor:pointer;">Salvar Alterações</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
