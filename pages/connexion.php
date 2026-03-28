<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) { header('Location: ' . BASE . '/index.php'); exit; }

$pageTitle  = 'Connexion';
$pageActive = '';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="auth-page">
    <div class="auth-box fade-in-up">
        <div class="auth-box__logo">
            <span class="icon">🌸</span>
            <h1>Bon retour !</h1>
            <p>Connectez-vous à votre compte Fleurs&amp;Plantes</p>
        </div>

        <form action="<?= BASE ?>/actions/login.php" method="POST" id="login-form" novalidate>
            <?php
            $redirect = $_GET['redirect'] ?? BASE . '/index.php';
            if (!str_starts_with($redirect, '/')) $redirect = BASE . '/index.php';
            ?>
            <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="vous@exemple.com" autocomplete="email" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div style="position:relative;">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control"
                           placeholder="••••••••" autocomplete="current-password" required
                           style="padding-right:3rem;">
                    <button type="button" id="toggle-password"
                        style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1.1rem;">👁️</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="login-btn">🔐 Se connecter</button>
        </form>

        <div class="auth-divider">ou</div>

        <p style="text-align:center;font-size:.9rem;color:var(--text-light);">
            Pas encore de compte ?
            <a href="<?= BASE ?>/pages/inscription.php" style="color:var(--green-mid);font-weight:600;">S'inscrire gratuitement →</a>
        </p>

        <details style="margin-top:1.5rem;font-size:.8rem;color:var(--text-light);">
            <summary style="cursor:pointer;">Comptes de démonstration</summary>
            <div style="margin-top:.5rem;padding:.75rem;background:var(--cream);border-radius:8px;line-height:1.8;">
                👤 <strong>Admin :</strong> admin@fleurs.com / Admin@1234
            </div>
        </details>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
