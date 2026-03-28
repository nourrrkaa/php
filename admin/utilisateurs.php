<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is admin
requireAdmin();

$pageTitle  = 'Gérer les Utilisateurs';
$pageActive = 'admin';

// Process Actions (Toggle Active status)
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_active') {
    $id = (int)$_POST['id'];
    $stmt = $pdo->prepare('UPDATE utilisateurs SET actif = 1 - actif WHERE id = ?');
    $stmt->execute([$id]);
    $success = "Statut de l'utilisateur ID #$id mis à jour.";
}

// Fetch all users
$users = $pdo->query('SELECT * FROM utilisateurs ORDER BY role DESC, id ASC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container section">
    <div class="section-title">
        <span class="kicker">Administration</span>
        <h2>Gestion des Utilisateurs</h2>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success mb-2"><?= e($success) ?></div>
    <?php endif; ?>

    <div class="card" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:800px;">
            <thead>
                <tr style="border-bottom:1px solid #eee; text-align:left; background:var(--cream-light);">
                    <th style="padding:1rem;">ID</th>
                    <th style="padding:1rem;">Nom / Prénom</th>
                    <th style="padding:1rem;">Email</th>
                    <th style="padding:1rem;">Rôle</th>
                    <th style="padding:1rem;">Actif</th>
                    <th style="padding:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr style="border-bottom:1px solid #f9f9f9;">
                    <td style="padding:1rem;">#<?= $u['id'] ?></td>
                    <td style="padding:1rem;">
                        <strong><?= e($u['nom'] . ' ' . $u['prenom']) ?></strong>
                    </td>
                    <td style="padding:1rem;"><?= e($u['email']) ?></td>
                    <td style="padding:1rem;">
                        <span class="badge badge-<?= $u['role'] === 'admin' ? 'primary' : 'secondary' ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td style="padding:1rem;">
                        <span class="badge badge-<?= $u['actif'] ? 'green' : 'secondary' ?>">
                            <?= $u['actif'] ? 'Oui' : 'Non' ?>
                        </span>
                    </td>
                    <td style="padding:1rem;">
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <form action="" method="POST" style="margin:0;">
                            <input type="hidden" name="action" value="toggle_active">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button type="submit" class="btn btn-sm <?= $u['actif'] ? 'btn-secondary' : 'btn-primary' ?>" title="Activer/Désactiver">
                                <?= $u['actif'] ? '🔕 Désactiver' : '🔔 Activer' ?>
                            </button>
                        </form>
                        <?php else: ?>
                            <span style="font-size:0.8rem; color:var(--text-light);">Vous-même</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
