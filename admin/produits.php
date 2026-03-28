<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is admin
requireAdmin();

$pageTitle  = 'Gérer les Produits';
$pageActive = 'admin';

// Process Actions
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add' || $action === 'edit') {
        $nom         = trim($_POST['nom']         ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix        = (float)($_POST['prix']     ?? 0);
        $type        = $_POST['type']             ?? 'fleur';
        $stock       = (int)($_POST['stock']      ?? 0);
        $id          = (int)($_POST['id']         ?? 0);

        if ($nom && $prix > 0) {
            $imageName = 'default.jpg';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $imageName = uniqid('prod_') . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $imageName);
            } elseif ($action === 'edit' && !empty($_POST['current_image'])) {
                $imageName = $_POST['current_image'];
            }

            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare('INSERT INTO produits (nom, description, prix, type, stock, image) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmt->execute([$nom, $description, $prix, $type, $stock, $imageName]);
                    $success = "Produit ajouté avec succès.";
                } else {
                    $stmt = $pdo->prepare('UPDATE produits SET nom = ?, description = ?, prix = ?, type = ?, stock = ?, image = ? WHERE id = ?');
                    $stmt->execute([$nom, $description, $prix, $type, $stock, $imageName, $id]);
                    $success = "Produit mis à jour avec succès.";
                }
            } catch (Exception $e) {
                $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
            }
        } else {
            $error = "Veuillez remplir les champs obligatoires (nom, prix).";
        }
    }

    if ($action === 'toggle_active') {
        $id = (int)$_POST['id'];
        $stmt = $pdo->prepare('UPDATE produits SET actif = 1 - actif WHERE id = ?');
        $stmt->execute([$id]);
        $success = "Statut du produit mis à jour.";
    }
}

// Fetch products
$products = $pdo->query('SELECT * FROM produits ORDER BY id DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<main class="container section">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
        <div class="section-title" style="margin:0;">
            <span class="kicker">Administration</span>
            <h2>Gestion des Produits</h2>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('add-modal').style.display='flex'">➕ Ajouter un produit</button>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success mt-2 mb-2"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error mt-2 mb-2"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- Modal Ajouter -->
    <div id="add-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; padding:1rem;">
        <div class="card" style="max-width:600px; width:100%; padding:2rem; max-height:90vh; overflow-y:auto;">
            <h3>Ajouter un Nouveau Produit</h3>
            <form action="" method="POST" enctype="multipart/form-data" class="mt-2">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Nom du produit *</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Prix (DA) *</label>
                        <input type="number" step="0.01" name="prix" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" class="form-control" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="bouquet">Bouquet 💐</option>
                        <option value="fleur">Fleur 🌸</option>
                        <option value="plante">Plante 🪴</option>
                        <option value="bouquet_personnalise">Personnalisé 🎨</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Image du produit</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:1.5rem;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('add-modal').style.display='none'">Annuler</button>
                    <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:800px;">
            <thead>
                <tr style="border-bottom:1px solid #eee; text-align:left; background:var(--cream-light);">
                    <th style="padding:1rem;">Image</th>
                    <th style="padding:1rem;">Nom</th>
                    <th style="padding:1rem;">Type</th>
                    <th style="padding:1rem;">Prix</th>
                    <th style="padding:1rem;">Stock</th>
                    <th style="padding:1rem;">Actif</th>
                    <th style="padding:1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $p): ?>
                <tr style="border-bottom:1px solid #f9f9f9;">
                    <td style="padding:1rem;">
                        <img src="<?= BASE ?>/uploads/<?= e($p['image']) ?>" alt="" style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                    </td>
                    <td style="padding:1rem;"><strong><?= e($p['nom']) ?></strong></td>
                    <td style="padding:1rem; text-transform:capitalize;"><?= e($p['type']) ?></td>
                    <td style="padding:1rem;"><?= number_format($p['prix'], 2, ',', ' ') ?> DA</td>
                    <td style="padding:1rem;">
                        <span style="color: <?= $p['stock'] < 5 ? 'var(--pink-mid)' : 'inherit' ?>;">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td style="padding:1rem;">
                        <span class="badge badge-<?= $p['actif'] ? 'green' : 'secondary' ?>">
                            <?= $p['actif'] ? 'Oui' : 'Non' ?>
                        </span>
                    </td>
                    <td style="padding:1rem; display:flex; gap:0.5rem;">
                        <form action="" method="POST" style="margin:0;">
                            <input type="hidden" name="action" value="toggle_active">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-sm <?= $p['actif'] ? 'btn-secondary' : 'btn-primary' ?>" title="Activer/Désactiver">
                                <?= $p['actif'] ? '🔕' : '🔔' ?>
                            </button>
                        </form>
                        <button class="btn btn-sm btn-secondary" onclick="openEditModal(<?= htmlspecialchars(json_encode($p)) ?>)">✏️</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Edit Modal Placeholder -->
<div id="edit-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center; padding:1rem;">
    <div class="card" style="max-width:600px; width:100%; padding:2rem;">
        <h3>Modifier le Produit</h3>
        <form action="" method="POST" enctype="multipart/form-data" class="mt-2" id="edit-form">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit-id">
            <input type="hidden" name="current_image" id="edit-current-image">
            <div class="form-group">
                <label>Nom du produit *</label>
                <input type="text" name="nom" id="edit-nom" class="form-control" required>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Prix (DA) *</label>
                    <input type="number" step="0.01" name="prix" id="edit-prix" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" id="edit-stock" class="form-control">
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:1rem; margin-top:1.5rem;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('edit-modal').style.display='none'">Annuler</button>
                <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(prod) {
    document.getElementById('edit-id').value = prod.id;
    document.getElementById('edit-nom').value = prod.nom;
    document.getElementById('edit-prix').value = prod.prix;
    document.getElementById('edit-stock').value = prod.stock;
    document.getElementById('edit-current-image').value = prod.image;
    document.getElementById('edit-modal').style.display = 'flex';
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
