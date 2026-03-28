<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is admin
requireAdmin();

$pageTitle  = 'Gérer les Commandes';
$pageActive = 'admin';

// Process Actions (Update Status)
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $id     = (int)$_POST['id'];
    $status = $_POST['statut'];
    $stmt   = $pdo->prepare('UPDATE commandes SET statut = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    $success = "Statut de la commande #$id mis à jour avec succès.";
}

// Fetch all orders
$stmt = $pdo->query('
    SELECT c.*, u.nom, u.prenom, u.email, u.telephone
    FROM commandes c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY c.date_commande DESC
');
$orders = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container section">
    <div class="section-title">
        <span class="kicker">Administration</span>
        <h2>Gestion des Commandes</h2>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success mb-2"><?= e($success) ?></div>
    <?php endif; ?>

    <div class="card" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:900px;">
            <thead>
                <tr style="border-bottom:1px solid #eee; text-align:left; background:var(--cream-light);">
                    <th style="padding:1rem;">ID</th>
                    <th style="padding:1rem;">Client</th>
                    <th style="padding:1rem;">Total</th>
                    <th style="padding:1rem;">Date</th>
                    <th style="padding:1rem;">Statut</th>
                    <th style="padding:1rem;">Adresse / Note</th>
                    <th style="padding:1rem;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $o): ?>
                <tr style="border-bottom:1px solid #f9f9f9;">
                    <td style="padding:1rem;">#<?= $o['id'] ?></td>
                    <td style="padding:1rem;">
                        <strong><?= e($o['prenom'] . ' ' . $o['nom']) ?></strong><br>
                        <span style="font-size:0.8rem; color:var(--text-light);"><?= e($o['email']) ?></span>
                    </td>
                    <td style="padding:1rem;"><?= number_format($o['total'], 2, ',', ' ') ?> DA</td>
                    <td style="padding:1rem; white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($o['date_commande'])) ?></td>
                    <td style="padding:1rem;">
                        <span class="badge badge-<?= match($o['statut']) {
                            'en_attente' => 'secondary',
                            'confirmée'  => 'green',
                            'expédiée'   => 'primary',
                            'livrée'     => 'green',
                            'annulée'    => 'error',
                            default      => 'secondary'
                        } ?>">
                            <?= ucfirst($o['statut']) ?>
                        </span>
                    </td>
                    <td style="padding:1rem; font-size:0.85rem; max-width:200px; white-space:normal;">
                        🏠 <?= e($o['adresse_livraison']) ?><br>
                        <span style="color:var(--text-light);"><?= e($o['note'] ?? '') ?></span>
                    </td>
                    <td style="padding:1rem;">
                        <form action="" method="POST" style="display:flex; gap:0.5rem; margin:0;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= $o['id'] ?>">
                            <select name="statut" class="form-control" style="width:auto; padding:0.25rem; font-size:0.85rem;" onchange="this.form.submit()">
                                <option value="en_attente" <?= $o['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                                <option value="confirmée"  <?= $o['statut'] === 'confirmée'  ? 'selected' : '' ?>>Confirmée</option>
                                <option value="expédiée"   <?= $o['statut'] === 'expédiée'   ? 'selected' : '' ?>>Expédiée</option>
                                <option value="livrée"     <?= $o['statut'] === 'livrée'     ? 'selected' : '' ?>>Livrée</option>
                                <option value="annulée"    <?= $o['statut'] === 'annulée'    ? 'selected' : '' ?>>Annulée</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
