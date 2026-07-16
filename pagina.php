<?php
/**
 * Visualizador de Páginas Dinâmicas do CMS (Coren-DF)
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$key = isset($_GET['key']) ? trim($_GET['key']) : '';

$page_data = null;
if ($key !== '') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM `TB_PAGINAS` WHERE `CHAVE` = ?");
        $stmt->execute([$key]);
        $page_data = $stmt->fetch();
    } catch (PDOException $e) {
        // Log ou tratamento silencioso
    }
}

if (!$page_data) {
    // Fallback 404
    ?>
    <div class="article-container" style="max-width: 800px; margin: 40px auto; text-align: center; padding: 60px 20px;">
        <span style="font-size: 64px;">📄</span>
        <h1 style="font-size: 28px; color: var(--primary); margin-top: 20px; font-weight: 800;">Página Não Encontrada</h1>
        <p style="color: var(--text-muted); margin-top: 10px; margin-bottom: 30px;">O conteúdo solicitado não foi publicado ou não está disponível.</p>
        <a href="index.php" class="btn btn-primary" style="background-color: var(--secondary); color:#ffffff; padding:10px 20px; border-radius:6px; text-decoration:none; font-weight:600;">Voltar ao Início</a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<div class="article-container" style="max-width: 850px; margin: 40px auto; background-color: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 40px; box-shadow: var(--shadow-sm);">
    <header class="article-header" style="margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 20px;">
        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--secondary); letter-spacing: 1px; display: block; margin-bottom: 8px;">Informaçoes Coren-DF</span>
        <h1 class="article-title" style="font-size: 28px; font-weight: 800; color: var(--primary); line-height: 1.25;"><?php echo htmlspecialchars($page_data['TITULO']); ?></h1>
        <span style="font-size: 12px; color: var(--text-muted); display: block; margin-top: 10px;">
            🕒 Última atualização em: <?php echo date('d/m/Y \à\s H:i', strtotime($page_data['DT_ATUALIZACAO'])); ?>
        </span>
    </header>
    
    <div class="article-content" style="font-size: 16px; color: var(--text); line-height: 1.8; white-space: pre-wrap; word-wrap: break-word;">
        <?php echo htmlspecialchars($page_data['CONTEUDO']); ?>
    </div>
    
    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
        <a href="javascript:history.back()" style="color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
            &larr; Voltar
        </a>
        <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">Coren-DF Intranet</span>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
