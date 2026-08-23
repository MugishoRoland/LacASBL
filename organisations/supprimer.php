<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();
$id = (int) get('id');

try {
    $stmt = $pdo->prepare('DELETE FROM organisations_paysannes WHERE id_organisation = :id');
    $stmt->execute(['id' => $id]);
    flash('success', 'Organisation supprimée avec succès.');
} catch (PDOException $e) {
    flash('error', 'Suppression impossible : des bénéficiaires sont rattachés à cette organisation.');
}

rediriger('organisations/liste.php');
