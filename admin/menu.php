<?php
/**
 * CRUD do Gerenciador de Abas/Menus (TB_MENU)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Excluir Aba/Menu
if ($action === 'delete' && $id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM `TB_MENU` WHERE `ID_MENU` = ?");
        $stmt->execute([$id]);
        $successMsg = "Menu/Aba excluído com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir menu/aba: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário de Inserção / Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $ordem = intval($_POST['ordem'] ?? 0);
    $id_pai = $_POST['id_pai'] !== '' ? intval($_POST['id_pai']) : null;
    $target = trim($_POST['target'] ?? '_self');
    
    // Processamento de Upload de Anexo
    if (isset($_FILES['anexo']) && $_FILES['anexo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['anexo']['tmp_name'];
        $fileName = $_FILES['anexo']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Sanitizar nome do arquivo
        $newFileName = time() . '_' . preg_replace("/[^a-zA-Z0-9_\-\.]/", "", $fileName);

        // Diretório de upload
        $uploadFileDir = __DIR__ . '/../uploads/documentos/';
        if (!is_dir($uploadFileDir)) {
            mkdir($uploadFileDir, 0777, true);
        }
        
        $dest_path = $uploadFileDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $link = '/intranet/uploads/documentos/' . $newFileName;
        } else {
            $error = "Houve um erro ao mover o arquivo para o diretório de uploads.";
        }
    }
    
    // Tratamento de link vazio
    if ($link === '') {
        $link = null;
    }
    
    if ($titulo !== '') {
        if ($action === 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO `TB_MENU` (`TITULO`, `LINK`, `ORDEM`, `ID_PAI`, `TARGET`) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$titulo, $link, $ordem, $id_pai, $target]);
                $successMsg = "Menu/Aba cadastrado com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao cadastrar menu/aba: " . $e->getMessage();
            }
        } elseif ($action === 'edit' && $id > 0) {
            try {
                // Prevenir que um item seja pai de si mesmo
                if ($id_pai == $id) {
                    $error = "Um item de menu não pode ser submenu de si mesmo.";
                } else {
                    $stmt = $pdo->prepare("UPDATE `TB_MENU` SET `TITULO` = ?, `LINK` = ?, `ORDEM` = ?, `ID_PAI` = ?, `TARGET` = ? WHERE `ID_MENU` = ?");
                    $stmt->execute([$titulo, $link, $ordem, $id_pai, $target, $id]);
                    $successMsg = "Menu/Aba atualizado com sucesso.";
                    $action = 'list';
                }
            } catch (PDOException $e) {
                $error = "Erro ao atualizar menu/aba: " . $e->getMessage();
            }
        }
    } else {
        $error = "Preencha o campo de título.";
    }
}

// Carregar Pais possíveis (Nível 0 e Nível 1)
$parentMenus = [];
try {
    $parentsOnly = $pdo->query("SELECT * FROM `TB_MENU` WHERE `ID_PAI` IS NULL ORDER BY `ORDEM` ASC")->fetchAll();
    foreach ($parentsOnly as $p) {
        $parentMenus[] = [
            'ID_MENU' => $p['ID_MENU'],
            'TITULO' => $p['TITULO']
        ];
        
        $stmtC = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_PAI` = ? ORDER BY `ORDEM` ASC");
        $stmtC->execute([$p['ID_MENU']]);
        $childs = $stmtC->fetchAll();
        foreach ($childs as $c) {
            $parentMenus[] = [
                'ID_MENU' => $c['ID_MENU'],
                'TITULO' => '└─ ' . $c['TITULO']
            ];
        }
    }
} catch (PDOException $e) {
    $error = "Erro ao carregar menus superiores: " . $e->getMessage();
}

// Carregar dados para Edição
$menu_data = ['TITULO' => '', 'LINK' => '', 'ORDEM' => 0, 'ID_PAI' => null, 'TARGET' => '_self'];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_MENU` = ?");
        $stmt->execute([$id]);
        $menu_data = $stmt->fetch();
        if (!$menu_data) {
            $error = "Item de menu não encontrado.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem Estruturada (Até 3 Níveis)
$menus = [];
if ($action === 'list') {
    try {
        $parents = $pdo->query("SELECT * FROM `TB_MENU` WHERE `ID_PAI` IS NULL ORDER BY `ORDEM` ASC")->fetchAll();
        foreach ($parents as $p) {
            $menus[] = [
                'data' => $p,
                'level' => 0
            ];
            
            $stmtC = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_PAI` = ? ORDER BY `ORDEM` ASC");
            $stmtC->execute([$p['ID_MENU']]);
            $children = $stmtC->fetchAll();
            foreach ($children as $c) {
                $menus[] = [
                    'data' => $c,
                    'level' => 1
                ];
                
                $stmtG = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_PAI` = ? ORDER BY `ORDEM` ASC");
                $stmtG->execute([$c['ID_MENU']]);
                $grandchildren = $stmtG->fetchAll();
                foreach ($grandchildren as $g) {
                    $menus[] = [
                        'data' => $g,
                        'level' => 2
                    ];
                }
            }
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar listagem: " . $e->getMessage();
    }
}
?>

<div class="ramais-header" style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="font-size:24px; font-weight:800; color:var(--primary); margin-bottom:5px;">🗂️ Gerenciador de Abas (Menus)</h1>
        <p style="font-size:14px; color:var(--text-muted);">Crie, edite ou remova abas e submenus do cabeçalho do portal.</p>
    </div>
    <?php if ($action === 'list'): ?>
        <a href="menu.php?action=add" class="btn btn-primary" style="background-color:var(--secondary); color:#ffffff; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:5px;">
            ➕ Nova Aba/Submenu
        </a>
    <?php endif; ?>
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
        <div class="crud-table-container">
            <table class="crud-table" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background-color:#f8fafc; border-bottom:1px solid var(--border); text-align:left;">
                        <th style="padding:15px 20px;">Estrutura do Menu / Aba</th>
                        <th style="padding:15px 20px;">Link de Redirecionamento</th>
                        <th style="padding:15px 20px; text-align:center;">Ordem</th>
                        <th style="padding:15px 20px; text-align:center;">Abrir em</th>
                        <th style="padding:15px 20px; text-align:center;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($menus)): ?>
                        <?php foreach ($menus as $m): 
                            $lvl = $m['level'];
                            $data = $m['data'];
                            
                            if ($lvl === 0) {
                                $rowBg = 'background-color:#ffffff;';
                                $titlePrefix = '📁 <strong>';
                                $titleSuffix = '</strong>';
                            } elseif ($lvl === 1) {
                                $rowBg = 'background-color:#f8fafc;';
                                $titlePrefix = '└─ 📁 <strong>';
                                $titleSuffix = '</strong>';
                            } else {
                                $rowBg = 'background-color:#f1f5f9;';
                                $titlePrefix = '&nbsp;&nbsp;&nbsp;&nbsp;└─ 📄 ';
                                $titleSuffix = '';
                            }
                        ?>
                            <tr style="border-bottom:1px solid var(--border); <?php echo $rowBg; ?>">
                                <td style="padding:15px 20px; padding-left: <?php echo ($lvl * 30) + 20; ?>px; color: var(--primary);">
                                    <?php echo $titlePrefix . htmlspecialchars($data['TITULO']) . $titleSuffix; ?>
                                </td>
                                <td style="padding:15px 20px; font-family: monospace; font-size:13px; color:var(--text-muted);">
                                    <?php echo $data['LINK'] !== null ? htmlspecialchars($data['LINK']) : '<span style="color:#d97706; font-style:italic;">Submenu Dropdown (Sem Link)</span>'; ?>
                                </td>
                                <td style="padding:15px 20px; text-align:center; font-weight:600; color:var(--text);"><?php echo $data['ORDEM']; ?></td>
                                <td style="padding:15px 20px; text-align:center; font-size:12px;">
                                    <?php echo $data['TARGET'] === '_blank' ? '<span style="background-color:#e0f2fe; color:#0369a1; padding:4px 8px; border-radius:4px; font-weight:600;">Nova Guia</span>' : '<span style="color:var(--text-muted);">Mesma Aba</span>'; ?>
                                </td>
                                <td style="padding:15px 20px; text-align:center;">
                                    <a href="menu.php?action=edit&id=<?php echo $data['ID_MENU']; ?>" style="text-decoration:none; padding:5px 8px; border-radius:4px; background-color:#e2e8f0; color:var(--primary); font-size:12px; margin-right:5px;" title="Editar">✏️ Editar</a>
                                    <a href="menu.php?action=delete&id=<?php echo $data['ID_MENU']; ?>" style="text-decoration:none; padding:5px 8px; border-radius:4px; background-color:#fee2e2; color:#b91c1c; font-size:12px;" title="Excluir" onclick="return confirm('Deseja realmente excluir esta aba/submenu? Filhos associados também serão removidos.')">🗑️ Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="padding:30px; text-align:center; color:var(--text-muted);">Nenhum menu/aba cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'): ?>
    <div class="form-card" style="background-color:#ffffff; border:1px solid var(--border); border-radius:var(--radius); padding:30px; max-width:650px; margin:0 auto;">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:10px;">
            <?php echo $action === 'add' ? 'Adicionar Nova Aba ou Submenu' : 'Editar Aba/Submenu'; ?>
        </h2>
        
        <form action="menu.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group" style="margin-bottom:20px;">
                <label for="titulo" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Título da Aba / Link</label>
                <input type="text" id="titulo" name="titulo" class="form-control" value="<?php echo htmlspecialchars($menu_data['TITULO']); ?>" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px;" placeholder="Ex: Informações ou 🏛️ Plenário">
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label for="id_pai" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Menu Superior (Associação PAI)</label>
                <select id="id_pai" name="id_pai" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px;">
                    <option value="">-- NENHUM (Aba Principal no Cabeçalho) --</option>
                    <?php foreach ($parentMenus as $pm): ?>
                        <option value="<?php echo $pm['ID_MENU']; ?>" <?php echo $menu_data['ID_PAI'] == $pm['ID_MENU'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($pm['TITULO']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">Escolha um menu superior caso queira que este item seja um submenu secundário (dropdown).</span>
            </div>
            
            <div class="form-group" style="margin-bottom:20px;">
                <label for="link" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Link / URL de Redirecionamento</label>
                <input type="text" id="link" name="link" class="form-control" value="<?php echo htmlspecialchars($menu_data['LINK'] ?? ''); ?>" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px;" placeholder="Ex: /intranet/plenario.php ou https://sei.confe.org.br/">
                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">⚠️ Deixe em branco caso esta seja uma aba principal que serve apenas como contêiner de submenus.</span>
            </div>

            <div class="form-group" style="margin-bottom:20px; border: 1px dashed var(--border); padding: 15px; border-radius: 8px; background-color: #f8fafc;">
                <label for="anexo" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Ou Enviar Anexo (Documento / PDF)</label>
                <input type="file" id="anexo" name="anexo" class="form-control" style="width:100%; padding:5px; border:none; background:none;">
                <span style="font-size:11px; color:var(--text-muted); margin-top:6px; display:block;">Ao selecionar um arquivo, ele será enviado para o servidor e o link deste menu será configurado automaticamente para abrir o anexo.</span>
                <?php if (!empty($menu_data['LINK']) && strpos($menu_data['LINK'], '/uploads/documentos/') !== false): ?>
                    <span style="font-size:12px; color:var(--secondary); font-weight:600; margin-top:8px; display:block;">
                        📎 Anexo atual: <a href="<?php echo htmlspecialchars($menu_data['LINK']); ?>" target="_blank" style="color:var(--secondary); text-decoration:underline;"><?php echo basename($menu_data['LINK']); ?></a>
                    </span>
                <?php endif; ?>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="ordem" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Ordem de Exibição</label>
                    <input type="number" id="ordem" name="ordem" class="form-control" value="<?php echo intval($menu_data['ORDEM']); ?>" required style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px;" min="0">
                </div>
                
                <div class="form-group">
                    <label for="target" style="font-weight:600; display:block; margin-bottom:8px; color:var(--primary);">Abrir Página em</label>
                    <select id="target" name="target" class="form-control" style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px;" required>
                        <option value="_self" <?php echo $menu_data['TARGET'] === '_self' ? 'selected' : ''; ?>>Mesma Aba (_self)</option>
                        <option value="_blank" <?php echo $menu_data['TARGET'] === '_blank' ? 'selected' : ''; ?>>Nova Guia (_blank)</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions" style="display:flex; gap:12px; justify-content:flex-end; border-top:1px solid var(--border); padding-top:20px; margin-top:20px;">
                <a href="menu.php" class="btn btn-secondary" style="padding:10px 20px; border-radius:6px; border:1px solid var(--border); background-color:#ffffff; color:var(--text); text-decoration:none; font-weight:600; display:inline-block;">Cancelar</a>
                <button type="submit" class="btn btn-primary" style="padding:10px 20px; border-radius:6px; border:none; background-color:var(--secondary); color:#ffffff; font-weight:600; cursor:pointer;">Salvar Alterações</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
