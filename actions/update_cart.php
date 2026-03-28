<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/pages/panier.php');
    exit;
}

$action     = $_POST['action']     ?? '';
$produit_id = (string)($_POST['produit_id'] ?? '');

switch ($action) {

    case 'update':
        $qty = max(1, (int)($_POST['quantite'] ?? 1));
        if (isset($_SESSION['panier'][$produit_id])) {
            $_SESSION['panier'][$produit_id]['quantite'] = $qty;
        }
        break;

    case 'remove':
        unset($_SESSION['panier'][$produit_id]);
        $_SESSION['flash'] = ['type' => 'info', 'message' => 'Produit retiré du panier.'];
        break;

    case 'clear':
        $_SESSION['panier'] = [];
        $_SESSION['flash']  = ['type' => 'info', 'message' => 'Panier vidé.'];
        break;
}

header('Location: ' . BASE . '/pages/panier.php');
exit;
