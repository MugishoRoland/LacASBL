<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();
$id = (int) get('id');

try {
    $stmt = $pdo->prepare('DELETE FROM kits WHERE id_kit = :id');
    $stmt->execute(['id' => $id]);
    flash('success', 'Kit supprimé avec succès.');
} catch (PDOException $e) {
    flash('error', 'Suppression impossible : ce kit est référencé dans des distributions existantes.');
}

rediriger('kits/liste.php');
