<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle  = 'Catalogue';
$pageActive = 'catalogue';

// --- Filters ---
$typeFilter  = $_GET['type']    ?? '';
$searchQuery = trim($_GET['q']  ?? '');
$sortBy      = $_GET['sort']    ?? 'recent';

$validTypes = ['bouquet', 'fleur', 'plante', 'bouquet_personnalise'];
if (!in_array($typeFilter, $validTypes)) $typeFilter = '';

// --- Build query ---
$where  = ['p.actif = 1'];
$params = [];

if ($typeFilter !== '') {
    $where[]  = 'p.type = ?';
    $params[] = $typeFilter;
}
if ($searchQuery !== '') {
    $where[]  = '(p.nom LIKE ? OR p.description LIKE ?)';
    $params[] = '%' . $searchQuery . '%';
    $params[] = '%' . $searchQuery . '%';
}

$orderClause = match($sortBy) {
    'prix_asc'  => 'p.prix ASC',
    'prix_desc' => 'p.prix DESC',
    'nom'       => 'p.nom ASC',
    default     => 'p.created_at DESC',
};

$sql = 'SELECT * FROM produits p WHERE ' . implode(' AND ', $where) . ' ORDER BY ' . $orderClause;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// --- Counts per type (for sidebar badges) ---
$countStmt = $pdo->query('SELECT type, COUNT(*) as cnt FROM produits WHERE actif=1 GROUP BY type');
$counts = [];
foreach ($countStmt->fetchAll() as $row) $counts[$row['type']] = $row['cnt'];

$typeLabels = [
    'bouquet'              => '💐 Bouquets',
    'fleur'                => '🌸 Fleurs',
    'plante'               => '🪴 Plantes',
    'bouquet_personnalise' => '🎨 Personnalisés',
];
$typeIcons = [
    'bouquet'              => '💐',
    'fleur'                => '🌸',
    'plante'               => '🪴',
    'bouquet_personnalise' => '🎨',
];

