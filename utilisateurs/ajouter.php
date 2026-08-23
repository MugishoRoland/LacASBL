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
    $email = post('email');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $role = post('role');
    $telephone = post('telephone');
    $idCentre = post('id_centre') ?: null;

    if ($nom === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = 'Email invalide.';
    if (strlen($motDePasse) < 6) $erreurs[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    if (!array_key_exists($role, ROLES)) $erreurs[] = 'Rôle invalide.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('SELECT COUNT(*) c FROM utilisateurs WHERE email = :email');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()['c'] > 0) {
            $erreurs[] = 'Cet email est déjà utilisé par un autre utilisateur.';
        }
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare(
            'INSERT INTO utilisateurs (nom, email, mot_de_passe, role, telephone, id_centre)
             VALUES (:nom, :email, :mdp, :role, :telephone, :centre)'
        );
        $stmt->execute([
            'nom' => $nom, 'email' => $email, 'mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'role' => $role, 'telephone' => $telephone ?: null, 'centre' => $idCentre,
        ]);
        flash('success', 'Utilisateur créé avec succès.');
        rediriger('utilisateurs/liste.php');
    }
}

$centres = $pdo->query('SELECT id_centre, nom FROM centres ORDER BY nom')->fetchAll();

$pageTitle = 'Nouvel utilisateur';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-person-plus"></i> Nouvel utilisateur</h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" name="nom" class="form-control" required value="<?= e($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="mot_de_passe" class="form-control" required minlength="6">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="<?= e($_POST['telephone'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rôle *</label>
                    <select name="role" class="form-select" required>
                        <?php foreach (ROLES as $val => $label): ?>
                            <option value="<?= e($val) ?>"><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Centre de rattachement</label>
                    <select name="id_centre" class="form-select">
                        <option value="">-- Aucun (siège) --</option>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= (int)$c['id_centre'] ?>"><?= e($c['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Créer l'utilisateur</button>
                <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
