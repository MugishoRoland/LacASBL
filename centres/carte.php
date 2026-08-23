<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$centres = $pdo->query(
    'SELECT c.*, (SELECT COUNT(*) FROM beneficiaires b WHERE b.id_centre = c.id_centre) AS nb_beneficiaires,
            (SELECT COUNT(*) FROM distributions d WHERE d.id_centre = c.id_centre) AS nb_distributions
     FROM centres c'
)->fetchAll();

$pageTitle = 'Carte des centres';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-1"><i class="bi bi-geo-alt"></i> Carte des centres communautaires</h3>
    <p class="text-muted">Visualisation géographique de la couverture territoriale des interventions de LACasbl (territoire de Nyunzu)</p>

    <div class="table-responsive-card">
        <div id="carteCentres"></div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const centres = <?= json_encode($centres) ?>;
    const carte = L.map('carteCentres').setView([-5.95, 27.92], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(carte);

    const icones = {
        Alphabetisation: L.divIcon({className: '', html: '<div style="background:#1F4E79;color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="bi bi-book"></i></div>'}),
        CIC: L.divIcon({className: '', html: '<div style="background:#2E7D32;color:#fff;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.3)"><i class="bi bi-people"></i></div>'})
    };

    let bounds = [];
    centres.forEach(function (c) {
        if (c.latitude && c.longitude) {
            const marker = L.marker([c.latitude, c.longitude], {icon: icones[c.type] || undefined}).addTo(carte);
            marker.bindPopup(
                '<strong>' + c.nom + '</strong><br>' +
                'Type : ' + c.type + '<br>' +
                'Axe : ' + (c.axe || '-') + '<br>' +
                'Bénéficiaires : ' + c.nb_beneficiaires + '<br>' +
                'Distributions : ' + c.nb_distributions
            );
            bounds.push([c.latitude, c.longitude]);
        }
    });
    if (bounds.length > 0) {
        carte.fitBounds(bounds, {padding: [40, 40]});
    }
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
