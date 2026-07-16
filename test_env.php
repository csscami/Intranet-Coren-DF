<?php
/**
 * Script de Verificação de Ambiente (Test Environment)
 * Testa conexões, estruturas de tabela e permissões do sistema
 */

header('Content-Type: text/html; charset=utf-8');

$status = [];
$allOk = true;

// 1. Testar conexões
try {
    require_once __DIR__ . '/includes/db.php';
    $status[] = ["Conexão PDO (includes/db.php)", "Sucesso", "Banco conectado com sucesso."];
} catch (Exception $e) {
    $status[] = ["Conexão PDO (includes/db.php)", "Erro", "Erro ao carregar ou conectar: " . $e->getMessage()];
    $allOk = false;
}

// 2. Testar se as tabelas requeridas existem
if (isset($pdo)) {
    $tables = [
        'TB_USUARIO',
        'TB_DEPTO',
        'TB_RAMAL',
        'Tb_noticia',
        'TB_BANNER',
        'Tb_galeria',
        'TB_FOTOS',
        'TB_DOCUMENTOS',
        'TB_ANIVERSARIANTES'
    ];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT 1 FROM `$table` LIMIT 1");
            $status[] = ["Tabela '$table'", "Sucesso", "Tabela existe e está acessível."];
        } catch (PDOException $e) {
            $status[] = ["Tabela '$table'", "Erro", "Tabela não encontrada ou com erro: " . $e->getMessage()];
            $allOk = false;
        }
    }
}

// 3. Testar diretórios de upload e escrita
$dirs = [
    'uploads',
    'uploads/banners',
    'uploads/noticias',
    'uploads/galerias',
    'uploads/documentos',
    'uploads/aniversariantes'
];

foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (file_exists($path)) {
        if (is_writable($path)) {
            $status[] = ["Diretório '$dir'", "Sucesso", "Diretório existe e possui permissão de escrita."];
        } else {
            $status[] = ["Diretório '$dir'", "Erro", "Diretório existe, mas NÃO possui permissão de escrita."];
            $allOk = false;
        }
    } else {
        $status[] = ["Diretório '$dir'", "Erro", "Diretório não existe no servidor."];
        $allOk = false;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validação do Sistema - Intranet Coren-DF</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
        h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .item:last-child {
            border-bottom: none;
        }
        .title {
            font-weight: 600;
        }
        .desc {
            font-size: 12px;
            color: #64748b;
        }
        .badge {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge.sucesso {
            background-color: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }
        .badge.erro {
            background-color: rgba(239, 68, 68, 0.15);
            color: #ef4444;
        }
        .result-box {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            border-radius: 8px;
            font-weight: 700;
        }
        .result-box.ok {
            background-color: rgba(16, 185, 129, 0.1);
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .result-box.fail {
            background-color: rgba(239, 68, 68, 0.1);
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }
        .btn {
            display: inline-block;
            background-color: #0d9488;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 6px;
            margin-top: 15px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Validação Técnica de Ambiente</h1>
        
        <div>
            <?php foreach ($status as $s): ?>
                <div class="item">
                    <div>
                        <div class="title"><?php echo htmlspecialchars($s[0]); ?></div>
                        <div class="desc"><?php echo htmlspecialchars($s[2]); ?></div>
                    </div>
                    <span class="badge <?php echo strtolower($s[1]); ?>"><?php echo htmlspecialchars($s[1]); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($allOk): ?>
            <div class="result-box ok">
                ✅ Tudo está OK! O sistema está pronto para ser utilizado localmente.
                <br>
                <a href="index.php" class="btn">Acessar Portal da Intranet</a>
            </div>
        <?php else: ?>
            <div class="result-box fail">
                ❌ Falha na validação técnica! Verifique os erros acima e corrija antes de rodar.
                <br>
                <a href="setup.php" class="btn" style="background-color:#ef4444;">Rodar Instalador setup.php</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
