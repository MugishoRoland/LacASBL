<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom');
    $groupement = post('groupement');
    $secteur = post('secteur');

    if ($nom === '') $erreurs[] = 'Le nom de l\'organisation est obligatoire.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('INSERT INTO organisations_paysannes (nom, groupement, secteur) VALUES (:nom, :groupement, :secteur)');
        $stmt->execute(['nom' => $nom, 'groupement' => $groupement ?: null, 'secteur' => $secteur ?: null]);
        flash('success', 'Organisation paysanne ajoutée avec succès.');
        rediriger('organisations/liste.php');
    }
}

$pageTitle = 'Nouvelle organisation paysanne';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-diagram-3"></i> Nouvelle organisation paysanne</h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">Nom de l'organisation *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Groupement</label>
                    <input type="text" name="groupement" class="form-control" value="<?= e($_POST['groupement'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secteur</label>
                    <input type="text" name="secteur" class="form-control" value="<?= e($_POST['secteur'] ?? '') ?>">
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
