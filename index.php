<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Accueil';
require __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     SECTION HERO : emplacement principal du logo de l'entreprise
     ============================================================ -->
<section class="hero-section text-center">
    <div class="container">
        <div class="hero-logo-slot">
            <!-- Remplacez assets/img/logo.png par le logo officiel de LACasbl -->
            <img src="<?= LOGO_PATH ?>" alt="Logo <?= e(ORG_FULL_NAME) ?>"
                 onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\'bi bi-building placeholder-icon\'></i>';">
        </div>
        <h1 class="fw-bold mb-2"><?= e(ORG_FULL_NAME) ?></h1>
        <p class="lead mb-4">Application web de gestion et de traçabilité des distributions humanitaires<br>
            <span class="opacity-75">Territoire de Nyunzu — Axe Nyunzu centre / Kabeya May / Lwizi</span></p>
        <a href="<?= BASE_URL ?>login.php" class="btn btn-lg btn-warning fw-semibold px-4">
            <i class="bi bi-box-arrow-in-right"></i> Se connecter à l'application
        </a>

        <div class="d-flex justify-content-center gap-4 mt-5 flex-wrap">
            <div class="partner-logo-slot" title="Logo de LACasbl">
                <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo LACasbl" onerror="this.style.display='none'">
            </div>
            <div class="partner-logo-slot" title="Logo du partenaire PAM / WFP">
                <img src="<?= BASE_URL ?>assets/img/logo-pam.png" alt="Logo PAM/WFP" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     PRÉSENTATION / OBJECTIFS
     ============================================================ -->
<section class="container py-5">
    <div class="row text-center g-4 mb-5">
        <div class="col-md-4">
            <div class="p-4 h-100 table-responsive-card">
                <i class="bi bi-people display-6 text-primary"></i>
                <h5 class="mt-3">Identification unique</h5>
                <p class="text-muted mb-0">Un identifiant centralisé par bénéficiaire pour éliminer les doublons entre centres.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 h-100 table-responsive-card">
                <i class="bi bi-geo-alt display-6 text-success"></i>
                <h5 class="mt-3">Suivi géospatial</h5>
                <p class="text-muted mb-0">Localisation cartographique des centres communautaires et des Centres d'Intérêt Commun (CIC).</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 h-100 table-responsive-card">
                <i class="bi bi-graph-up display-6 text-warning"></i>
                <h5 class="mt-3">Traçabilité &amp; reporting</h5>
                <p class="text-muted mb-0">Historique complet des distributions et génération rapide de rapports fiables pour les bailleurs.</p>
            </div>
        </div>
    </div>

    <div class="row align-items-center">
        <div class="col-lg-7">
            <h2 class="fw-bold mb-3">À propos du projet</h2>
            <p>
                Cette application a été conçue pour permettre à la <?= e(ORG_FULL_NAME) ?>, partenaire de mise
                en œuvre du <?= e(PARTENAIRE) ?>, de centraliser l'enregistrement des bénéficiaires, la
                planification des distributions de kits humanitaires (alphabétisation, AGR, encadreurs) et le
                suivi de leur traçabilité, y compris leur localisation géographique.
            </p>
            <p class="text-muted">
                Elle remplace les registres papier et fiches de présence par un outil numérique centralisé,
                accessible aux agents de terrain, superviseurs, administrateurs et gestionnaires.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="table-responsive-card">
                <h6 class="fw-semibold mb-3"><i class="bi bi-diagram-3"></i> Acteurs de l'application</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Agent de terrain — enregistre bénéficiaires et distributions</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Superviseur — valide les données de son axe</li>
                    <li class="mb-2"><i class="bi bi-check2-circle text-success"></i> Administrateur — gère utilisateurs, centres et paramètres</li>
                    <li class="mb-0"><i class="bi bi-check2-circle text-success"></i> Gestionnaire / bailleur — consulte rapports et tableaux de bord</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
