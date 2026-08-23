<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$centres = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM beneficiaires b WHERE b.id_centre = c.id_centre) AS nb_beneficiaires
     FROM centres c ORDER BY c.nom'
)->fetchAll();

$pageTitle = 'Centres';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Centres communautaires</h3>
            <p class="text-muted mb-0">Centres d'alphabétisation et Centres d'Intérêt Commun (CIC)</p>
        </div>
        <div class="d-flex gap-2">
            <a href="carte.php" class="btn btn-outline-primary"><i class="bi bi-geo-alt"></i> Voir la carte</a>
            <?php if (utilisateurRole() === 'administrateur'): ?>
            <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau centre</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Nom</th><th>Type</th><th>Axe</th><th>Coordonnées</th><th>Bénéficiaires</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($centres)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucun centre enregistré</td></tr>
                <?php endif; ?>
                <?php foreach ($centres as $c): ?>
                    <tr>
                        <td><?= e($c['nom']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($c['type']) ?></span></td>
                        <td><?= e($c['axe'] ?? '-') ?></td>
                        <td class="small text-muted">
                            <?= $c['latitude'] !== null ? e($c['latitude']) . ', ' . e($c['longitude']) : 'Non renseignées' ?>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= (int)$c['nb_beneficiaires'] ?></span></td>
                        <td class="text-end">
                            <?php if (utilisateurRole() === 'administrateur'): ?>
                            <a href="modifier.php?id=<?= (int)$c['id_centre'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="supprimer.php?id=<?= (int)$c['id_centre'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression"><i class="bi bi-trash"></i></a>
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
