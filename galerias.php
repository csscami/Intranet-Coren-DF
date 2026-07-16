<?php
/**
 * Galeria de Álbuns / Eventos Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

try {
    // Buscar galerias ativas
    $stmt = $pdo->query("SELECT g.*, u.NOME as AUTOR,
                         (SELECT COUNT(*) FROM `TB_FOTOS` f WHERE f.ID_GALERIA = g.ID_GALERIA) as total_fotos,
                         (SELECT f.FOTO FROM `TB_FOTOS` f WHERE f.ID_GALERIA = g.ID_GALERIA LIMIT 1) as foto_capa
                         FROM `Tb_galeria` g
                         LEFT JOIN `TB_USUARIO` u ON g.ID_USUARIO = u.ID_USUARIO
                         WHERE g.SITUACAO = 1
                         ORDER BY g.DATA_HORA DESC");
    $galerias = $stmt->fetchAll();
} catch (PDOException $e) {
    $galerias = [];
    $error = "Erro ao buscar álbuns de fotos: " . $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header">
    <div class="ramais-title">
        <h1>📸 Galeria de Eventos e Fotos</h1>
        <p>Acompanhe registros visuais de solenidades, treinamentos e eventos do Coren-DF.</p>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="gallery-grid">
    <?php if (!empty($galerias)): ?>
        <?php foreach ($galerias as $gal): 
            $capa = $gal['foto_capa'];
            $coverUrl = $capa ? "/intranet/uploads/galerias/" . htmlspecialchars($capa) : '';
        ?>
            <a href="galeria-detalhes.php?id=<?php echo $gal['ID_GALERIA']; ?>" class="gallery-card">
                <?php if ($capa): ?>
                    <div class="gallery-cover" style="background-image: url('<?php echo $coverUrl; ?>');">
                        <span class="gallery-count">📷 <?php echo $gal['total_fotos']; ?> fotos</span>
                    </div>
                <?php else: ?>
                    <div class="gallery-cover" style="background-color:#e2e8f0; display:flex; align-items:center; justify-content:center; color:#94a3b8;">
                        Sem fotos cadastradas
                        <span class="gallery-count">📷 0 fotos</span>
                    </div>
                <?php endif; ?>
                
                <div class="gallery-body">
                    <h3 class="gallery-title"><?php echo htmlspecialchars($gal['NOME_GALERIA']); ?></h3>
                    <div class="gallery-date">
                        📅 <?php echo date('d/m/Y', strtotime($gal['DATA_HORA'])); ?> &bull; Por: <?php echo htmlspecialchars($gal['AUTOR'] ?? 'ASCOM'); ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 50px 20px; color: var(--text-muted);">
            📷 Nenhuma galeria de fotos ativa cadastrada.
        </div>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
