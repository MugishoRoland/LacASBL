<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();
$kits = $pdo->query('SELECT * FROM kits ORDER BY type')->fetchAll();

$pageTitle = 'Kits';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kits &amp; intrants</h3>
            <p class="text-muted mb-0">Articles distribués aux bénéficiaires (alphabétisation, AGR, encadreurs...)</p>
        </div>
        <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
        <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau kit</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Type</th><th>Description</th><th>Unité</th><th>Stock disponible</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($kits)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun kit enregistré</td></tr>
                <?php endif; ?>
                <?php foreach ($kits as $k): ?>
                    <tr>
                        <td><?= e($k['type']) ?></td>
                        <td class="text-muted small"><?= e($k['description'] ?? '-') ?></td>
                        <td><?= e($k['unite']) ?></td>
                        <td>
                            <span class="badge <?= $k['stock_disponible'] < 20 ? 'bg-danger' : 'bg-success' ?>">
                                <?= (int)$k['stock_disponible'] ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
                            <a href="modifier.php?id=<?= (int)$k['id_kit'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="supprimer.php?id=<?= (int)$k['id_kit'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
