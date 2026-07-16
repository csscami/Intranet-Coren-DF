<?php
/**
 * Cabeçalho do Portal Público da Intranet
 */
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intranet Coren-DF</title>
    <!-- Import Outfit Font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Link para a folha de estilos -->
    <link rel="stylesheet" href="/intranet/assets/css/style.css?v=<?php echo time(); ?>">
    <!-- FontAwesome para ícones premium se necessário, senão usamos emojis/svgs para evitar dependências lentas -->
</head>
<body>
    <header>
        <!-- Logo Row (Fundo branco, centralizado, logo compacta e legível) -->
        <div class="logo-row-container" style="background-color: #ffffff !important; width: 100%; padding: 12px 20px; display: flex !important; justify-content: center !important; align-items: center !important; border-bottom: 1px solid #e2e8f0; text-align: center; position: relative;">
            <a href="/intranet/index.php" class="centered-logo-area" style="display: block; margin: 0 auto; text-align: center; width: 100%;">
                <img src="/intranet/assets/images/logo.png" alt="Logo Coren-DF" style="height: 50px; width: auto; display: block; margin: 0 auto; max-width: 90%;">
            </a>
            <a href="/intranet/admin/login.php" class="admin-login-link-btn" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background-color: rgb(0, 114, 186); color: #ffffff !important; font-size: 13px; font-weight: 600; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0, 114, 186, 0.15); transition: background-color 0.2s;">
                ⚙️ <span>Painel Admin</span>
            </a>
        </div>
        
        <!-- Navigation Menu Row (Fundo azul escuro, menu centralizado) -->
        <div class="nav-menu-row">
            <div class="nav-container">
                <button class="menu-toggle" id="menuToggle" aria-label="Abrir Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            
