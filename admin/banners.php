<?php
/**
 * CRUD de Banners (TB_BANNER)
 */
require_once __DIR__ . '/admin_header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$error = '';
$successMsg = '';

// Exclusão de banner
if ($action === 'delete' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT BANNER FROM `TB_BANNER` WHERE ID_BANNER = ?");
        $stmt->execute([$id]);
        $bannerFile = $stmt->fetchColumn();
        
        if ($bannerFile) {
            $filePath = __DIR__ . '/../uploads/banners/' . $bannerFile;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        $stmt = $pdo->prepare("DELETE FROM `TB_BANNER` WHERE ID_BANNER = ?");
        $stmt->execute([$id]);
        $successMsg = "Banner excluído com sucesso.";
    } catch (PDOException $e) {
        $error = "Erro ao excluir banner: " . $e->getMessage();
    }
    $action = 'list';
}

// Alterar situação (toggle)
if ($action === 'toggle' && $id > 0) {
    try {
        $stmt = $pdo->prepare("SELECT SITUACAO FROM `TB_BANNER` WHERE ID_BANNER = ?");
        $stmt->execute([$id]);
        $current = $stmt->fetchColumn();
        
        if ($current !== false) {
            $newStatus = $current == 1 ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE `TB_BANNER` SET SITUACAO = ? WHERE ID_BANNER = ?");
            $stmt->execute([$newStatus, $id]);
            $successMsg = "Situação do banner alterada com sucesso.";
        }
    } catch (PDOException $e) {
        $error = "Erro ao alterar situação: " . $e->getMessage();
    }
    $action = 'list';
}

// Processar Formulário de Inclusão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $situacao = isset($_POST['situacao']) ? 1 : 0;
    $id_usuario_logado = $_SESSION['user_id'];
    
    $uploadOk = true;
    $bannerFile = '';
    
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['banner']['tmp_name'];
        $fileName = $_FILES['banner']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = time() . '_' . md5(uniqid()) . '.' . $fileExtension;
            $uploadFileDir = __DIR__ . '/../uploads/banners/';
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $bannerFile = $newFileName;
            } else {
                $error = "Erro ao mover banner para a pasta de upload.";
                $uploadOk = false;
            }
        } else {
            $error = "Extensão de imagem inválida. Use JPG, JPEG, PNG, WEBP ou GIF.";
            $uploadOk = false;
        }
    } else {
        $error = "Por favor, envie um arquivo de banner.";
        $uploadOk = false;
    }
    
    if ($uploadOk && !empty($bannerFile)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO `TB_BANNER` (`BANNER`, `SITUACAO`, `ID_USUARIO`) VALUES (?, ?, ?)");
            $stmt->execute([$bannerFile, $situacao, $id_usuario_logado]);
            $successMsg = "Banner cadastrado com sucesso.";
            $action = 'list';
        } catch (PDOException $e) {
            $error = "Erro ao cadastrar banner: " . $e->getMessage();
        }
    }
}

// Carregar Listagem
$banners = [];
if ($action === 'list') {
    try {
        $banners = $pdo->query("SELECT b.*, u.NOME as OPERADOR 
                                FROM `TB_BANNER` b 
                                LEFT JOIN `TB_USUARIO` u ON b.ID_USUARIO = u.ID_USUARIO 
                                ORDER BY b.DATA_HORA DESC")->fetchAll();
    } catch (PDOException $e) {
        $error = "Erro ao carregar lista de banners: " . $e->getMessage();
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
            <span class="crud-title">Lista de Banners da Página Inicial</span>
            <a href="banners.php?action=add" class="btn btn-primary">➕ Novo Banner</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Miniatura</th>
                        <th>Nome do Arquivo</th>
                        <th>Enviado por</th>
                        <th>Data de Cadastro</th>
                        <th>Situação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($banners as $b): ?>
                        <tr>
                            <td>
                                <img src="/intranet/uploads/banners/<?php echo htmlspecialchars($b['BANNER']); ?>" style="width: 100px; height: 50px; object-fit: cover; border-radius: 6px; border:1px solid var(--border);" alt="Banner">
                            </td>
                            <td><span style="font-family: monospace; font-size: 13px;"><?php echo htmlspecialchars($b['BANNER']); ?></span></td>
                            <td><?php echo htmlspecialchars($b['OPERADOR'] ?? 'Sistema'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($b['DATA_HORA'])); ?></td>
                            <td>
                                <span class="badge <?php echo $b['SITUACAO'] == 1 ? 'ativo' : 'inativo'; ?>">
                                    <?php echo $b['SITUACAO'] == 1 ? 'Ativo' : 'Inativo'; ?>
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="banners.php?action=toggle&id=<?php echo $b['ID_BANNER']; ?>" class="btn-action" title="Ativar/Desativar">🔄</a>
                                <a href="banners.php?action=delete&id=<?php echo $b['ID_BANNER']; ?>" class="btn-action delete" title="Excluir" onclick="return confirm('Deseja realmente excluir este banner?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add'): ?>
    <div class="form-card">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:10px;">
            Enviar Novo Banner
        </h2>
        
        <form action="banners.php?action=add" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="banner">Imagem do Banner</label>
                <input type="file" id="banner" name="banner" class="form-control" accept="image/*" required>
                <span style="font-size:11px; color:var(--text-muted); margin-top:4px; display:block;">Formatos recomendados: JPG, PNG, WEBP. Dimensões ideais: 1200x400 pixels para melhor visualização.</span>
            </div>
            
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" id="situacao" name="situacao" checked style="width:16px; height:16px; cursor:pointer;">
                <label for="situacao" style="margin-bottom:0; cursor:pointer;">Banner Ativo (Exibir imediatamente no carrossel)</label>
            </div>
            
            <div class="form-actions">
                <a href="banners.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Fazer Upload</button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
