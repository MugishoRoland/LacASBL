<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

exigerRole(['administrateur', 'superviseur']);
$pdo = Database::getConnexion();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = post('type');
    $description = post('description');
    $unite = post('unite') ?: 'pièce';
    $stock = post('stock_disponible');

    if ($type === '') $erreurs[] = 'Le type de kit est obligatoire.';

    if (empty($erreurs)) {
        $stmt = $pdo->prepare('INSERT INTO kits (type, description, unite, stock_disponible) VALUES (:type, :description, :unite, :stock)');
        $stmt->execute(['type' => $type, 'description' => $description ?: null, 'unite' => $unite, 'stock' => (int)($stock ?: 0)]);
        flash('success', 'Kit ajouté avec succès.');
        rediriger('kits/liste.php');
    }
}

$pageTitle = 'Nouveau kit';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-box"></i> Nouveau kit</h3>
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <div class="table-responsive-card">
        <form method="post">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Type de kit *</label>
                    <input type="text" name="type" class="form-control" required placeholder="Ex: Kit Alphabétisation" value="<?= e($_POST['type'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Unité</label>
                    <input type="text" name="unite" class="form-control" placeholder="kit, sac, pièce..." value="<?= e($_POST['unite'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Stock disponible</label>
                    <input type="number" min="0" name="stock_disponible" class="form-control" value="<?= e($_POST['stock_disponible'] ?? '0') ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2"></i> Enregistrer</button>
                <a href="liste.php" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
