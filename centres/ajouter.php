<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur']);
$pdo = Database::getConnexion();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom');
    $type = post('type');
    $axe = post('axe');
    $latitude = post('latitude');
    $longitude = post('longitude');

    if ($nom === '') $erreurs[] = 'Le nom du centre est obligatoire.';
    if (!in_array($type, ['Alphabetisation', 'CIC'], true)) $erreurs[] = 'Le type de centre est invalide.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare(
            'INSERT INTO centres (nom, type, axe, latitude, longitude) VALUES (:nom, :type, :axe, :latitude, :longitude)'
        );
        $stmt->execute([
            'nom' => $nom, 'type' => $type, 'axe' => $axe ?: null,
            'latitude' => $latitude !== '' ? (float)$latitude : null,
            'longitude' => $longitude !== '' ? (float)$longitude : null,
        ]);
        flash('success', 'Centre ajouté avec succès.');
        rediriger('centres/liste.php');
    }
}

$pageTitle = 'Nouveau centre';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-buildings"></i> Nouveau centre communautaire</h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom du centre *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="Alphabetisation">Centre d'alphabétisation</option>
                        <option value="CIC">Centre d'Intérêt Commun (CIC)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Axe</label>
                    <input type="text" name="axe" class="form-control" placeholder="Ex: Nyunzu centre" value="<?= e($_POST['axe'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Latitude</label>
                    <input type="text" name="latitude" class="form-control" placeholder="Ex: -5.9167" value="<?= e($_POST['latitude'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Longitude</label>
                    <input type="text" name="longitude" class="form-control" placeholder="Ex: 27.9667" value="<?= e($_POST['longitude'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <small class="text-muted"><i class="bi bi-info-circle"></i> Les coordonnées GPS permettent d'afficher ce centre sur la carte interactive.</small>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Enregistrer</button>
                <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
