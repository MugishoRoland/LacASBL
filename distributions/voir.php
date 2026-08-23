<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare(
    'SELECT d.*, b.nom AS beneficiaire, b.identifiant_unique, c.nom AS centre, u.nom AS agent
     FROM distributions d
     JOIN beneficiaires b ON b.id_beneficiaire = d.id_beneficiaire
     JOIN centres c ON c.id_centre = d.id_centre
     JOIN utilisateurs u ON u.id_utilisateur = d.id_agent
     WHERE d.id_distribution = :id'
);
$stmt->execute(['id' => $id]);
$distribution = $stmt->fetch();

if (!$distribution) {
    flash('error', 'Distribution introuvable.');
    rediriger('distributions/liste.php');
}

$stmtKits = $pdo->prepare(
    'SELECT k.type, k.unite, dk.quantite FROM distribution_kits dk JOIN kits k ON k.id_kit = dk.id_kit WHERE dk.id_distribution = :id'
);
$stmtKits->execute(['id' => $id]);
$kits = $stmtKits->fetchAll();

$pageTitle = 'Détail de la distribution';
require __DIR__ . '/../includes/header.php';
$badge = ['planifiee' => 'secondary', 'validee' => 'success', 'annulee' => 'danger'][$distribution['statut']] ?? 'secondary';
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-box-seam"></i> Distribution #<?= (int)$distribution['id_distribution'] ?></h3>
        <span class="badge bg-<?= $badge ?> fs-6"><?= e($distribution['statut']) ?></span>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Informations</h6>
                <table class="table table-sm">
                    <tr><th>Bénéficiaire</th><td><?= e($distribution['beneficiaire']) ?> (<?= e($distribution['identifiant_unique']) ?>)</td></tr>
                    <tr><th>Centre</th><td><?= e($distribution['centre']) ?></td></tr>
                    <tr><th>Date de distribution</th><td><?= formaterDate($distribution['date_distribution']) ?></td></tr>
                    <tr><th>Agent responsable</th><td><?= e($distribution['agent']) ?></td></tr>
                    <tr><th>Observation</th><td><?= e($distribution['observation'] ?? '-') ?></td></tr>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Kits distribués</h6>
                <ul class="list-group">
                    <?php foreach ($kits as $k): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= e($k['type']) ?></span>
                            <span class="badge bg-light text-dark border">x<?= (int)$k['quantite'] ?> <?= e($k['unite']) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <?php if (empty($kits)): ?><li class="list-group-item text-muted">Aucun kit</li><?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

    <a href="liste.php" class="btn btn-outline-secondary mt-4"><i class="bi bi-arrow-left"></i> Retour à la liste</a>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
