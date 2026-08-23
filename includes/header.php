<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_SHORT_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= isLoggedIn() ? BASE_URL . 'dashboard.php' : BASE_URL . 'index.php' ?>">
            <img src="<?= LOGO_PATH ?>" alt="Logo <?= e(APP_SHORT_NAME) ?>" class="app-logo-nav" onerror="this.style.display='none'">
            <span class="fw-semibold"><?= e(APP_SHORT_NAME) ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php if (estConnecte()): ?>
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>dashboard.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>beneficiaires/liste.php"><i class="bi bi-people"></i> Bénéficiaires</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>distributions/liste.php"><i class="bi bi-box-seam"></i> Distributions</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>centres/carte.php"><i class="bi bi-geo-alt"></i> Carte des centres</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>centres/liste.php"><i class="bi bi-buildings"></i> Centres</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>organisations/liste.php"><i class="bi bi-diagram-3"></i> Organisations paysannes</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>kits/liste.php"><i class="bi bi-box"></i> Kits</a></li>
                <?php if (in_array(utilisateurRole(), ['administrateur','superviseur','gestionnaire'], true)): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>rapports/index.php"><i class="bi bi-graph-up"></i> Rapports</a></li>
                <?php endif; ?>
                <?php if (utilisateurRole() === 'administrateur'): ?>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>utilisateurs/liste.php"><i class="bi bi-person-gear"></i> Utilisateurs</a></li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= e($_SESSION['utilisateur_nom'] ?? '') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small"><?= e(ROLES[utilisateurRole()] ?? '') ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                    </ul>
                </li>
            </ul>
            <?php else: ?>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php">Accueil</a></li>
                <li class="nav-item"><a class="btn btn-outline-light ms-2" href="<?= BASE_URL ?>login.php">Connexion</a></li>
            </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="app-content">
