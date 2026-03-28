<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE . '/pages/inscription.php');
    exit;
}

$nom     = trim($_POST['nom']    ?? '');
$prenom  = trim($_POST['prenom'] ?? '');
$email   = trim($_POST['email']  ?? '');
$mdp     = $_POST['mot_de_passe']         ?? '';
$mdp2    = $_POST['mot_de_passe_confirm'] ?? '';

$errors = [];
if (empty($nom))    $errors[] = 'Le nom est obligatoire.';
if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Adresse email invalide.';
if (strlen($mdp) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
if ($mdp !== $mdp2) $errors[] = 'Les mots de passe ne correspondent pas.';

if (!empty($errors)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => implode(' ', $errors)];
    header('Location: ' . BASE . '/pages/inscription.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Cet email est déjà utilisé.'];
    header('Location: ' . BASE . '/pages/inscription.php');
    exit;
}

$hash = password_hash($mdp, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)');
$stmt->execute([$nom, $prenom, $email, $hash]);
$newId = $pdo->lastInsertId();

$_SESSION['user_id']     = $newId;
$_SESSION['user_nom']    = $nom;
$_SESSION['user_prenom'] = $prenom;
$_SESSION['user_email']  = $email;
$_SESSION['user_role']   = 'client';

$_SESSION['flash'] = ['type' => 'success', 'message' => "Bienvenue, $prenom ! Votre compte a été créé avec succès."];
header('Location: ' . BASE . '/index.php');
exit;
