<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$pageTitle  = 'Accueil';
$pageActive = 'home';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query('SELECT * FROM produits WHERE actif = 1 ORDER BY created_at DESC LIMIT 8');
$featuredProducts = $stmt->fetchAll();

$typeLabels = [
    'bouquet'              => '💐 Bouquet',
    'fleur'                => '🌸 Fleur',
    'plante'               => '🪴 Plante',
    'bouquet_personnalise' => '🎨 Personnalisé',
];
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container">
        <div class="hero__content fade-in-up">
            <p class="hero__subtitle">🌿 Boutique en ligne</p>
            <h1 class="hero__title">Des fleurs <em>fraîches</em><br>livrées chez vous</h1>
            <p class="hero__desc">Bouquets, fleurs à l'unité et plantes d'intérieur.<br>Qualité garantie, livraison rapide dans toute l'Algérie.</p>
            <div class="hero__actions">
                <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-pink">🛍️ Voir le catalogue</a>
                <a href="<?= BASE ?>/pages/inscription.php" class="btn btn-secondary" style="color:#fff;border-color:rgba(255,255,255,.5);">Créer un compte →</a>
            </div>
        </div>
    </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="section" style="padding-bottom:0;">
    <div class="container">
        <div class="section-title">
            <span class="kicker">Nos catégories</span>
            <h2>Trouvez ce qu'il vous faut</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:1.25rem;margin-bottom:1rem;">
            <?php
            $categories = [
                ['type'=>'bouquet',              'icon'=>'💐', 'label'=>'Bouquets',    'color'=>'#fde8f5'],
                ['type'=>'fleur',                'icon'=>'🌸', 'label'=>'Fleurs',      'color'=>'#fff0f5'],
                ['type'=>'plante',               'icon'=>'🪴', 'label'=>'Plantes',     'color'=>'#edf7f0'],
                ['type'=>'bouquet_personnalise', 'icon'=>'🎨', 'label'=>'Personnalisé','color'=>'#f0f4ff'],
            ];
            foreach ($categories as $cat): ?>
                <a href="<?= BASE ?>/pages/catalogue.php?type=<?= urlencode($cat['type']) ?>"
                   style="display:flex;flex-direction:column;align-items:center;justify-content:center;
                          padding:2rem 1rem;border-radius:var(--radius-md);background:<?= $cat['color'] ?>;
                          gap:.75rem;transition:transform var(--transition),box-shadow var(--transition);text-align:center;"
                   onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow-md)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <span style="font-size:2.5rem;"><?= $cat['icon'] ?></span>
                    <span style="font-weight:600;color:var(--text-dark);"><?= $cat['label'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <span class="kicker">Nouveautés</span>
            <h2>Nos dernières créations</h2>
            <p>Fraîchement ajoutés à notre collection</p>
        </div>

        <?php if (empty($featuredProducts)): ?>
            <p class="text-center" style="color:var(--text-light);">Aucun produit disponible pour le moment.</p>
        <?php else: ?>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $p): ?>
            <div class="card">
                <a href="<?= BASE ?>/pages/produit.php?id=<?= $p['id'] ?>">
                    <div class="card__img-wrap">
                        <?php if ($p['image'] && $p['image'] !== 'default.jpg' && file_exists(__DIR__ . '/uploads/' . $p['image'])): ?>
                            <img src="<?= BASE ?>/uploads/<?= e($p['image']) ?>" alt="<?= e($p['nom']) ?>">
                        <?php else: ?>
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;
                                        background:linear-gradient(135deg,#f0f8f4,#e8f5ed);font-size:4rem;">
                                <?= match($p['type']) {
                                    'bouquet'              => '💐',
                                    'fleur'                => '🌸',
                                    'plante'               => '🪴',
                                    'bouquet_personnalise' => '🎨',
                                    default                => '🌺',
                                } ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="card__body">
                    <span class="badge badge-green mb-1"><?= e($typeLabels[$p['type']] ?? $p['type']) ?></span>
                    <h3 class="card__title"><?= e($p['nom']) ?></h3>
                    <p class="card__desc"><?= e($p['description'] ?? '') ?></p>
                    <div class="card__price"><?= number_format($p['prix'], 2, ',', ' ') ?> DA</div>

                    <?php if ($p['stock'] > 0): ?>
                        <form action="<?= BASE ?>/actions/add_to_cart.php" method="POST" style="display:flex;gap:.5rem;">
                            <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                            <input type="number" name="quantite" value="1" min="1" max="<?= $p['stock'] ?>"
                                   class="form-control" style="width:5rem;padding:.5rem .75rem;">
                            <button type="submit" class="btn btn-primary" style="flex:1;">🛒 Ajouter</button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-full" disabled style="opacity:.5;cursor:not-allowed;">Rupture de stock</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-secondary">Voir tous les produits →</a>
        </div>
    </div>
</section>

<!-- ===== WHY US ===== -->
<section class="section" style="background:var(--cream-dark);">
    <div class="container">
        <div class="section-title">
            <span class="kicker">Pourquoi nous choisir</span>
            <h2>L'excellence florale</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:2rem;">
            <?php
            $features = [
                ['icon'=>'🌿','title'=>'100% Frais',         'desc'=>'Nos fleurs sont sélectionnées chaque matin pour une fraîcheur maximale.'],
                ['icon'=>'🚚','title'=>'Livraison rapide',   'desc'=>'Livraison le jour même ou le lendemain selon votre localisation.'],
                ['icon'=>'🎨','title'=>'Bouquets personnalisés','desc'=>'Créez votre bouquet unique selon vos goûts et votre budget.'],
                ['icon'=>'💳','title'=>'Paiement sécurisé',  'desc'=>'Transactions 100% sécurisées. Paiement à la livraison disponible.'],
            ];
            foreach ($features as $f): ?>
            <div style="text-align:center;padding:1.5rem;">
                <div style="font-size:2.5rem;margin-bottom:.75rem;"><?= $f['icon'] ?></div>
                <h3 style="margin-bottom:.5rem;font-size:1.1rem;"><?= $f['title'] ?></h3>
                <p style="font-size:.9rem;color:var(--text-light);line-height:1.6;"><?= $f['desc'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
