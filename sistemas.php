<?php
/**
 * Página de Sistemas Corporativos Coren-DF
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header" style="margin-bottom: 30px;">
    <div class="ramais-title">
        <h1>🖥️ Sistemas Corporativos Coren-DF</h1>
        <p><?php echo htmlspecialchars(getPageContent('sistemas_desc', 'Central de ferramentas e plataformas de trabalho para os servidores e colaboradores.')); ?></p>
    </div>
</div>

<div class="docs-grid">
    <!-- Card SEI! -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #e0f2fe; color: #0284c7; width: 70px; height: 70px; border-radius: 50%; font-size: 32px; font-weight: 800; line-height: 70px;">
                SEI
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                SEI!
            </div>
            <div class="doc-meta">
                Sistema Eletrônico de Informações - Tramitação de processos administrativos e assinaturas.
            </div>
        </div>
        <a href="https://sei.confe.org.br/" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #0284c7; color: #ffffff;">
            Acessar Sistema &rarr;
        </a>
    </div>

    <!-- Card Gestão Atendimento -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #ffedd5; color: #ea580c; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                👥
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Gestão Atendimento
            </div>
            <div class="doc-meta">
                Plataforma de gerenciamento e triagem de atendimento ao público do Coren-DF.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #ea580c; color: #ffffff;">
            Acessar Portal &rarr;
        </a>
    </div>

    <!-- Card Descentralização -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #ecfdf5; color: #059669; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                🌐
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Descentralização
            </div>
            <div class="doc-meta">
                Ferramentas de suporte e conexões para as subseções e regionais integradas.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #059669; color: #ffffff;">
            Acessar Plataforma &rarr;
        </a>
    </div>

    <!-- Card GLPI -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #f3e8ff; color: #7c3aed; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                🛠️
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                GLPI
            </div>
            <div class="doc-meta">
                Gestão de TI, Helpdesk, suporte a equipamentos e abertura de chamados técnicos de informática.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #7c3aed; color: #ffffff;">
            Acessar Helpdesk &rarr;
        </a>
    </div>

    <!-- Card Cloud docs -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #e0f2fe; color: #0369a1; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                ☁️
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Cloud docs
            </div>
            <div class="doc-meta">
                Compartilhamento em nuvem, armazenamento de arquivos, atas e planilhas de trabalho.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #0369a1; color: #ffffff;">
            Abrir Nuvem &rarr;
        </a>
    </div>

    <!-- Card GPWEB -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #fef3c7; color: #d97706; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                📈
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                GPWEB
            </div>
            <div class="doc-meta">
                Gestão de Projetos e Planejamento Estratégico Organizacional do Coren-DF.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #d97706; color: #ffffff;">
            Acessar Projetos &rarr;
        </a>
    </div>

    <!-- Card Material de Expediente -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #f1f5f9; color: #475569; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                📦
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Material de Expediente
            </div>
            <div class="doc-meta">
                Solicitações de materiais, papelaria, insumos de escritório e suprimentos de almoxarifado.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #475569; color: #ffffff;">
            Pedir Material &rarr;
        </a>
    </div>

    <!-- Card Cota parte - COFEN -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #dcfce7; color: #16a34a; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                📊
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Cota parte - COFEN
            </div>
            <div class="doc-meta">
                Controle financeiro de cota-parte, repasses estatutários e conciliações com o COFEN.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #16a34a; color: #ffffff;">
            Acessar Dados &rarr;
        </a>
    </div>

    <!-- Card IMMAIL -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #e0f2fe; color: #0284c7; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                💬
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                IMMAIL
            </div>
            <div class="doc-meta">
                Plataforma de mensagens instantâneas e chat corporativo para comunicação interna rápida.
            </div>
        </div>
        <a href="#" target="_blank" class="doc-download-btn" style="width: 100%; background-color: #0284c7; color: #ffffff;">
            Abrir Chat &rarr;
        </a>
    </div>

    <!-- Card Painel Administrativo -->
    <div class="doc-card" style="align-items: center; text-align: center; justify-content: space-between;">
        <div style="width: 100%; display: flex; flex-direction: column; align-items: center;">
            <div class="doc-icon generic" style="background-color: #ecfdf5; color: #10b981; width: 70px; height: 70px; border-radius: 50%; font-size: 32px;">
                ⚙️
            </div>
            <div class="doc-title" style="margin-top: 15px; font-size: 16px;">
                Painel da Intranet
            </div>
            <div class="doc-meta">
                Gerencie notícias, ramais, aniversariantes, documentos e banners exibidos no portal da intranet.
            </div>
        </div>
        <a href="/intranet/admin/index.php" class="doc-download-btn" style="width: 100%; background-color: #10b981; color: #ffffff;">
            Painel Admin &rarr;
        </a>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
