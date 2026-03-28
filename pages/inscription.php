<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if (isLoggedIn()) { header('Location: ' . BASE . '/index.php'); exit; }

$pageTitle  = 'Créer un compte';
$pageActive = '';
require_once __DIR__ . '/../includes/header.php';
?>
<main class="auth-page">
    <div class="auth-box fade-in-up" style="max-width:520px;">
        <div class="auth-box__logo">
            <span class="icon">🌿</span>
            <h1>Créer un compte</h1>
            <p>Rejoignez la communauté Fleurs&amp;Plantes</p>
        </div>

        <form action="<?= BASE ?>/actions/register.php" method="POST" id="register-form" novalidate>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control"
                           placeholder="Dupont" autocomplete="family-name" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control"
                           placeholder="Marie" autocomplete="given-name" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="vous@exemple.com" autocomplete="email" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div style="position:relative;">
                    <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control"
                           placeholder="Minimum 8 caractères" autocomplete="new-password"
                           required minlength="8" style="padding-right:3rem;">
                    <button type="button" id="toggle-password"
                        style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1.1rem;">👁️</button>
                </div>
                <div id="strength-bar" style="height:4px;border-radius:2px;margin-top:.5rem;background:#e5e5e5;overflow:hidden;">
                    <div id="strength-fill" style="height:100%;width:0;transition:all .3s;border-radius:2px;"></div>
                </div>
                <p id="strength-text" style="font-size:.78rem;color:var(--text-light);margin-top:.25rem;"></p>
            </div>

            <div class="form-group">
                <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
                <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm"
                       class="form-control" placeholder="••••••••" autocomplete="new-password" required>
                <p id="match-msg" style="font-size:.78rem;margin-top:.25rem;"></p>
            </div>

            <button type="submit" class="btn btn-primary btn-full" id="register-btn">
                🌸 Créer mon compte
            </button>
        </form>

        <div class="auth-divider">ou</div>

        <p style="text-align:center;font-size:.9rem;color:var(--text-light);">
            Déjà inscrit ?
            <a href="<?= BASE ?>/pages/connexion.php" style="color:var(--green-mid);font-weight:600;">Se connecter →</a>
        </p>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
