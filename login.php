<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (estConnecte()) {
    rediriger('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = post('email');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
        flash('error', 'Veuillez renseigner votre email et votre mot de passe.');
    } else {
        $pdo = Database::getConnexion();
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email AND actif = 1');
        $stmt->execute(['email' => $email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && $motDePasse === $utilisateur['mot_de_passe']) {
            session_regenerate_id(true);
            $_SESSION['utilisateur_id']    = $utilisateur['id_utilisateur'];
            $_SESSION['utilisateur_nom']   = $utilisateur['nom'];
            $_SESSION['utilisateur_role']  = $utilisateur['role'];
            $_SESSION['utilisateur_centre'] = $utilisateur['id_centre'];
            flash('success', 'Bienvenue, ' . $utilisateur['nom'] . ' !');
            rediriger('dashboard.php');
        } else {
            flash('error', 'Email ou mot de passe incorrect.');
        }
    }
}

$pageTitle = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <img src="<?= LOGO_PATH ?>" alt="Logo" style="height:64px" onerror="this.style.display='none'">
                <h4 class="mt-3 fw-bold">Connexion</h4>
                <p class="text-muted small mb-0"><?= e(APP_NAME) ?></p>
            </div>

            <?php afficherFlash(); ?>

            <form method="post" action="<?= BASE_URL ?>login.php" novalidate>
                <div class="mb-3">
                    <label class="form-label">Adresse email</label>
                    <input type="email" name="email" class="form-control" required autofocus
                           value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="mot_de_passe" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-box-arrow-in-right"></i> Se connecter
                </button>
            </form>
            <p class="text-center text-muted small mt-3 mb-0">
            </p>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

