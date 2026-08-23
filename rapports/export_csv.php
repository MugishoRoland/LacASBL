<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur', 'gestionnaire']);
$pdo = Database::getConnexion();

$dateDebut = get('date_debut') ?: date('Y-m-01');
$dateFin = get('date_fin') ?: date('Y-m-d');

$stmt = $pdo->prepare(
    'SELECT d.date_distribution, b.identifiant_unique, b.nom AS beneficiaire, b.sexe, c.nom AS centre,
            u.nom AS agent, d.statut, GROUP_CONCAT(CONCAT(k.type, " x", dk.quantite) SEPARATOR " | ") AS kits
     FROM distributions d
     JOIN beneficiaires b ON b.id_beneficiaire = d.id_beneficiaire
     JOIN centres c ON c.id_centre = d.id_centre
     JOIN utilisateurs u ON u.id_utilisateur = d.id_agent
     LEFT JOIN distribution_kits dk ON dk.id_distribution = d.id_distribution
     LEFT JOIN kits k ON k.id_kit = dk.id_kit
     WHERE d.date_distribution BETWEEN :debut AND :fin
     GROUP BY d.id_distribution
     ORDER BY d.date_distribution'
);
$stmt->execute(['debut' => $dateDebut, 'fin' => $dateFin]);
$lignes = $stmt->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="rapport_distributions_' . $dateDebut . '_' . $dateFin . '.csv"');

$sortie = fopen('php://output', 'w');
// BOM UTF-8 pour une ouverture correcte dans Excel
fprintf($sortie, chr(0xEF) . chr(0xBB) . chr(0xBF));

fputcsv($sortie, ['Date', 'Identifiant bénéficiaire', 'Nom bénéficiaire', 'Sexe', 'Centre', 'Agent', 'Statut', 'Kits distribués'], ';');
foreach ($lignes as $l) {
    fputcsv($sortie, [
        formaterDate($l['date_distribution']),
        $l['identifiant_unique'],
        $l['beneficiaire'],
        $l['sexe'],
        $l['centre'],
        $l['agent'],
        $l['statut'],
        $l['kits'] ?? '-',
    ], ';');
}
fclose($sortie);
exit;
