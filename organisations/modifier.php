<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare('SELECT * FROM organisations_paysannes WHERE id_organisation = :id');
$stmt->execute(['id' => $id]);
$organisation = $stmt->fetch();

if (!$organisation) {
    flash('error', 'Organisation introuvable.');
    rediriger('organisations/liste.php');
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom');
    $groupement = post('groupement');
    $secteur = post('secteur');
    if ($nom === '') $erreurs[] = 'Le nom de l\'organisation est obligatoire.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('UPDATE organisations_paysannes SET nom=:nom, groupement=:groupement, secteur=:secteur WHERE id_organisation=:id');
        $stmt->execute(['nom' => $nom, 'groupement' => $groupement ?: null, 'secteur' => $secteur ?: null, 'id' => $id]);
        flash('success', 'Organisation mise à jour avec succès.');
        rediriger('organisations/liste.php');
    }
}

$pageTitle = 'Modifier l\'organisation';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-pencil"></i> Modifier : <?= e($organisation['nom']) ?></h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Nom de l'organisation *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($organisation['nom']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Groupement</label>
                    <input type="text" name="groupement" class="form-control" value="<?= e($organisation['groupement']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secteur</label>
                    <input type="text" name="secteur" class="form-control" value="<?= e($organisation['secteur']) ?>">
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
