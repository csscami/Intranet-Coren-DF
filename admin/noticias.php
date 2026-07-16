<?php
/**
 * CRUD de Notícias (Tb_noticia)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Exclusão de notícia
if ($action === 'delete' && $id > 0) {
    try {
        // Excluir arquivo físico associado se existir
        $stmt = $pdo->prepare("SELECT FOTO FROM `Tb_noticia` WHERE ID_NOTICIA = ?");
        $stmt->execute([$id]);
        $fotoName = $stmt->fetchColumn();
        
        if ($fotoName) {
            $filePath = __DIR__ . '/../uploads/noticias/' . $fotoName;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM `Tb_noticia` WHERE ID_NOTICIA = ?");
        $stmt->execute([$id]);
        $successMsg = "Notícia excluída com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir notícia: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário de Inclusão / Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $noticia_texto = trim($_POST['noticia'] ?? '');
    $destaque = isset($_POST['dest']) ? 'S' : 'N';
    $id_usuario_logado = $_SESSION['user_id'];
    
    if ($titulo !== '' && $noticia_texto !== '') {
        $uploadOk = true;
        $fotoName = $_POST['foto_atual'] ?? null;
        
        // Processar Upload de Foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['foto']['tmp_name'];
            $fileName = $_FILES['foto']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = time() . '_' . md5(uniqid()) . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/../uploads/noticias/';
                $dest_path = $uploadFileDir . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Excluir foto antiga se existir
                    if (!empty($fotoName)) {
                        $oldFilePath = $uploadFileDir . $fotoName;
                        if (file_exists($oldFilePath)) {
                            unlink($oldFilePath);
                        }
                    }
                    $fotoName = $newFileName;
                } else {
                    $error = "Erro ao mover arquivo de imagem para a pasta de upload.";
                    $uploadOk = false;
                }
            } else {
                $error = "Extensão de imagem não suportada. Use JPG, JPEG, PNG, WEBP ou GIF.";
                $uploadOk = false;
            }
        }
        
        if ($uploadOk) {
            if ($action === 'add') {
                try {
                    $stmt = $pdo->prepare("INSERT INTO `Tb_noticia` (`TITULO`, `NOTICIA`, `FOTO`, `DEST`, `ID_USUARIO`) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$titulo, $noticia_texto, $fotoName, $destaque, $id_usuario_logado]);
                    $successMsg = "Notícia publicada com sucesso.";
                    $action = 'list';
                } catch (PDOException $e) {
                    $error = "Erro ao publicar notícia: " . $e->getMessage();
                }
            } elseif ($action === 'edit' && $id > 0) {
                try {
                    $stmt = $pdo->prepare("UPDATE `Tb_noticia` SET `TITULO` = ?, `NOTICIA` = ?, `FOTO` = ?, `DEST` = ?, `ID_USUARIO` = ? WHERE `ID_NOTICIA` = ?");
                    $stmt->execute([$titulo, $noticia_texto, $fotoName, $destaque, $id_usuario_logado, $id]);
                    $successMsg = "Notícia atualizada com sucesso.";
                    $action = 'list';
                } catch (PDOException $e) {
                    $error = "Erro ao atualizar notícia: " . $e->getMessage();
                }
            }
        }
    } else {
        $error = "Preencha o título e o conteúdo da notícia.";
    }
}

// Carregar dados para Edição
$noticia_data = ['TITULO' => '', 'NOTICIA' => '', 'FOTO' => '', 'DEST' => 'N'];
if ($action === 'edit' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `Tb_noticia` WHERE ID_NOTICIA = ?");
        $stmt->execute([$id]);
        $noticia_data = $stmt->fetch();
        if (!$noticia_data) {
            $error = "Notícia não encontrada.";
            $action = 'list';
        }
    } catch (PDOException $e) {
        $error = "Erro ao carregar dados: " . $e->getMessage();
    }
}

// Carregar Listagem
$noticias = [];
if ($action === 'list') {
    try {
        $noticias = $pdo->query("SELECT n.*, u.NOME as AUTOR 
                                 FROM `Tb_noticia` n 
                                 LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO 
                                 ORDER BY n.DT_HORA DESC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar lista de notícias: " . $e->getMessage();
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
            <span class="crud-title">Lista de Notícias do Portal</span>
            <a href="noticias.php?action=add" class="btn btn-primary">➕ Nova Notícia</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Data/Hora</th>
                        <th>Destaque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($noticias as $news): ?>
                        <tr>
                            <td>
                                <?php if ($news['FOTO']): ?>
                                    <img src="/intranet/uploads/noticias/<?php echo htmlspecialchars($news['FOTO']); ?>" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px;" alt="Capa">
                                <?php else: ?>
                                    <span style="font-size:11px; color:var(--text-muted);">Sem foto</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($news['TITULO']); ?></td>
                            <td><?php echo htmlspecialchars($news['AUTOR'] ?? 'Sistema'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($news['DT_HORA'])); ?></td>
                            <td>
                                <span class="badge <?php echo $news['DEST'] === 'S' ? 'sim' : 'nao'; ?>">
                                    <?php echo $news['DEST'] === 'S' ? 'Sim' : 'Não'; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="noticias.php?action=edit&id=<?php echo $news['ID_NOTICIA']; ?>" class="btn-action edit" title="Editar">✏️</a>
                                <a href="noticias.php?action=delete&id=<?php echo $news['ID_NOTICIA']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('Deseja realmente excluir esta notícia?')">🗑️</a>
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
            <?php echo $action === 'add' ? 'Publicar Nova Notícia' : 'Editar Notícia'; ?>
        </h2>
        
        <form action="noticias.php?action=<?php echo $action; ?><?php echo $id > 0 ? '&id='.$id : ''; ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="foto_atual" value="<?php echo htmlspecialchars($noticia_data['FOTO']); ?>">
            
            <div class="form-group">
                <label for="titulo">Título / Manchete</label>
                <input type="text" id="titulo" name="titulo" class="form-control" value="<?php echo htmlspecialchars($noticia_data['TITULO']); ?>" required placeholder="Ex: Coren-DF adquire novos equipamentos...">
            </div>
            
            <div class="form-group">
                <label for="noticia">Conteúdo da Notícia</label>
                <textarea id="noticia" name="noticia" class="form-control" required placeholder="Escreva o texto completo da notícia aqui..." style="min-height: 250px;"><?php echo htmlspecialchars($noticia_data['NOTICIA']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="foto">Foto de Capa</label>
                <?php if ($noticia_data['FOTO']): ?>
                    <div style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
                        <img src="/intranet/uploads/noticias/<?php echo htmlspecialchars($noticia_data['FOTO']); ?>" style="width: 100px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border);" alt="Atual">
                        <span style="font-size:12px; color:var(--text-muted);">Foto atual cadastrada</span>
                    </div>
                <?php endif; ?>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">Formatos permitidos: JPG, PNG, WEBP, GIF. Tamanho máximo ideal: 2MB.</span>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="dest" name="dest" <?php echo $noticia_data['DEST'] === 'S' ? 'checked' : ''; ?> style="width:16px; height:16px; cursor:pointer;">
                <label for="dest" style="margin-bottom:0; cursor:pointer;">Marcar como Notícia em Destaque (Ficará no topo da Home)</label>
            </div>
            
            <div class="form-actions">
                <a href="noticias.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar Notícia</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
