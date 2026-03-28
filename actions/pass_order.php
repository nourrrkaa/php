<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/pages/commande.php');
    exit;
}

// Guard: cart must not be empty
if (empty($_SESSION['panier'])) {
    header('Location: ' . BASE . '/pages/panier.php');
    exit;
}

$adresse = trim($_POST['adresse_livraison'] ?? '');
$tel     = trim($_POST['telephone']         ?? '');
$note    = trim($_POST['note']              ?? '');

if (empty($adresse) || empty($tel)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez renseigner l\'adresse et le téléphone.'];
    header('Location: ' . BASE . '/pages/commande.php');
    exit;
}

$panier    = $_SESSION['panier'];
$subtotal  = 0;
foreach ($panier as $item) $subtotal += $item['prix'] * $item['quantite'];
$livraison = $subtotal >= 5000 ? 0 : 500;
$total     = $subtotal + $livraison;

// Start transaction: insert commande + details_commande
try {
    $pdo->beginTransaction();

    // 1. Insert the order
    $stmt = $pdo->prepare(
        'INSERT INTO commandes (utilisateur_id, total, adresse_livraison, note)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$_SESSION['user_id'], $total, $adresse, $note ?: null]);
    $commandeId = $pdo->lastInsertId();

    // 2. Insert each line item + decrement stock
    $lineStmt  = $pdo->prepare(
        'INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire)
         VALUES (?, ?, ?, ?)'
    );
    $stockStmt = $pdo->prepare(
        'UPDATE produits SET stock = stock - ? WHERE id = ? AND stock >= ?'
    );

    foreach ($panier as $pid => $item) {
        // Check stock is still available
        $checkStmt = $pdo->prepare('SELECT stock FROM produits WHERE id = ?');
        $checkStmt->execute([$pid]);
        $prod = $checkStmt->fetch();

        if (!$prod || $prod['stock'] < $item['quantite']) {
            $pdo->rollBack();
            $_SESSION['flash'] = [
                'type'    => 'error',
                'message' => "Le produit \"{$item['nom']}\" n'est plus disponible en quantité suffisante.",
            ];
            header('Location: ' . BASE . '/pages/panier.php');
            exit;
        }

        $lineStmt->execute([$commandeId, $pid, $item['quantite'], $item['prix']]);
        $stockStmt->execute([$item['quantite'], $pid, $item['quantite']]);
    }

    // 3. Update user's phone & address if they filled them in
    $pdo->prepare(
        'UPDATE utilisateurs SET adresse = ?, telephone = ? WHERE id = ?'
    )->execute([$adresse, $tel, $_SESSION['user_id']]);

    $pdo->commit();

    // 4. Clear cart
    $_SESSION['panier'] = [];
    $_SESSION['flash']  = [
        'type'    => 'success',
        'message' => "✅ Commande #$commandeId passée avec succès ! Nous vous contacterons bientôt.",
    ];

    header('Location: ' . BASE . '/pages/commande_detail.php?id=' . $commandeId);
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Une erreur est survenue. Veuillez réessayer.'];
    header('Location: ' . BASE . '/pages/commande.php');
    exit;
}
