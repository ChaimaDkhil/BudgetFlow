<h2 class="auth-title" style="text-align:center;">Connexion</h2>
<p class="auth-subtitle" style="text-align:center;">
    Bienvenue ! Connectez-vous à votre compte.
</p>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= BASE_URL ?>/login" class="auth-form" id="loginForm">
    <div class="form-group">
        <label for="email"><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="votre@email.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="password"><i class="fa-solid fa-lock"></i> Mot de passe</label>
        <div class="input-password-wrap">
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="••••••••" required>
            <button type="button" class="toggle-password" tabindex="-1">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-full">
        <i class="fa-solid fa-right-to-bracket"></i> Se connecter
    </button>
</form>

<p class="auth-link">
    Pas encore de compte ?
    <a href="<?= BASE_URL ?>/register">Créer un compte</a>
</p>
