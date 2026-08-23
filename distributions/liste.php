<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$statutFiltre = get('statut');
$dateFiltre = get('date');

$sql = 'SELECT d.*, b.nom AS beneficiaire, b.identifiant_unique, c.nom AS centre, u.nom AS agent
        FROM distributions d
        JOIN beneficiaires b ON b.id_beneficiaire = d.id_beneficiaire
        JOIN centres c ON c.id_centre = d.id_centre
        JOIN utilisateurs u ON u.id_utilisateur = d.id_agent';
$conditions = [];
$params = [];

if ($statutFiltre !== '' && in_array($statutFiltre, ['planifiee', 'validee', 'annulee'], true)) {
    $conditions[] = 'd.statut = :statut';
    $params['statut'] = $statutFiltre;
}
if ($dateFiltre !== '') {
    $conditions[] = 'd.date_distribution = :date';
    $params['date'] = $dateFiltre;
}
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY d.date_distribution DESC, d.id_distribution DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$distributions = $stmt->fetchAll();

// Total des distributions pour la date filtrée (utile pour un contrôle rapide sur le terrain)
$totalPourDate = $dateFiltre !== '' ? count($distributions) : null;

$pageTitle = 'Distributions';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Distributions</h3>
            <p class="text-muted mb-0">Opérations d'attribution de kits aux bénéficiaires</p>
        </div>
        <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle distribution</a>
    </div>

    <div class="table-responsive-card">
        <form method="get" class="row g-2 align-items-end mb-3">
            <div class="col-auto">
                <label class="form-label small mb-1">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="planifiee" <?= $statutFiltre==='planifiee'?'selected':'' ?>>Planifiée</option>
                    <option value="validee" <?= $statutFiltre==='validee'?'selected':'' ?>>Validée</option>
                    <option value="annulee" <?= $statutFiltre==='annulee'?'selected':'' ?>>Annulée</option>
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label small mb-1">Date de distribution</label>
                <input type="date" name="date" class="form-control" value="<?= e($dateFiltre) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
            <div class="col-auto">
                <a href="?date=<?= date('Y-m-d') ?>" class="btn btn-outline-primary"><i class="bi bi-calendar-check"></i> Aujourd'hui</a>
            </div>
            <?php if ($statutFiltre !== '' || $dateFiltre !== ''): ?>
            <div class="col-auto">
                <a href="liste.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Réinitialiser</a>
            </div>
            <?php endif; ?>
        </form>

        <?php if ($dateFiltre !== ''): ?>
            <div class="alert alert-info py-2">
                <i class="bi bi-info-circle"></i>
                <strong><?= (int)$totalPourDate ?></strong> distribution(s) enregistrée(s) le
                <strong><?= formaterDate($dateFiltre) ?></strong>.
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Date</th><th>Bénéficiaire</th><th>Centre</th><th>Agent</th><th>Statut</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($distributions)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Aucune distribution trouvée</td></tr>
                <?php endif; ?>
                <?php foreach ($distributions as $d): ?>
                    <tr>
                        <td><?= formaterDate($d['date_distribution']) ?></td>
                        <td><?= e($d['beneficiaire']) ?> <span class="text-muted small">(<?= e($d['identifiant_unique']) ?>)</span></td>
                        <td><?= e($d['centre']) ?></td>
                        <td><?= e($d['agent']) ?></td>
                        <td>
                            <?php $badge = ['planifiee' => 'secondary', 'validee' => 'success', 'annulee' => 'danger'][$d['statut']] ?? 'secondary'; ?>
                            <span class="badge bg-<?= $badge ?>"><?= e($d['statut']) ?></span>
                        </td>
                        <td class="text-end">
                            <a href="voir.php?id=<?= (int)$d['id_distribution'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                            <a href="modifier.php?id=<?= (int)$d['id_distribution'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
                            <a href="supprimer.php?id=<?= (int)$d['id_distribution'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression"><i class="bi bi-trash"></i></a>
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
