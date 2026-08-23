<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur']);
$pdo = Database::getConnexion();
$id = (int) get('id');

if ($id === utilisateurId()) {
    flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    rediriger('utilisateurs/liste.php');
}

try {
    $stmt = $pdo->prepare('DELETE FROM utilisateurs WHERE id_utilisateur = :id');
    $stmt->execute(['id' => $id]);
    flash('success', 'Utilisateur supprimé avec succès.');
} catch (PDOException $e) {
    flash('error', 'Suppression impossible : cet utilisateur a enregistré des distributions.');
}

rediriger('utilisateurs/liste.php');
