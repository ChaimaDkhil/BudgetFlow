<h2 class="auth-title" style="text-align:center;">Créer un compte</h2>
<p class="auth-subtitle" style="text-align:center;">Rejoignez BudgetFlow gratuitement.</p>

<?php if (!empty($success)): ?>
<div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0 ps-3">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if (empty($success)): ?>
<form method="POST" action="<?= BASE_URL ?>/register" class="auth-form">
    <div class="form-row">
        <div class="form-group">
            <label for="prenom"><i class="fa-solid fa-user"></i> Prénom</label>
            <input type="text" id="prenom" name="prenom" class="form-control"
                   placeholder="Prénom" required value="<?= htmlspecialchars($old['prenom'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="nom"><i class="fa-solid fa-user"></i> Nom</label>
            <input type="text" id="nom" name="nom" class="form-control"
                   placeholder="Nom" required value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="email"><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="votre@email.com" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="password"><i class="fa-solid fa-lock"></i> Mot de passe</label>
        <div class="input-password-wrap">
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="6 caractères minimum" required>
            <button type="button" class="toggle-password" tabindex="-1">
                <i class="fa-solid fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-group">
        <label for="confirm"><i class="fa-solid fa-lock"></i> Confirmer le mot de passe</label>
        <input type="password" id="confirm" name="confirm" class="form-control"
               placeholder="Répéter le mot de passe" required>
    </div>

    <div class="info-box">
        <i class="fa-solid fa-circle-info"></i>
        Votre compte sera actif après validation par un administrateur.
    </div>

    <button type="submit" class="btn btn-primary btn-full">
        <i class="fa-solid fa-user-plus"></i> S'inscrire
    </button>
</form>
<?php endif; ?>

<p class="auth-link">
    Déjà un compte ? <a href="<?= BASE_URL ?>/login">Se connecter</a>
</p>
