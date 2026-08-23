<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerConnexion();
$pdo = Database::getConnexion();

$recherche = get('q');
$sql = 'SELECT b.*, o.nom AS organisation, c.nom AS centre
        FROM beneficiaires b
        LEFT JOIN organisations_paysannes o ON o.id_organisation = b.id_organisation
        LEFT JOIN centres c ON c.id_centre = b.id_centre';
$params = [];
if ($recherche !== '') {
    $sql .= ' WHERE b.nom LIKE ? OR b.identifiant_unique LIKE ? OR b.village LIKE ?';
    $valeurRecherche = '%' . $recherche . '%';
    $params = [$valeurRecherche, $valeurRecherche, $valeurRecherche];
}


$sql .= ' ORDER BY b.date_enregistrement DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$beneficiaires = $stmt->fetchAll();

$pageTitle = 'Bénéficiaires';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Bénéficiaires</h3>
            <p class="text-muted mb-0">Liste des personnes inscrites dans les programmes de LACasbl</p>
        </div>
        <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau bénéficiaire</a>
    </div>

    <div class="table-responsive-card">
        <form method="get" class="row g-2 mb-3">
            <div class="col-sm-6 col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Rechercher par nom, identifiant, village..." value="<?= e($recherche) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Rechercher</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Identifiant</th><th>Nom</th><th>Sexe</th><th>Âge</th>
                        <th>Village</th><th>Organisation</th><th>Centre</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($beneficiaires)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Aucun bénéficiaire trouvé</td></tr>
                <?php endif; ?>
                <?php foreach ($beneficiaires as $b): ?>
                    <tr>
                        <td><span class="badge bg-light text-dark border"><?= e($b['identifiant_unique']) ?></span></td>
                        <td><?= e($b['nom']) ?></td>
                        <td><?= e($b['sexe']) ?></td>
                        <td><?= e((string)$b['age']) ?></td>
                        <td><?= e($b['village']) ?></td>
                        <td><?= e($b['organisation'] ?? '-') ?></td>
                        <td><?= e($b['centre'] ?? '-') ?></td>
                        <td class="text-end">
                            <a href="voir.php?id=<?= (int)$b['id_beneficiaire'] ?>" class="btn btn-sm btn-outline-secondary" title="Voir"><i class="bi bi-eye"></i></a>
                            <a href="modifier.php?id=<?= (int)$b['id_beneficiaire'] ?>" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                            <?php if (in_array(utilisateurRole(), ['administrateur','superviseur'], true)): ?>
                            <a href="supprimer.php?id=<?= (int)$b['id_beneficiaire'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression" title="Supprimer"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
