<?php
/**
 * Cabeçalho e Barra Lateral Administrativa (Sidebar)
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Proteção da página
requireLogin();

$currentAdminPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Coren-DF</title>
    <!-- Import Outfit Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/intranet/assets/css/admin.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand" style="justify-content: center; padding: 10px;">
                <img src="/intranet/assets/images/logo.png" alt="Logo Coren-DF" style="max-height: 42px; max-width: 90%; display: block;">
            </div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'index.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/index.php">📊 Dashboard</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'noticias.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/noticias.php">📰 Notícias</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'ramais.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/ramais.php">📞 Ramais</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'aniversariantes.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/aniversariantes.php">🎉 Aniversariantes</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'galerias.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/galerias.php">📸 Galerias de Fotos</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'banners.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/banners.php">🖼️ Banners</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'deptos.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/deptos.php">🏢 Departamentos</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'usuarios.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/usuarios.php">👤 Usuários Operators</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'paginas.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/paginas.php">📄 Editar Páginas</a>
                </li>
                <li class="sidebar-menu-item <?php echo $currentAdminPage == 'menu.php' ? 'active' : ''; ?>">
                    <a href="/intranet/admin/menu.php">🗂️ Gerenciar Abas</a>
                </li>
            </ul>
            
            <div class="sidebar-footer">
                <div class="sidebar-user">👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                <a href="/intranet/admin/login.php?action=logout" class="sidebar-logout">🚪 Sair do Sistema</a>
            </div>
        </aside>
        
        <!-- Conteúdo Principal -->
        <main class="admin-content">
            <header class="admin-header">
                <div class="header-title">
                    <?php 
                        $pageTitles = [
                            'index.php' => 'Painel de Controle',
                            'noticias.php' => 'Gerenciamento de Notícias',
                            'ramais.php' => 'Gerenciamento de Ramais',
                            'aniversariantes.php' => 'Gerenciamento de Aniversariantes',
                            'galerias.php' => 'Gerenciamento de Galerias de Fotos',
                            'banners.php' => 'Gerenciamento de Banners',
                            'deptos.php' => 'Gerenciamento de Departamentos',
                            'usuarios.php' => 'Gerenciamento de Usuários',
                            'paginas.php' => 'Gerenciador de Conteúdo CMS',
                            'menu.php' => 'Gerenciador de Abas e Menus'
                        ];
                        echo $pageTitles[$currentAdminPage] ?? 'Administração';
                    ?>
                </div>
                <div class="header-right">
                    <a href="/intranet/index.php" target="_blank" class="btn-public-site">👁️ Ver Portal Público</a>
                </div>
            </header>
            <div class="content-body">
