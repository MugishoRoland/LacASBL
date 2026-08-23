<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur']);
$pdo = Database::getConnexion();

$utilisateurs = $pdo->query(
    'SELECT u.*, c.nom AS centre FROM utilisateurs u LEFT JOIN centres c ON c.id_centre = u.id_centre ORDER BY u.nom'
)->fetchAll();

$pageTitle = 'Utilisateurs';
require __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid py-4">
    <?php afficherFlash(); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Utilisateurs</h3>
            <p class="text-muted mb-0">Personnel de LACasbl ayant accès à l'application</p>
        </div>
        <a href="ajouter.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel utilisateur</a>
    </div>

    <div class="table-responsive-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Centre</th><th>Statut</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= e($u['nom']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><span class="badge bg-primary"><?= e(ROLES[$u['role']] ?? $u['role']) ?></span></td>
                        <td><?= e($u['centre'] ?? '-') ?></td>
                        <td><?= $u['actif'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
                        <td class="text-end">
                            <a href="modifier.php?id=<?= (int)$u['id_utilisateur'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <?php if ($u['id_utilisateur'] != utilisateurId()): ?>
                            <a href="supprimer.php?id=<?= (int)$u['id_utilisateur'] ?>" class="btn btn-sm btn-outline-danger confirm-suppression"><i class="bi bi-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
