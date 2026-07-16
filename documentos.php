<?php
/**
 * Biblioteca / Mural de Documentos e Arquivos do Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

try {
    $stmt = $pdo->query("SELECT d.*, u.NOME as AUTOR 
                         FROM `TB_DOCUMENTOS` d
                         LEFT JOIN `TB_USUARIO` u ON d.ID_USUARIO = u.ID_USUARIO
                         ORDER BY d.DATA_HORA DESC");
    $documentos = $stmt->fetchAll();
} catch (PDOException $e) {
    $documentos = [];
    $error = "Erro ao buscar documentos: " . $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header">
    <div class="ramais-title">
        <h1>📁 Repositório de Documentos Oficiais</h1>
        <p>Acesse resoluções, portarias, formulários de RH e cartilhas informativas.</p>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="docs-grid">
    <?php if (!empty($documentos)): ?>
        <?php foreach ($documentos as $doc): 
            $filename = $doc['DOCUMENTOS'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            // Definindo classes e rótulos baseados no tipo do arquivo
            $iconClass = 'generic';
            $iconEmoji = '📄';
            
            if ($ext === 'pdf') {
                $iconClass = 'pdf';
                $iconEmoji = '📕';
            } elseif (in_array($ext, ['doc', 'docx', 'odt'])) {
                $iconClass = 'doc';
                $iconEmoji = '📘';
            } elseif (in_array($ext, ['xls', 'xlsx', 'ods'])) {
                $iconClass = 'doc';
                $iconEmoji = '📗';
            }
        ?>
            <div class="doc-card">
                <div class="doc-icon <?php echo $iconClass; ?>">
                    <span style="font-size: 24px;"><?php echo $iconEmoji; ?></span>
                </div>
                
                <div class="doc-title" title="<?php echo htmlspecialchars($filename); ?>">
                    <?php 
                    // Limpar nomes longos ou exibir nome amigável (sem a extensão no título)
                    $displayName = pathinfo($filename, PATHINFO_FILENAME);
                    echo htmlspecialchars(str_replace('_', ' ', $displayName)); 
                    ?>
                </div>
                
                <div class="doc-meta">
                    Publicado em: <?php echo date('d/m/Y', strtotime($doc['DATA_HORA'])); ?><br>
                    Tipo: <?php echo strtoupper($ext); ?> &bull; Por: <?php echo htmlspecialchars($doc['AUTOR'] ?? 'TI'); ?>
                </div>
                
                <a href="/intranet/uploads/documentos/<?php echo urlencode($filename); ?>" download class="doc-download-btn">
                    📥 Baixar Arquivo
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 50px 20px; color: var(--text-muted);">
            📂 Nenhum documento cadastrado no repositório.
        </div>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
