<?php
/**
 * Visualização de Detalhes da Notícia Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT n.*, u.NOME as AUTOR, u.EMAIL as AUTOR_EMAIL 
                           FROM `Tb_noticia` n 
                           LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO 
                           WHERE n.ID_NOTICIA = ?");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch();
    
    if (!$noticia) {
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    die("Erro ao carregar notícia: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="article-container">
    <div class="article-header">
        <a href="index.php" style="color: var(--secondary); font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 15px;">&larr; Voltar para a Página Inicial</a>
        <h1 class="article-title"><?php echo htmlspecialchars($noticia['TITULO']); ?></h1>
        
        <div class="article-meta">
            <span>📅 Publicado em: <?php echo date('d/m/Y \à\s H:i', strtotime($noticia['DT_HORA'])); ?></span>
            <span>👤 Autor: <?php echo htmlspecialchars($noticia['AUTOR'] ?? 'ASCOM'); ?></span>
            <?php if ($noticia['DEST'] === 'S'): ?>
                <span class="badge sim" style="font-size: 10px; padding: 2px 6px;">Destaque</span>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($noticia['FOTO']): ?>
        <img src="/intranet/uploads/noticias/<?php echo htmlspecialchars($noticia['FOTO']); ?>" class="article-cover" alt="Foto da Notícia">
    <?php endif; ?>

    <div class="article-content">
        <?php 
        // Preserva quebras de linha nativas de texto, substituindo por parágrafos
        // Caso possua tags HTML/WYSIWYG, exibimos de forma segura
        echo nl2br(htmlspecialchars($noticia['NOTICIA'])); 
        ?>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
