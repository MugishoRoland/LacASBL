<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'agent_terrain']);
$pdo = Database::getConnexion();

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
        $identifiant = genererIdentifiantBeneficiaire($pdo);
        $stmt = $pdo->prepare(
            'INSERT INTO beneficiaires (identifiant_unique, nom, sexe, age, communaute, village, id_organisation, id_centre)
             VALUES (:identifiant, :nom, :sexe, :age, :communaute, :village, :id_organisation, :id_centre)'
        );
        $stmt->execute([
            'identifiant'    => $identifiant,
            'nom'            => $nom,
            'sexe'           => $sexe,
            'age'            => $age !== '' ? (int)$age : null,
            'communaute'     => $communaute ?: null,
            'village'        => $village ?: null,
            'id_organisation'=> $idOrganisation,
            'id_centre'      => (int)$idCentre,
        ]);
        flash('success', 'Bénéficiaire enregistré avec l\'identifiant ' . $identifiant . '.');
        rediriger('beneficiaires/liste.php');
    }
}

$organisations = $pdo->query('SELECT id_organisation, nom FROM organisations_paysannes ORDER BY nom')->fetchAll();
$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();

$pageTitle = 'Nouveau bénéficiaire';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-person-plus"></i> Nouveau bénéficiaire</h3>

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
                    <input type="text" name="nom" class="form-control" required value="<?= e($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sexe *</label>
                    <select name="sexe" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <option value="F">Féminin</option>
                        <option value="M">Masculin</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Âge</label>
                    <input type="number" min="0" max="120" name="age" class="form-control" value="<?= e($_POST['age'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Communauté</label>
                    <input type="text" name="communaute" class="form-control" placeholder="Ex: Twa, Bantou" value="<?= e($_POST['communaute'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Village</label>
                    <input type="text" name="village" class="form-control" value="<?= e($_POST['village'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Organisation paysanne</label>
                    <select name="id_organisation" class="form-select">
                        <option value="">-- Aucune --</option>
                        <?php foreach ($organisations as $o): ?>
                            <option value="<?= (int)$o['id_organisation'] ?>"><?= e($o['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Centre de rattachement *</label>
                    <select name="id_centre" class="form-select" required>
                        <option value="">-- Choisir un centre --</option>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>"><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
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
