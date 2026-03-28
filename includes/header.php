<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle  = $pageTitle  ?? 'Fleurs & Plantes';
$pageActive = $pageActive ?? '';

$cartCount = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $item) {
        $cartCount += $item['quantite'];
    }
}

// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Boutique en ligne de fleurs et plantes fraîches. Bouquets, fleurs et plantes livrés chez vous.">
    <title><?= e($pageTitle) ?> | 🌸 Fleurs & Plantes</title>
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="<?= BASE ?>/index.php" class="navbar__logo">🌸 Fleurs<span>&</span>Plantes</a>

        <ul class="navbar__links">
            <li><a href="<?= BASE ?>/index.php"              class="<?= $pageActive === 'home'      ? 'active' : '' ?>">Accueil</a></li>
            <li><a href="<?= BASE ?>/pages/catalogue.php"    class="<?= $pageActive === 'catalogue' ? 'active' : '' ?>">Catalogue</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="<?= BASE ?>/pages/compte.php"   class="<?= $pageActive === 'compte'    ? 'active' : '' ?>">Mon Compte</a></li>
            <?php endif; ?>
            <?php if (isAdmin()): ?>
                <li><a href="<?= BASE ?>/admin/index.php"    class="<?= $pageActive === 'admin'     ? 'active' : '' ?>">Admin ⚙️</a></li>
            <?php endif; ?>
        </ul>

        <div class="navbar__actions">
            <a href="<?= BASE ?>/pages/panier.php" class="cart-btn" id="cart-link">
                🛒 Panier
                <?php if ($cartCount > 0): ?>
                    <span class="cart-count" id="cart-count"><?= $cartCount ?></span>
                <?php endif; ?>
            </a>

            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE ?>/actions/logout.php" class="btn btn-secondary btn-sm">Déconnexion</a>
            <?php else: ?>
                <a href="<?= BASE ?>/pages/connexion.php"   class="btn btn-secondary btn-sm">Connexion</a>
                <a href="<?= BASE ?>/pages/inscription.php" class="btn btn-primary  btn-sm">S'inscrire</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ===== FLASH MESSAGE ===== -->
<?php if ($flash): ?>
<div class="container mt-2">
    <div class="alert alert-<?= e($flash['type']) ?> fade-in-up">
        <?php
        $icon = match($flash['type']) {
            'success' => '✅',
            'error'   => '❌',
            default   => 'ℹ️',
        };
        ?>
        <span><?= $icon ?></span>
        <span><?= e($flash['message']) ?></span>
    </div>
</div>
<?php endif; ?>
