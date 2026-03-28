<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is admin
requireAdmin();

$pageTitle  = 'Tableau de Bord Admin';
$pageActive = 'admin';
require_once __DIR__ . '/../includes/header.php';

// Fetch stats
$productCount = $pdo->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$userCount    = $pdo->query('SELECT COUNT(*) FROM utilisateurs WHERE role = "client"')->fetchColumn();
$orderCount   = $pdo->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
$totalSales   = $pdo->query('SELECT SUM(total) FROM commandes WHERE statut != "annulée"')->fetchColumn() ?? 0;

// Fetch recent orders
$stmt = $pdo->query('
    SELECT c.*, u.nom, u.prenom 
    FROM commandes c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY c.date_commande DESC 
    LIMIT 5
');
$recentOrders = $stmt->fetchAll();
?>

<main class="container section">
    <div class="section-title">
        <span class="kicker">Administration</span>
        <h2>Tableau de Bord</h2>
    </div>

    <!-- Stats Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.5rem; margin-bottom:3rem;">
        <div class="card" style="padding:1.5rem; text-align:center;">
            <div style="font-size:2.5rem; margin-bottom:0.5rem;">📦</div>
            <h3 style="margin:0; font-size:1.8rem;"><?= $productCount ?></h3>
            <p style="color:var(--text-light); margin:0;">Produits</p>
        </div>
        <div class="card" style="padding:1.5rem; text-align:center;">
            <div style="font-size:2.5rem; margin-bottom:0.5rem;">👥</div>
            <h3 style="margin:0; font-size:1.8rem;"><?= $userCount ?></h3>
            <p style="color:var(--text-light); margin:0;">Clients</p>
        </div>
        <div class="card" style="padding:1.5rem; text-align:center;">
            <div style="font-size:2.5rem; margin-bottom:0.5rem;">🧾</div>
            <h3 style="margin:0; font-size:1.8rem;"><?= $orderCount ?></h3>
            <p style="color:var(--text-light); margin:0;">Commandes</p>
        </div>
        <div class="card" style="padding:1.5rem; text-align:center;">
            <div style="font-size:2.5rem; margin-bottom:0.5rem;">💰</div>
            <h3 style="margin:0; font-size:1.8rem;"><?= number_format($totalSales, 2, ',', ' ') ?> DA</h3>
            <p style="color:var(--text-light); margin:0;">Ventes totales</p>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 2fr; gap:2rem;">
        <!-- Quick Links -->
        <div>
            <h3 style="margin-bottom:1rem;">Gestion</h3>
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <a href="<?= BASE ?>/admin/produits.php" class="btn btn-secondary btn-full" style="text-align:left;">🌿 Gérer les produits</a>
                <a href="<?= BASE ?>/admin/commandes.php" class="btn btn-secondary btn-full" style="text-align:left;">📋 Gérer les commandes</a>
                <a href="<?= BASE ?>/admin/utilisateurs.php" class="btn btn-secondary btn-full" style="text-align:left;">👥 Gérer les utilisateurs</a>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div>
            <h3 style="margin-bottom:1rem;">Commandes récentes</h3>
            <div class="card" style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; min-width:500px;">
                    <thead>
                        <tr style="border-bottom:1px solid #eee; text-align:left;">
                            <th style="padding:1rem;">ID</th>
                            <th style="padding:1rem;">Client</th>
                            <th style="padding:1rem;">Total</th>
                            <th style="padding:1rem;">Statut</th>
                            <th style="padding:1rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentOrders as $order): ?>
                        <tr style="border-bottom:1px solid #f9f9f9;">
                            <td style="padding:1rem;">#<?= $order['id'] ?></td>
                            <td style="padding:1rem;"><?= e($order['prenom'] . ' ' . $order['nom']) ?></td>
                            <td style="padding:1rem;"><?= number_format($order['total'], 2, ',', ' ') ?> DA</td>
                            <td style="padding:1rem;">
                                <span class="badge badge-<?= match($order['statut']) {
                                    'en_attente' => 'secondary',
                                    'confirmée'  => 'green',
                                    'livrée'     => 'primary',
                                    'annulée'    => 'error',
                                    default      => 'secondary'
                                } ?>">
                                    <?= ucfirst($order['statut']) ?>
                                </span>
                            </td>
                            <td style="padding:1rem;">
                                <a href="<?= BASE ?>/admin/commandes.php?id=<?= $order['id'] ?>" style="color:var(--green-mid); font-weight:600;">Détails</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
