<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'agent_terrain']);
$pdo = Database::getConnexion();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idBeneficiaire = post('id_beneficiaire');
    $idCentre = post('id_centre');
    $dateDistribution = post('date_distribution');
    $statut = post('statut') ?: 'planifiee';
    $observation = post('observation');
    $kitsIds = $_POST['kit_id'] ?? [];
    $kitsQuantites = $_POST['kit_quantite'] ?? [];

    if ($idBeneficiaire === '') $erreurs[] = 'Le bénéficiaire est obligatoire.';
    if ($idCentre === '') $erreurs[] = 'Le centre est obligatoire.';
    if ($dateDistribution === '') $erreurs[] = 'La date de distribution est obligatoire.';
    if (empty(array_filter($kitsIds))) $erreurs[] = 'Sélectionnez au moins un kit à distribuer.';

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO distributions (id_beneficiaire, id_centre, id_agent, date_distribution, statut, observation)
                 VALUES (:beneficiaire, :centre, :agent, :date, :statut, :observation)'
            );
            $stmt->execute([
                'beneficiaire' => (int)$idBeneficiaire,
                'centre'       => (int)$idCentre,
                'agent'        => utilisateurId(),
                'date'         => $dateDistribution,
                'statut'       => $statut,
                'observation'  => $observation ?: null,
            ]);
            $idDistribution = (int) $pdo->lastInsertId();

            $stmtKit = $pdo->prepare(
                'INSERT INTO distribution_kits (id_distribution, id_kit, quantite) VALUES (:distribution, :kit, :quantite)'
            );
            foreach ($kitsIds as $i => $idKit) {
                if ($idKit === '') continue;
                $quantite = max(1, (int)($kitsQuantites[$i] ?? 1));
                $stmtKit->execute(['distribution' => $idDistribution, 'kit' => (int)$idKit, 'quantite' => $quantite]);
            }

            $pdo->commit();
            flash('success', 'Distribution enregistrée avec succès.');
            rediriger('distributions/liste.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement : ' . $e->getMessage();
        }
    }
}

$beneficiaires = $pdo->query(
    'SELECT b.id_beneficiaire, b.nom, b.identifiant_unique, b.id_centre, c.nom AS centre_nom
     FROM beneficiaires b LEFT JOIN centres c ON c.id_centre = b.id_centre ORDER BY b.nom'
)->fetchAll();
$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();
$kits = $pdo->query('SELECT id_kit, type, stock_disponible FROM kits ORDER BY type')->fetchAll();

$pageTitle = 'Nouvelle distribution';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-box-seam"></i> Nouvelle distribution</h3>

    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <div class="table-responsive-card">
        <form method="post" id="formDistribution">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Bénéficiaire *</label>
                    <select name="id_beneficiaire" id="selectBeneficiaire" class="form-select" required>
                        <option value="">-- Choisir un bénéficiaire --</option>
                        <?php foreach ($beneficiaires as $b): ?>
                            <option value="<?= (int)$b['id_beneficiaire'] ?>"
                                data-centre-id="<?= (int)$b['id_centre'] ?>"
                                data-centre-nom="<?= e($b['centre_nom'] ?? '') ?>">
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
                        <option value="">-- Choisir un centre --</option>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>"><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="text-muted">Rempli automatiquement à partir du centre de rattachement du bénéficiaire ; modifiable si besoin.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Date de distribution *</label>
                    <input type="date" name="date_distribution" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="planifiee">Planifiée</option>
                        <option value="validee">Validée</option>
                        <option value="annulee">Annulée</option>
                    </select>
                </div>

                <div class="col-12">
                    <hr>
                    <label class="form-label fw-semibold">Kits distribués *</label>
                    <div id="ligneKits">
                        <div class="row g-2 mb-2 ligne-kit">
                            <div class="col-md-7">
                                <select name="kit_id[]" class="form-select">
                                    <option value="">-- Choisir un kit --</option>
                                    <?php foreach ($kits as $k): ?>
                                        <option value="<?= (int)$k['id_kit'] ?>"><?= e($k['type']) ?> (stock: <?= (int)$k['stock_disponible'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="number" name="kit_quantite[]" min="1" value="1" class="form-control" placeholder="Quantité">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-outline-danger w-100 btn-retirer-kit"><i class="bi bi-dash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btnAjouterKit" class="btn btn-sm btn-outline-primary mt-1">
                        <i class="bi bi-plus"></i> Ajouter un autre kit
                    </button>
                </div>

                <div class="col-12">
                    <label class="form-label">Observation</label>
                    <textarea name="observation" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Enregistrer la distribution</button>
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

selectBeneficiaire.addEventListener('change', function () {
    const optionChoisie = this.options[this.selectedIndex];
    const idCentre = optionChoisie.getAttribute('data-centre-id');
    const nomCentre = optionChoisie.getAttribute('data-centre-nom');

    if (idCentre && idCentre !== '0') {
        selectCentre.value = idCentre;
        nomCentreAffiche.textContent = nomCentre;
        infoCentreBeneficiaire.classList.remove('d-none');
    } else {
        infoCentreBeneficiaire.classList.add('d-none');
    }
});

document.getElementById('btnAjouterKit').addEventListener('click', function () {
    const conteneur = document.getElementById('ligneKits');
    const nouvelleLigne = conteneur.querySelector('.ligne-kit').cloneNode(true);
    nouvelleLigne.querySelectorAll('select, input').forEach(el => { el.value = el.tagName === 'INPUT' ? 1 : ''; });
    conteneur.appendChild(nouvelleLigne);
});

document.getElementById('ligneKits').addEventListener('click', function (e) {
    if (e.target.closest('.btn-retirer-kit')) {
        const lignes = document.querySelectorAll('.ligne-kit');
        if (lignes.length > 1) {
            e.target.closest('.ligne-kit').remove();
        }
    }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
