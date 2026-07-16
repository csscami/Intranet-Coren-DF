<?php
/**
 * Script de Configuração e Instalação da Intranet Coren-DF
 * Cria o banco de dados, tabelas, diretórios de upload e insere dados iniciais.
 */

header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '';

$status = [];
$success = true;

// 1. Tentar conectar ao MySQL
try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    $pdo->exec("SET NAMES utf8mb4");
    $status[] = ["Conexão com MySQL", "Sucesso", "Conectado ao servidor de banco de dados."];
} catch (PDOException $e) {
    $status[] = ["Conexão com MySQL", "Erro", "Não foi possível conectar: " . $e->getMessage()];
    $success = false;
}

// 2. Executar script SQL
if ($success) {
    try {
        $sqlPath = __DIR__ . '/database_setup.sql';
        if (!file_exists($sqlPath)) {
            throw new Exception("Arquivo database_setup.sql não foi encontrado no diretório: " . __DIR__);
        }
        
        $sql = file_get_contents($sqlPath);
        
        // PDO query() ou exec() para múltiplos statements pode ser instável dependendo do driver.
        // Vamos usar exec já que o PDO com mysql permite múltiplos statements em uma única string.
        $pdo->exec($sql);
        
        $status[] = ["Instalação do Banco de Dados", "Sucesso", "Banco 'intranet' e tabelas criados com dados iniciais populados."];
    } catch (Exception $e) {
        $status[] = ["Instalação do Banco de Dados", "Erro", "Falha ao rodar o script SQL: " . $e->getMessage()];
        $success = false;
    }
}

// 3. Criar pastas de uploads
$uploadFolders = [
    'uploads',
    'uploads/banners',
    'uploads/noticias',
    'uploads/galerias',
    'uploads/documentos',
    'uploads/aniversariantes'
];

foreach ($uploadFolders as $folder) {
    $path = __DIR__ . '/' . $folder;
    if (!file_exists($path)) {
        if (mkdir($path, 0777, true)) {
            $status[] = ["Criar pasta '$folder'", "Sucesso", "Diretório criado com permissões de escrita."];
        } else {
            $status[] = ["Criar pasta '$folder'", "Erro", "Falha ao criar o diretório."];
            $success = false;
        }
    } else {
        $status[] = ["Criar pasta '$folder'", "Informação", "Diretório já existe."];
    }
}

