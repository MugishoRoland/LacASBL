<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'agent_terrain']);
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare('SELECT * FROM beneficiaires WHERE id_beneficiaire = :id');
$stmt->execute(['id' => $id]);
$beneficiaire = $stmt->fetch();

if (!$beneficiaire) {
    flash('error', 'Bénéficiaire introuvable.');
    rediriger('beneficiaires/liste.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom');
    $sexe = post('sexe');
    $age = post('age');
    $communaute = post('communaute');
    $village = post('village');
    $idOrganisation = post('id_organisation') ?: null;
    $idCentre = post('id_centre');

    if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!in_array($sexe, ['M', 'F'], true)) $erreurs[] = 'Le sexe doit être précisé.';
    if ($idCentre === '') $erreurs[] = 'Le centre de rattachement est obligatoire.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare(
            'UPDATE beneficiaires SET nom=:nom, sexe=:sexe, age=:age, communaute=:communaute,
             village=:village, id_organisation=:id_organisation, id_centre=:id_centre
             WHERE id_beneficiaire=:id'
        );
        $stmt->execute([
            'nom' => $nom, 'sexe' => $sexe, 'age' => $age !== '' ? (int)$age : null,
            'communaute' => $communaute ?: null, 'village' => $village ?: null,
            'id_organisation' => $idOrganisation, 'id_centre' => (int)$idCentre, 'id' => $id,
        ]);
        flash('success', 'Bénéficiaire mis à jour avec succès.');
        rediriger('beneficiaires/liste.php');
    }
}

$organisations = $pdo->query('SELECT id_organisation, nom FROM organisations_paysannes ORDER BY nom')->fetchAll();
$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();

$pageTitle = 'Modifier le bénéficiaire';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-pencil"></i> Modifier : <?= e($beneficiaire['nom']) ?>
        <span class="badge bg-light text-dark border"><?= e($beneficiaire['identifiant_unique']) ?></span></h3>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($beneficiaire['nom']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sexe *</label>
                    <select name="sexe" class="form-select" required>
                        <option value="F" <?= $beneficiaire['sexe'] === 'F' ? 'selected' : '' ?>>Féminin</option>
                        <option value="M" <?= $beneficiaire['sexe'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Âge</label>
                    <input type="number" min="0" max="120" name="age" class="form-control" value="<?= e((string)$beneficiaire['age']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Communauté</label>
                    <input type="text" name="communaute" class="form-control" value="<?= e($beneficiaire['communaute']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Village</label>
                    <input type="text" name="village" class="form-control" value="<?= e($beneficiaire['village']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Organisation paysanne</label>
                    <select name="id_organisation" class="form-select">
                        <option value="">-- Aucune --</option>
                        <?php foreach ($organisations as $o): ?>
                            <option value="<?= (int)$o['id_organisation'] ?>" <?= $beneficiaire['id_organisation'] == $o['id_organisation'] ? 'selected' : '' ?>><?= e($o['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Centre de rattachement *</label>
                    <select name="id_centre" class="form-select" required>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>" <?= $beneficiaire['id_centre'] == $c['id_centre'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Enregistrer les modifications</button>
                <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
