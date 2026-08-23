
<?php
/**
 * Gestion de l'authentification et des droits d'accès
 */

// Vos nouvelles fonctions ici :
function estConnecte(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

// Le reste de vos fonctions existantes...


/**
 * Fonctions utilitaires communes
 * LACasbl - Gestion et traçabilité des distributions humanitaires
 */



/**
 * Nettoie une chaîne pour l'affichage HTML (protection XSS)
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Enregistre un message flash à afficher lors du prochain chargement de page
 */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Affiche et vide les messages flash en attente
 */
function afficherFlash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    foreach ($_SESSION['flash'] as $f) {
        $classe = match ($f['type']) {
            'success' => 'alert-success',
            'error'   => 'alert-danger',
            'warning' => 'alert-warning',
            default   => 'alert-info',
        };
        echo '<div class="alert ' . $classe . ' alert-dismissible fade show" role="alert">'
            . e($f['message'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    unset($_SESSION['flash']);
}

/**
 * Génère un identifiant unique de bénéficiaire au format LAC-AAAA-XXXXXX
 */
function genererIdentifiantBeneficiaire(PDO $pdo): string
{
    $annee = date('Y');
    $stmt = $pdo->query('SELECT COUNT(*) AS total FROM beneficiaires');
    $total = (int) $stmt->fetch()['total'] + 1;
    return sprintf('LAC-%s-%06d', $annee, $total);
}

/**
 * Formate une date au format jj/mm/aaaa
 */
function formaterDate(?string $date): string
{
    if (empty($date)) {
        return '-';
    }
    return date('d/m/Y', strtotime($date));
}

/**
 * Redirige vers une URL relative à BASE_URL et arrête l'exécution
 */
function rediriger(string $chemin): void
{
    header('Location: ' . BASE_URL . ltrim($chemin, '/'));
    exit;
}

/**
 * Récupère et nettoie une valeur POST
 */
function post(string $cle, string $defaut = ''): string
{
    return trim($_POST[$cle] ?? $defaut);
}

/**
 * Récupère et nettoie une valeur GET
 */
function get(string $cle, string $defaut = ''): string
{
    return trim($_GET[$cle] ?? $defaut);
}



