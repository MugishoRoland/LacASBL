<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare(
    'SELECT b.*, o.nom AS organisation, c.nom AS centre
     FROM beneficiaires b
     LEFT JOIN organisations_paysannes o ON o.id_organisation = b.id_organisation
     LEFT JOIN centres c ON c.id_centre = b.id_centre
     WHERE b.id_beneficiaire = :id'
);
$stmt->execute(['id' => $id]);
$beneficiaire = $stmt->fetch();

if (!$beneficiaire) {
    flash('error', 'Bénéficiaire introuvable.');
    rediriger('beneficiaires/liste.php');
}

// Historique des distributions du bénéficiaire (traçabilité)
$stmt = $pdo->prepare(
    'SELECT d.id_distribution, d.date_distribution, d.statut, c.nom AS centre, u.nom AS agent,
            GROUP_CONCAT(CONCAT(k.type, " (x", dk.quantite, ")") SEPARATOR ", ") AS kits
     FROM distributions d
     JOIN centres c ON c.id_centre = d.id_centre
     JOIN utilisateurs u ON u.id_utilisateur = d.id_agent
     LEFT JOIN distribution_kits dk ON dk.id_distribution = d.id_distribution
     LEFT JOIN kits k ON k.id_kit = dk.id_kit
     WHERE d.id_beneficiaire = :id
     GROUP BY d.id_distribution
     ORDER BY d.date_distribution DESC'
);
$stmt->execute(['id' => $id]);
$historique = $stmt->fetchAll();

$pageTitle = 'Fiche bénéficiaire';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-person-badge"></i> <?= e($beneficiaire['nom']) ?></h3>
        <a href="modifier.php?id=<?= $id ?>" class="btn btn-outline-primary"><i class="bi bi-pencil"></i> Modifier</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Informations générales</h6>
                <table class="table table-sm">
                    <tr><th>Identifiant unique</th><td><?= e($beneficiaire['identifiant_unique']) ?></td></tr>
                    <tr><th>Sexe</th><td><?= $beneficiaire['sexe'] === 'F' ? 'Féminin' : 'Masculin' ?></td></tr>
                    <tr><th>Âge</th><td><?= e((string)$beneficiaire['age']) ?></td></tr>
                    <tr><th>Communauté</th><td><?= e($beneficiaire['communaute'] ?? '-') ?></td></tr>
                    <tr><th>Village</th><td><?= e($beneficiaire['village'] ?? '-') ?></td></tr>
                    <tr><th>Organisation paysanne</th><td><?= e($beneficiaire['organisation'] ?? '-') ?></td></tr>
                    <tr><th>Centre</th><td><?= e($beneficiaire['centre'] ?? '-') ?></td></tr>
                    <tr><th>Date d'enregistrement</th><td><?= formaterDate($beneficiaire['date_enregistrement']) ?></td></tr>
                </table>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3"><i class="bi bi-clock-history"></i> Historique de traçabilité des distributions</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr><th>Date</th><th>Centre</th><th>Kits reçus</th><th>Agent</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($historique)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Aucune distribution enregistrée pour ce bénéficiaire</td></tr>
                        <?php endif; ?>
                        <?php foreach ($historique as $h): ?>
                            <tr>
                                <td><?= formaterDate($h['date_distribution']) ?></td>
                                <td><?= e($h['centre']) ?></td>
                                <td><?= e($h['kits'] ?? '-') ?></td>
                                <td><?= e($h['agent']) ?></td>
                                <td>
                                    <?php $badge = ['planifiee' => 'secondary', 'validee' => 'success', 'annulee' => 'danger'][$h['statut']] ?? 'secondary'; ?>
                                    <span class="badge bg-<?= $badge ?>"><?= e($h['statut']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
