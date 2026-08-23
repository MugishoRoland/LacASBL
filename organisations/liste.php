<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$organisations = $pdo->query(
    'SELECT o.*, (SELECT COUNT(*) FROM beneficiaires b WHERE b.id_organisation = o.id_organisation) AS nb_beneficiaires
     FROM organisations_paysannes o ORDER BY o.nom'
)->fetchAll();

$pageTitle = 'Organisations paysannes';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Organisations paysannes</h3>
            <p class="text-muted mb-0">Groupements paysans auxquels appartiennent les bénéficiaires</p>
        </div>
        <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
        <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle organisation</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Nom</th><th>Groupement</th><th>Secteur</th><th>Bénéficiaires</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($organisations)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucune organisation enregistrée</td></tr>
                <?php endif; ?>
                <?php foreach ($organisations as $o): ?>
                    <tr>
                        <td><?= e($o['nom']) ?></td>
                        <td><?= e($o['groupement'] ?? '-') ?></td>
                        <td><?= e($o['secteur'] ?? '-') ?></td>
                        <td><span class="badge bg-light text-dark border"><?= (int)$o['nb_beneficiaires'] ?></span></td>
                        <td class="text-end">
                            <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
                            <a href="modifier.php?id=<?= (int)$o['id_organisation'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="supprimer.php?id=<?= (int)$o['id_organisation'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression"><i class="bi bi-trash"></i></a>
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
