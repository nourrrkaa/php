<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle  = 'Mon Panier';
$pageActive = '';

$panier = $_SESSION['panier'] ?? [];
$total  = 0;
foreach ($panier as $item) {
    $total += $item['prix'] * $item['quantite'];
}

require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
<div class="container">
    <h1 style="margin-bottom:2rem;color:var(--green-dark);">🛒 Mon Panier</h1>

    <?php if (empty($panier)): ?>
        <!-- Empty cart state -->
        <div class="card" style="padding:4rem;text-align:center;max-width:500px;margin:0 auto;">
            <p style="font-size:4rem;margin-bottom:1rem;">🌵</p>
            <h2 style="font-size:1.4rem;margin-bottom:.75rem;">Votre panier est vide</h2>
            <p style="color:var(--text-light);margin-bottom:1.5rem;">
                Parcourez notre catalogue et ajoutez vos fleurs préférées !
            </p>
            <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-primary">🌸 Voir le catalogue</a>
        </div>

    <?php else: ?>
        <div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start;">

            <!-- Cart Items -->
            <div>
                <div class="table-wrap" style="margin-bottom:1rem;">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix unitaire</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($panier as $pid => $item): ?>
                            <tr id="row-<?= $pid ?>">
                                <td>
                                    <div style="display:flex;align-items:center;gap:.75rem;">
                                        <span style="font-size:1.8rem;">
                                            <?= match($item['type'] ?? '') {
                                                'bouquet'              => '💐',
                                                'fleur'                => '🌸',
                                                'plante'               => '🪴',
                                                'bouquet_personnalise' => '🎨',
                                                default                => '🌺',
                                            } ?>
                                        </span>
                                        <div>
                                            <strong><?= e($item['nom']) ?></strong>
                                            <br>
                                            <span style="font-size:.82rem;color:var(--text-light);">
                                                Réf. #<?= $pid ?>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td><?= number_format($item['prix'], 2, ',', ' ') ?> DA</td>
                                <td>
                                    <form action="<?= BASE ?>/actions/update_cart.php" method="POST"
                                          style="display:flex;align-items:center;gap:.4rem;">
                                        <input type="hidden" name="produit_id" value="<?= $pid ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="number" name="quantite"
                                               value="<?= $item['quantite'] ?>"
                                               min="1" max="99"
                                               class="form-control"
                                               style="width:5rem;padding:.4rem .6rem;"
                                               onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td>
                                    <strong style="color:var(--pink-deep);">
                                        <?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> DA
                                    </strong>
                                </td>
                                <td>
                                    <form action="<?= BASE ?>/actions/update_cart.php" method="POST">
                                        <input type="hidden" name="produit_id" value="<?= $pid ?>">
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                title="Supprimer">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Cart actions -->
                <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                    <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-secondary">
                        ← Continuer les achats
                    </a>
                    <form action="<?= BASE ?>/actions/update_cart.php" method="POST">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Vider tout le panier ?')">
                            🗑️ Vider le panier
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="card" style="padding:1.75rem;position:sticky;top:6rem;">
                <h2 style="font-size:1.3rem;margin-bottom:1.5rem;">📋 Récapitulatif</h2>

                <?php foreach ($panier as $item): ?>
                <div style="display:flex;justify-content:space-between;font-size:.9rem;
                            color:var(--text-mid);margin-bottom:.5rem;">
                    <span><?= e($item['nom']) ?> × <?= $item['quantite'] ?></span>
                    <span><?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> DA</span>
                </div>
                <?php endforeach; ?>

                <hr style="margin:1rem 0;border-color:#eee;">

                <!-- Delivery -->
                <?php $livraison = $total >= 5000 ? 0 : 500; ?>
                <div style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--text-mid);margin-bottom:.5rem;">
                    <span>🚚 Livraison</span>
                    <span><?= $livraison === 0 ? '<span style="color:#065f46;font-weight:600;">Gratuite</span>' : number_format($livraison, 2, ',', ' ') . ' DA' ?></span>
                </div>
                <?php if ($livraison > 0): ?>
                <p style="font-size:.78rem;color:var(--text-light);margin-bottom:.75rem;">
                    💡 Livraison gratuite à partir de 5 000 DA
                </p>
                <?php endif; ?>

                <hr style="margin:1rem 0;border-color:#eee;">

                <div style="display:flex;justify-content:space-between;font-size:1.2rem;font-weight:700;
                            color:var(--green-dark);margin-bottom:1.5rem;">
                    <span>Total</span>
                    <span><?= number_format($total + $livraison, 2, ',', ' ') ?> DA</span>
                </div>

                <?php if (isLoggedIn()): ?>
                    <a href="<?= BASE ?>/pages/commande.php" class="btn btn-pink btn-full" style="font-size:1rem;">
                        ✅ Passer la commande
                    </a>
                <?php else: ?>
                    <a href="<?= BASE ?>/pages/connexion.php?redirect=<?= urlencode(BASE . '/pages/panier.php') ?>"
                       class="btn btn-primary btn-full">
                        🔐 Se connecter pour commander
                    </a>
                    <p style="font-size:.82rem;text-align:center;color:var(--text-light);margin-top:.75rem;">
                        ou <a href="<?= BASE ?>/pages/inscription.php" style="color:var(--green-mid);">créer un compte</a>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
