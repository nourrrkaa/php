<?php
// AJAX-compatible add-to-cart action
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$produit_id = (int)($_POST['produit_id'] ?? 0);
$quantite   = max(1, (int)($_POST['quantite'] ?? 1));

if ($produit_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Produit invalide.']);
    exit;
}

// Fetch product from DB
$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ? AND actif = 1');
$stmt->execute([$produit_id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo json_encode(['success' => false, 'message' => 'Produit introuvable.']);
    exit;
}

if ($produit['stock'] <= 0) {
    echo json_encode(['success' => false, 'message' => 'Produit en rupture de stock.']);
    exit;
}

// Add/update cart in session
if (!isset($_SESSION['panier'])) $_SESSION['panier'] = [];

$pid = (string)$produit_id;

if (isset($_SESSION['panier'][$pid])) {
    $newQty = $_SESSION['panier'][$pid]['quantite'] + $quantite;
    $_SESSION['panier'][$pid]['quantite'] = min($newQty, $produit['stock']);
} else {
    $_SESSION['panier'][$pid] = [
        'nom'      => $produit['nom'],
        'prix'     => (float)$produit['prix'],
        'quantite' => min($quantite, $produit['stock']),
        'image'    => $produit['image'],
        'type'     => $produit['type'],
    ];
}

// Calculate total cart item count
$cartTotal = array_sum(array_column($_SESSION['panier'], 'quantite'));

echo json_encode([
    'success'    => true,
    'message'    => 'Produit ajouté au panier.',
    'cart_total' => $cartTotal,
]);
exit;
