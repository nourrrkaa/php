<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/pages/connexion.php');
    exit;
}

$email    = trim($_POST['email']        ?? '');
$mdp      = $_POST['mot_de_passe']      ?? '';
$redirect = $_POST['redirect']          ?? BASE . '/index.php';

// Prevent open-redirect attacks
if (!str_starts_with($redirect, '/')) $redirect = BASE . '/index.php';

if (empty($email) || empty($mdp)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs.'];
    header('Location: ' . BASE . '/pages/connexion.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ? AND actif = 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($mdp, $user['mot_de_passe'])) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Email ou mot de passe incorrect.'];
    header('Location: ' . BASE . '/pages/connexion.php');
    exit;
}

$_SESSION['user_id']     = $user['id'];
$_SESSION['user_nom']    = $user['nom'];
$_SESSION['user_prenom'] = $user['prenom'];
$_SESSION['user_email']  = $user['email'];
$_SESSION['user_role']   = $user['role'];

$_SESSION['flash'] = ['type' => 'success', 'message' => "Bienvenue, {$user['prenom']} ! Vous êtes maintenant connecté."];

if ($user['role'] === 'admin') {
    header('Location: ' . BASE . '/admin/index.php');
} else {
    header('Location: ' . $redirect);
}
exit;
