<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

// Statistiques générales
$totalBeneficiaires = $pdo->query('SELECT COUNT(*) c FROM beneficiaires')->fetch()['c'];
$totalCentres       = $pdo->query('SELECT COUNT(*) c FROM centres')->fetch()['c'];
$totalDistributions = $pdo->query('SELECT COUNT(*) c FROM distributions')->fetch()['c'];
$totalOrganisations = $pdo->query('SELECT COUNT(*) c FROM organisations_paysannes')->fetch()['c'];

// Répartition par sexe
$repartitionSexe = $pdo->query('SELECT sexe, COUNT(*) c FROM beneficiaires GROUP BY sexe')->fetchAll();

// Distributions récentes
$distributionsRecentes = $pdo->query(
    'SELECT d.id_distribution, d.date_distribution, d.statut, b.nom AS beneficiaire, c.nom AS centre
     FROM distributions d
     JOIN beneficiaires b ON b.id_beneficiaire = d.id_beneficiaire
     JOIN centres c ON c.id_centre = d.id_centre
     ORDER BY d.date_creation DESC LIMIT 8'
)->fetchAll();

// Centres pour la mini-carte du tableau de bord
$centres = $pdo->query('SELECT id_centre, nom, type, latitude, longitude FROM centres WHERE latitude IS NOT NULL')->fetchAll();

$pageTitle = 'Tableau de bord';
require __DIR__ . '/includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Tableau de bord</h3>
            <p class="text-muted mb-0">Vue d'ensemble des distributions humanitaires de LACasbl</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-lac-primary"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="text-muted small">Bénéficiaires</div>
                        <div class="fs-4 fw-bold"><?= (int)$totalBeneficiaires ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-lac-secondary"><i class="bi bi-buildings"></i></div>
                    <div>
                        <div class="text-muted small">Centres</div>
                        <div class="fs-4 fw-bold"><?= (int)$totalCentres ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-lac-accent"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="text-muted small">Distributions</div>
                        <div class="fs-4 fw-bold"><?= (int)$totalDistributions ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-lac-primary"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <div class="text-muted small">Organisations paysannes</div>
                        <div class="fs-4 fw-bold"><?= (int)$totalOrganisations ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3"><i class="bi bi-geo-alt"></i> Carte des centres</h6>
                <div id="carteDashboard"></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="table-responsive-card h-100">
                <h6 class="fw-semibold mb-3"><i class="bi bi-clock-history"></i> Dernières distributions</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr><th>Bénéficiaire</th><th>Centre</th><th>Date</th><th>Statut</th></tr>
                        </thead>
                        <tbody>
                        <?php if (empty($distributionsRecentes)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Aucune distribution enregistrée</td></tr>
                        <?php endif; ?>
                        <?php foreach ($distributionsRecentes as $d): ?>
                            <tr>
                                <td><?= e($d['beneficiaire']) ?></td>
                                <td><?= e($d['centre']) ?></td>
                                <td><?= formaterDate($d['date_distribution']) ?></td>
                                <td>
                                    <?php $badge = ['planifiee' => 'secondary', 'validee' => 'success', 'annulee' => 'danger'][$d['statut']] ?? 'secondary'; ?>
                                    <span class="badge bg-<?= $badge ?>"><?= e($d['statut']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="<?= BASE_URL ?>distributions/liste.php" class="btn btn-sm btn-outline-primary mt-2">Voir toutes les distributions</a>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const centres = <?= json_encode($centres) ?>;
    const carte = L.map('carteDashboard').setView([-5.95, 27.92], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(carte);

    centres.forEach(function (c) {
        if (c.latitude && c.longitude) {
            L.marker([c.latitude, c.longitude])
                .addTo(carte)
                .bindPopup('<strong>' + c.nom + '</strong><br>Type : ' + c.type);
        }
    });
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
