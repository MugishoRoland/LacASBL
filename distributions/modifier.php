<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'agent_terrain']);
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare('SELECT * FROM distributions WHERE id_distribution = :id');
$stmt->execute(['id' => $id]);
$distribution = $stmt->fetch();

if (!$distribution) {
    flash('error', 'Distribution introuvable.');
    rediriger('distributions/liste.php');
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idBeneficiaire = post('id_beneficiaire');
    $idCentre = post('id_centre');
    $dateDistribution = post('date_distribution');
    $statut = post('statut');
    $observation = post('observation');

    if ($idBeneficiaire === '') $erreurs[] = 'Le bénéficiaire est obligatoire.';
    if ($idCentre === '') $erreurs[] = 'Le centre est obligatoire.';
    if ($dateDistribution === '') $erreurs[] = 'La date est obligatoire.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare(
            'UPDATE distributions SET id_beneficiaire=:beneficiaire, id_centre=:centre, date_distribution=:date,
             statut=:statut, observation=:observation WHERE id_distribution=:id'
        );
        $stmt->execute([
            'beneficiaire' => (int)$idBeneficiaire, 'centre' => (int)$idCentre, 'date' => $dateDistribution,
            'statut' => $statut, 'observation' => $observation ?: null, 'id' => $id,
        ]);
        flash('success', 'Distribution mise à jour avec succès.');
        rediriger('distributions/liste.php');
    }
}

$beneficiaires = $pdo->query(
    'SELECT b.id_beneficiaire, b.nom, b.identifiant_unique, b.id_centre, c.nom AS centre_nom
     FROM beneficiaires b LEFT JOIN centres c ON c.id_centre = b.id_centre ORDER BY b.nom'
)->fetchAll();
$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();

// Kits déjà associés (affichage en lecture seule ; modification via la fiche de détail)
$stmtKits = $pdo->prepare(
    'SELECT k.type, dk.quantite FROM distribution_kits dk JOIN kits k ON k.id_kit = dk.id_kit WHERE dk.id_distribution = :id'
);
$stmtKits->execute(['id' => $id]);
$kitsAssocies = $stmtKits->fetchAll();

$pageTitle = 'Modifier la distribution';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-pencil"></i> Modifier la distribution #<?= $id ?></h3>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bénéficiaire *</label>
                    <select name="id_beneficiaire" id="selectBeneficiaire" class="form-select" required>
                        <?php foreach ($beneficiaires as $b): ?>
                            <option value="<?= (int)$b['id_beneficiaire'] ?>"
                                data-centre-id="<?= (int)$b['id_centre'] ?>"
                                data-centre-nom="<?= e($b['centre_nom'] ?? '') ?>"
                                <?= $distribution['id_beneficiaire'] == $b['id_beneficiaire'] ? 'selected' : '' ?>>
                                <?= e($b['nom']) ?> (<?= e($b['identifiant_unique']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="infoCentreBeneficiaire" class="alert alert-light border py-2 px-3 mt-2 mb-0 d-none">
                        <i class="bi bi-geo-alt text-primary"></i> Centre de rattachement : <strong id="nomCentreAffiche"></strong>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Centre *</label>
                    <select name="id_centre" id="selectCentre" class="form-select" required>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>" <?= $distribution['id_centre'] == $c['id_centre'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Rempli automatiquement à partir du centre de rattachement du bénéficiaire ; modifiable si besoin.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de distribution *</label>
                    <input type="date" name="date_distribution" class="form-control" required value="<?= e($distribution['date_distribution']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="planifiee" <?= $distribution['statut']==='planifiee'?'selected':'' ?>>Planifiée</option>
                        <option value="validee" <?= $distribution['statut']==='validee'?'selected':'' ?>>Validée</option>
                        <option value="annulee" <?= $distribution['statut']==='annulee'?'selected':'' ?>>Annulée</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Kits associés</label>
                    <ul class="list-group">
                        <?php foreach ($kitsAssocies as $k): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= e($k['type']) ?></span>
                                <span class="badge bg-light text-dark border">x<?= (int)$k['quantite'] ?></span>
                            </li>
                        <?php endforeach; ?>
                        <?php if (empty($kitsAssocies)): ?>
                            <li class="list-group-item text-muted">Aucun kit associé</li>
                        <?php endif; ?>
                    </ul>
                    <small class="text-muted">La modification des kits distribués se fait uniquement à la création de la distribution.</small>
                </div>

                <div class="col-12">
                    <label class="form-label">Observation</label>
                    <textarea name="observation" class="form-control" rows="2"><?= e($distribution['observation']) ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Enregistrer les modifications</button>
                <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<script>
// Affiche et sélectionne automatiquement le centre de rattachement du bénéficiaire choisi
const selectBeneficiaire = document.getElementById('selectBeneficiaire');
const selectCentre = document.getElementById('selectCentre');
const infoCentreBeneficiaire = document.getElementById('infoCentreBeneficiaire');
const nomCentreAffiche = document.getElementById('nomCentreAffiche');

function majInfoCentre() {
    const optionChoisie = selectBeneficiaire.options[selectBeneficiaire.selectedIndex];
    const nomCentre = optionChoisie ? optionChoisie.getAttribute('data-centre-nom') : '';
    if (nomCentre) {
        nomCentreAffiche.textContent = nomCentre;
        infoCentreBeneficiaire.classList.remove('d-none');
    } else {
        infoCentreBeneficiaire.classList.add('d-none');
    }
}

selectBeneficiaire.addEventListener('change', function () {
    const optionChoisie = this.options[this.selectedIndex];
    const idCentre = optionChoisie.getAttribute('data-centre-id');
    if (idCentre && idCentre !== '0') {
        selectCentre.value = idCentre;
    }
    majInfoCentre();
});

// Affichage initial (bénéficiaire déjà sélectionné à l'ouverture du formulaire)
majInfoCentre();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
