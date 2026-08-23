<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur']);
$pdo = Database::getConnexion();
$id = (int) get('id');

try {
    $stmt = $pdo->prepare('DELETE FROM centres WHERE id_centre = :id');
    $stmt->execute(['id' => $id]);
    flash('success', 'Centre supprimé avec succès.');
} catch (PDOException $e) {
    flash('error', 'Suppression impossible : des bénéficiaires ou distributions sont rattachés à ce centre.');
}

rediriger('centres/liste.php');
