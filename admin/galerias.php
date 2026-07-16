<?php
/**
 * CRUD de Galerias de Fotos (Tb_galeria & TB_FOTOS)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Exclusão de Galeria (com fotos físicas e lógicas)
if ($action === 'delete' && $id > 0) {
    try {
        // Buscar todas as fotos desta galeria para apagar os arquivos físicos
        $stmt = $pdo->prepare("SELECT FOTO FROM `TB_FOTOS` WHERE ID_GALERIA = ?");
        $stmt->execute([$id]);
        $fotos = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($fotos as $f) {
            $path = __DIR__ . '/../uploads/galerias/' . $f;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        
        // Deletar a galeria (cascade deleta as chaves estrangeiras de TB_FOTOS no MySQL)
        $stmt = $pdo->prepare("DELETE FROM `Tb_galeria` WHERE ID_GALERIA = ?");
        $stmt->execute([$id]);
        
        $successMsg = "Galeria e suas fotos excluídas com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir galeria: " . $e->getMessage();
    }
    $action = 'list';
}

// Alterar situação (toggle)
if ($action === 'toggle' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT SITUACAO FROM `Tb_galeria` WHERE ID_GALERIA = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        if ($current !== false) {
            $newStatus = $current == 1 ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE `Tb_galeria` SET SITUACAO = ? WHERE ID_GALERIA = ?");
            $stmt->execute([$newStatus, $id]);
            $successMsg = "Situação da galeria alterada com sucesso.";
        }
    } catch (PDOException $e) {
        $error = "Erro ao alterar situação: " . $e->getMessage();
    }
    $action = 'list';
}

// Exclusão de foto específica dentro do gerenciador de fotos
if ($action === 'delete_photo') {
    $photo_id = isset($_GET['photo_id']) ? intval($_GET['photo_id']) : 0;
    if ($photo_id > 0) {
        try {
            $stmt = $pdo->prepare("SELECT FOTO, ID_GALERIA FROM `TB_FOTOS` WHERE ID_FOTO = ?");
            $stmt->execute([$photo_id]);
            $pData = $stmt->fetch();
            
            if ($pData) {
                $path = __DIR__ . '/../uploads/galerias/' . $pData['FOTO'];
                if (file_exists($path)) {
                    unlink($path);
                }
                
                $stmt = $pdo->prepare("DELETE FROM `TB_FOTOS` WHERE ID_FOTO = ?");
                $stmt->execute([$photo_id]);
                $successMsg = "Foto excluída com sucesso.";
                
                // Redireciona de volta para gerenciar as fotos do mesmo álbum
                $id = $pData['ID_GALERIA'];
                $action = 'photos';
            }
        } catch (PDOException $e) {
            $error = "Erro ao excluir foto: " . $e->getMessage();
            $action = 'list';
        }
    }
}

// Processar Formulário de Inclusão/Edição da Galeria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($action === 'add' || $action === 'edit')) {
    $nome_galeria = trim($_POST['nome_galeria'] ?? '');
    $situacao = isset($_POST['situacao']) ? 1 : 0;
    $id_usuario_logado = $_SESSION['user_id'];
    
    if ($nome_galeria !== '') {
        if ($action === 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO `Tb_galeria` (`NOME_GALERIA`, `SITUACAO`, `ID_USUARIO`) VALUES (?, ?, ?)");
                $stmt->execute([$nome_galeria, $situacao, $id_usuario_logado]);
                $successMsg = "Galeria criada com sucesso! Agora você pode adicionar fotos a ela.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao criar galeria: " . $e->getMessage();
            }
        } elseif ($action === 'edit' && $id > 0) {
            try {
                $stmt = $pdo->prepare("UPDATE `Tb_galeria` SET `NOME_GALERIA` = ?, `SITUACAO` = ?, `ID_USUARIO` = ? WHERE `ID_GALERIA` = ?");
                $stmt->execute([$nome_galeria, $situacao, $id_usuario_logado, $id]);
                $successMsg = "Galeria atualizada com sucesso.";
                $action = 'list';
            } catch (PDOException $e) {
                $error = "Erro ao atualizar galeria: " . $e->getMessage();
            }
        }
    } else {
        $error = "O nome da galeria é obrigatório.";
    }
}

// Processar upload de fotos adicionais
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'photos' && $id > 0) {
    if (isset($_FILES['fotos_upload'])) {
        $totalUploaded = 0;
        $files = $_FILES['fotos_upload'];
        $uploadFileDir = __DIR__ . '/../uploads/galerias/';
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $fileTmpPath = $files['tmp_name'][$i];
                $fileName = $files['name'][$i];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = time() . '_' . md5(uniqid() . $i) . '.' . $fileExtension;
                    $dest_path = $uploadFileDir . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        try {
                            $stmt = $pdo->prepare("INSERT INTO `TB_FOTOS` (`ID_GALERIA`, `FOTO`) VALUES (?, ?)");
                            $stmt->execute([$id, $newFileName]);
                            $totalUploaded++;
                        } catch (PDOException $e) {
                            $error = "Erro ao registrar foto no banco: " . $e->getMessage();
                        }
                    }
                }
            }
        }
        if ($totalUploaded > 0) {
            $successMsg = "{$totalUploaded} fotos enviadas com sucesso para a galeria.";
        }
    }
}

// Carregar Dados da Galeria para Formulário ou Gerenciador de Fotos
$gal_data = ['NOME_GALERIA' => '', 'SITUACAO' => 1];
$albumFotos = [];

if (($action === 'edit' || $action === 'photos') && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `Tb_galeria` WHERE ID_GALERIA = ?");
        $stmt->execute([$id]);
        $gal_data = $stmt->fetch();
        if (!$gal_data) {
            $error = "Galeria não encontrada.";
            $action = 'list';
        }
        
        // Se for o gerenciador de fotos, buscar as fotos já anexadas
        if ($action === 'photos') {
            $stmt = $pdo->prepare("SELECT * FROM `TB_FOTOS` WHERE ID_GALERIA = ? ORDER BY ID_FOTO DESC");
            $stmt->execute([$id]);
            $albumFotos = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $error = "Erro ao buscar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$galerias = [];
if ($action === 'list') {
    try {
        $galerias = $pdo->query("SELECT g.*, u.NOME as OPERADOR,
                                 (SELECT COUNT(*) FROM `TB_FOTOS` f WHERE f.ID_GALERIA = g.ID_GALERIA) as total_fotos
                                 FROM `Tb_galeria` g 
                                 LEFT JOIN `TB_USUARIO` u ON g.ID_USUARIO = u.ID_USUARIO 
                                 ORDER BY g.DATA_HORA DESC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar galerias: " . $e->getMessage();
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
            <span class="crud-title">Lista de Galerias de Fotos</span>
            <a href="galerias.php?action=add" class="btn btn-primary">➕ Criar Galeria</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Nome da Galeria</th>
                        <th>Fotos Cadastradas</th>
                        <th>Criado por</th>
                        <th>Data de Criação</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($galerias as $g): ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($g['NOME_GALERIA']); ?></td>
                            <td><strong style="color:var(--secondary); font-size: 14px;">📸 <?php echo $g['total_fotos']; ?> fotos</strong></td>
                            <td><?php echo htmlspecialchars($g['OPERADOR'] ?? 'Sistema'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($g['DATA_HORA'])); ?></td>
                            <td>
                                <span class="badge <?php echo $g['SITUACAO'] == 1 ? 'ativo' : 'inativo'; ?>">
                                    <?php echo $g['SITUACAO'] == 1 ? 'Ativa' : 'Inativa'; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="galerias.php?action=photos&id=<?php echo $g['ID_GALERIA']; ?>" class="btn-action" title="Gerenciar Fotos" style="background-color:rgba(13, 148, 136, 0.1); color:var(--secondary); width:80px; font-size:12px;">🖼️ Fotos</a>
                                <a href="galerias.php?action=edit&id=<?php echo $g['ID_GALERIA']; ?>" class="btn-action edit" title="Editar Nome">✏️</a>
                                <a href="galerias.php?action=toggle&id=<?php echo $g['ID_GALERIA']; ?>" class="btn-action" title="Ativar/Desativar">🔄</a>
                                <a href="galerias.php?action=delete&id=<?php echo $g['ID_GALERIA']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('ATENÇÃO: Isso excluirá o álbum e TODAS as fotos vinculadas fisicamente. Deseja prosseguir?')">🗑️</a>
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
            <?php echo $action === 'add' ? 'Criar Nova Galeria / Álbum' : 'Editar Nome da Galeria'; ?>
        </h2>
        
        <form action="galerias.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST">
            <div class="form-group">
                <label for="nome_galeria">Nome do Álbum/Evento</label>
                <input type="text" id="nome_galeria" name="nome_galeria" class="form-control" value="<?php echo htmlspecialchars($gal_data['NOME_GALERIA']); ?>" required placeholder="Ex: Treinamento de SBV 2026 ou Festa de Fim de Ano">
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="situacao" name="situacao" <?php echo $gal_data['SITUACAO'] == 1 ? 'checked' : ''; ?> style="width:16px; height:16px; cursor:pointer;">
                <label for="situacao" style="margin-bottom:0; cursor:pointer;">Galeria Ativa (Visível para colaboradores)</label>
            </div>
            
            <div class="form-actions">
                <a href="galerias.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Galeria</button>
            </div>
        </form>
    </div>

<?php elseif ($action === 'photos' && $id > 0): ?>
    <div class="form-card" style="max-width:900px;">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border); padding-bottom:15px; margin-bottom:25px;">
            <h2 style="font-size:18px; font-weight:700; color:var(--primary);">
                🖼️ Gerenciar Fotos do Álbum: <span style="color:var(--secondary);"><?php echo htmlspecialchars($gal_data['NOME_GALERIA']); ?></span>
            </h2>
            <a href="galerias.php" class="btn btn-secondary" style="font-size:13px; padding: 6px 12px;">&larr; Voltar às Galerias</a>
        </div>
        
        <!-- Formulário para Upload de Novas Fotos (Múltiplo) -->
        <form action="galerias.php?action=photos&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data" style="background-color:#f8fafc; border:1px dashed var(--border); padding:20px; border-radius:8px; margin-bottom:30px;">
            <div class="form-group" style="margin-bottom: 0; display: flex; align-items: flex-end; gap: 15px; flex-wrap: wrap;">
                <div style="flex:1; min-width:250px;">
                    <label for="fotos_upload" style="font-weight:700;">Selecionar Fotos (Você pode selecionar várias)</label>
                    <input type="file" id="fotos_upload" name="fotos_upload[]" class="form-control" accept="image/*" multiple required>
                </div>
                <button type="submit" class="btn btn-primary" style="padding:10px 20px; height:42px;">📤 Enviar Fotos</button>
            </div>
            <span style="font-size:11px; color:var(--text-muted); display:block; margin-top:8px;">Envie várias imagens no formato JPG, PNG, WEBP ou GIF de uma vez só.</span>
        </form>
        
        <!-- Grid de Exibição das Fotos Cadastradas com Exclusão Individual -->
        <h3 style="font-size:15px; font-weight:700; margin-bottom:15px; color:var(--primary);">Fotos Atuais no Álbum (<?php echo count($albumFotos); ?>)</h3>
        
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(130px, 1fr)); gap:15px;">
            <?php if (!empty($albumFotos)): ?>
                <?php foreach ($albumFotos as $f): ?>
                    <div style="border:1px solid var(--border); border-radius:8px; overflow:hidden; position:relative; height:120px; background-color:#fafafa;">
                        <img src="/intranet/uploads/galerias/<?php echo htmlspecialchars($f['FOTO']); ?>" style="width:100%; height:100%; object-fit:cover;" alt="Foto">
                        
                        <!-- Ação de Excluir Foto Individual -->
                        <a href="galerias.php?action=delete_photo&photo_id=<?php echo $f['ID_FOTO']; ?>" 
                           style="position:absolute; top:5px; right:5px; background-color:rgba(239, 68, 68, 0.9); color:#ffffff; width:26px; height:26px; border-radius:50%; display:flex; align-items:center; justify-content:center; text-decoration:none; font-size:12px; font-weight:700; box-shadow:0 2px 5px rgba(0,0,0,0.2);"
                           onclick="return confirm('Deseja realmente remover esta foto da galeria?')"
                           title="Excluir Foto">
                            &times;
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align:center; padding:30px; color:var(--text-muted); font-size:13px;">
                    Nenhuma foto cadastrada neste álbum. Use o campo acima para adicionar fotos.
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
