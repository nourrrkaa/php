<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

requireLogin();

$pageTitle  = 'Mon Compte';
$pageActive = 'compte';

$stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare('SELECT * FROM commandes WHERE utilisateur_id = ? ORDER BY date_commande DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$statusConfig = [
    'en_attente' => ['label' => 'En attente',  'class' => 'status-attente'],
    'confirmée'  => ['label' => 'Confirmée',   'class' => 'status-confirmee'],
    'expédiée'   => ['label' => 'Expédiée',    'class' => 'status-expediee'],
    'livrée'     => ['label' => 'Livrée',      'class' => 'status-livree'],
    'annulée'    => ['label' => 'Annulée',     'class' => 'status-annulee'],
];

require_once __DIR__ . '/../includes/header.php';
?>

<main style="flex:1;padding:3rem 0;background:var(--cream);">
    <div class="container">

        <!-- Profile + Stats -->
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:2rem;margin-bottom:2.5rem;" class="fade-in-up">
            <div class="card" style="padding:2rem;text-align:center;">
                <div style="width:80px;height:80px;border-radius:50%;background:var(--green-dark);
                            display:flex;align-items:center;justify-content:center;
                            font-size:2rem;color:#fff;margin:0 auto 1rem;">
                    <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
                </div>
                <h2 style="font-size:1.3rem;margin-bottom:.25rem;"><?= e($user['prenom']) ?> <?= e($user['nom']) ?></h2>
                <p style="color:var(--text-light);font-size:.9rem;"><?= e($user['email']) ?></p>
                <span class="badge badge-green mt-2">
                    <?= $user['role'] === 'admin' ? '⚙️ Administrateur' : '👤 Client' ?>
                </span>
                <hr style="margin:1.25rem 0;border-color:#eee;">
                <p style="font-size:.85rem;color:var(--text-light);">
                    Membre depuis le<br>
                    <strong><?= date('d/m/Y', strtotime($user['created_at'])) ?></strong>
                </p>
                <a href="<?= BASE ?>/actions/logout.php" class="btn btn-danger btn-sm btn-full mt-2">Déconnexion</a>
            </div>

            <div>
                <h2 style="margin-bottom:1.25rem;">Tableau de bord</h2>
                <div class="stat-cards" style="grid-template-columns:repeat(3,1fr);">
                    <div class="stat-card">
                        <div class="stat-card__icon">📦</div>
                        <div class="stat-card__value"><?= count($orders) ?></div>
                        <div class="stat-card__label">Commandes</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card__icon">✅</div>
                        <div class="stat-card__value"><?= count(array_filter($orders, fn($o) => $o['statut'] === 'livrée')) ?></div>
                        <div class="stat-card__label">Livrées</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-card__icon">💸</div>
                        <div class="stat-card__value"><?= number_format(array_sum(array_column($orders, 'total')), 0, ',', ' ') ?> DA</div>
                        <div class="stat-card__label">Total dépensé</div>
                    </div>
                </div>
                <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-primary mt-2">🛍️ Continuer mes achats</a>
            </div>
        </div>

        <!-- Order History -->
        <h2 style="margin-bottom:1.25rem;">Mes commandes</h2>

        <?php if (empty($orders)): ?>
            <div class="card" style="padding:2.5rem;text-align:center;">
                <p style="font-size:3rem;margin-bottom:1rem;">🛒</p>
                <p style="color:var(--text-light);">Vous n'avez pas encore passé de commande.</p>
                <a href="<?= BASE ?>/pages/catalogue.php" class="btn btn-primary mt-2">Découvrir le catalogue</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>#</th><th>Date</th><th>Total</th><th>Statut</th><th>Détails</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order):
                        $sc = $statusConfig[$order['statut']] ?? ['label' => $order['statut'], 'class' => ''];
                    ?>
                        <tr>
                            <td><strong>#<?= $order['id'] ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></td>
                            <td><strong><?= number_format($order['total'], 2, ',', ' ') ?> DA</strong></td>
                            <td><span class="status <?= $sc['class'] ?>"><?= $sc['label'] ?></span></td>
                            <td>
                                <a href="<?= BASE ?>/pages/commande_detail.php?id=<?= $order['id'] ?>"
                                   class="btn btn-secondary btn-sm">Voir →</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
