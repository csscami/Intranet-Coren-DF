<?php
/**
 * Visualização de Fotos de um Álbum Específico Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    // Buscar detalhes da galeria
    $stmt = $pdo->prepare("SELECT g.*, u.NOME as AUTOR FROM `Tb_galeria` g 
                           LEFT JOIN `TB_USUARIO` u ON g.ID_USUARIO = u.ID_USUARIO 
                           WHERE g.ID_GALERIA = ? AND g.SITUACAO = 1");
    $stmt->execute([$id]);
    $galeria = $stmt->fetch();
    
    if (!$galeria) {
        header('Location: galerias.php');
        exit;
    }
    
    // Buscar fotos
    $stmt = $pdo->prepare("SELECT * FROM `TB_FOTOS` WHERE ID_GALERIA = ? ORDER BY ID_FOTO ASC");
    $stmt->execute([$id]);
    $fotos = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao carregar galeria: " . $e->getMessage());
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header" style="margin-bottom: 20px;">
    <div class="ramais-title">
        <a href="galerias.php" style="color: var(--secondary); font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 10px;">&larr; Voltar para as Galerias</a>
        <h1>📸 <?php echo htmlspecialchars($galeria['NOME_GALERIA']); ?></h1>
        <p>Álbum registrado em <?php echo date('d/m/Y', strtotime($galeria['DATA_HORA'])); ?> &bull; Por <?php echo htmlspecialchars($galeria['AUTOR'] ?? 'ASCOM'); ?></p>
    </div>
</div>

<div class="photo-grid">
    <?php if (!empty($fotos)): ?>
        <?php foreach ($fotos as $foto): ?>
            <div class="photo-item" onclick="openLightbox('/intranet/uploads/galerias/<?php echo htmlspecialchars($foto['FOTO']); ?>')">
                <img src="/intranet/uploads/galerias/<?php echo htmlspecialchars($foto['FOTO']); ?>" alt="Foto do Evento">
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 50px 20px; color: var(--text-muted);">
            Nenhuma foto vinculada a este álbum ainda.
        </div>
    <?php endif; ?>
</div>

<!-- Lightbox Modal -->
<div class="lightbox-modal" id="lightboxModal" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="lightboxImg" src="" alt="Imagem Expandida">
    </div>
</div>

<script>
    function openLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('lightboxModal').style.display = 'flex';
        document.body.style.overflow = 'hidden'; // impede scroll de fundo
    }

    function closeLightbox() {
        document.getElementById('lightboxModal').style.display = 'none';
        document.getElementById('lightboxImg').src = '';
        document.body.style.overflow = 'auto'; // reabilita scroll
    }

    // Fechar lightbox pressionando Esc
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLightbox();
        }
    });
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
