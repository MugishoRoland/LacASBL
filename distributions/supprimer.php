<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();
$id = (int) get('id');

$stmt = $pdo->prepare('DELETE FROM distributions WHERE id_distribution = :id');
$stmt->execute(['id' => $id]);
flash('success', 'Distribution supprimée avec succès.');

rediriger('distributions/liste.php');
