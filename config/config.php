<?php
/**
 * Configuration générale de l'application
 * LACasbl - Gestion et traçabilité des distributions humanitaires
 */

// Affichage des erreurs (à désactiver en production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrage de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fuseau horaire
date_default_timezone_set('Africa/Lubumbashi');

// URL de base de l'application (à adapter selon l'environnement de déploiement)
define('BASE_URL', '/lacasbl_app/');

// Chemin racine du projet sur le serveur
define('ROOT_PATH', dirname(__DIR__));

// Nom de l'application
define('APP_NAME', 'LACasbl - Gestion des Distributions');
define('APP_SHORT_NAME', 'LACasbl');
define('ORG_FULL_NAME', 'Ligue Anti Chômage (LACasbl)');
define('PARTENAIRE', 'Programme Alimentaire Mondial (PAM/WFP)');

// Chemin vers le logo affiché sur la page d'accueil et l'en-tête
// Remplacez ce fichier par le logo réel de l'organisation
define('LOGO_PATH', BASE_URL . 'assets/img/logo.png');

// Rôles disponibles dans l'application
define('ROLES', [
    'administrateur' => 'Administrateur',
    'superviseur'    => 'Superviseur',
    'agent_terrain'  => 'Agent de terrain',
    'gestionnaire'   => 'Gestionnaire / Bailleur',
]);
