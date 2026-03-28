<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ' . BASE . '/pages/compte.php'); exit; }

// Fetch order (only owner or admin can see it)
$stmt = $pdo->prepare('SELECT c.*, u.nom, u.prenom, u.email FROM commandes c
                        JOIN utilisateurs u ON u.id = c.utilisateur_id
                        WHERE c.id = ?');
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order || ($order['utilisateur_id'] != $_SESSION['user_id'] && !isAdmin())) {
    header('Location: ' . BASE . '/pages/compte.php'); exit;
}

// Fetch line items
$itemsStmt = $pdo->prepare(
    'SELECT dc.*, p.nom, p.type, p.image FROM details_commande dc
     JOIN produits p ON p.id = dc.produit_id
     WHERE dc.commande_id = ?'
);
$itemsStmt->execute([$id]);
$items = $itemsStmt->fetchAll();

$statusConfig = [
    'en_attente' => ['label' => 'En attente',  'class' => 'status-attente',   'icon' => '⏳'],
    'confirmée'  => ['label' => 'Confirmée',   'class' => 'status-confirmee', 'icon' => '✅'],
    'expédiée'   => ['label' => 'Expédiée',    'class' => 'status-expediee',  'icon' => '🚚'],
    'livrée'     => ['label' => 'Livrée',      'class' => 'status-livree',    'icon' => '🎉'],
    'annulée'    => ['label' => 'Annulée',     'class' => 'status-annulee',   'icon' => '❌'],
];

$sc = $statusConfig[$order['statut']] ?? ['label' => $order['statut'], 'class' => '', 'icon' => ''];
$typeIcons = [
    'bouquet'              => '💐',
    'fleur'                => '🌸',
    'plante'               => '🪴',
    'bouquet_personnalise' => '🎨',
];

$pageTitle  = 'Commande #' . $id;
$pageActive = 'compte';
require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
<div class="container" style="max-width:860px;">

    <!-- Header -->
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
        <div>
            <a href="<?= BASE ?>/pages/compte.php" style="color:var(--green-mid);font-size:.9rem;">← Mes commandes</a>
            <h1 style="font-size:1.75rem;margin-top:.25rem;">Commande #<?= $id ?></h1>
            <p style="color:var(--text-light);font-size:.9rem;">
                Passée le <?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?>
            </p>
        </div>
        <span class="status <?= $sc['class'] ?>" style="font-size:1rem;padding:.5rem 1.25rem;">
            <?= $sc['icon'] ?> <?= $sc['label'] ?>
        </span>
    </div>

    <!-- Progress bar -->
    <?php
    $steps      = ['en_attente', 'confirmée', 'expédiée', 'livrée'];
    $currentIdx = array_search($order['statut'], $steps);
    ?>
    <?php if ($order['statut'] !== 'annulée'): ?>
    <div class="card" style="padding:1.5rem;margin-bottom:1.5rem;">
        <div style="display:flex;justify-content:space-between;position:relative;">
            <div style="position:absolute;top:14px;left:0;right:0;height:3px;
                        background:#e5e5e5;z-index:0;"></div>
            <div style="position:absolute;top:14px;left:0;height:3px;z-index:0;
                        background:var(--green-light);
                        width:<?= $currentIdx === false ? 0 : (($currentIdx / (count($steps)-1)) * 100) ?>%;
                        transition:width .5s;"></div>
            <?php foreach ($steps as $i => $step):
                $done    = $currentIdx !== false && $i <= $currentIdx;
                $current = $currentIdx !== false && $i === $currentIdx;
                $conf    = $statusConfig[$step];
            ?>
            <div style="display:flex;flex-direction:column;align-items:center;gap:.4rem;z-index:1;">
                <div style="width:30px;height:30px;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;
                            font-size:.85rem;
                            background:<?= $done ? 'var(--green-dark)' : '#e5e5e5' ?>;
                            color:<?= $done ? '#fff' : 'var(--text-light)' ?>;
                            border:<?= $current ? '3px solid var(--green-light)' : 'none' ?>;">
                    <?= $done ? '✓' : ($i + 1) ?>
                </div>
                <span style="font-size:.75rem;color:<?= $done ? 'var(--green-dark)' : 'var(--text-light)' ?>;font-weight:<?= $done ? '600' : '400' ?>;">
                    <?= $conf['label'] ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem;">

        <!-- Delivery info -->
        <div class="card" style="padding:1.5rem;">
            <h3 style="font-size:1rem;margin-bottom:1rem;">📍 Livraison</h3>
            <p style="font-size:.95rem;color:var(--text-mid);line-height:1.7;">
                <strong><?= e($order['prenom']) ?> <?= e($order['nom']) ?></strong><br>
                <?= nl2br(e($order['adresse_livraison'])) ?>
            </p>
        </div>

        <!-- Order info -->
        <div class="card" style="padding:1.5rem;">
            <h3 style="font-size:1rem;margin-bottom:1rem;">📋 Détails</h3>
            <table style="font-size:.9rem;width:100%;border-collapse:collapse;">
                <tr>
                    <td style="color:var(--text-light);padding:.3rem 0;">Référence</td>
                    <td style="font-weight:600;">#<?= $id ?></td>
                </tr>
                <tr>
                    <td style="color:var(--text-light);padding:.3rem 0;">Date</td>
                    <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                </tr>
                <tr>
                    <td style="color:var(--text-light);padding:.3rem 0;">Paiement</td>
                    <td>💵 À la livraison</td>
                </tr>
                <tr>
                    <td style="color:var(--text-light);padding:.3rem 0;">Total</td>
                    <td style="font-weight:700;color:var(--pink-deep);">
                        <?= number_format($order['total'], 2, ',', ' ') ?> DA
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Items -->
    <div class="card" style="padding:1.5rem;margin-bottom:1.5rem;">
        <h3 style="font-size:1rem;margin-bottom:1rem;">🛒 Articles commandés</h3>
        <?php foreach ($items as $item): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:.75rem 0;border-bottom:1px solid #f0f0f0;">
            <div style="display:flex;align-items:center;gap:.75rem;">
                <span style="font-size:1.75rem;"><?= $typeIcons[$item['type']] ?? '🌺' ?></span>
                <div>
                    <div style="font-weight:600;font-size:.95rem;"><?= e($item['nom']) ?></div>
                    <div style="font-size:.82rem;color:var(--text-light);">
                        <?= number_format($item['prix_unitaire'], 2, ',', ' ') ?> DA × <?= $item['quantite'] ?>
                    </div>
                </div>
            </div>
            <strong style="color:var(--pink-deep);">
                <?= number_format($item['prix_unitaire'] * $item['quantite'], 2, ',', ' ') ?> DA
            </strong>
        </div>
        <?php endforeach; ?>

        <?php if ($order['note']): ?>
        <div style="margin-top:1rem;padding:.75rem;background:var(--cream);border-radius:var(--radius-sm);">
            <span style="font-size:.85rem;color:var(--text-light);">💬 Note : </span>
            <span style="font-size:.9rem;"><?= e($order['note']) ?></span>
        </div>
        <?php endif; ?>
    </div>

    <div style="display:flex;gap:1rem;flex-wrap:wrap;">
        <a href="<?= BASE ?>/pages/compte.php" class="btn btn-secondary">← Retour au compte</a>
        <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-primary">🌸 Continuer mes achats</a>
    </div>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
