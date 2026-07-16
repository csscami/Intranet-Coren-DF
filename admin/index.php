<?php
/**
 * Painel de Controle (Dashboard) Administrativo
 */
require_once __DIR__ . '/admin_header.php';

// Contadores do Sistema
try {
    $cNoticias = $pdo->query("SELECT COUNT(*) FROM `Tb_noticia`")->fetchColumn();
    $cRamais = $pdo->query("SELECT COUNT(*) FROM `TB_RAMAL` WHERE `SITUACAO` = 1")->fetchColumn();
    $cAniv = $pdo->query("SELECT COUNT(*) FROM `TB_ANIVERSARIANTES`")->fetchColumn();
    $cDocs = $pdo->query("SELECT COUNT(*) FROM `TB_DOCUMENTOS`")->fetchColumn();
    
    // Buscar últimas notícias para listagem rápida
    $recentNewsList = $pdo->query("SELECT n.*, u.NOME as AUTOR FROM `Tb_noticia` n 
                                   LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO 
                                   ORDER BY n.DT_HORA DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    $cNoticias = $cRamais = $cAniv = $cDocs = 0;
    $recentNewsList = [];
}
?>

<div class="dashboard-grid">
    <div class="stat-card">
        <span class="stat-card-title">📰 Notícias Publicadas</span>
        <span class="stat-card-value"><?php echo $cNoticias; ?></span>
        <span class="stat-card-desc">Total de postagens no feed</span>
    </div>
    
    <div class="stat-card">
        <span class="stat-card-title">📞 Ramais Ativos</span>
        <span class="stat-card-value"><?php echo $cRamais; ?></span>
        <span class="stat-card-desc">Contatos na lista pública</span>
    </div>
    
    <div class="stat-card">
        <span class="stat-card-title">🎉 Colaboradores</span>
        <span class="stat-card-value"><?php echo $cAniv; ?></span>
        <span class="stat-card-desc">Aniversariantes cadastrados</span>
    </div>
    
    <div class="stat-card">
        <span class="stat-card-title">📁 Documentos</span>
        <span class="stat-card-value"><?php echo $cDocs; ?></span>
        <span class="stat-card-desc">Arquivos para download</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: 7fr 5fr; gap: 20px;">
    <!-- Notícias Recentes -->
    <div class="crud-card">
        <div class="crud-header">
            <span class="crud-title">📰 Últimas Notícias Postadas</span>
            <a href="noticias.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Gerenciar</a>
        </div>
        <div class="crud-table-container">
            <table class="crud-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Data/Hora</th>
                        <th>Destaque</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentNewsList)): ?>
                        <?php foreach ($recentNewsList as $news): ?>
                            <tr>
                                <td style="font-weight: 600;"><?php echo htmlspecialchars($news['TITULO']); ?></td>
                                <td><?php echo htmlspecialchars($news['AUTOR'] ?? 'ASCOM'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($news['DT_HORA'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $news['DEST'] === 'S' ? 'sim' : 'nao'; ?>">
                                        <?php echo $news['DEST'] === 'S' ? 'Sim' : 'Não'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted);">Nenhuma notícia publicada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Atalhos Rápidos -->
    <div class="crud-card" style="padding: 24px;">
        <h3 style="font-size: 16px; font-weight: 700; color: var(--primary); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">⚡ Atalhos Rápidos</h3>
        
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <a href="noticias.php?action=add" class="btn btn-primary" style="justify-content: flex-start; text-align: left; width: 100%;">
                ➕ Publicar Nova Notícia
            </a>
            
            <a href="ramais.php?action=add" class="btn btn-secondary" style="justify-content: flex-start; text-align: left; width: 100%; border: 1px solid var(--border);">
                ➕ Adicionar Novo Ramal
            </a>
            
            <a href="aniversariantes.php?action=add" class="btn btn-secondary" style="justify-content: flex-start; text-align: left; width: 100%; border: 1px solid var(--border);">
                ➕ Cadastrar Aniversariante
            </a>
            
            <a href="documentos.php?action=add" class="btn btn-secondary" style="justify-content: flex-start; text-align: left; width: 100%; border: 1px solid var(--border);">
                ➕ Upload de Novo Documento
            </a>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; border-radius: 8px; background-color: rgba(13, 148, 136, 0.05); border: 1px solid rgba(13, 148, 136, 0.1); font-size: 13px; color: #0f766e;">
            <strong>💡 Dica do Administrador:</strong> Lembre-se de marcar apenas notícias cruciais como <em>Destaque</em> para que fiquem no topo da página inicial do portal.
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/admin_footer.php';
?>