require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
<div class="container">

    <!-- Page title -->
    <div style="margin-bottom:2rem;">
        <h1 style="font-size:2rem;color:var(--green-dark);">
            <?php if ($searchQuery): ?>
                🔍 Résultats pour "<?= e($searchQuery) ?>"
            <?php elseif ($typeFilter): ?>
                <?= $typeIcons[$typeFilter] ?? '' ?> <?= e($typeLabels[$typeFilter] ?? $typeFilter) ?>
            <?php else: ?>
                🌺 Notre Catalogue
            <?php endif; ?>
        </h1>
        <p style="color:var(--text-light);"><?= count($products) ?> produit(s) trouvé(s)</p>
    </div>

    <div style="display:grid;grid-template-columns:240px 1fr;gap:2.5rem;align-items:start;">

        <!-- ====== SIDEBAR ====== -->
        <aside>
            <!-- Search -->
            <div class="card" style="padding:1.25rem;margin-bottom:1.25rem;">
                <form action="<?= BASE ?>/pages/catalogue.php" method="GET">
                    <?php if ($typeFilter): ?>
                        <input type="hidden" name="type" value="<?= e($typeFilter) ?>">
                    <?php endif; ?>
                    <label style="font-weight:600;font-size:.9rem;display:block;margin-bottom:.5rem;">🔍 Rechercher</label>
                    <div style="display:flex;gap:.5rem;">
                        <input type="text" name="q" value="<?= e($searchQuery) ?>"
                               placeholder="Nom du produit…"
                               class="form-control" style="font-size:.88rem;">
                        <button type="submit" class="btn btn-primary btn-sm">Go</button>
                    </div>
                </form>
            </div>

            <!-- Categories -->
            <div class="card" style="padding:1.25rem;margin-bottom:1.25rem;">
                <h3 style="font-size:1rem;margin-bottom:1rem;">📂 Catégories</h3>
                <ul style="display:flex;flex-direction:column;gap:.4rem;">
                    <li>
                        <a href="<?= BASE ?>/pages/catalogue.php<?= $searchQuery ? '?q=' . urlencode($searchQuery) : '' ?>"
                           style="display:flex;justify-content:space-between;align-items:center;
                                  padding:.5rem .75rem;border-radius:var(--radius-sm);font-size:.9rem;
                                  <?= $typeFilter === '' ? 'background:var(--green-dark);color:#fff;font-weight:600;' : 'color:var(--text-mid);' ?>
                                  transition:background var(--transition);">
                            <span>Tous les produits</span>
                            <span class="badge badge-green"><?= array_sum($counts) ?></span>
                        </a>
                    </li>
                    <?php foreach ($typeLabels as $type => $label): ?>
                    <li>
                        <a href="<?= BASE ?>/pages/catalogue.php?type=<?= urlencode($type) ?><?= $searchQuery ? '&q=' . urlencode($searchQuery) : '' ?>"
                           style="display:flex;justify-content:space-between;align-items:center;
                                  padding:.5rem .75rem;border-radius:var(--radius-sm);font-size:.9rem;
                                  <?= $typeFilter === $type ? 'background:var(--green-dark);color:#fff;font-weight:600;' : 'color:var(--text-mid);' ?>
                                  transition:background var(--transition);">
                            <span><?= $label ?></span>
                            <span class="badge badge-green"><?= $counts[$type] ?? 0 ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Sort -->
            <div class="card" style="padding:1.25rem;">
                <form action="<?= BASE ?>/pages/catalogue.php" method="GET" id="sort-form">
                    <?php if ($typeFilter): ?>
                        <input type="hidden" name="type" value="<?= e($typeFilter) ?>">
                    <?php endif; ?>
                    <?php if ($searchQuery): ?>
                        <input type="hidden" name="q" value="<?= e($searchQuery) ?>">
                    <?php endif; ?>
                    <label for="sort" style="font-weight:600;font-size:.9rem;display:block;margin-bottom:.5rem;">⚙️ Trier par</label>
                    <select name="sort" id="sort" class="form-control" onchange="document.getElementById('sort-form').submit()">
                        <option value="recent"    <?= $sortBy === 'recent'    ? 'selected' : '' ?>>Plus récents</option>
                        <option value="prix_asc"  <?= $sortBy === 'prix_asc'  ? 'selected' : '' ?>>Prix croissant</option>
                        <option value="prix_desc" <?= $sortBy === 'prix_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                        <option value="nom"       <?= $sortBy === 'nom'       ? 'selected' : '' ?>>Nom A–Z</option>
                    </select>
                </form>
            </div>
        </aside>

        <!-- ====== PRODUCT GRID ====== -->
        <div>
            <?php if (empty($products)): ?>
                <div class="card" style="padding:3rem;text-align:center;">
                    <p style="font-size:3rem;">🌵</p>
                    <p style="color:var(--text-light);margin-top:1rem;">Aucun produit trouvé.</p>
                    <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-secondary mt-2">Voir tout le catalogue</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $p): ?>
                    <div class="card">
                        <a href="<?= BASE ?>/pages/produit.php?id=<?= $p['id'] ?>">
                            <div class="card__img-wrap">
                                <?php if ($p['image'] && $p['image'] !== 'default.jpg' && file_exists(__DIR__ . '/../uploads/' . $p['image'])): ?>
                                    <img src="<?= BASE ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['nom']) ?>">
                                <?php else: ?>
                                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;
                                                background:linear-gradient(135deg,#f0f8f4,#e8f5ed);font-size:4rem;">
                                        <?= $typeIcons[$p['type']] ?? '🌺' ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="card__body">
                            <span class="badge badge-green mb-1"><?= e($typeLabels[$p['type']] ?? $p['type']) ?></span>
                            <h3 class="card__title">
                                <a href="<?= BASE ?>/pages/produit.php?id=<?= $p['id'] ?>" style="color:inherit;">
                                    <?= e($p['nom']) ?>
                                </a>
                            </h3>
                            <p class="card__desc"><?= e($p['description'] ?? '') ?></p>
                            <div class="card__price"><?= number_format($p['prix'], 2, ',', ' ') ?> DA</div>

                            <?php if ($p['stock'] > 0): ?>
                                <form action="<?= BASE ?>/actions/add_to_cart.php" method="POST" style="display:flex;gap:.5rem;">
                                    <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                                    <input type="number" name="quantite" value="1" min="1" max="<?= $p['stock'] ?>"
                                           class="form-control" style="width:5rem;padding:.5rem .75rem;">
                                    <button type="submit" class="btn btn-primary" style="flex:1;">🛒 Ajouter</button>
                                </form>
                                <p style="font-size:.78rem;color:var(--text-light);margin-top:.4rem;">
                                    <?= $p['stock'] ?> en stock
                                </p>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-full" disabled style="opacity:.5;">Rupture de stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
