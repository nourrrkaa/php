<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

requireLogin();

// Must have items in cart
if (empty($_SESSION['panier'])) {
    header('Location: ' . BASE . '/pages/panier.php');
    exit;
}

$panier   = $_SESSION['panier'];
$subtotal = 0;
foreach ($panier as $item) $subtotal += $item['prix'] * $item['quantite'];
$livraison = $subtotal >= 5000 ? 0 : 500;
$total     = $subtotal + $livraison;

// Pre-fill address from user profile
$stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle  = 'Finaliser la commande';
$pageActive = '';
require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
<div class="container">
    <h1 style="margin-bottom:2rem;color:var(--green-dark);">✅ Finaliser la commande</h1>

    <div style="display:grid;grid-template-columns:1fr 380px;gap:2rem;align-items:start;">

        <!-- Checkout form -->
        <div>
            <form action="<?= BASE ?>/actions/pass_order.php" method="POST" id="checkout-form">

                <!-- Delivery info -->
                <div class="card" style="padding:1.75rem;margin-bottom:1.5rem;">
                    <h2 style="font-size:1.2rem;margin-bottom:1.25rem;">📍 Informations de livraison</h2>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" class="form-control" value="<?= e($user['nom']) ?>" disabled
                                   style="background:#f5f5f5;">
                        </div>
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" class="form-control" value="<?= e($user['prenom']) ?>" disabled
                                   style="background:#f5f5f5;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled
                               style="background:#f5f5f5;">
                    </div>

                    <div class="form-group">
                        <label for="adresse_livraison">Adresse de livraison <span style="color:var(--pink-deep);">*</span></label>
                        <textarea id="adresse_livraison" name="adresse_livraison"
                                  class="form-control" rows="3" required
                                  placeholder="Numéro, rue, quartier, ville, wilaya…"><?= e($user['adresse'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone <span style="color:var(--pink-deep);">*</span></label>
                        <input type="tel" id="telephone" name="telephone"
                               class="form-control" required
                               placeholder="0555 00 00 00"
                               value="<?= e($user['telephone'] ?? '') ?>">
                    </div>
                </div>

                <!-- Note -->
                <div class="card" style="padding:1.75rem;margin-bottom:1.5rem;">
                    <h2 style="font-size:1.2rem;margin-bottom:1.25rem;">💬 Note (optionnel)</h2>
                    <div class="form-group" style="margin-bottom:0;">
                        <textarea name="note" class="form-control" rows="3"
                                  placeholder="Instrustions spéciales, message cadeau, préférence de livraison…"></textarea>
                    </div>
                </div>

                <!-- Payment -->
                <div class="card" style="padding:1.75rem;margin-bottom:1.5rem;">
                    <h2 style="font-size:1.2rem;margin-bottom:1.25rem;">💳 Mode de paiement</h2>
                    <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;
                                  padding:1rem;border:2px solid var(--green-light);border-radius:var(--radius-md);">
                        <input type="radio" name="paiement" value="livraison" checked>
                        <div>
                            <div style="font-weight:600;">💵 Paiement à la livraison</div>
                            <div style="font-size:.85rem;color:var(--text-light);">Payez en espèces lors de la réception</div>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn btn-pink btn-full" style="font-size:1.05rem;padding:1rem;">
                    🌸 Confirmer ma commande — <?= number_format($total, 2, ',', ' ') ?> DA
                </button>
            </form>
        </div>

        <!-- Order summary -->
        <div class="card" style="padding:1.75rem;position:sticky;top:6rem;">
            <h2 style="font-size:1.2rem;margin-bottom:1.25rem;">📋 Votre commande</h2>

            <?php foreach ($panier as $item): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;
                        margin-bottom:.75rem;padding-bottom:.75rem;border-bottom:1px solid #f0f0f0;">
                <div style="display:flex;align-items:center;gap:.5rem;">
                    <span style="font-size:1.3rem;">
                        <?= match($item['type'] ?? '') {
                            'bouquet'              => '💐',
                            'fleur'                => '🌸',
                            'plante'               => '🪴',
                            'bouquet_personnalise' => '🎨',
                            default                => '🌺',
                        } ?>
                    </span>
                    <div>
                        <div style="font-size:.9rem;font-weight:500;"><?= e($item['nom']) ?></div>
                        <div style="font-size:.8rem;color:var(--text-light);">× <?= $item['quantite'] ?></div>
                    </div>
                </div>
                <span style="font-size:.9rem;font-weight:600;">
                    <?= number_format($item['prix'] * $item['quantite'], 2, ',', ' ') ?> DA
                </span>
            </div>
            <?php endforeach; ?>

            <div style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--text-mid);margin-bottom:.4rem;">
                <span>Sous-total</span>
                <span><?= number_format($subtotal, 2, ',', ' ') ?> DA</span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--text-mid);margin-bottom:1rem;">
                <span>🚚 Livraison</span>
                <span><?= $livraison === 0 ? '<span style="color:#065f46;">Gratuite</span>' : number_format($livraison, 2, ',', ' ') . ' DA' ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:1.15rem;font-weight:700;
                        color:var(--green-dark);padding-top:.75rem;border-top:2px solid #eee;">
                <span>Total</span>
                <span><?= number_format($total, 2, ',', ' ') ?> DA</span>
            </div>

            <p style="font-size:.8rem;color:var(--text-light);margin-top:1rem;line-height:1.6;">
                🔒 Vos données sont sécurisées.<br>
                En confirmant, vous acceptez nos conditions de vente.
            </p>
        </div>
    </div>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
