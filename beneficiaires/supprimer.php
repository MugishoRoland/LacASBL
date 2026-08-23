<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();

$id = (int) get('id');

try {
    $stmt = $pdo->prepare('DELETE FROM beneficiaires WHERE id_beneficiaire = :id');
    $stmt->execute(['id' => $id]);
    flash('success', 'Bénéficiaire supprimé avec succès.');
} catch (PDOException $e) {
    flash('error', 'Impossible de supprimer ce bénéficiaire : des distributions y sont associées.');
}

rediriger('beneficiaires/liste.php');
