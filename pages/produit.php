<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ' . BASE . '/pages/catalogue.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ? AND actif = 1');
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Produit introuvable.'];
    header('Location: ' . BASE . '/pages/catalogue.php');
    exit;
}

// Related products (same type, excluding current)
$relStmt = $pdo->prepare(
    'SELECT * FROM produits WHERE type = ? AND id != ? AND actif = 1 ORDER BY RAND() LIMIT 4'
);
$relStmt->execute([$p['type'], $id]);
$related = $relStmt->fetchAll();

$typeLabels = [
    'bouquet'              => '💐 Bouquet',
    'fleur'                => '🌸 Fleur',
    'plante'               => '🪴 Plante',
    'bouquet_personnalise' => '🎨 Bouquet personnalisé',
];
$typeIcons = [
    'bouquet'              => '💐',
    'fleur'                => '🌸',
    'plante'               => '🪴',
    'bouquet_personnalise' => '🎨',
];

$pageTitle  = $p['nom'];
$pageActive = 'catalogue';
require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
<div class="container">

    <!-- Breadcrumb -->
    <nav style="font-size:.88rem;color:var(--text-light);margin-bottom:1.5rem;">
        <a href="<?= BASE ?>/index.php" style="color:var(--green-mid);">Accueil</a>
        <span style="margin:0 .5rem;">›</span>
        <a href="<?= BASE ?>/pages/catalogue.php" style="color:var(--green-mid);">Catalogue</a>
        <span style="margin:0 .5rem;">›</span>
        <a href="<?= BASE ?>/pages/catalogue.php?type=<?= urlencode($p['type']) ?>" style="color:var(--green-mid);">
            <?= e($typeLabels[$p['type']] ?? $p['type']) ?>
        </a>
        <span style="margin:0 .5rem;">›</span>
        <span><?= e($p['nom']) ?></span>
    </nav>

    <!-- Product Detail -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:start;" class="fade-in-up">

        <!-- Image -->
        <div class="card" style="overflow:hidden;aspect-ratio:1;">
            <?php if ($p['image'] && $p['image'] !== 'default.jpg' && file_exists(__DIR__ . '/../uploads/' . $p['image'])): ?>
                <img src="<?= BASE ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['nom']) ?>"
                     style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
                <div style="width:100%;height:100%;min-height:400px;display:flex;align-items:center;
                            justify-content:center;background:linear-gradient(135deg,#f0f8f4,#d8f0e4);font-size:8rem;">
                    <?= $typeIcons[$p['type']] ?? '🌺' ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div>
            <span class="badge badge-green mb-1"><?= e($typeLabels[$p['type']] ?? $p['type']) ?></span>
            <h1 style="font-size:2rem;margin:.5rem 0 1rem;"><?= e($p['nom']) ?></h1>

            <div style="font-size:2rem;font-weight:700;color:var(--pink-deep);margin-bottom:1.5rem;">
                <?= number_format($p['prix'], 2, ',', ' ') ?> DA
            </div>

            <?php if ($p['description']): ?>
            <div style="background:var(--cream-dark);padding:1.25rem;border-radius:var(--radius-md);margin-bottom:1.5rem;">
                <h3 style="font-size:1rem;margin-bottom:.5rem;color:var(--green-dark);">📋 Description</h3>
                <p style="color:var(--text-mid);line-height:1.7;"><?= nl2br(e($p['description'])) ?></p>
            </div>
            <?php endif; ?>

            <!-- Stock status -->
            <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
                <?php if ($p['stock'] > 10): ?>
                    <span style="color:#065f46;font-weight:600;">✅ En stock</span>
                    <span style="color:var(--text-light);font-size:.9rem;">(<?= $p['stock'] ?> disponibles)</span>
                <?php elseif ($p['stock'] > 0): ?>
                    <span style="color:#92400e;font-weight:600;">⚠️ Stock limité</span>
                    <span style="color:var(--text-light);font-size:.9rem;">(<?= $p['stock'] ?> restants)</span>
                <?php else: ?>
                    <span style="color:#9b1c1c;font-weight:600;">❌ Rupture de stock</span>
                <?php endif; ?>
            </div>

            <!-- Add to cart -->
            <?php if ($p['stock'] > 0): ?>
            <form action="<?= BASE ?>/actions/add_to_cart.php" method="POST"
                  style="display:flex;gap:1rem;align-items:flex-end;flex-wrap:wrap;">
                <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:500;font-size:.9rem;">Quantité</label>
                    <input type="number" name="quantite" value="1" min="1" max="<?= $p['stock'] ?>"
                           class="form-control" style="width:6rem;">
                </div>
                <button type="submit" class="btn btn-pink" style="padding:.75rem 2rem;font-size:1rem;">
                    🛒 Ajouter au panier
                </button>
                <a href="<?= BASE ?>/pages/panier.php" class="btn btn-secondary">Voir le panier →</a>
            </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-full" disabled style="opacity:.5;cursor:not-allowed;">
                    Produit indisponible
                </button>
            <?php endif; ?>

            <!-- Info badges -->
            <div style="display:flex;gap:1rem;flex-wrap:wrap;margin-top:2rem;">
                <div style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:var(--text-light);">
                    🚚 Livraison rapide
                </div>
                <div style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:var(--text-light);">
                    🌿 100% frais
                </div>
                <div style="display:flex;align-items:center;gap:.4rem;font-size:.85rem;color:var(--text-light);">
                    💳 Paiement sécurisé
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <section style="margin-top:4rem;">
        <h2 style="margin-bottom:1.5rem;">Vous aimerez aussi…</h2>
        <div class="products-grid">
            <?php foreach ($related as $r): ?>
            <div class="card">
                <a href="<?= BASE ?>/pages/produit.php?id=<?= $r['id'] ?>">
                    <div class="card__img-wrap">
                        <?php if ($r['image'] && $r['image'] !== 'default.jpg' && file_exists(__DIR__ . '/../uploads/' . $r['image'])): ?>
                            <img src="<?= BASE ?>/uploads/<?= e($r['image']) ?>" alt="<?= e($r['nom']) ?>">
                        <?php else: ?>
                            <div style="width:100%;height:100%;display:flex;align-items:center;
                                        justify-content:center;background:linear-gradient(135deg,#f0f8f4,#e8f5ed);font-size:4rem;">
                                <?= $typeIcons[$r['type']] ?? '🌺' ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="card__body">
                    <h3 class="card__title">
                        <a href="<?= BASE ?>/pages/produit.php?id=<?= $r['id'] ?>" style="color:inherit;">
                            <?= e($r['nom']) ?>
                        </a>
                    </h3>
                    <div class="card__price"><?= number_format($r['prix'], 2, ',', ' ') ?> DA</div>
                    <a href="<?= BASE ?>/pages/produit.php?id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm btn-full">
                        Voir le produit →
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
