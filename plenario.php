<?php
/**
 * Página do Plenário Coren-DF (Gestão 2024-2026)
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header" style="margin-bottom: 40px;">
    <div class="ramais-title">
        <h1>🏛️ Plenário Coren-DF</h1>
        <p><?php echo htmlspecialchars(getPageContent('plenario_desc', 'Conselho de administração e representação institucional do Coren-DF para a gestão 2024-2026.')); ?></p>
    </div>
</div>

<!-- Seção da Diretoria -->
<h2 style="font-size:20px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:2px solid var(--secondary); padding-bottom:8px; display:flex; align-items:center; gap:8px;">
    💼 Diretoria Executiva
</h2>

<div class="docs-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); margin-bottom: 40px; gap: 24px;">
    <!-- Presidente -->
    <div class="doc-card" style="align-items: center; text-align: center; padding: 25px; justify-content: flex-start;">
        <div style="background-color: rgba(0, 114, 186, 0.08); color: rgb(0, 114, 186); width: 64px; height: 64px; border-radius: 50%; font-size: 28px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            👑
        </div>
        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--secondary); letter-spacing: 1px; margin-bottom: 8px;">Presidente</span>
        <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 5px;">Elissandro Noronha dos Santos</h3>
        <p style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Coren-DF 135645-ENF</p>
    </div>

    <!-- Secretário -->
    <div class="doc-card" style="align-items: center; text-align: center; padding: 25px; justify-content: flex-start;">
        <div style="background-color: rgba(0, 114, 186, 0.08); color: rgb(0, 114, 186); width: 64px; height: 64px; border-radius: 50%; font-size: 28px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            ✍️
        </div>
        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--secondary); letter-spacing: 1px; margin-bottom: 8px;">Secretário</span>
        <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 5px;">Alberto César da Silva Lopes</h3>
        <p style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Coren-DF 228653-ENF</p>
    </div>

    <!-- Tesoureira -->
    <div class="doc-card" style="align-items: center; text-align: center; padding: 25px; justify-content: flex-start;">
        <div style="background-color: rgba(0, 114, 186, 0.08); color: rgb(0, 114, 186); width: 64px; height: 64px; border-radius: 50%; font-size: 28px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px;">
            💰
        </div>
        <span style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--secondary); letter-spacing: 1px; margin-bottom: 8px;">Tesoureira</span>
        <h3 style="font-size: 17px; font-weight: 700; color: var(--primary); margin-bottom: 5px;">Valda Maria Costa Fumeiro</h3>
        <p style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Coren-DF 85107-TE</p>
    </div>
</div>

<!-- Conselheiros -->
<div class="featured-news" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; background-color: transparent; border: none; padding: 0;">
    <!-- Titulares -->
    <div style="background-color: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 25px;">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:2px solid var(--secondary); padding-bottom:8px; display:flex; align-items:center; gap:8px;">
            👥 Conselheiros Titulares
        </h2>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <?php
            $titulares = [
                "Elissandro Noronha dos Santos",
                "Alberto César da Silva Lopes",
                "Gilvan Ferreira de Meneses",
                "Fernando Carlos da Silva",
                "Polyanne Aparecida Alves Moita Vieira",
                "Valda Maria Costa Fumeiro",
                "Josiane Alves Jacob Saboia",
                "Cleidson de Sá Alves",
                "Adriano Araújo da Silva",
                "Jorge Viana de Sousa"
            ];
            foreach ($titulares as $t):
            ?>
                <div style="background-color: var(--bg); border:1px solid var(--border); border-radius:8px; padding:12px 16px; font-weight:600; color:var(--primary); display:flex; align-items:center; gap:10px; box-shadow: var(--shadow-sm);">
                    <span style="color:var(--secondary);">🔹</span> <?php echo htmlspecialchars($t); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Suplentes -->
    <div style="background-color: var(--card-bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 25px;">
        <h2 style="font-size:18px; font-weight:700; color:var(--primary); margin-bottom:20px; border-bottom:2px solid var(--secondary); padding-bottom:8px; display:flex; align-items:center; gap:8px;">
            👥 Conselheiros Suplentes
        </h2>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <?php
            $suplentes = [
                "Lorena Raizama Costa",
                "Igor Ribeiro de Oliveira",
                "Bruno Santos de Assis",
                "Tila Viana Fernandes Marques",
                "Francisco Ferreira Filho",
                "Lídia Câmara Peres",
                "Celi Maria da Silva",
                "Flávio Vitorino Martins da Costa",
                "Deusenice Barcelos Araújo",
                "Arilson Francisco de Oliveira",
                "Adriano Jailton da Silva"
            ];
            foreach ($suplentes as $s):
            ?>
                <div style="background-color: var(--bg); border:1px solid var(--border); border-radius:8px; padding:12px 16px; font-weight:500; color:var(--text); display:flex; align-items:center; gap:10px; box-shadow: var(--shadow-sm);">
                    <span style="color:var(--text-muted);">🔸</span> <?php echo htmlspecialchars($s); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
