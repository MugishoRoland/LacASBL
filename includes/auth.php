<?php
/**
 * Gestion de l'authentification et des droits d'accès (RBAC simplifié)
 * LACasbl - Gestion et traçabilité des distributions humanitaires
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Vérifie si un utilisateur est actuellement connecté
 */


/**
 * Bloque l'accès à la page si l'utilisateur n'est pas connecté
 */
function exigerConnexion(): void
{
    if (!estConnecte()) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

/**
 * Bloque l'accès si l'utilisateur connecté n'a pas l'un des rôles autorisés
 * @param array $rolesAutorises Liste des rôles ayant accès à la page
 */
function exigerRole(array $rolesAutorises): void
{
    exigerConnexion();
    if (!in_array($_SESSION['utilisateur_role'], $rolesAutorises, true)) {
        http_response_code(403);
        require __DIR__ . '/../includes/header.php';
        echo '<div class="alert alert-danger m-4">Accès refusé : vous n\'avez pas les droits nécessaires pour consulter cette page.</div>';
        require __DIR__ . '/../includes/footer.php';
        exit;
    }
}

/**
 * Retourne le rôle de l'utilisateur connecté, ou null
 */
function utilisateurRole(): ?string
{
    return $_SESSION['utilisateur_role'] ?? null;
}

/**
 * Retourne l'identifiant de l'utilisateur connecté, ou null
 */
function utilisateurId(): ?int
{
    return $_SESSION['utilisateur_id'] ?? null;
}