// 4. Criar imagens mockadas/placeholders nas pastas correspondentes para evitar imagens quebradas de início
if ($success) {
    $mockImages = [
        'uploads/banners/banner_campanha.jpg' => '#0d9488',
        'uploads/banners/banner_seguranca_ti.jpg' => '#0f172a',
        'uploads/noticias/campanha_valorizacao.jpg' => '#14b8a6',
        'uploads/noticias/atualizacao_cadastral.jpg' => '#3b82f6',
        'uploads/noticias/seguranca_ti.jpg' => '#64748b',
        'uploads/aniversariantes/avatar1.png' => '#ec4899',
        'uploads/aniversariantes/avatar2.png' => '#8b5cf6',
        'uploads/aniversariantes/avatar3.png' => '#10b981',
        'uploads/aniversariantes/avatar4.png' => '#f59e0b',
        'uploads/aniversariantes/avatar5.png' => '#ef4444',
        'uploads/galerias/posse_diretoria_1.jpg' => '#0284c7',
        'uploads/galerias/posse_diretoria_2.jpg' => '#0369a1',
        'uploads/galerias/posse_diretoria_3.jpg' => '#075985',
        'uploads/galerias/treinamento_sbv_1.jpg' => '#0f766e',
        'uploads/galerias/treinamento_sbv_2.jpg' => '#115e59'
    ];

    // Função simples para gerar uma imagem colorida caso a extensão GD esteja disponível
    function generatePlaceholderImage($path, $hexColor, $width = 800, $height = 400, $text = '') {
        if (function_exists('imagecreate')) {
            $hexColor = ltrim($hexColor, '#');
            $r = hexdec(substr($hexColor, 0, 2));
            $g = hexdec(substr($hexColor, 2, 2));
            $b = hexdec(substr($hexColor, 4, 2));
            
            $img = imagecreate($width, $height);
            $bg = imagecolorallocate($img, $r, $g, $b);
            $textColor = imagecolorallocate($img, 255, 255, 255);
            
            // Desenhar um texto simples se fornecido
            if (!empty($text)) {
                imagestring($img, 5, 20, 20, $text, $textColor);
            }
            
            if (strpos($path, '.jpg') !== false || strpos($path, '.jpeg') !== false) {
                imagejpeg($img, $path);
            } else {
                imagepng($img, $path);
            }
            imagedestroy($img);
            return true;
        } else {
            // Se GD não estiver disponível, cria um arquivo de texto vazio com o nome da imagem
            // para não dar erro 404, mas apenas um arquivo de 0 bytes
            file_put_contents($path, '');
            return false;
        }
    }

    foreach ($mockImages as $relPath => $color) {
        $absPath = __DIR__ . '/' . $relPath;
        if (!file_exists($absPath)) {
            $basename = basename($relPath);
            $gdUsed = generatePlaceholderImage($absPath, $color, 800, 400, "Coren-DF - " . $basename);
            $msg = $gdUsed ? "Gerado com GD (Imagem colorida)." : "Criado arquivo vazio de backup (extensão GD indisponível).";
            $status[] = ["Gerar arquivo mock '$basename'", "Sucesso", $msg];
        }
    }

    // Criar arquivos de documentos fictícios para download
    $mockDocs = [
        'uploads/documentos/Manual_de_Conduta_do_Servidor_CorenDF_2026.pdf',
        'uploads/documentos/Formulario_de_Requerimento_de_Ferias_RH.docx',
        'uploads/documentos/Politica_de_Seguranca_da_Informacao_TI_V2.pdf',
        'uploads/documentos/Instrucao_Normativa_Presidencia_01_2026.pdf'
    ];

    foreach ($mockDocs as $docRelPath) {
        $absPath = __DIR__ . '/' . $docRelPath;
        if (!file_exists($absPath)) {
            $docName = basename($docRelPath);
            file_put_contents($absPath, "Este é o conteúdo fictício do arquivo: " . $docName);
            $status[] = ["Gerar arquivo mock '$docName'", "Sucesso", "Arquivo de texto simulado criado."];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação Intranet Coren-DF</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: rgb(0, 114, 186);
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text: #334155;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 700px;
            background-color: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), #1e293b);
            padding: 30px;
            color: #ffffff;
            text-align: center;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            color: #94a3b8;
        }

        .content {
            padding: 30px;
        }

        .status-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
        }

        .status-item {
            display: flex;
            align-items: flex-start;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background-color: #fafafa;
        }

        .status-item.sucesso {
            border-left: 4px solid var(--success);
            background-color: rgba(16, 185, 129, 0.03);
        }

        .status-item.erro {
            border-left: 4px solid var(--danger);
            background-color: rgba(239, 68, 68, 0.03);
        }

        .status-item.informacao {
            border-left: 4px solid var(--info);
            background-color: rgba(59, 130, 246, 0.03);
        }

        .status-info {
            flex: 1;
        }

        .status-title {
            font-weight: 600;
            font-size: 15px;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .status-desc {
            font-size: 13px;
            color: #64748b;
        }

        .badge {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 4px;
            margin-left: 12px;
        }

        .badge.sucesso {
            background-color: rgba(16, 185, 129, 0.15);
            color: var(--success);
        }

        .badge.erro {
            background-color: rgba(239, 68, 68, 0.15);
            color: var(--danger);
        }

        .badge.informacao {
            background-color: rgba(59, 130, 246, 0.15);
            color: var(--info);
        }

        .footer-action {
            text-align: center;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            background-color: var(--secondary);
            color: #ffffff;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(13, 148, 136, 0.2);
        }

        .btn:hover {
            background-color: #0f766e;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(13, 148, 136, 0.3);
        }

        .btn.disabled {
            background-color: #94a3b8;
            cursor: not-allowed;
            pointer-events: none;
            box-shadow: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Configuração do Coren-DF Intranet</h1>
            <p>Verificação de ambiente, banco de dados e diretórios</p>
        </div>
        <div class="content">
            <ul class="status-list">
                <?php foreach ($status as $item): ?>
                    <li class="status-item <?php echo strtolower($item[1]); ?>">
                        <div class="status-info">
                            <div class="status-title"><?php echo htmlspecialchars($item[0]); ?></div>
                            <div class="status-desc"><?php echo htmlspecialchars($item[2]); ?></div>
                        </div>
                        <span class="badge <?php echo strtolower($item[1]); ?>"><?php echo htmlspecialchars($item[1]); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="footer-action">
                <?php if ($success): ?>
                    <a href="index.php" class="btn">Acessar Intranet Coren-DF</a>
                <?php else: ?>
                    <a href="#" class="btn disabled">Correção de Erros Necessária</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
