<div class="page-header">
    <div>
        <h2 class="page-title">Mon Profil</h2>
        <p class="page-subtitle">Gérez vos informations personnelles</p>
    </div>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>
<?php if (!empty($pwd_errors)): ?>
<div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i>
    <ul class="m-0"><?php foreach ($pwd_errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<div class="profile-grid">
    <!-- Infos personnelles -->
    <div class="card">
        <div class="card-header"><h3><i class="fa-solid fa-user"></i> Informations personnelles</h3></div>
        <div class="profile-avatar-section">
            <div class="profile-avatar">
                <img src="<?= htmlspecialchars(User::getAvatarUrl($user)) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
            </div>
            <div style="flex:1">
                <h3><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></h3>
                <span class="badge badge-<?= $user['role']==='admin'?'primary':'secondary' ?>">
                    <?= $user['role']==='admin' ? 'Administrateur' : 'Utilisateur' ?>
                </span>
                <p class="text-muted mt-1">Membre depuis <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                
                <form action="<?= BASE_URL ?>/profile/avatar" method="POST" enctype="multipart/form-data" class="mt-3">
                    <label for="avatar-input" class="btn btn-sm btn-secondary">
                        <i class="fa-solid fa-camera"></i> Changer la photo
                    </label>
                    <input type="file" id="avatar-input" name="avatar" style="display:none" onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/profile/update" class="form-main">
            <div class="form-row">
                <div class="form-group">
                    <label for="prenom"><i class="fa-solid fa-user"></i> Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" required
                           value="<?= htmlspecialchars($user['prenom']) ?>">
                </div>
                <div class="form-group">
                    <label for="nom"><i class="fa-solid fa-user"></i> Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" required
                           value="<?= htmlspecialchars($user['nom']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label for="email"><i class="fa-solid fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" required
                       value="<?= htmlspecialchars($user['email']) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Sauvegarder</button>
            </div>
        </form>
    </div>

    <div>
        <!-- Changer mot de passe -->
        <div class="card mb-4">
            <div class="card-header"><h3><i class="fa-solid fa-lock"></i> Changer le mot de passe</h3></div>
            <div style="padding:24px">
            <form method="POST" action="<?= BASE_URL ?>/profile/password" class="form-main">
                <div class="form-group">
                    <label for="current_password">Mot de passe actuel</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="new_password">Nouveau mot de passe</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirmer</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-key"></i> Modifier</button>
            </form>
            </div>
        </div>

        <!-- Zone danger -->
        <div class="card card-danger">
            <div class="card-header"><h3><i class="fa-solid fa-triangle-exclamation"></i> Zone de danger</h3></div>
            <div style="padding:24px">
                <p class="text-muted">La suppression de votre compte est irréversible. Toutes vos données seront perdues.</p>
                <form id="deleteAccountForm" method="POST" action="<?= BASE_URL ?>/profile/delete">
                    <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteModal').style.display='flex'">
                        <i class="fa-solid fa-trash"></i> Supprimer mon compte
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Suppression Compte -->
<div id="deleteModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-triangle-exclamation" style="color:var(--danger)"></i> Confirmer la suppression</h3>
            <button type="button" class="btn-icon" onclick="document.getElementById('deleteModal').style.display='none'" style="background:none;border:none;cursor:pointer;color:var(--text);font-size:16px;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div style="padding:24px;">
            <p style="margin-bottom:20px; font-size:13px; color:var(--text2);">Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est <strong>définitive et irréversible</strong>, toutes vos données seront perdues.</p>
            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('deleteModal').style.display='none'">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteAccountForm').submit()">
                    <i class="fa-solid fa-trash"></i> Oui, supprimer
                </button>
            </div>
        </div>
    </div>
</div>