<?php
// Buscar abas principais (ID_PAI IS NULL) ordenadas por ORDEM
try {
    $stmt = $pdo->query("SELECT * FROM `TB_MENU` WHERE `ID_PAI` IS NULL ORDER BY `ORDEM` ASC");
    $mainMenus = $stmt->fetchAll();
} catch (PDOException $e) {
    $mainMenus = [];
}
?>
            <ul class="nav-links" id="navLinks">
                <?php foreach ($mainMenus as $menu): 
                    // Buscar submenus (filhos deste item)
                    try {
                        $stmt = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_PAI` = ? ORDER BY `ORDEM` ASC");
                        $stmt->execute([$menu['ID_MENU']]);
                        $subMenus = $stmt->fetchAll();
                    } catch (PDOException $e) {
                        $subMenus = [];
                    }
                    
                    $hasChildren = !empty($subMenus);
                    
                    if ($hasChildren):
                        $toggleId = 'dropdown_' . $menu['ID_MENU'];
                        $isActive = false;
                        foreach ($subMenus as $sub) {
                            if (basename($_SERVER['PHP_SELF']) == basename($sub['LINK'])) {
                                $isActive = true;
                                break;
                            }
                        }
                    ?>
                        <li class="dropdown <?php echo $isActive ? 'active' : ''; ?>">
                            <a href="#" class="dropdown-toggle" id="<?php echo $toggleId; ?>">
                                <?php echo htmlspecialchars($menu['TITULO']); ?> <span style="font-size:8px; margin-left: 2px;">▼</span>
                            </a>
                            <ul class="dropdown-menu">
                                <?php foreach ($subMenus as $sub): 
                                    // Buscar se o submenu tem filhos (3º nível)
                                    try {
                                        $stmt = $pdo->prepare("SELECT * FROM `TB_MENU` WHERE `ID_PAI` = ? ORDER BY `ORDEM` ASC");
                                        $stmt->execute([$sub['ID_MENU']]);
                                        $grandChildren = $stmt->fetchAll();
                                    } catch (PDOException $e) {
                                        $grandChildren = [];
                                    }
                                    
                                    $hasGrandChildren = !empty($grandChildren);
                                    
                                    $borderStyle = (strpos($sub['TITULO'], '📸') !== false || strpos($sub['TITULO'], '🖥️') !== false) 
                                        ? 'style="border-top: 1px solid rgba(255,255,255,0.08);"' 
                                        : '';
                                        
                                    if ($hasGrandChildren):
                                    ?>
                                        <li class="dropdown-submenu">
                                            <a href="#" class="dropdown-toggle-sub" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <span><?php echo htmlspecialchars($sub['TITULO']); ?></span> <span style="font-size:7px; margin-left: 5px;">▶</span>
                                            </a>
                                            <ul class="dropdown-menu-sub">
                                                <?php foreach ($grandChildren as $grand): ?>
                                                    <li>
                                                        <a href="<?php echo htmlspecialchars($grand['LINK']); ?>" target="<?php echo htmlspecialchars($grand['TARGET']); ?>">
                                                            <?php echo htmlspecialchars($grand['TITULO']); ?>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                    <?php else: ?>
                                        <li <?php echo $borderStyle; ?>>
                                            <a href="<?php echo htmlspecialchars($sub['LINK']); ?>" target="<?php echo htmlspecialchars($sub['TARGET']); ?>">
                                                <?php echo htmlspecialchars($sub['TITULO']); ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: 
                        $isActive = (basename($_SERVER['PHP_SELF']) == basename($menu['LINK']));
                    ?>
                        <li class="<?php echo $isActive ? 'active' : ''; ?>">
                            <a href="<?php echo htmlspecialchars($menu['LINK']); ?>" target="<?php echo htmlspecialchars($menu['TARGET']); ?>">
                                <?php echo htmlspecialchars($menu['TITULO']); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            </div>
        </div>
    </header>
    
    <script>
        // Lógica de abertura do menu mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('active');
            
            // Animando o botão hambúrguer
            const spans = this.querySelectorAll('span');
            spans[0].style.transform = spans[0].style.transform === 'rotate(45deg) translate(5px, 5px)' ? 'none' : 'rotate(45deg) translate(5px, 5px)';
            spans[1].style.opacity = spans[1].style.opacity === '0' ? '1' : '0';
            spans[2].style.transform = spans[2].style.transform === 'rotate(-45deg) translate(6px, -6px)' ? 'none' : 'rotate(-45deg) translate(6px, -6px)';
        });

        // Toggle geral de todos os dropdowns (2º e 3º níveis) no mobile e desktop via delegação de eventos
        document.getElementById('navLinks').addEventListener('click', function(e) {
            const toggleSub = e.target.closest('.dropdown-toggle-sub');
            if (toggleSub) {
                e.preventDefault();
                e.stopPropagation();
                
                const parent = toggleSub.parentElement;
                
                if (window.innerWidth <= 768) {
                    parent.classList.toggle('active');
                } else {
                    const wasOpen = parent.classList.contains('open');
                    // Fecha outros submenus no mesmo dropdown
                    parent.parentElement.querySelectorAll('.dropdown-submenu').forEach(function(el) {
                        el.classList.remove('open');
                    });
                    if (!wasOpen) {
                        parent.classList.add('open');
                    }
                }
                return;
            }
            
            const toggle = e.target.closest('.dropdown-toggle');
            if (toggle) {
                e.preventDefault();
                e.stopPropagation();
                
                const parent = toggle.parentElement;
                
                if (window.innerWidth <= 768) {
                    parent.classList.toggle('active');
                } else {
                    const wasOpen = parent.classList.contains('open');
                    // Fecha todos os outros dropdowns principais
                    document.querySelectorAll('.nav-links > .dropdown').forEach(function(el) {
                        el.classList.remove('open');
                    });
                    if (!wasOpen) {
                        parent.classList.add('open');
                    }
                }
            }
        });

        // Fechar dropdowns ativos ao clicar fora do menu (para Desktop)
        document.addEventListener('click', function(e) {
            if (window.innerWidth > 768) {
                const isClickInside = e.target.closest('#navLinks');
                if (!isClickInside) {
                    document.querySelectorAll('.dropdown.open').forEach(function(el) {
                        el.classList.remove('open');
                    });
                    document.querySelectorAll('.dropdown-submenu.open').forEach(function(el) {
                        el.classList.remove('open');
                    });
                }
            }
        });

        // Ao passar o mouse em um dropdown principal, fecha qualquer outro dropdown ou submenu fixado por clique
        document.querySelectorAll('.nav-links > .dropdown').forEach(function(dropdown) {
            dropdown.addEventListener('mouseenter', function() {
                if (window.innerWidth > 768) {
                    document.querySelectorAll('.nav-links > .dropdown').forEach(function(el) {
                        if (el !== dropdown) {
                            el.classList.remove('open');
                        }
                    });
                    document.querySelectorAll('.dropdown-submenu.open').forEach(function(el) {
                        el.classList.remove('open');
                    });
                }
            });
        });

        // Ao passar o mouse sobre itens do submenu, fecha submenus irmãos abertos por clique
        document.querySelectorAll('.dropdown-menu > li').forEach(function(li) {
            li.addEventListener('mouseenter', function() {
                if (window.innerWidth > 768) {
                    const submenu = li.closest('.dropdown-submenu');
                    li.parentElement.querySelectorAll('.dropdown-submenu').forEach(function(el) {
                        if (el !== submenu) {
                            el.classList.remove('open');
                        }
                    });
                }
            });
        });
    </script>
    <main>
