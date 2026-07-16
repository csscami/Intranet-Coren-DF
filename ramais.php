<?php
/**
 * Lista Telefônica / Ramais Corporativos Coren-DF
 */
require_once __DIR__ . '/includes/db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if ($search !== '') {
        $query = "SELECT r.*, d.DEPTO, d.ANDAR, d.LOCAL 
                  FROM `TB_RAMAL` r 
                  LEFT JOIN `TB_DEPTO` d ON r.ID_DEPTO = d.ID_DEPTO 
                  WHERE r.SITUACAO = 1 AND (
                      r.NOME LIKE :search OR 
                      r.RAMAL LIKE :search OR 
                      d.DEPTO LIKE :search
                  )
                  ORDER BY d.DEPTO ASC, r.NOME ASC";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['search' => '%' . $search . '%']);
    } else {
        $query = "SELECT r.*, d.DEPTO, d.ANDAR, d.LOCAL 
                  FROM `TB_RAMAL` r 
                  LEFT JOIN `TB_DEPTO` d ON r.ID_DEPTO = d.ID_DEPTO 
                  WHERE r.SITUACAO = 1
                  ORDER BY d.DEPTO ASC, r.NOME ASC";
        $stmt = $pdo->query($query);
    }
    $ramais = $stmt->fetchAll();
} catch (PDOException $e) {
    $ramais = [];
    $error = "Erro ao buscar ramais: " . $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="ramais-header">
    <div class="ramais-title">
        <h1>📞 Ramais e Contatos Internos</h1>
        <p>Encontre ramais de colaboradores e setores do Coren-DF</p>
    </div>
    
    <div class="search-filter-box">
        <form action="ramais.php" method="GET" style="display:flex; width:100%; gap:10px;">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Pesquise por nome, ramal ou departamento...">
            <button type="submit" class="search-btn">Filtrar</button>
            <?php if ($search !== ''): ?>
                <a href="ramais.php" class="btn btn-secondary" style="padding: 10px 15px;">Limpar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="table-container">
    <?php if (!empty($ramais)): ?>
        <table>
            <thead>
                <tr>
                    <th>Nome / Posição</th>
                    <th>Departamento</th>
                    <th>Localização / Andar</th>
                    <th>Ramal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ramais as $ramal): ?>
                    <tr>
                        <td style="font-weight: 600; color: var(--primary);">
                            <?php echo htmlspecialchars($ramal['NOME']); ?>
                        </td>
                        <td>
                            <span class="depto-tag"><?php echo htmlspecialchars($ramal['DEPTO'] ?? 'Não informado'); ?></span>
                        </td>
                        <td style="color: var(--text-muted);">
                            📍 <?php echo htmlspecialchars(($ramal['LOCAL'] ?? 'Sede') . ($ramal['ANDAR'] ? ' - ' . $ramal['ANDAR'] : '')); ?>
                        </td>
                        <td>
                            <span class="ramal-tag"><?php echo htmlspecialchars($ramal['RAMAL']); ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align: center; padding: 50px 20px; color: var(--text-muted);">
            🔍 Nenhum ramal ou contato encontrado para "<strong><?php echo htmlspecialchars($search); ?></strong>".
        </div>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
