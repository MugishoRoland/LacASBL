<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur']);
$pdo = Database::getConnexion();

$id = (int) get('id');
$stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id_utilisateur = :id');
$stmt->execute(['id' => $id]);
$utilisateur = $stmt->fetch();

if (!$utilisateur) {
    flash('error', 'Utilisateur introuvable.');
    rediriger('utilisateurs/liste.php');
}

$erreurs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = post('nom');
    $email = post('email');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $role = post('role');
    $telephone = post('telephone');
    $idCentre = post('id_centre') ?: null;
    $actif = isset($_POST['actif']) ? 1 : 0;

    if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
    if (!array_key_exists($role, ROLES)) $erreurs[] = 'Rôle invalide.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT COUNT(*) c FROM utilisateurs WHERE email = :email AND id_utilisateur != :id');
        $stmt->execute(['email' => $email, 'id' => $id]);
        if ($stmt->fetch()['c'] > 0) $erreurs[] = 'Cet email est déjà utilisé par un autre utilisateur.';
    }

    if (empty($erreurs)) {
        if ($motDePasse !== '') {
            if (strlen($motDePasse) < 6) {
                $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE utilisateurs SET nom=:nom, email=:email, mot_de_passe=:mdp, role=:role,
                     telephone=:telephone, id_centre=:centre, actif=:actif WHERE id_utilisateur=:id'
                );
                $stmt->execute([
                    'nom' => $nom, 'email' => $email, 'mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
                    'role' => $role, 'telephone' => $telephone ?: null, 'centre' => $idCentre, 'actif' => $actif, 'id' => $id,
                ]);
            }
        } else {
            $stmt = $pdo->prepare(
                'UPDATE utilisateurs SET nom=:nom, email=:email, role=:role,
                 telephone=:telephone, id_centre=:centre, actif=:actif WHERE id_utilisateur=:id'
            );
            $stmt->execute([
                'nom' => $nom, 'email' => $email, 'role' => $role,
                'telephone' => $telephone ?: null, 'centre' => $idCentre, 'actif' => $actif, 'id' => $id,
            ]);
        }

        if (empty($erreurs)) {
            flash('success', 'Utilisateur mis à jour avec succès.');
            rediriger('utilisateurs/liste.php');
        }
    }
}

$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();

$pageTitle = 'Modifier l\'utilisateur';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-pencil"></i> Modifier : <?= e($utilisateur['nom']) ?></h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($utilisateur['nom']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="<?= e($utilisateur['email']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe" class="form-control" minlength="6" placeholder="Laisser vide pour ne pas modifier">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="<?= e($utilisateur['telephone']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rôle *</label>
                    <select name="role" class="form-select" required>
                        <?php foreach (ROLES as $val => $label): ?>
                            <option value="<?= e($val) ?>" <?= $utilisateur['role']===$val?'selected':'' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Centre de rattachement</label>
                    <select name="id_centre" class="form-select">
                        <option value="">-- Aucun (siège) --</option>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>" <?= $utilisateur['id_centre']==$c['id_centre']?'selected':'' ?>><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="actif" id="actif" class="form-check-input" <?= $utilisateur['actif']?'checked':'' ?>>
                        <label for="actif" class="form-check-label">Compte actif</label>
                    </div>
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
