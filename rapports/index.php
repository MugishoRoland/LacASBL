<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'gestionnaire']);
$pdo = Database::getConnexion();

$dateDebut = get('date_debut') ?: date('Y-m-01');
$dateFin = get('date_fin') ?: date('Y-m-d');

// Distributions par centre sur la période
$parCentre = $pdo->prepare(
    'SELECT c.nom AS centre, COUNT(d.id_distribution) AS total
     FROM distributions d JOIN centres c ON c.id_centre = d.id_centre
     WHERE d.date_distribution BETWEEN :debut AND :fin
     GROUP BY c.nom ORDER BY total DESC'
);
$parCentre->execute(['debut' => $dateDebut, 'fin' => $dateFin]);
$parCentre = $parCentre->fetchAll();

// Distributions par kit
$parKit = $pdo->prepare(
    'SELECT k.type AS kit, SUM(dk.quantite) AS total_quantite
     FROM distribution_kits dk
     JOIN kits k ON k.id_kit = dk.id_kit
     JOIN distributions d ON d.id_distribution = dk.id_distribution
     WHERE d.date_distribution BETWEEN :debut AND :fin
     GROUP BY k.type ORDER BY total_quantite DESC'
);
$parKit->execute(['debut' => $dateDebut, 'fin' => $dateFin]);
$parKit = $parKit->fetchAll();

// Répartition des bénéficiaires par sexe et par organisation
$parSexe = $pdo->query('SELECT sexe, COUNT(*) AS total FROM beneficiaires GROUP BY sexe')->fetchAll();

$pageTitle = 'Rapports';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-graph-up"></i> Rapports &amp; suivi-évaluation</h3>
            <p class="text-muted mb-0">Statistiques des distributions destinées au bailleur et à la direction</p>
        </div>
        <a href="export_csv.php?date_debut=<?= e($dateDebut) ?>&date_fin=<?= e($dateFin) ?>" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Exporter en CSV
        </a>
    </div>

    <div class="table-responsive-card mb-4">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small">Du</label>
                <input type="date" name="date_debut" class="form-control" value="<?= e($dateDebut) ?>">
            </div>
            <div class="col-auto">
                <label class="form-label small">Au</label>
                <input type="date" name="date_fin" class="form-control" value="<?= e($dateFin) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Filtrer</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Distributions par centre</h6>
                <table class="table table-sm">
                    <thead><tr><th>Centre</th><th>Nombre de distributions</th></tr></thead>
                    <tbody>
                    <?php foreach ($parCentre as $row): ?>
                        <tr><td><?= e($row['centre']) ?></td><td><?= (int)$row['total'] ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (empty($parCentre)): ?><tr><td colspan="2" class="text-muted text-center">Aucune donnée sur la période</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Quantités distribuées par type de kit</h6>
                <table class="table table-sm">
                    <thead><tr><th>Kit</th><th>Quantité totale</th></tr></thead>
                    <tbody>
                    <?php foreach ($parKit as $row): ?>
                        <tr><td><?= e($row['kit']) ?></td><td><?= (int)$row['total_quantite'] ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (empty($parKit)): ?><tr><td colspan="2" class="text-muted text-center">Aucune donnée sur la période</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3">Répartition des bénéficiaires par sexe (parité)</h6>
                <table class="table table-sm">
                    <thead><tr><th>Sexe</th><th>Nombre</th></tr></thead>
                    <tbody>
                    <?php foreach ($parSexe as $row): ?>
                        <tr><td><?= $row['sexe'] === 'F' ? 'Féminin' : 'Masculin' ?></td><td><?= (int)$row['total'] ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
