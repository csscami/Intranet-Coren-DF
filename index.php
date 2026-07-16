<?php
/**
 * Página Inicial da Intranet Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

// 1. Buscar Banners Ativos
try {
    $stmt = $pdo->query("SELECT * FROM `TB_BANNER` WHERE `SITUACAO` = 1 ORDER BY `DATA_HORA` DESC");
    $banners = $stmt->fetchAll();
} catch (PDOException $e) {
    $banners = [];
}

// 2. Buscar Notícia em Destaque
$featuredNews = null;
try {
    $stmt = $pdo->query("SELECT n.*, u.NOME as AUTOR FROM `Tb_noticia` n 
                         LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO
                         WHERE n.DEST = 'S' 
                         ORDER BY n.DT_HORA DESC LIMIT 1");
    $featuredNews = $stmt->fetch();
} catch (PDOException $e) {
    // Silencia ou trata
}

// 3. Buscar Notícias Recentes (excluindo a de destaque se ela existir)
$recentNews = [];
try {
    if ($featuredNews) {
        $stmt = $pdo->prepare("SELECT n.*, u.NOME as AUTOR FROM `Tb_noticia` n 
                               LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO
                               WHERE n.ID_NOTICIA != ? 
                               ORDER BY n.DT_HORA DESC LIMIT 4");
        $stmt->execute([$featuredNews['ID_NOTICIA']]);
    } else {
        $stmt = $pdo->query("SELECT n.*, u.NOME as AUTOR FROM `Tb_noticia` n 
                             LEFT JOIN `TB_USUARIO` u ON n.ID_USUARIO = u.ID_USUARIO
                             ORDER BY n.DT_HORA DESC LIMIT 4");
    }
    $recentNews = $stmt->fetchAll();
} catch (PDOException $e) {
    // Silencia ou trata
}

// 4. Buscar Aniversariantes do Mês Atual
$birthdays = [];
$currentMonth = date('m');
$todayDate = date('d/m');
try {
    $stmt = $pdo->prepare("SELECT a.*, d.DEPTO FROM `TB_ANIVERSARIANTES` a 
                           LEFT JOIN `TB_DEPTO` d ON a.ID_DEPTO = d.ID_DEPTO 
                           WHERE RIGHT(a.DIA_MES, 2) = ? 
                           ORDER BY SUBSTRING(a.DIA_MES, 1, 2) ASC");
    $stmt->execute([$currentMonth]);
    $birthdays = $stmt->fetchAll();
} catch (PDOException $e) {
    // Silencia ou trata
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="home-grid">
    <!-- Coluna Esquerda: Banners e Notícias -->
    <div class="main-column">
        <!-- Slider de Banners -->
        <?php if (!empty($banners)): ?>
            <div class="banner-carousel">
                <?php foreach ($banners as $index => $banner): ?>
                    <div class="banner-slide <?php echo $index === 0 ? 'active' : ''; ?>" 
                         style="background-image: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.7)), url('/intranet/uploads/banners/<?php echo htmlspecialchars($banner['BANNER']); ?>');">
                        <div class="banner-overlay">
                            <h2><?php echo htmlspecialchars(getPageContent('home_welcome_title', 'Conselho Regional de Enfermagem do DF')); ?></h2>
                            <p><?php echo htmlspecialchars(getPageContent('home_welcome_text', 'Gestão e Transparência unidas para fortalecer a categoria.')); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="banner-nav">
                    <?php foreach ($banners as $index => $banner): ?>
                        <button class="banner-dot <?php echo $index === 0 ? 'active' : ''; ?>" onclick="setSlide(<?php echo $index; ?>)"></button>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Bloco de Notícias -->
        <div class="card" style="border: none; box-shadow: none; background: none;">
            <div class="news-grid">
                <!-- Notícia Destaque -->
                <?php if ($featuredNews): ?>
                    <div class="featured-news">
                        <div class="news-img-container">
                            <span class="news-badge">Destaque</span>
                            <?php if ($featuredNews['FOTO']): ?>
                                <img src="/intranet/uploads/noticias/<?php echo htmlspecialchars($featuredNews['FOTO']); ?>" class="news-img" alt="Notícia Destaque">
                            <?php else: ?>
                                <div style="width:100%; height:100%; background-color:#e2e8f0; display:flex; align-items:center; justify-content:center; color:#94a3b8;">Sem Imagem</div>
                            <?php endif; ?>
                        </div>
                        <div class="news-body">
                            <span class="news-date">
                                📅 <?php echo date('d/m/Y H:i', strtotime($featuredNews['DT_HORA'])); ?> 
                                &bull; 👤 <?php echo htmlspecialchars($featuredNews['AUTOR'] ?? 'ASCOM'); ?>
                            </span>
                            <h3 class="news-title"><?php echo htmlspecialchars($featuredNews['TITULO']); ?></h3>
                            <p class="news-desc"><?php echo htmlspecialchars($featuredNews['NOTICIA']); ?></p>
                            <a href="/intranet/noticia.php?id=<?php echo $featuredNews['ID_NOTICIA']; ?>" class="read-more">Ler Notícia Completa &rarr;</a>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Lista de Notícias Recentes -->
                <?php if (!empty($recentNews)): ?>
                    <?php foreach ($recentNews as $news): ?>
                        <div class="news-card">
                            <div class="news-img-container">
                                <?php if ($news['FOTO']): ?>
                                    <img src="/intranet/uploads/noticias/<?php echo htmlspecialchars($news['FOTO']); ?>" class="news-img" alt="Notícia">
                                <?php else: ?>
                                    <div style="width:100%; height:100%; background-color:#e2e8f0; display:flex; align-items:center; justify-content:center; color:#94a3b8;">Sem Imagem</div>
                                <?php endif; ?>
                            </div>
                            <div class="news-body">
                                <span class="news-date">📅 <?php echo date('d/m/Y H:i', strtotime($news['DT_HORA'])); ?></span>
                                <h3 class="news-title"><?php echo htmlspecialchars($news['TITULO']); ?></h3>
                                <p class="news-desc"><?php echo htmlspecialchars($news['NOTICIA']); ?></p>
                                <a href="/intranet/noticia.php?id=<?php echo $news['ID_NOTICIA']; ?>" class="read-more">Ler mais &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-muted);">
                        Nenhuma notícia recente cadastrada.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Coluna Direita: Busca de Ramais e Aniversariantes -->
    <div class="sidebar-column">
        <!-- Widget Busca de Ramal -->
        <div class="search-widget">
            <h3 class="search-widget-title">📞 Busca Rápida de Ramais</h3>
            <form action="/intranet/ramais.php" method="GET">
                <div class="search-input-group">
                    <input type="text" name="search" placeholder="Nome ou Setor..." required>
                    <button type="submit" class="search-btn">Buscar</button>
                </div>
            </form>
        </div>

        <!-- Widget Aniversariantes -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🎉 Aniversariantes de <?php 
                    $meses = [
                        '01' => 'Janeiro', '02' => 'Fevereiro', '03' => 'Março', '04' => 'Abril',
                        '05' => 'Maio', '06' => 'Junho', '07' => 'Julho', '08' => 'Agosto',
                        '09' => 'Setembro', '10' => 'Outubro', '11' => 'Novembro', '12' => 'Dezembro'
                    ];
                    echo $meses[$currentMonth];
                ?></h3>
            </div>
            <div class="card-content">
                <div class="birthday-list">
                    <?php if (!empty($birthdays)): ?>
                        <?php foreach ($birthdays as $bday): 
                            $isToday = ($bday['DIA_MES'] === $todayDate);
                        ?>
                            <div class="birthday-item <?php echo $isToday ? 'today' : ''; ?>">
                                <div class="birthday-info">
                                    <div class="birthday-name"><?php echo htmlspecialchars($bday['NOME']); ?></div>
                                    <div class="birthday-depto"><?php echo htmlspecialchars($bday['DEPTO'] ?? 'Sem departamento'); ?></div>
                                </div>
                                <div class="birthday-date"><?php echo htmlspecialchars($bday['DIA_MES']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px; color: var(--text-muted); font-size: 14px;">
                            Sem aniversariantes este mês.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Lógica do Carrossel de Banners
    let currentSlide = 0;
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.banner-dot');

    function showSlide(index) {
        if (slides.length === 0) return;
        
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        currentSlide = (index + slides.length) % slides.length;
        
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function setSlide(index) {
        showSlide(index);
    }

    // Auto-play do banner a cada 6 segundos
    if (slides.length > 1) {
        setInterval(() => {
            showSlide(currentSlide + 1);
        }, 6000);
    }
</script>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
